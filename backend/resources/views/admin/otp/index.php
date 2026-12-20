<?php $__env->startSection('title', 'Pengaturan OTP'); ?>
<?php $__env->startSection('content'); ?>
<?php
  $badge = function (bool $enabled, bool $ready) use ($status) {
      if (! $enabled) return ['Nonaktif', '#6B7280', '#F3F4F6'];
      if (! $ready && $status['local_fallback']) return ['Mode tes lokal', '#92400E', '#FEF3C7'];
      return $ready ? ['Aktif', '#065F46', '#ECFDF5'] : ['Belum siap', '#991B1B', '#FEF2F2'];
  };
  [$emailLabel, $emailColor, $emailBg] = $badge($status['email_enabled'], $status['email_ready']);
  [$waLabel, $waColor, $waBg] = $badge($status['wa_enabled'], $status['wa_ready']);
?>

<div class="services-header">
  <!-- <span class="section-eyebrow-pill">Admin &bull; OTP</span> -->
  <h2 class="section-main-heading">Pengaturan Pengiriman OTP</h2>
  <p style="color:var(--color-text-muted)">Email digunakan untuk OTP pendaftaran. Kredensial WhatsApp tetap tersedia untuk pengujian pengiriman dari panel ini. Isi kredensial di bawah, lalu klik <b>Kirim Tes</b> untuk memastikan berhasil.</p>
</div>

<div style="display:flex;gap:14px;flex-wrap:wrap;margin-bottom:18px;">
  <div class="backend-card" style="flex:1;min-width:240px;padding:18px;">
    <div style="font-size:.78rem;color:var(--color-text-muted);font-weight:700;letter-spacing:.05em;">EMAIL / SMTP</div>
    <div style="display:flex;align-items:center;gap:10px;margin:8px 0;">
      <span style="background:<?php echo e($emailBg); ?>;color:<?php echo e($emailColor); ?>;font-weight:800;font-size:.78rem;padding:4px 12px;border-radius:999px;"><?php echo e($emailLabel); ?></span>
      <span style="font-size:.82rem;color:var(--color-text-muted);"><?php echo e($status['mail_username'] ?: 'username belum diisi'); ?></span>
    </div>
    <div style="font-size:.82rem;">Server: <b><?php echo e($status['mail_host']); ?>:<?php echo e($status['mail_port']); ?></b></div>
    <div style="font-size:.82rem;">Pengirim: <b><?php echo e($status['mail_from_address'] ?: '—'); ?></b></div>
  </div>
  <div class="backend-card" style="flex:1;min-width:240px;padding:18px;">
    <div style="font-size:.78rem;color:var(--color-text-muted);font-weight:700;letter-spacing:.05em;">WHATSAPP / FONNTE</div>
    <div style="display:flex;align-items:center;gap:10px;margin:8px 0;">
      <span style="background:<?php echo e($waBg); ?>;color:<?php echo e($waColor); ?>;font-weight:800;font-size:.78rem;padding:4px 12px;border-radius:999px;"><?php echo e($waLabel); ?></span>
      <span style="font-size:.82rem;color:var(--color-text-muted);"><?php echo e($s['fonnte_token_set'] || $s['env_fonnte_set'] ? 'token tersimpan' : 'token belum diisi'); ?></span>
    </div>
    <div style="font-size:.82rem;">Kode berlaku <b>10 menit</b>, maks <b>5x</b> salah.</div>
    <div style="font-size:.82rem;">Kirim ulang minimal <b><?php echo e($resendSeconds); ?> detik</b>.</div>
  </div>
</div>

<div class="backend-card" style="margin-bottom:18px;border:2px solid <?php echo e($status['demo'] ? '#F59E0B' : '#E5DDCF'); ?>;background:<?php echo e($status['demo'] ? '#FFFBEB' : '#fff'); ?>;">
  <h3 style="margin-top:0;color:<?php echo e($status['demo'] ? '#92400E' : 'var(--color-primary)'); ?>;">
    Tampilkan Kode OTP di Layar <?php echo e($status['demo'] ? '(AKTIF)' : '(nonaktif)'); ?>

  </h3>
  <p style="color:var(--color-text-muted);font-size:.88rem;margin-top:0;">
    Mode demo membuat kode secara mandiri tanpa menghubungi Email/WhatsApp, meskipun kredensial pengiriman tersedia. Kode tampil pada halaman verifikasi dan tetap harus dimasukkan untuk membuat akun. Tombol Kirim Tes tetap menguji pengiriman email/WhatsApp secara terpisah.
    Fitur ini hanya berlaku saat <code>APP_DEBUG=true</code>; jangan aktifkan saat aplikasi digunakan publik.
  </p>
  <?php if($status['demo_configured'] && ! $status['demo']): ?>
    <p style="color:#92400E;font-size:.88rem;">Pengaturan tersimpan, tetapi kode tidak ditampilkan karena <code>APP_DEBUG</code> tidak aktif.</p>
  <?php endif; ?>
  <form method="POST" action="<?php echo e(route('admin.otp.demo')); ?>"><?php echo csrf_field(); ?>
    <label style="display:block;margin:8px 0;">
      <input type="checkbox" name="demo" value="1" <?php if($status['demo_configured']): echo 'checked'; endif; ?>>
      Aktifkan mode demo (kode OTP terlihat di layar verifikasi)
    </label>
    <div class="backend-actions">
      <button type="submit" class="btn-pill btn-pill-royal"><span>Simpan Mode Demo</span></button>
    </div>
  </form>
