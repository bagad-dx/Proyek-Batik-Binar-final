<?php $__env->startSection('title', 'Kelola Konten Website'); ?>
<?php $__env->startSection('content'); ?>
<div class="services-header">
  <!-- <span class="section-eyebrow-pill">Admin &bull; Konten</span> -->
  <h2 class="section-main-heading">Kelola Semua Postingan Website</h2>
  <p style="color:var(--color-text-muted)">Ubah teks & foto Home, Tentang, Proses, judul Koleksi/Galeri, banner ajakan, dan kontak — langsung tampil di website.</p>
</div>
<form method="POST" action="<?php echo e(route('admin.contents.update')); ?>" enctype="multipart/form-data"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
<?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="backend-card" style="margin-bottom:18px;">
  <h3 class="service-title"><?php echo e($labels[$section] ?? ucfirst($section)); ?></h3>
  <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <div class="form-group">
    <label class="form-label"><?php echo e($c->label); ?></label>
    <?php if($c->type === 'text'): ?>
    <div class="input-wrapper"><input type="text" name="content[<?php echo e($c->key); ?>]" value="<?php echo e(old('content.'.$c->key, $c->value)); ?>" class="form-control"></div>
    <?php elseif($c->type === 'textarea' || $c->type === 'html'): ?>
    <div class="input-wrapper"><textarea name="content[<?php echo e($c->key); ?>]" class="form-control" rows="3"><?php echo e(old('content.'.$c->key, $c->value)); ?></textarea></div>
    <?php if($c->type === 'html'): ?><p class="service-meta-text">Boleh pakai HTML: &lt;br&gt;, &lt;strong&gt;, &lt;em&gt;, &lt;span class="text-accent"&gt;.</p><?php endif; ?>
    <?php elseif($c->type === 'image'): ?>
    <?php $cur = $c->value ? (str_starts_with($c->value, 'http') ? $c->value : asset('storage/'.$c->value)) : null; ?>
    <?php if($cur): ?><div style="margin-bottom:8px;"><img src="<?php echo e($cur); ?>" alt="" style="max-height:110px;border-radius:12px;border:1px solid var(--color-border-light);"></div><?php endif; ?>
    <div class="input-wrapper" style="margin-bottom:8px;"><input type="text" name="image_url[<?php echo e($c->key); ?>]" value="<?php echo e(str_starts_with($c->value ?? '', 'http') ? $c->value : ''); ?>" class="form-control" placeholder="URL gambar (https://...)"></div>
    <div class="input-wrapper"><input type="file" name="image_file[<?php echo e($c->key); ?>]" class="form-control" accept="image/*"></div>
    <p class="service-meta-text">Upload mengalahkan URL. Kosongkan keduanya = biarkan seperti sekarang.</p>
    <?php endif; ?>
  </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<div class="backend-actions" style="position:sticky;bottom:16px;">
  <button type="submit" class="btn-pill btn-pill-blue"><span>Simpan Semua Konten</span><span class="btn-arrow-circle"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></button>
</div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Proyek-Batik-Binar-final\backend\resources\views\admin\contents\index.php ENDPATH**/ ?>