<?php $__env->startSection('title', 'Kelola Galeri'); ?>
<?php $__env->startSection('content'); ?>
<div class="services-header">
  <!-- <span class="section-eyebrow-pill">Admin &bull; Galeri</span> -->
  <h2 class="section-main-heading">Galeri Batik</h2>
</div>
<div class="backend-actions">
  <a href="<?php echo e(route('admin.galleries.create')); ?>" class="btn-pill btn-pill-blue"style="color:#fff"><span>+ Tambah Galeri</span><span class="btn-arrow-circle"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a>
</div>
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:20px">
  <?php $__currentLoopData = $galleries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <div class="service-card">
    <div class="service-body">
      <h3 class="service-title"><?php echo e($g->judul); ?></h3>
      <p class="service-meta-text"><?php echo e($g->kategori); ?> &bull; <?php echo e($g->is_published ? 'Publish' : 'Draft'); ?></p>
      <p class="service-desc"><?php echo e(\Illuminate\Support\Str::limit($g->deskripsi, 100)); ?></p>
      <div class="service-footer">
        <a href="<?php echo e(route('admin.galleries.edit',$g)); ?>" class="btn-pill btn-pill-blue" style="padding:6px 14px;font-size:.8rem;color:#fff"><span>Edit</span></a>
        <form method="POST" action="<?php echo e(route('admin.galleries.destroy',$g)); ?>" style="display:inline" onsubmit="return confirm('Hapus?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button type="submit" class="btn-pill btn-pill-royal" style="padding:6px 14px;font-size:.8rem"><span>Hapus</span></button></form>
      </div>
    </div>
  </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<div style="margin-top:16px"><?php echo e($galleries->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Proyek-Batik-Binar-final\backend\resources\views\admin\galleries\index.php ENDPATH**/ ?>