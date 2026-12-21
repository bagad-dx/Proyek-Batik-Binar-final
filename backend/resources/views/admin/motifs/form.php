<?php $__env->startSection('title', ($motif->exists ? 'Edit' : 'Tambah') . ' Motif'); ?>
<?php $__env->startSection('content'); ?>
<div class="services-header">
  <!-- <span class="section-eyebrow-pill">Admin &bull; Motif</span> -->
  <h2 class="section-main-heading"><?php echo e($motif->exists ? 'Edit' : 'Tambah'); ?> Motif</h2>
</div>
<div class="backend-card" style="max-width:640px">
  <form method="POST" action="<?php echo e($motif->exists ? route('admin.motifs.update',$motif) : route('admin.motifs.store')); ?>" enctype="multipart/form-data">
    <?php echo csrf_field(); ?> <?php if($motif->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
    <div class="form-group"><label class="form-label">Nama*</label><div class="input-wrapper"><input type="text" name="nama" value="<?php echo e(old('nama',$motif->nama)); ?>" class="form-control" required placeholder="Iwak Etong"></div></div>
    <div class="form-group"><label class="form-label">Asal</label><div class="input-wrapper"><input type="text" name="asal" value="<?php echo e(old('asal',$motif->asal ?? 'Paoman, Indramayu')); ?>" class="form-control"></div></div>
    <div class="form-group"><label class="form-label">Filosofi</label><div class="input-wrapper"><textarea name="filosofi" rows="3" class="form-control"><?php echo e(old('filosofi',$motif->filosofi)); ?></textarea></div></div>
    <div class="form-group"><label class="form-label">Lama Pengerjaan</label><div class="input-wrapper"><input type="text" name="lama_pengerjaan" value="<?php echo e(old('lama_pengerjaan',$motif->lama_pengerjaan)); ?>" class="form-control" placeholder="40 Hari"></div></div>
    <div class="form-group"><label class="form-label">Teknik</label><div class="input-wrapper"><input type="text" name="teknik" value="<?php echo e(old('teknik',$motif->teknik ?? 'Tulis Complongan')); ?>" class="form-control"></div></div>
    <div class="form-group"><label class="form-label"><input type="checkbox" name="is_published" value="1" <?php if(old('is_published',$motif->is_published ?? true)): echo 'checked'; endif; ?>> Publish</label></div>
    <div class="form-group"><label class="form-label">Gambar</label><div class="input-wrapper"><input type="file" name="gambar" class="form-control"></div></div>
    <div class="backend-actions">
      <button type="submit" class="btn-pill btn-pill-blue"><span>Simpan</span><span class="btn-arrow-circle"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></button>
      <a href="<?php echo e(route('admin.motifs.index')); ?>" class="btn-pill btn-pill-royal"style="color: #fff;"><span>Kembali</span><span class="btn-arrow-circle"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a>
    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Proyek-Batik-Binar-final\backend\resources\views\admin\motifs\form.php ENDPATH**/ ?>