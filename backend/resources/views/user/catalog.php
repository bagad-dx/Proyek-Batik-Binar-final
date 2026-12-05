<?php $__env->startSection('title', 'Katalog'); ?>
<?php $__env->startSection('content'); ?>
<?php $img = fn($path, $fb) => $path ? (str_starts_with($path,'http') ? $path : asset('storage/'.$path)) : $fb; ?>
<div class="services-header"><span class="section-eyebrow-pill">Belanja &bull; Kain Batik</span><h2 class="section-main-heading">Katalog Batik</h2></div>
<div class="services-grid-6">
  <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <div class="service-card">
    <div class="service-img-box"><a href="<?php echo e(route('shop.show', $p)); ?>"><img src="<?php echo e($img($p->gambar ?? null, 'https://i.pinimg.com/1200x/7b/7d/a7/7b7da76e1d305f43cf9ddda3e83f8bc3.jpg')); ?>" alt="<?php echo e($p->nama); ?>"></a></div>
    <div class="service-body"><h3 class="service-title"><?php echo e($p->nama); ?></h3><p class="service-meta-text"><?php echo e($p->motif); ?> &bull; Stok <?php echo e($p->stok); ?></p><p class="service-desc">Rp <?php echo e(number_format($p->harga,0,',','.')); ?></p>
      <div class="service-footer"><a href="<?php echo e(route('shop.show', $p)); ?>" class="btn-pill btn-pill-royal" style="padding:8px 16px;font-size:.8rem;"><span>Detail</span></a><a href="<?php echo e(route('user.checkout',$p)); ?>" class="btn-pill btn-pill-blue" style="padding:8px 16px;font-size:.8rem;"><span>Beli</span></a></div>
    </div>
  </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<div style="margin-top:16px"><?php echo e($products->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Proyek-Batik-Binar-final\backend\resources\views\user\catalog.php ENDPATH**/ ?>