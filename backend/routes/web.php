<?php

use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\MotifController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Superadmin\UserController;
use App\Models\Motif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Keep the front-controller URL canonical while preserving the native homepage.
Route::get('/', function (Request $request) {
    if (parse_url($request->getRequestUri(), PHP_URL_PATH) === '/') {
        $query = $request->getQueryString();

        return redirect('/index.php' . ($query ? '?' . $query : ''), 301);
    }

    return response()->file(resource_path('native-pages/index.html'));
});
Route::get('/index.php', function (Request $request) {
    $path = resource_path('native-pages/index.html');
    $html = file_get_contents($path);
    if ($html === false) abort(500, 'Halaman utama tidak dapat dimuat.');

    if ($request->session()->pull('show_home_splash', false)) {
        $hiddenSplash = '<div class="splash-screen" id="splashScreen" hidden>';
        $visibleSplash = '<div class="splash-screen" id="splashScreen">';
        $html = str_replace($hiddenSplash, $visibleSplash, $html, $replacements);
        if ($replacements !== 1) abort(500, 'Markup splash screen halaman utama tidak ditemukan.');
    }

    return response($html)->header('Content-Type', 'text/html; charset=UTF-8');
})->name('home');

Route::get('/koleksi.php', function (Request $request) {
    $q = Motif::where('is_published', true)->latest();
    if ($request->filled('search')) $q->where('nama', 'like', '%' . $request->search . '%');
    $motifs = $q->paginate(12)->withQueryString();
    return view('koleksi.index', compact('motifs'));
})->name('koleksi.index');

Route::middleware(['auth', 'role:user,admin,superadmin'])->group(function () {
    Route::get('/belanja.php', [OrderController::class, 'shop'])->name('shop.index');
    Route::get('/belanja/{product}.php', [OrderController::class, 'show'])->name('shop.show');
});

