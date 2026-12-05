<?php $__env->startSection('title', 'Koleksi Motif | BATIK BINAR'); ?>
<?php $__env->startSection('content'); ?>
<?php $img = fn($path, $fb) => $path ? (str_starts_with($path,'http') ? $path : asset('storage/'.$path)) : $fb; ?>
<div class="services-header reveal">
  <span class="section-eyebrow-pill">MOTIF IKONIK PAOMAN</span>
  <h2 class="section-main-heading">Koleksi <?php echo e($motifs->total()); ?> Motif Batik</h2>
  <p style="color:var(--color-text-muted);font-size:1.05rem;">Hasil alih rupa wastra asli Batik Binar. Klik untuk filosofi tiap motif.</p>
</div>
<div class="backend-card" style="margin-bottom:20px;">
  <form method="GET" style="display:flex;gap:10px;">
    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari motif, cth: merak..." class="form-control" style="flex:1;">
    <button class="btn-pill btn-pill-blue" style="padding:10px 22px;"><span>Cari</span></button>
  </form>
</div>
<div class="motif-cards-row">
  <?php $__empty_1 = true; $__currentLoopData = $motifs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <div class="motif-destination-card" onclick="openMotifDetail('<?php echo e(addslashes($m->nama)); ?>','<?php echo e(addslashes($m->teknik)); ?>','<?php echo e($img($m->gambar, asset('assets/bg-homepage.jpg'))); ?>','<?php echo e(addslashes(\Illuminate\Support\Str::limit($m->filosofi,180))); ?>')">
    <img src="<?php echo e($img($m->gambar, asset('assets/bg-homepage.jpg'))); ?>" alt="<?php echo e($m->nama); ?>" class="motif-card-bg-img">
    <div class="motif-card-content"><span class="motif-location-tag"><?php echo e($m->asal); ?></span><h3 class="motif-card-title"><?php echo e($m->nama); ?></h3><div class="motif-card-bottom-row"><span class="motif-duration-badge"><?php echo e($m->teknik); ?> • <?php echo e($m->lama_pengerjaan); ?></span><div class="btn-circle-arrow" style="width:32px;height:32px;"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></div></div></div>
  </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p>Tidak ada motif ditemukan.</p><?php endif; ?>
</div>
<div style="margin-top:16px"><?php echo e($motifs->links()); ?></div>
<div class="modal-backdrop" id="previewModal" role="dialog" aria-modal="true">
  <div class="modal-container"><button class="modal-close-btn" id="modalCloseBtn" aria-label="Tutup preview modal" type="button">&times;</button>
    <div class="modal-image-wrapper"><img src="" alt="Pratinjau Batik Binar" id="modalImage"></div>
    <div class="modal-body"><div class="modal-tag" id="modalTag">Batik Paoman</div><h3 class="modal-title" id="modalTitle">Judul Motif</h3><p class="modal-description" id="modalDesc">Deskripsi detail filosofis karya batik.</p></div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Proyek-Batik-Binar-final\backend\resources\views\koleksi\index.php ENDPATH**/ ?>