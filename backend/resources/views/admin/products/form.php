<?php $__env->startSection('title', ($product->exists ? 'Edit' : 'Tambah') . ' Produk'); ?>
<?php $__env->startSection('content'); ?>
<div class="services-header">
  <!-- <span class="section-eyebrow-pill">Admin &bull; Produk</span> -->
  <h2 class="section-main-heading"><?php echo e($product->exists ? 'Edit' : 'Tambah'); ?> Produk</h2>
</div>
<div class="backend-card" style="max-width:640px">
  <form method="POST" action="<?php echo e($product->exists ? route('admin.products.update',$product) : route('admin.products.store')); ?>" enctype="multipart/form-data">
    <?php echo csrf_field(); ?> <?php if($product->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
    <div class="form-group"><label class="form-label">Nama*</label><div class="input-wrapper"><input type="text" name="nama" value="<?php echo e(old('nama',$product->nama)); ?>" class="form-control" required></div></div>
    <div class="form-group"><label class="form-label">Kategori</label><div class="input-wrapper"><select name="category_id" class="form-control"><option value="">- Pilih -</option><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>" <?php if(old('category_id',$product->category_id)==$c->id): echo 'selected'; endif; ?>><?php echo e($c->nama); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div></div>
    <div class="form-group"><label class="form-label">Jenis Produk</label><div class="input-wrapper"><select name="jenis_id" class="form-control"><option value="">- Ikuti Kategori -</option><?php $__currentLoopData = $jenis ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($j->id); ?>" <?php if(old('jenis_id',$product->jenis_id)==$j->id): echo 'selected'; endif; ?>><?php echo e($j->label_display); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div></div>
    <div class="form-group"><label class="form-label">Deskripsi</label><div class="input-wrapper"><textarea name="deskripsi" class="form-control" rows="3"><?php echo e(old('deskripsi',$product->deskripsi)); ?></textarea></div></div>
    <div class="form-group"><label class="form-label">Harga*</label><div class="input-wrapper"><input type="number" name="harga" value="<?php echo e(old('harga',$product->harga ?? 0)); ?>" class="form-control" required></div></div>
    <div class="form-group"><label class="form-label">Stok*</label><div class="input-wrapper"><input type="number" name="stok" value="<?php echo e(old('stok',$product->stok ?? 0)); ?>" class="form-control" required></div></div>
    <div class="form-group"><label class="form-label">Motif</label><div class="input-wrapper"><input type="text" name="motif" value="<?php echo e(old('motif',$product->motif)); ?>" class="form-control" placeholder="Iwak Etong"></div></div>
    <div class="form-group"><label class="form-label">Bahan</label><div class="input-wrapper"><input type="text" name="bahan" value="<?php echo e(old('bahan',$product->bahan)); ?>" class="form-control" placeholder="Katun Primissima"></div></div>
    <div class="form-group"><label class="form-label">Ukuran</label><div class="input-wrapper"><input type="text" name="ukuran" value="<?php echo e(old('ukuran',$product->ukuran)); ?>" class="form-control" placeholder="250 × 110 cm / S / M / L / XL"></div></div>
    <div class="form-group"><label class="form-label">Teknik</label><div class="input-wrapper"><input type="text" name="teknik" value="<?php echo e(old('teknik',$product->teknik)); ?>" class="form-control" placeholder="Tulis Complongan"></div></div>
    <div class="form-group"><label class="form-label">Link Shopee Produk <span class="service-meta-text">(opsional)</span></label><div class="input-wrapper"><input type="url" name="shopee_url" value="<?php echo e(old('shopee_url',$product->shopee_url)); ?>" class="form-control" placeholder="https://shopee.co.id/..."></div></div>
    <div class="form-group"><label class="form-label">Status</label><div class="input-wrapper"><select name="status" class="form-control"><option value="aktif" <?php if(old('status',$product->status)=='aktif'): echo 'selected'; endif; ?>>aktif</option><option value="nonaktif" <?php if(old('status',$product->status)=='nonaktif'): echo 'selected'; endif; ?>>nonaktif</option><option value="draft" <?php if(old('status',$product->status)=='draft'): echo 'selected'; endif; ?>>draft</option></select></div></div>
    <div class="form-group"><label class="form-label">Gambar (jpg/png max 2MB)</label><div class="input-wrapper"><input type="file" name="gambar" class="form-control"></div></div>
    <div class="backend-actions">
      <button type="submit" class="btn-pill btn-pill-blue"><span>Simpan</span><span class="btn-arrow-circle"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></button>
      <a href="<?php echo e(route('admin.products.index')); ?>" class="btn-pill btn-pill-royal" style="color: #fff;"><span>Kembali</span><span class="btn-arrow-circle"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a>
    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Proyek-Batik-Binar-final\backend\resources\views\admin\products\form.php ENDPATH**/ ?>