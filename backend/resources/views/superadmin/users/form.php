<?php $__env->startSection('title', ($user->exists ? 'Edit' : 'Tambah') . ' User'); ?>
<?php $__env->startSection('content'); ?>
<div class="services-header">
  <span class="section-eyebrow-pill">Superadmin &bull; Pengguna</span>
  <h2 class="section-main-heading"><?php echo e($user->exists ? 'Edit' : 'Tambah'); ?> User / Admin</h2>
</div>
<div class="backend-card" style="max-width:640px">
  <form method="POST" action="<?php echo e($user->exists ? route('superadmin.users.update',$user) : route('superadmin.users.store')); ?>">
    <?php echo csrf_field(); ?> <?php if($user->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
    <div class="form-group"><label class="form-label">Nama*</label><div class="input-wrapper"><input type="text" name="name" value="<?php echo e(old('name',$user->name)); ?>" class="form-control" required></div></div>
    <div class="form-group"><label class="form-label">Username*</label><div class="input-wrapper"><input type="text" name="username" value="<?php echo e(old('username',$user->username)); ?>" class="form-control" required></div></div>
    <div class="form-group"><label class="form-label">Email*</label><div class="input-wrapper"><input type="email" name="email" value="<?php echo e(old('email',$user->email)); ?>" class="form-control" required></div></div>
    <div class="form-group"><label class="form-label">No HP</label><div class="input-wrapper"><input type="text" name="phone" value="<?php echo e(old('phone',$user->phone)); ?>" class="form-control"></div></div>
    <div class="form-group"><label class="form-label">Role*</label><div class="input-wrapper"><select name="role" class="form-control"><?php $__currentLoopData = ['user','admin','superadmin']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($r); ?>" <?php if(old('role',$user->role ?? 'user')==$r): echo 'selected'; endif; ?>><?php echo e($r); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div></div>
    <div class="form-group"><label class="form-label">Password <?php echo e($user->exists ? '(kosongkan jika tidak diubah)' : '*'); ?></label><div class="input-wrapper"><input type="password" name="password" class="form-control" <?php if(!$user->exists): ?> required <?php endif; ?>></div></div>
    <div class="form-group"><label class="form-label">Konfirmasi Password</label><div class="input-wrapper"><input type="password" name="password_confirmation" class="form-control"></div></div>
    <div class="form-group"><label class="form-label"><input type="checkbox" name="is_active" value="1" <?php if(old('is_active',$user->is_active ?? true)): echo 'checked'; endif; ?>> Aktif</label></div>
    <div class="backend-actions">
      <button type="submit" class="btn-pill btn-pill-blue"><span>Simpan</span><span class="btn-arrow-circle"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></button>
      <a href="<?php echo e(route('superadmin.users.index')); ?>" class="btn-pill btn-pill-royal"><span>Kembali</span><span class="btn-arrow-circle"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a>
    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Proyek-Batik-Binar-final\backend\resources\views\superadmin\users\form.php ENDPATH**/ ?>