</div>

<div class="backend-card" style="margin-bottom:18px;border:2px solid <?php echo e($status['local_fallback'] ? '#F59E0B' : '#E5DDCF'); ?>;background:<?php echo e($status['local_fallback'] ? '#FFFBEB' : '#fff'); ?>;">
  <h3 style="margin-top:0;color:<?php echo e($status['local_fallback'] ? '#92400E' : 'var(--color-primary)'); ?>;">
    Mode Tes Lokal <?php echo e($status['local_fallback'] ? '(AKTIF)' : '(nonaktif)'); ?>

  </h3>
  <p style="color:var(--color-text-muted);font-size:.88rem;margin-top:0;">
    Untuk pengembangan tanpa kredensial: jika Mode Demo nonaktif, kode OTP <b>tidak dikirim</b> ke email/WhatsApp dan hanya ditulis ke <code>storage/logs/otp-log.log</code>. Jika Mode Demo aktif, kode dibuat mandiri dan tampil di layar tanpa dikirim atau ditulis ke log. Matikan kedua mode ini sebelum aplikasi dipakai orang lain.
  </p>
  <form method="POST" action="<?php echo e(route('admin.otp.local')); ?>"><?php echo csrf_field(); ?>
    <label style="display:block;margin:8px 0;">
      <input type="checkbox" name="local_fallback" value="1" <?php if($status['local_fallback']): echo 'checked'; endif; ?>>
      Aktifkan mode tes lokal (OTP hanya ke file log)
    </label>
    <div class="backend-actions">
      <button type="submit" class="btn-pill btn-pill-royal"><span>Simpan Mode Tes</span></button>
    </div>
  </form>
  
</div>

<div class="backend-card" style="margin-bottom:18px;">
  <h3 style="margin-top:0;color:var(--color-primary);">1. Email pengirim (Gmail SMTP)</h3>
  <form method="POST" action="<?php echo e(route('admin.otp.update')); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
    <input type="hidden" name="mail_mailer" value="smtp">
    <input type="hidden" name="wa_enabled" value="<?php echo e($s['wa_enabled'] === '1' ? '1' : '0'); ?>">
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;">
      <div class="form-group"><label class="form-label">Host SMTP</label><div class="input-wrapper"><input type="text" name="mail_host" value="<?php echo e(old('mail_host', $s['mail_host'])); ?>" class="form-control" placeholder="smtp.gmail.com"></div></div>
      <div class="form-group"><label class="form-label">Port</label><div class="input-wrapper"><input type="number" name="mail_port" value="<?php echo e(old('mail_port', $s['mail_port'])); ?>" class="form-control" placeholder="587" min="1" max="65535"></div></div>
      <div class="form-group"><label class="form-label">Enkripsi</label><div class="input-wrapper"><select name="mail_encryption" class="form-control">
        <option value="tls" <?php if(old('mail_encryption', $s['mail_encryption']) === 'tls'): echo 'selected'; endif; ?>>TLS (port 587)</option>
        <option value="ssl" <?php if(old('mail_encryption', $s['mail_encryption']) === 'ssl'): echo 'selected'; endif; ?>>SSL (port 465)</option>
        <option value="none" <?php if(old('mail_encryption', $s['mail_encryption']) === 'none'): echo 'selected'; endif; ?>>Tanpa enkripsi</option>
      </select></div></div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;">
      <div class="form-group"><label class="form-label">Username / Email Gmail</label><div class="input-wrapper"><input type="email" name="mail_username" value="<?php echo e(old('mail_username', $s['mail_username'])); ?>" class="form-control" placeholder="emailkamu@gmail.com"></div></div>
      <div class="form-group"><label class="form-label">App Password (16 huruf)</label><div class="input-wrapper"><input type="password" name="mail_password" value="" class="form-control" placeholder="<?php echo e($s['mail_password_set'] ? '•••••••• (tidak diubah)' : 'abcd efgh ijkl mnop'); ?>" autocomplete="new-password"></div></div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;">
      <div class="form-group"><label class="form-label">Email Pengirim (From)</label><div class="input-wrapper"><input type="email" name="mail_from_address" value="<?php echo e(old('mail_from_address', $s['mail_from_address'])); ?>" class="form-control" placeholder="kosongkan = pakai username"></div></div>
      <div class="form-group"><label class="form-label">Nama Pengirim</label><div class="input-wrapper"><input type="text" name="mail_from_name" value="<?php echo e(old('mail_from_name', $s['mail_from_name'])); ?>" class="form-control" placeholder="Batik Binar"></div></div>
    </div>
    <label style="display:block;margin:8px 0;"><input type="checkbox" name="email_enabled" value="1" <?php if($s['email_enabled'] === '1'): echo 'checked'; endif; ?>> Aktifkan verifikasi lewat Email</label>
    <?php if($s['mail_password_set']): ?>
      <label style="display:block;margin:8px 0;font-size:.85rem;color:#991B1B;"><input type="checkbox" name="clear_mail_password" value="1"> Hapus App Password yang tersimpan</label>
    <?php endif; ?>
    <div class="backend-actions">
      <button type="submit" class="btn-pill btn-pill-blue"><span>Simpan Pengaturan Email</span></button>
    </div>
  </form>
  
