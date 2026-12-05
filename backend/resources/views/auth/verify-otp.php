<?php $__env->startSection('title', 'Verifikasi OTP | BATIK BINAR'); ?>
<?php $__env->startSection('content'); ?>
<div class="auth-gradient-page">
  <div class="auth-centered-card" style="max-width:520px;">
    <div class="auth-card-top-nav">
      <a href="<?php echo e(route('home')); ?>" class="auth-card-logo"><img src="<?php echo e(asset('assets/logo-batik-binar.png')); ?>" alt="Logo Batik Binar"><span>BATIK BINAR</span></a>
      <a href="<?php echo e(route('register')); ?>" class="auth-back-link"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>Kembali</a>
    </div>
    <div class="auth-header">
      <h2>Verifikasi Pendaftaran</h2>
      <?php if($demoCode): ?>
        <p>Mode demo aktif: kode OTP tampil di layar dan tidak dikirim ke email. Berlaku 10 menit, maks 5x salah.</p>
      <?php elseif(($localFallback ?? false) && ($emailEnabled ?? false)): ?>
        <p>Mode tes lokal: kode OTP ditulis ke <code>storage/logs/otp-log.log</code>, bukan dikirim ke <?php echo e($channel === 'wa' ? 'WhatsApp' : 'email'); ?>. Berlaku 10 menit, maks 5x salah.</p>
      <?php else: ?>
        <p>Kode OTP 6 digit dikirim ke <b><?php echo e($destMasked); ?></b> via <b><?php echo e($channel === 'wa' ? 'WhatsApp' : 'Email'); ?></b>. Berlaku 10 menit, maks 5x salah.</p>
      <?php endif; ?>
      <?php if($channel === 'email' && ! $demoCode): ?>
        <p class="service-desc" style="margin-top:6px;">Tidak menemukan email? Cek folder <b>Spam / Promosi</b>.</p>
      <?php endif; ?>
    </div>
    <?php if($demoCode): ?>
      <div class="backend-card" style="margin-bottom:16px;text-align:center;border:2px solid #F59E0B;background:#FFFBEB;">
        <span style="display:inline-block;color:#92400E;font-weight:800;font-size:.78rem;padding:4px 12px;border-radius:999px;background:#FEF3C7;">MODE DEMO</span>
        <p style="margin:10px 0 4px;">Kode OTP Anda:</p>
        <div style="font-size:1.8rem;font-weight:800;letter-spacing:8px;color:#92400E;"><?php echo e($demoCode); ?></div>
        <p class="service-desc" style="margin-bottom:0;">Masukkan kode ini pada kolom verifikasi di bawah.</p>
      </div>
    <?php endif; ?>
    <form method="POST" action="<?php echo e(route('register.otp.verify')); ?>" novalidate><?php echo csrf_field(); ?>
      <div class="form-group"><label for="code" class="form-label">Kode OTP</label><div class="input-wrapper"><input type="text" id="code" name="code" class="form-control" placeholder="••••••" maxlength="6" inputmode="numeric" autocomplete="one-time-code" required autofocus style="text-align:center;font-size:1.4rem;font-weight:800;letter-spacing:8px;"></div></div>
      <button type="submit" class="btn-pill btn-pill-royal auth-submit-btn"><span>Verifikasi & Buat Akun</span><div class="btn-arrow-circle"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></div></button>
    </form>
    <form method="POST" action="<?php echo e(route('register.otp.resend')); ?>" style="margin-top:10px;" id="resendForm"><?php echo csrf_field(); ?>
      <div class="form-group"><label class="form-label">Tidak menerima kode? Kirim ulang ke</label>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
          <label style="flex:1;min-width:120px;cursor:<?php echo e($emailReady ? 'pointer' : 'not-allowed'); ?>;opacity:<?php echo e($emailReady ? '1' : '.5'); ?>;">
            <input type="radio" name="channel" value="email" checked <?php echo e($emailReady ? '' : 'disabled'); ?>>
            <b><?php echo e($demoCode ? 'Kode OTP di Layar' : 'Email'); ?></b>
            <small style="color:#888;"><?php echo e($demoCode ? '(Mode Demo)' : ($emailReady ? '' : '(belum diaktifkan admin)')); ?></small>
          </label>
        </div>
      </div>
      <button type="submit" class="btn-pill btn-pill-blue" id="resendBtn" style="width:100%;justify-content:center;padding:12px;" <?php if($cooldown > 0 || ! $emailReady): ?> disabled <?php endif; ?>><span id="resendLabel"><?php echo e($cooldown > 0 ? "Kirim ulang dalam {$cooldown}s" : 'Kirim Ulang Kode'); ?></span></button>
    </form>
    <p class="auth-switch-text">Salah email/nomor? <a href="<?php echo e(route('register')); ?>">Ulangi pendaftaran</a></p>
  </div>
</div>
<script>
  // Hanya digit + auto-submit saat 6 digit (halaman verifikasi OTP web).
  document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('code');
    if (input) {
      input.addEventListener('input', () => {
        input.value = input.value.replace(/\D/g, '').slice(0, 6);
        if (input.value.length === 6) input.closest('form').submit();
      });
    }

    // Cooldown tombol kirim ulang (server tetap menolak bila terlalu cepat).
    const btn = document.getElementById('resendBtn');
    const label = document.getElementById('resendLabel');
    const canResend = <?php echo e($emailReady ? 'true' : 'false'); ?>;
    let wait = <?php echo e((int) $cooldown); ?>;
    const tick = () => {
      if (!btn || !label) return;
      if (wait <= 0) {
        btn.disabled = !canResend;
        label.textContent = 'Kirim Ulang Kode';
        return;
      }
      btn.disabled = true;
      label.textContent = 'Kirim ulang dalam ' + wait + 's';
      wait--;
      setTimeout(tick, 1000);
    };
    tick();
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Proyek-Batik-Binar-final\backend\resources\views\auth\verify-otp.php ENDPATH**/ ?>