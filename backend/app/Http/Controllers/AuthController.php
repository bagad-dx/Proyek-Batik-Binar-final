<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\OtpVerification;
use App\Models\OtpSetting;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }

    public function showRegister()
    {
        return view('auth.register', [
            'emailReady' => OtpService::channelAvailable('email'),
        ]);
    }

    /** Login WEB SATU PINTU (/login): user, admin, superadmin.
     *  Role dibaca dari akun yang sudah terdaftar (kolom role di tabel
     *  pengguna): admin/superadmin otomatis diarahkan ke panel, sisanya
     *  (termasuk email baru via Google) masuk sebagai user biasa. */
    protected function findLoginUser(string $login): ?User
    {
        return User::where('email', $login)->orWhere('username', $login)->first();
    }

    /** Pesan penolakan jika akun banned / nonaktif. Null = boleh lanjut. */
    protected function blockedMessage(?User $user): ?string
    {
        if ($user && $user->isBanned()) {
            $msg = 'Akun di-BANNED.' . ($user->ban_reason ? ' Alasan: ' . $user->ban_reason : '') . ' Hubungi superadmin.';
            return $msg;
        }
        if ($user && ! $user->is_active) {
            return 'Akun dinonaktifkan. Hubungi superadmin.';
        }
        return null;
    }

    public function login(Request $request)
    {
        $cred = $request->validate([
            'email' => 'required|string',
            'password' => 'required',
        ]);

        $user = $this->findLoginUser(trim($cred['email']));
        if ($msg = $this->blockedMessage($user)) {
            return back()->with('error', $msg)->withInput();
        }

        if ($user && Auth::attempt(['email' => $user->email, 'password' => $cred['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();
            $request->session()->put('show_home_splash', true);
            // Samakan token native (localStorage) dengan sesi web agar halaman
            // native tidak menampilkan akun lama yang masih tersimpan di browser.
            $token = Auth::user()->createToken('batik-binar-web')->plainTextToken;
            return redirect()->intended($this->redirectByRole(Auth::user()))->with('web_token', $token);
        }

        return back()->with('error', 'Email/username atau password salah.')->withInput();
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'username' => 'required|string|min:3|max:30|alpha_dash|unique:pengguna,username',
            'email' => 'required|email|max:255|unique:pengguna,email',
            'phone' => ['required', 'string', 'min:9', 'max:20', function (string $attribute, mixed $value, \Closure $fail) {
                if (! OtpService::isValidPhone((string) $value)) {
                    $fail('Nomor WhatsApp tidak valid. Gunakan format 08xxxxxxxxxx.');
                }
            }],
            'password' => ['required', 'confirmed', Password::min(6)],
            'channel' => 'nullable|in:email',
        ]);

        // Pendaftaran web mengirim OTP ke Email. Akun baru dibuat setelah kode benar.
        $channel = $data['channel'] ?? 'email';
        $email = strtolower(trim($data['email']));
        $phone = OtpService::normalizePhone($data['phone']);

        if (! OtpService::channelAvailable($channel)) {
            return back()->withInput()->with('error', 'Verifikasi OTP email belum aktif. Hubungi admin untuk mengisi pengaturan email.');
        }

        $existing = OtpVerification::where('email', $email)->first();
        if ($existing && $existing->last_sent_at) {
            $wait = max(0, OtpService::RESEND_SECONDS - (int) $existing->last_sent_at->diffInSeconds(now()));
            if ($wait > 0) {
                return back()->withInput()->with('error', "Tunggu {$wait} detik sebelum meminta kode lagi.");
            }
        }

        $code = OtpService::generateCode();

        $pending = OtpVerification::updateOrCreate(
            ['email' => $email],
            [
                'name' => $data['name'],
                'username' => $data['username'],
                'phone' => $phone,
                'password' => Hash::make($data['password']),
                'channel' => $channel,
                'code_hash' => Hash::make($code),
                'attempts' => 0,
                'expires_at' => now()->addMinutes(OtpVerification::TTL_MINUTES),
                'last_sent_at' => null,
            ]
        );

        $result = OtpService::sendForRegistration($channel, $data['name'], $email, $phone, $code);

        if (! $result['sent']) {
            $pending->delete();

            return back()->withInput()->with('error', $result['error'] ?: 'Kode OTP gagal dikirim. Coba lagi.');
        }

        $pending->update(['last_sent_at' => now()]);

        session([
            'otp_email' => $email,
            'otp_channel' => $channel,
            'otp_demo_code' => OtpSetting::demoEnabled() ? $code : null,
        ]);

        $dest = 'email ' . OtpService::maskEmail($email);

        $msg = ! empty($result['demo'])
            ? 'Mode demo aktif: kode OTP tampil di layar verifikasi.'
            : (! empty($result['local'])
                ? 'MODE TES LOKAL aktif: kode OTP ditulis ke storage/logs/otp-log.log (tidak dikirim ke email/WhatsApp).'
                : "Kode OTP dikirim ke {$dest}. Masukkan 6 digit kode.");

        return redirect()->route('register.otp')->with('success', $msg);
    }

    /** Form verifikasi OTP (langkah 2 pendaftaran web). */
    public function showOtpForm()
    {
        if (! session('otp_email')) {
            return redirect()->route('register')->with('error', 'Isi form pendaftaran dulu.');
        }

        $pending = OtpVerification::where('email', session('otp_email'))->first();
        if (! $pending) {
            session()->forget(['otp_email', 'otp_channel', 'otp_demo_code']);

            return redirect()->route('register')->with('error', 'Tidak ada pendaftaran menunggu. Isi form lagi.');
        }

        $channel = session('otp_channel', $pending->channel ?? 'email');
        $demoEnabled = OtpSetting::demoEnabled();
        if (! $demoEnabled) {
            session()->forget('otp_demo_code');
        }

        return view('auth.verify-otp', [
            'emailReady' => OtpService::channelAvailable('email'),
            'emailEnabled' => OtpSetting::emailEnabled(),
            'localFallback' => OtpSetting::localFallback(),
            'demoCode' => $demoEnabled ? session('otp_demo_code') : null,
            'channel' => $channel,
            'destMasked' => $channel === 'wa'
                ? OtpService::maskPhone((string) ($pending->phone ?? ''))
                : OtpService::maskEmail((string) session('otp_email')),
            'resendSeconds' => OtpService::RESEND_SECONDS,
            'cooldown' => $pending && $pending->last_sent_at
                ? max(0, OtpService::RESEND_SECONDS - (int) $pending->last_sent_at->diffInSeconds(now()))
                : 0,
            'pending' => $pending,
        ]);
    }

    /** Verifikasi kode OTP web -> buat akun -> login otomatis. */
    public function verifyOtp(Request $request)
    {
        $request->validate(['code' => 'required|string|size:6']);
        $email = session('otp_email');
        if (! $email) {
            return redirect()->route('register')->with('error', 'Sesi OTP habis. Isi form pendaftaran lagi.');
        }

        return DB::transaction(function () use ($email, $request) {
            $pending = OtpVerification::where('email', $email)->lockForUpdate()->first();
            if (! $pending) {
                session()->forget(['otp_email', 'otp_channel', 'otp_demo_code']);
                return redirect()->route('register')->with('error', 'Tidak ada pendaftaran menunggu. Isi form lagi.');
            }
            if ($pending->isExpired()) {
                $pending->delete();
                session()->forget(['otp_email', 'otp_channel', 'otp_demo_code']);
                return redirect()->route('register')->with('error', 'Kode kedaluwarsa. Isi form pendaftaran lagi.');
            }
            if ($pending->isLocked()) {
                $pending->delete();
                session()->forget(['otp_email', 'otp_channel', 'otp_demo_code']);
                return redirect()->route('register')->with('error', 'Terlalu banyak salah (5x). Isi form pendaftaran lagi.');
            }
            if (User::where('email', $pending->email)->exists()) {
                $pending->delete();
                session()->forget(['otp_email', 'otp_channel', 'otp_demo_code']);
                return redirect()->route('login')->with('success', 'Email ini sudah terdaftar. Silakan masuk.');
            }
            if (! Hash::check($request->code, $pending->code_hash)) {
                $pending->increment('attempts');
                $sisa = OtpVerification::MAX_ATTEMPTS - $pending->fresh()->attempts;
                return back()->with('error', "Kode salah. Sisa percobaan: {$sisa}x.");
            }

            $user = User::create([
                'name' => $pending->name,
                'username' => $pending->username,
                'email' => $pending->email,
                'phone' => $pending->phone,
                'password' => $pending->password, // sudah di-hash saat request
                'role' => 'user', // register publik selalu user
                'email_verified_at' => now(), // OTP membuktikan email benar
            ]);
            $pending->delete();
            session()->forget(['otp_email', 'otp_channel', 'otp_demo_code']);

            Auth::login($user);
            $request->session()->put('show_home_splash', true);

            $token = $user->createToken('batik-binar-web')->plainTextToken;

            return redirect()->route('dashboard')->with('success', 'Verifikasi berhasil. Selamat datang!')->with('web_token', $token);
        });
    }

    /** Kirim ulang kode OTP web (tombol di halaman verifikasi). */
    public function resendOtp(Request $request)
    {
        $email = session('otp_email');
        if (! $email) {
            return redirect()->route('register')->with('error', 'Sesi OTP habis. Isi form pendaftaran lagi.');
        }
        $pending = OtpVerification::where('email', $email)->first();
        if (! $pending) {
            session()->forget(['otp_email', 'otp_channel', 'otp_demo_code']);

            return redirect()->route('register')->with('error', 'Tidak ada pendaftaran menunggu. Isi form lagi.');
        }

        if ($pending->last_sent_at) {
            $wait = max(0, OtpService::RESEND_SECONDS - (int) $pending->last_sent_at->diffInSeconds(now()));
            if ($wait > 0) {
                return back()->with('error', "Tunggu {$wait} detik sebelum mengirim ulang.");
            }
        }

        $channel = $request->validate(['channel' => 'nullable|in:email'])['channel'] ?? 'email';

        if (! OtpService::channelAvailable($channel)) {
            return back()->with('error', 'Verifikasi OTP email belum aktif.');
        }

        $code = OtpService::generateCode();
        $result = OtpService::sendForRegistration($channel, $pending->name, $pending->email, $pending->phone, $code);

        if (! $result['sent']) {
            return back()->with('error', $result['error'] ?: 'Kode OTP gagal dikirim ulang. Coba lagi.');
        }

        $pending->update([
            'channel' => $channel,
            'code_hash' => Hash::make($code),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(OtpVerification::TTL_MINUTES),
            'last_sent_at' => now(),
        ]);

        session(['otp_channel' => $channel]);
        if (OtpSetting::demoEnabled()) {
            session(['otp_demo_code' => $code]);
        } else {
            session()->forget('otp_demo_code');
        }

        return back()->with('success', ! empty($result['demo'])
            ? 'Mode demo aktif: kode OTP baru tampil di layar verifikasi.'
            : (! empty($result['local'])
                ? 'MODE TES LOKAL: kode OTP baru ditulis ke storage/logs/otp-log.log.'
                : 'Kode OTP baru dikirim. Masukkan 6 digit kode.'));
    }

    public function logout(Request $request)
    {
        $nativeToken = $request->session()->pull('native_api_token');
        $nativeAccessToken = \is_string($nativeToken) ? PersonalAccessToken::findToken($nativeToken) : null;
        if ($nativeAccessToken) {
            $tokenOwner = $nativeAccessToken->tokenable()->first();
            if ($tokenOwner instanceof User && $tokenOwner->is($request->user())) {
                $nativeAccessToken->delete();
            }
        }
        // Cabut token web milik sesi ini agar halaman native ikut logout.
        try { $request->user()->tokens()->where('name', 'batik-binar-web')->delete(); } catch (\Throwable $e) {}
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Berhasil logout.')->with('clear_token', true);
    }

    /** Edit data profil via form Blade (user): nama, gmail, telepon, alamat, password opsional. */
    public function showProfileWeb()
    {
        return view('user.profile.edit', ['user' => Auth::user()]);
    }

    public function updateProfileWeb(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => ['required', 'email', \Illuminate\Validation\Rule::unique('pengguna')->ignore($user->id)],
            'phone' => 'required|string|min:9|max:20',
            'alamat' => 'nullable|string|max:500',
            'password' => 'nullable|string|min:6|confirmed',
        ]);
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->phone = $data['phone'];
        $user->alamat = $data['alamat'] ?? null;
        if (! empty($data['password'])) $user->password = $data['password'];
        $user->saveOrFail();
        return redirect()->route('user.profile.edit')->with('success', 'Profil diperbarui.');
    }

    /** Upload foto profil via form Blade (user). */
    public function updateAvatarWeb(Request $request)
    {
        $request->validate(['avatar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048']);
        $user = Auth::user();
        $old = $user->avatar;
        $path = $request->file('avatar')->store('avatars', 'public');
        if ($path === false) {
            return back()->withErrors(['avatar' => 'Foto profil gagal disimpan. Silakan coba lagi.']);
        }

        $user->avatar = $path;
        $user->saveOrFail();
        if ($old && ! str_starts_with($old, 'http') && \Illuminate\Support\Facades\Storage::disk('public')->exists($old)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($old);
        }
        return redirect()->route('user.profile.edit')->with('success', 'Foto profil diperbarui.');
    }

    public static function redirectByRole(User $user): string
    {
        return match ($user->role) {
            'superadmin' => route('superadmin.dashboard'),
            'admin' => route('admin.dashboard'),
            default => route('user.dashboard'),
        };
    }

    /**
     * Jembatan sesi web -> token native (GET /api/session-token, middleware web).
     * Dipanggil halaman native se-origin (fetch credentials:include): bila ada
     * sesi web, token native diselaraskan ke akun sesi — menyembuhkan token
     * basi (mis. tertinggal superadmin padahal sesi web-nya user).
     */
    public function sessionToken(Request $request)
    {
        $user = Auth::guard('web')->user();
        if (! $user) {
            return response()->json(['token' => null, 'user' => null, 'csrf_token' => csrf_token()])
                ->header('Cache-Control', 'no-store, private');
        }

        $token = $request->session()->get('native_api_token');
        $accessToken = \is_string($token) ? PersonalAccessToken::findToken($token) : null;
        if (! $accessToken || ! $this->isNativeTokenValidForUser($accessToken, $user)) {
            $token = $user->createToken('batik-binar-web')->plainTextToken;
            $request->session()->put('native_api_token', $token);
        }

        return response()->json([
            'token' => $token,
            'user' => $user,
            'csrf_token' => csrf_token(),
        ])->header('Cache-Control', 'no-store, private');
    }

    public function establishNativeSession(Request $request)
    {
        $accessToken = PersonalAccessToken::findToken((string) $request->bearerToken());
        if (! $accessToken) {
            return response()->json(['message' => 'Sesi API tidak valid.'], 401);
        }
        $user = $accessToken->tokenable()->first();
        if (! ($user instanceof User) || ! $this->isNativeTokenValidForUser($accessToken, $user)) {
            return response()->json(['message' => 'Sesi API tidak valid.'], 401);
        }
        if ($user->isBanned() || ! $user->is_active) {
            return response()->json(['message' => 'Akun tidak dapat digunakan.'], 403);
        }

        Auth::guard('web')->login($user);
        $request->session()->regenerate();
        $request->session()->put('show_home_splash', true);
        $request->session()->put('native_api_token', $request->bearerToken());

        return response()->json(['user' => $user]);
    }

    private function isNativeTokenValidForUser(PersonalAccessToken $accessToken, User $user): bool
    {
        $expiration = config('sanctum.expiration');
        $createdAt = $accessToken->getAttribute('created_at');
        if ($expiration && $createdAt instanceof \Illuminate\Support\Carbon && $createdAt->lte(now()->subMinutes($expiration))) {
            return false;
        }
        $expiresAt = $accessToken->getAttribute('expires_at');
        if ($expiresAt instanceof \Illuminate\Support\Carbon && $expiresAt->isPast()) {
            return false;
        }

        $tokenOwner = $accessToken->tokenable()->first();

        return $tokenOwner instanceof User && $tokenOwner->is($user);
    }
}
