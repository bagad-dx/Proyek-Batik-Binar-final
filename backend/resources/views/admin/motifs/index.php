<?php $__env->startSection('title', 'Kelola Motif'); ?>
<?php $__env->startSection('content'); ?>
<div class="services-header">
  <!-- <span class="section-eyebrow-pill">Admin &bull; Koleksi</span> -->
  <h2 class="section-main-heading">Motif / Koleksi</h2>
</div>
<div class="backend-actions">
  <a href="<?php echo e(route('admin.motifs.create')); ?>" class="btn-pill btn-pill-blue"style="color:#fff"><span>+ Tambah Motif</span><span class="btn-arrow-circle"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a>
</div>
<div class="backend-card" style="overflow-x:auto">
  <table class="backend-table">
    <thead><tr><th>Nama</th><th>Asal</th><th>Teknik</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php $__currentLoopData = $motifs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <tr>
        <td><strong><?php echo e($m->nama); ?></strong><div class="service-meta-text"><?php echo e($m->lama_pengerjaan); ?></div></td>
        <td><?php echo e($m->asal); ?></td>
        <td><?php echo e($m->teknik); ?></td>
        <td style="text-align:center;white-space:nowrap">
          <a href="<?php echo e(route('admin.motifs.edit',$m)); ?>" class="btn-pill btn-pill-blue" style="padding:6px 14px;font-size:.8rem;color:#fff"><span>Edit</span></a>
          <form method="POST" action="<?php echo e(route('admin.motifs.destroy',$m)); ?>" style="display:inline" onsubmit="return confirm('Hapus?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button type="submit" class="btn-pill btn-pill-royal" style="padding:6px 14px;font-size:.8rem"><span>Hapus</span></button></form>
        </td>
      </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
  </table>
</div>
<div style="margin-top:16px"><?php echo e($motifs->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Proyek-Batik-Binar-final\backend\resources\views\admin\motifs\index.php ENDPATH**/ ?>