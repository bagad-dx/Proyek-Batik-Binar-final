<?php $__env->startSection('title', 'Kelola Produk'); ?>
<?php $__env->startSection('content'); ?>
<div class="services-header">
  <!-- <span class="section-eyebrow-pill">Admin &bull; Jual Beli</span> -->
  <h2 class="section-main-heading">Produk Jual Beli</h2>
</div>
<div class="backend-actions">
  <a href="<?php echo e(route('admin.products.create')); ?>" class="btn-pill btn-pill-blue"style="color:#fff"><span>+ Tambah Produk</span><span class="btn-arrow-circle"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a>
</div>
<div class="backend-card" style="margin-bottom:18px">
  <form method="GET">
    <div class="form-group" style="display:flex;gap:10px;margin-bottom:0">
      <div class="input-wrapper" style="flex:1"><input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari produk..." class="form-control"></div>
      <button type="submit" class="btn-pill btn-pill-royal"><span>Cari</span><span class="btn-arrow-circle"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></button>
    </div>
  </form>
</div>
<div class="backend-card" style="overflow-x:auto">
  <table class="backend-table">
    <thead><tr><th>Nama</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <tr>
        <td><strong><?php echo e($p->nama); ?></strong><div class="service-meta-text"><?php echo e($p->category->nama ?? '-'); ?> &bull; <?php echo e($p->motif); ?></div></td>
        <td>Rp <?php echo e(number_format($p->harga,0,',','.')); ?></td>
        <td style="text-align:center"><?php echo e($p->stok); ?></td>
        <td style="text-align:center"><span class="role-pill"><?php echo e($p->status); ?></span></td>
        <td style="text-align:center;white-space:nowrap">
          <a href="<?php echo e(route('admin.products.edit',$p)); ?>" class="btn-pill btn-pill-blue" style="padding:6px 14px;font-size:.8rem;color:#fff"><span>Edit</span></a>
          <form method="POST" action="<?php echo e(route('admin.products.destroy',$p)); ?>" style="display:inline" onsubmit="return confirm('Hapus?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button type="submit" class="btn-pill btn-pill-royal" style="padding:6px 14px;font-size:.8rem"><span>Hapus</span></button></form>
        </td>
      </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
  </table>
</div>
<div style="margin-top:16px"><?php echo e($products->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Proyek-Batik-Binar-final\backend\resources\views\admin\products\index.php ENDPATH**/ ?>