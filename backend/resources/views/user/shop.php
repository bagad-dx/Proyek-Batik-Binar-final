<?php $__env->startSection('title', 'Belanja Batik Binar'); ?>
<?php $__env->startSection('content'); ?>
<?php $img = fn($path, $fb) => $path ? (str_starts_with($path,'http') ? $path : asset('storage/'.$path)) : $fb; ?>
<div class="services-header reveal">
  <!-- <span class="section-eyebrow-pill">JUAL BELI • TOKO WASATRA</span> -->
  <h2 class="section-main-heading">Belanja Batik Otentik</h2>
  <p style="color:var(--color-text-muted);font-size:1.05rem;">Postingan dikelola admin. Klik gambar untuk detail, tombol Beli untuk checkout.</p>
</div>
<div class="backend-card" style="margin-bottom:20px;">
  <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;">
    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari nama / motif..." class="form-control" style="flex:2;min-width:200px;">
    <select name="category_id" class="form-control" style="flex:1;min-width:160px;"><option value="">Semua kategori</option><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>" <?php if(request('category_id')==$c->id): echo 'selected'; endif; ?>><?php echo e($c->nama); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
    <button class="btn-pill btn-pill-blue" style="padding:10px 22px;"><span>Cari</span></button>
  </form>
</div>
<div class="services-grid-6">
  <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <div class="service-card">
    <div class="service-img-box">
      <a href="<?php echo e(route('shop.show', $p)); ?>"><img src="<?php echo e($img($p->gambar, 'https://i.pinimg.com/1200x/7b/7d/a7/7b7da76e1d305f43cf9ddda3e83f8bc3.jpg')); ?>" alt="<?php echo e($p->nama); ?>"></a>
    </div>
    <div class="service-body">
      <a href="<?php echo e(route('shop.show', $p)); ?>"><h3 class="service-title"><?php echo e($p->nama); ?></h3></a>
      <p class="service-desc"><?php echo e(\Illuminate\Support\Str::limit($p->deskripsi,80)); ?></p>
      <p class="service-desc" style="font-size:.8rem;">Motif <b><?php echo e($p->motif ?? '-'); ?></b> • Stok <b><?php echo e($p->stok); ?></b></p>
      <div class="service-footer"><span class="service-meta-text">Rp <?php echo e(number_format($p->harga,0,',','.')); ?></span>
        <div style="display:flex;gap:8px;align-items:center;">
          <a class="btn-circle-arrow" href="<?php echo e(route('shop.show', $p)); ?>" aria-label="Detail"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></a>
          <?php if($p->stok > 0): ?>
            <button type="button" class="shop-product-add-btn" data-add="<?php echo e($p->id); ?>" alt="Tambah ke Keranjang">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
              <!-- <span>Tambah ke Keranjang</span> -->
            </button>
            <a href="<?php echo e(route('user.checkout', $p)); ?>" class="btn-pill btn-pill-blue" style="padding:8px 16px;font-size:.8rem;"><svg xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" width="16" height="16" fill="#ffffff"><path d="M13.932,4A3.071,3.071,0,0,1,17,7.068a1,1,0,0,0,2,0V7c0-.019,0-.036,0-.055A5.073,5.073,0,0,0,13.932,2H13V1a1,1,0,0,0-2,0V2h-.932a5.068,5.068,0,0,0-1.6,9.875L11,12.72V20h-.932A3.071,3.071,0,0,1,7,16.932a1,1,0,0,0-2,0V17c0,.019,0,.036,0,.055A5.073,5.073,0,0,0,10.068,22H11v1a1,1,0,0,0,2,0V22h.932a5.068,5.068,0,0,0,1.6-9.875L13,11.28V4Zm.97,10.021A3.068,3.068,0,0,1,13.932,20H13V13.387ZM11,10.613,9.1,9.979A3.068,3.068,0,0,1,10.068,4H11Z"/></svg></a>
          <?php else: ?><span class="service-meta-text">Habis</span><?php endif; ?>
        </div>
      </div>
    </div>
  </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="service-card"><div class="service-body"><p class="service-desc">Tidak ada produk ditemukan.</p></div></div><?php endif; ?>
</div>
<div style="margin-top:16px"><?php echo e($products->links()); ?></div>
<script src="<?php echo e(asset('native-api.js')); ?>?v=<?php echo e(filemtime(public_path('native-api.js'))); ?>"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Proyek-Batik-Binar-final\backend\resources\views\user\shop.php ENDPATH**/ ?>