<?php $__env->startSection('title', 'Edit Profil'); ?>
<?php
  $avatarUrl = $user->avatar
    ? (str_starts_with($user->avatar, 'http') ? $user->avatar : asset('storage/'.$user->avatar))
    : null;
  $initial = strtoupper(substr($user->name ?? $user->username ?? '?', 0, 1));
?>
<?php $__env->startSection('content'); ?>
<div class="services-header" style="margin-bottom:20px;">
  <span class="section-eyebrow-pill">AKUN SAYA</span>
  <h1 class="section-main-heading" style="font-size:1.7rem;">Edit Profil</h1>
</div>
<div style="max-width:760px;margin:0 auto;">
  <section class="backend-card" style="margin-bottom:22px;">
    <h2 class="dash-section-title">Foto Profil</h2>
    <form method="POST" action="<?php echo e(route('user.profile.avatar')); ?>" enctype="multipart/form-data">
      <?php echo csrf_field(); ?>
      <div style="display:flex;align-items:center;gap:20px;flex-wrap:wrap;">
        <div id="avatarPreviewWrap" class="dash-profile-avatar" style="width:92px;height:92px;overflow:hidden;flex:none;">
          <?php if($avatarUrl): ?>
            <img id="avatarPreview" src="<?php echo e($avatarUrl); ?>" alt="Foto profil <?php echo e($user->name); ?>" style="width:100%;height:100%;object-fit:cover;">
          <?php else: ?>
            <span id="avatarInitial" style="font-size:2rem;font-weight:800;"><?php echo e($initial); ?></span>
            <img id="avatarPreview" alt="Pratinjau foto profil" style="display:none;width:100%;height:100%;object-fit:cover;">
          <?php endif; ?>
        </div>
        <div style="flex:1;min-width:240px;">
          <label for="avatarInput" class="form-label">Pilih foto baru</label>
          <input id="avatarInput" type="file" name="avatar" accept="image/jpeg,image/png,image/webp" required class="form-control">
          <p class="service-desc" style="margin-top:7px;">Format JPG, PNG, atau WEBP. Ukuran maksimal 2 MB.</p>
        </div>
      </div>
      <button type="submit" class="btn-pill btn-pill-blue" style="margin-top:18px;"><span>Simpan Foto Profil</span></button>
    </form>
  </section>

  <section class="backend-card">
    <h2 class="dash-section-title">Informasi Akun</h2>
    <form method="POST" action="<?php echo e(route('user.profile.update')); ?>">
      <?php echo csrf_field(); ?>
      <?php echo method_field('PUT'); ?>
      <div class="form-group">
        <label for="profileName" class="form-label">Nama Lengkap</label>
        <div class="input-wrapper"><input id="profileName" type="text" name="name" value="<?php echo e(old('name', $user->name)); ?>" class="form-control" required></div>
      </div>
      <div class="form-group">
        <label for="profileEmail" class="form-label">Email</label>
        <div class="input-wrapper"><input id="profileEmail" type="email" name="email" value="<?php echo e(old('email', $user->email)); ?>" class="form-control" required></div>
      </div>
      <div class="form-group">
        <label for="profilePhone" class="form-label">Nomor telepon</label>
        <div class="input-wrapper"><input id="profilePhone" type="text" name="phone" value="<?php echo e(old('phone', $user->phone)); ?>" class="form-control" required></div>
      </div>
      <div class="form-group">
        <label for="profileAddress" class="form-label">Alamat</label>
        <div class="input-wrapper"><textarea id="profileAddress" name="alamat" rows="3" class="form-control"><?php echo e(old('alamat', $user->alamat)); ?></textarea></div>
      </div>
      <div class="form-group">
        <label for="profilePassword" class="form-label">Password baru <span class="service-desc">(kosongkan jika tidak diubah)</span></label>
        <div class="input-wrapper"><input id="profilePassword" type="password" name="password" class="form-control" autocomplete="new-password"></div>
      </div>
      <div class="form-group">
        <label for="profilePasswordConfirmation" class="form-label">Konfirmasi password baru</label>
        <div class="input-wrapper"><input id="profilePasswordConfirmation" type="password" name="password_confirmation" class="form-control" autocomplete="new-password"></div>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:18px;">
        <button type="submit" class="btn-pill btn-pill-royal"><span>Simpan Perubahan</span></button>
        <a href="<?php echo e(route('user.dashboard')); ?>" class="btn-pill btn-pill-blue"><span>Kembali ke Dashboard</span></a>
      </div>
    </form>
  </section>
</div>
<script>
  const avatarInput = document.getElementById('avatarInput');
  const avatarPreview = document.getElementById('avatarPreview');
  const avatarInitial = document.getElementById('avatarInitial');
  if (avatarInput && avatarPreview) {
    avatarInput.addEventListener('change', () => {
      const file = avatarInput.files && avatarInput.files[0];
      if (!file) return;
      avatarPreview.src = URL.createObjectURL(file);
      avatarPreview.style.display = 'block';
      if (avatarInitial) avatarInitial.style.display = 'none';
    });
  }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Proyek-Batik-Binar-final\backend\resources\views\user\profile\edit.php ENDPATH**/ ?>