</div>

<div class="backend-card" style="margin-bottom:18px;">
  <h3 style="margin-top:0;color:var(--color-primary);">2. WhatsApp (Fonnte)</h3>
  <form method="POST" action="<?php echo e(route('admin.otp.update')); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
    
    <input type="hidden" name="mail_host" value="<?php echo e($s['mail_host']); ?>">
    <input type="hidden" name="mail_port" value="<?php echo e($s['mail_port']); ?>">
    <input type="hidden" name="mail_username" value="<?php echo e($s['mail_username']); ?>">
    <input type="hidden" name="mail_encryption" value="<?php echo e($s['mail_encryption']); ?>">
    <input type="hidden" name="mail_from_address" value="<?php echo e($s['mail_from_address']); ?>">
    <input type="hidden" name="mail_from_name" value="<?php echo e($s['mail_from_name']); ?>">
    <input type="hidden" name="email_enabled" value="<?php echo e($s['email_enabled'] === '1' ? '1' : '0'); ?>">
    <div class="form-group"><label class="form-label">Token Fonnte</label><div class="input-wrapper"><input type="text" name="fonnte_token" value="" class="form-control" placeholder="<?php echo e($s['fonnte_token_set'] ? '•••••••• (tidak diubah)' : 'token dari dashboard Fonnte'); ?>" autocomplete="off"></div></div>
    <label style="display:block;margin:8px 0;"><input type="checkbox" name="wa_enabled" value="1" <?php if($s['wa_enabled'] === '1'): echo 'checked'; endif; ?>> Aktifkan verifikasi lewat WhatsApp</label>
    <?php if($s['fonnte_token_set']): ?>
      <label style="display:block;margin:8px 0;font-size:.85rem;color:#991B1B;"><input type="checkbox" name="clear_fonnte_token" value="1"> Hapus token yang tersimpan</label>
    <?php endif; ?>
    <div class="backend-actions">
      <button type="submit" class="btn-pill btn-pill-blue"><span>Simpan Pengaturan WhatsApp</span></button>
    </div>
  </form>
  
</div>

<div class="backend-card">
  <h3 style="margin-top:0;color:var(--color-primary);">3. Kirim Tes (wajib setelah mengisi kredensial)</h3>
  <p style="color:var(--color-text-muted);font-size:.88rem;">Pesan uji dikirim nyata. Bila gagal, pesan error menunjukkan penyebabnya (login ditolak, koneksi, perangkat WA terputus, dll).</p>
  <form method="POST" action="<?php echo e(route('admin.otp.test')); ?>"><?php echo csrf_field(); ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;">
      <div class="form-group"><label class="form-label">Channel</label><div class="input-wrapper"><select name="channel" class="form-control"><option value="email">Email</option><option value="wa">WhatsApp</option></select></div></div>
      <div class="form-group"><label class="form-label">Tujuan (email / nomor WA)</label><div class="input-wrapper"><input type="text" name="destination" class="form-control" placeholder="emailkamu@gmail.com atau 08xxxxxxxxxx" required></div></div>
    </div>
    <div class="backend-actions">
      <button type="submit" class="btn-pill btn-pill-royal"><span>Kirim Tes Sekarang</span></button>
    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Proyek-Batik-Binar-final\backend\resources\views\admin\otp\index.php ENDPATH**/ ?>