Route::middleware('guest')->group(function () {
    Route::get('/login.php', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login.php', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register.php', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register.php', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::get('/register/otp.php', [AuthController::class, 'showOtpForm'])->name('register.otp');
    Route::post('/register/otp.php', [AuthController::class, 'verifyOtp'])->middleware('throttle:10,1')->name('register.otp.verify');
    Route::post('/register/otp/resend.php', [AuthController::class, 'resendOtp'])->middleware('throttle:5,1')->name('register.otp.resend');
    Route::post('/auth/google.php', [\App\Http\Controllers\GoogleAuthController::class, 'loginWeb'])->name('auth.google');
});

Route::middleware('guest')->prefix('panel')->name('panel.')->group(function () {
    Route::get('/login.php', [\App\Http\Controllers\Panel\AuthController::class, 'showLogin'])->name('login');
    Route::post('/login.php', [\App\Http\Controllers\Panel\AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.store');
});

Route::post('/logout.php', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/dashboard.php', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

Route::get('/galeri.php', fn () => response()->file(resource_path('native-pages/galeri.html')))->name('gallery.page');
Route::get('/produk.php', fn () => response()->file(resource_path('native-pages/produk.html')))->name('product.page');
Route::get('/profile.php', fn () => response()->file(resource_path('native-pages/profile.html')))->name('profile.page');
Route::get('/checkout.php', fn () => response()->file(resource_path('native-pages/checkout.html')))->name('checkout.page');
Route::get('/pesanan.php', fn () => response()->file(resource_path('native-pages/pesanan.html')))->name('orders.page');
Route::get('/pembayaran.php', fn () => response()->file(resource_path('native-pages/pembayaran.html')))->name('payment.page');

Route::middleware(['auth', 'role:user,admin,superadmin'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard.php', [DashboardController::class, 'user'])->name('dashboard');
    Route::get('/profile.php', [AuthController::class, 'showProfileWeb'])->name('profile.edit');
    Route::put('/profile.php', [AuthController::class, 'updateProfileWeb'])->name('profile.update');
    Route::post('/profile/avatar.php', [AuthController::class, 'updateAvatarWeb'])->name('profile.avatar');
    Route::get('/katalog.php', [OrderController::class, 'catalog'])->name('catalog');
    Route::get('/orders.php', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}/pay.php', [OrderController::class, 'pay'])->name('orders.pay');
    Route::get('/orders/{order}/payment-data.php', [OrderController::class, 'paymentData'])->name('orders.paymentData');
    Route::patch('/orders/{order}/cancel.php', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::get('/checkout/{product}.php', [OrderController::class, 'create'])->name('checkout');
    Route::post('/checkout/{product}.php', [OrderController::class, 'store'])->name('checkout.store');
});

Route::middleware(['auth', 'role:admin,superadmin'])->prefix('panel/admin')->name('admin.')->group(function () {
    Route::get('/dashboard.php', [DashboardController::class, 'admin'])->name('dashboard');

    Route::get('products.php', [ProductController::class, 'index'])->name('products.index');
    Route::get('products/create.php', [ProductController::class, 'create'])->name('products.create');
    Route::post('products.php', [ProductController::class, 'store'])->name('products.store');
    Route::get('products/{product}/edit.php', [ProductController::class, 'edit'])->name('products.edit');
    Route::match(['put', 'patch'], 'products/{product}.php', [ProductController::class, 'update'])->name('products.update');
    Route::delete('products/{product}.php', [ProductController::class, 'destroy'])->name('products.destroy');

    Route::get('galleries.php', [GalleryController::class, 'index'])->name('galleries.index');
    Route::get('galleries/create.php', [GalleryController::class, 'create'])->name('galleries.create');
    Route::post('galleries.php', [GalleryController::class, 'store'])->name('galleries.store');
    Route::get('galleries/{gallery}/edit.php', [GalleryController::class, 'edit'])->name('galleries.edit');
    Route::match(['put', 'patch'], 'galleries/{gallery}.php', [GalleryController::class, 'update'])->name('galleries.update');
    Route::delete('galleries/{gallery}.php', [GalleryController::class, 'destroy'])->name('galleries.destroy');

    Route::get('motifs.php', [MotifController::class, 'index'])->name('motifs.index');
    Route::get('motifs/create.php', [MotifController::class, 'create'])->name('motifs.create');
    Route::post('motifs.php', [MotifController::class, 'store'])->name('motifs.store');
    Route::get('motifs/{motif}/edit.php', [MotifController::class, 'edit'])->name('motifs.edit');
    Route::match(['put', 'patch'], 'motifs/{motif}.php', [MotifController::class, 'update'])->name('motifs.update');
    Route::delete('motifs/{motif}.php', [MotifController::class, 'destroy'])->name('motifs.destroy');

    Route::get('categories.php', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('categories.php', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('categories/{category}.php', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('categories/{category}.php', [CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::get('jenis.php', [\App\Http\Controllers\Admin\JenisProdukController::class, 'index'])->name('jenis.index');
    Route::post('jenis.php', [\App\Http\Controllers\Admin\JenisProdukController::class, 'store'])->name('jenis.store');
    Route::put('jenis/{jeni}.php', [\App\Http\Controllers\Admin\JenisProdukController::class, 'update'])->name('jenis.update');
    Route::delete('jenis/{jeni}.php', [\App\Http\Controllers\Admin\JenisProdukController::class, 'destroy'])->name('jenis.destroy');
    Route::get('orders.php', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::put('orders/{order}.php', [AdminOrderController::class, 'update'])->name('orders.update');
    Route::delete('orders/{order}.php', [AdminOrderController::class, 'destroy'])->name('orders.destroy');
    Route::get('settings.php', [\App\Http\Controllers\Admin\ShopSettingController::class, 'index'])->name('settings.index');
    Route::put('settings.php', [\App\Http\Controllers\Admin\ShopSettingController::class, 'update'])->name('settings.update');
    Route::get('otp.php', [\App\Http\Controllers\Admin\OtpSettingController::class, 'index'])->name('otp.index');
    Route::put('otp.php', [\App\Http\Controllers\Admin\OtpSettingController::class, 'update'])->name('otp.update');
    Route::post('otp/test.php', [\App\Http\Controllers\Admin\OtpSettingController::class, 'test'])->name('otp.test');
    Route::post('otp/local-mode.php', [\App\Http\Controllers\Admin\OtpSettingController::class, 'toggleLocalMode'])->name('otp.local');
    Route::post('otp/demo-mode.php', [\App\Http\Controllers\Admin\OtpSettingController::class, 'toggleDemoMode'])->name('otp.demo');
    Route::get('chats.php', [\App\Http\Controllers\Admin\ChatController::class, 'index'])->name('chats.index');
    Route::get('chats/{chat}.php', [\App\Http\Controllers\Admin\ChatController::class, 'show'])->name('chats.show');
    Route::post('chats/{chat}/reply.php', [\App\Http\Controllers\Admin\ChatController::class, 'reply'])->name('chats.reply');
    Route::get('contents.php', [\App\Http\Controllers\Admin\ContentController::class, 'index'])->name('contents.index');
    Route::put('contents.php', [\App\Http\Controllers\Admin\ContentController::class, 'update'])->name('contents.update');
});

Route::middleware(['auth', 'role:superadmin'])->prefix('panel/superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard.php', [DashboardController::class, 'superadmin'])->name('dashboard');

    Route::get('users.php', [UserController::class, 'index'])->name('users.index');
    Route::get('users/create.php', [UserController::class, 'create'])->name('users.create');
    Route::post('users.php', [UserController::class, 'store'])->name('users.store');
    Route::get('users/{user}/edit.php', [UserController::class, 'edit'])->name('users.edit');
    Route::match(['put', 'patch'], 'users/{user}.php', [UserController::class, 'update'])->name('users.update');
    Route::delete('users/{user}.php', [UserController::class, 'destroy'])->name('users.destroy');
    Route::patch('users/{user}/toggle.php', [UserController::class, 'toggleActive'])->name('users.toggle');
    Route::get('users/{user}/ban.php', [UserController::class, 'showBan'])->name('users.ban');
    Route::put('users/{user}/ban.php', [UserController::class, 'ban'])->name('users.banStore');
    Route::patch('users/{user}/unban.php', [UserController::class, 'unban'])->name('users.unban');

    Route::get('/chatbot.php', [\App\Http\Controllers\Superadmin\ChatbotController::class, 'index'])->name('chatbot.index');
    Route::put('/chatbot/settings.php', [\App\Http\Controllers\Superadmin\ChatbotController::class, 'updateSettings'])->name('chatbot.settings');
    Route::get('/chatbot/create.php', [\App\Http\Controllers\Superadmin\ChatbotController::class, 'create'])->name('chatbot.create');
    Route::post('/chatbot.php', [\App\Http\Controllers\Superadmin\ChatbotController::class, 'store'])->name('chatbot.store');
    Route::get('/chatbot/{chatbot}/edit.php', [\App\Http\Controllers\Superadmin\ChatbotController::class, 'edit'])->name('chatbot.edit');
    Route::put('/chatbot/{chatbot}.php', [\App\Http\Controllers\Superadmin\ChatbotController::class, 'update'])->name('chatbot.update');
    Route::delete('/chatbot/{chatbot}.php', [\App\Http\Controllers\Superadmin\ChatbotController::class, 'destroy'])->name('chatbot.destroy');
    Route::patch('/chatbot/{chatbot}/toggle.php', [\App\Http\Controllers\Superadmin\ChatbotController::class, 'toggle'])->name('chatbot.toggle');
    Route::post('/chatbot/test-ai.php', [\App\Http\Controllers\Superadmin\ChatbotController::class, 'testAi'])->name('chatbot.test');
});

Route::fallback(function (Request $request) {
    abort_unless($request->isMethod('GET') || $request->isMethod('HEAD'), 404);
    abort_if($request->is('api/*'), 404);

    $path = '/' . ltrim($request->path(), '/');
    if (str_ends_with($path, '.html')) {
        $path = substr($path, 0, -5) . '.php';
    } elseif (!str_ends_with($path, '.php')) {
        $path .= '.php';
    } else {
        abort(404);
    }

    $query = $request->getQueryString();

    return redirect($path . ($query ? '?' . $query : ''), 301);
});
