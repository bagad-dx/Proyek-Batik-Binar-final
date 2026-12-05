<?php $__env->startSection('title', 'Ban Akun'); ?>
<?php $__env->startSection('content'); ?>
<div class="services-header">
  <span class="section-eyebrow-pill">Superadmin &bull; Banned</span>
  <h2 class="section-main-heading">Ban Akun</h2>
</div>
<div class="backend-card" style="max-width:640px;">
  <p class="service-desc">Akun <strong><?php echo e($user->name); ?></strong> (<?php echo e('@' . $user->username); ?> • <?php echo e($user->email); ?> • <span class="role-pill <?php echo e($user->role); ?>"><?php echo e($user->role); ?></span>) akan <b>diblokir total</b>: tidak bisa login (web & API), sesi aktif ditendang, token API dicabut.</p>
  <form method="POST" action="<?php echo e(route('superadmin.users.banStore', $user)); ?>">
    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
    <div class="form-group"><label class="form-label">Alasan banned*</label><div class="input-wrapper"><textarea name="ban_reason" class="form-control" rows="3" placeholder="Contoh: spam order fiktif" required><?php echo e(old('ban_reason')); ?></textarea></div></div>
    <div class="backend-actions">
      <button type="submit" class="btn-pill btn-pill-royal" style="background:linear-gradient(90deg,#5A1010,#B91C1C);"><span>Ban Sekarang</span></button>
      <a href="<?php echo e(route('superadmin.users.index')); ?>" class="btn-pill btn-pill-blue"><span>Batal</span></a>
    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Proyek-Batik-Binar-final\backend\resources\views\superadmin\users\ban.php ENDPATH**/ ?>