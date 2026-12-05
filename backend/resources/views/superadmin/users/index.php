<?php $__env->startSection('title', 'Kelola User & Admin'); ?>
<?php $__env->startSection('content'); ?>
<div class="services-header">
  <span class="section-eyebrow-pill">Superadmin &bull; Pengguna</span>
  <h2 class="section-main-heading">Kelola User &amp; Admin</h2>
</div>
<div class="backend-actions">
  <a href="<?php echo e(route('superadmin.users.create')); ?>" class="btn-pill btn-pill-blue"><span>+ Tambah User/Admin</span><span class="btn-arrow-circle"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a>
</div>
<div class="backend-card" style="margin-bottom:18px">
  <form method="GET">
    <div class="form-group" style="display:flex;gap:10px;margin-bottom:0;flex-wrap:wrap">
      <div class="input-wrapper" style="flex:2;min-width:180px"><input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari nama/username/email" class="form-control"></div>
      <div class="input-wrapper" style="flex:1;min-width:140px"><select name="role" class="form-control"><option value="">Semua role</option><?php $__currentLoopData = ['user','admin','superadmin']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($r); ?>" <?php if(request('role')==$r): echo 'selected'; endif; ?>><?php echo e($r); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
      <div class="input-wrapper" style="flex:1;min-width:140px"><select name="status" class="form-control"><option value="">Semua status</option><?php $__currentLoopData = ['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif', 'banned' => 'Banned']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(request('status')==$k): echo 'selected'; endif; ?>><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
      <button type="submit" class="btn-pill btn-pill-royal"><span>Filter</span><span class="btn-arrow-circle"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></button>
    </div>
  </form>
</div>
<div class="backend-card" style="overflow-x:auto">
  <table class="backend-table">
    <thead><tr><th>Nama</th><th>Role</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <tr>
        <td><strong><?php echo e($u->name); ?></strong> <span class="service-meta-text"><?php echo e('@' . $u->username); ?></span><div class="service-meta-text"><?php echo e($u->email); ?> &bull; <?php echo e($u->phone); ?></div><?php if($u->isBanned()): ?><div class="service-meta-text" style="color:#B91C1C;">Alasan: <?php echo e($u->ban_reason); ?></div><?php endif; ?></td>
        <td style="text-align:center"><span class="role-pill <?php echo e($u->role); ?>"><?php echo e($u->role); ?></span></td>
        <td style="text-align:center"><span class="role-pill <?php echo e($u->isBanned() ? 'superadmin' : ''); ?>"><?php echo e($u->statusLabel()); ?></span></td>
        <td style="text-align:center;white-space:nowrap">
          <a href="<?php echo e(route('superadmin.users.edit',$u)); ?>" class="btn-pill btn-pill-blue" style="padding:6px 14px;font-size:.8rem"><span>Edit</span></a>
          <?php if($u->isBanned()): ?>
          <form method="POST" action="<?php echo e(route('superadmin.users.unban',$u)); ?>" style="display:inline"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button type="submit" class="btn-pill btn-pill-blue" style="padding:6px 14px;font-size:.8rem"><span>Unban</span></button></form>
          <?php else: ?>
          <a href="<?php echo e(route('superadmin.users.ban',$u)); ?>" class="btn-pill btn-pill-royal" style="padding:6px 14px;font-size:.8rem;background:linear-gradient(90deg,#5A1010,#B91C1C);"><span>Ban</span></a>
          <form method="POST" action="<?php echo e(route('superadmin.users.toggle',$u)); ?>" style="display:inline"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button type="submit" class="btn-pill btn-pill-royal" style="padding:6px 14px;font-size:.8rem"><span><?php echo e($u->is_active ? 'Nonaktifkan' : 'Aktifkan'); ?></span></button></form>
          <?php endif; ?>
          <form method="POST" action="<?php echo e(route('superadmin.users.destroy',$u)); ?>" style="display:inline" onsubmit="return confirm('Hapus akun <?php echo e($u->username); ?> (<?php echo e($u->role); ?>) permanen?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button type="submit" class="btn-pill btn-pill-royal" style="padding:6px 14px;font-size:.8rem"><span>Hapus</span></button></form>
        </td>
      </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
  </table>
</div>
<div style="margin-top:16px"><?php echo e($users->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Proyek-Batik-Binar-final\backend\resources\views\superadmin\users\index.php ENDPATH**/ ?>