<?php $__env->startSection('title', 'Kelola Chatbot'); ?>
<?php $__env->startSection('content'); ?>
<div class="services-header">
  <!-- <span class="section-eyebrow-pill">Superadmin &bull; Chatbot</span> -->
  <h2 class="section-main-heading">Kelola Chatbot Binar</h2>
  <p style="color:var(--color-text-muted)">Atur nama, sapaan, status bot + daftar jawaban otomatis (FAQ). FAQ kustom diprioritaskan di atas jawaban bawaan.</p>
</div>

<div class="backend-card" style="max-width:640px;margin-bottom:20px;">
  <h3 class="service-title">Pengaturan Bot</h3>
  <form method="POST" action="<?php echo e(route('superadmin.chatbot.settings')); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
    <div class="form-group"><label class="form-label">Nama Bot*</label><div class="input-wrapper"><input type="text" name="bot_name" value="<?php echo e(old('bot_name', $settings['bot_name'])); ?>" class="form-control" required maxlength="50"></div></div>
    <div class="form-group"><label class="form-label">Sapaan Pembuka*</label><div class="input-wrapper"><textarea name="greeting" class="form-control" rows="3" required><?php echo e(old('greeting', $settings['greeting'])); ?></textarea></div><p class="service-meta-text">Boleh pakai tag &lt;b&gt;, &lt;i&gt;, &lt;br&gt;.</p></div>
    <div class="form-group"><label class="checkbox-label"><input type="checkbox" name="is_active" value="1" <?php if($settings['is_active'] === '1'): echo 'checked'; endif; ?>><span>Bot aktif (tampilkan & layani chat)</span></label></div>
    <h3 class="service-title" style="margin-top:18px;">Kecerdasan Buatan (opsional)</h3>
    <div class="form-group"><label class="form-label">Mode AI</label><div class="input-wrapper"><select name="ai_provider" class="form-control">
      <option value="off" <?php if(old('ai_provider', $settings['ai_provider']) === 'off'): echo 'selected'; endif; ?>>Mati — pakai aturan bawaan saja</option>
      <option value="gemini" <?php if(old('ai_provider', $settings['ai_provider']) === 'gemini'): echo 'selected'; endif; ?>>Gemini (butuh API key)</option>
    </select></div><p class="service-meta-text">Jika AI aktif & gagal (key salah/limit habis), bot otomatis turun ke jawaban aturan.</p></div>
    <div class="form-group"><label class="form-label">Model Gemini</label><div class="input-wrapper"><input type="text" name="ai_model" value="<?php echo e(old('ai_model', $settings['ai_model'])); ?>" class="form-control" placeholder="gemini-2.0-flash"></div></div>
    <div class="form-group"><label class="form-label">Gemini API Key <?php echo e($settings['ai_key_set'] ? '(sudah terisi — isi lagi untuk mengganti)' : '(belum diisi)'); ?></label><div class="input-wrapper"><input type="password" name="ai_api_key" value="" class="form-control" placeholder="AIza..." autocomplete="off"></div><p class="service-meta-text">Gratis di <b>aistudio.google.com → Get API key</b>. Kunci hanya tersimpan di server, tak terlihat pembeli.</p></div>
    <button class="btn-pill btn-pill-royal" style="padding:10px 24px;"><span>Simpan Pengaturan</span></button>
  </form>
  <form method="POST" action="<?php echo e(route('superadmin.chatbot.test')); ?>" style="margin-top:10px;"><?php echo csrf_field(); ?>
    <button class="btn-pill btn-pill-blue" style="padding:10px 24px;"><span>Tes Koneksi AI</span></button>
  </form>
</div>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;flex-wrap:wrap;gap:10px;">
  <h3 class="service-title" style="margin:0;">Jawaban Otomatis (FAQ)</h3>
  <a href="<?php echo e(route('superadmin.chatbot.create')); ?>" class="btn-pill btn-pill-blue" style="padding:8px 18px;font-size:.85rem;"><span>+ Tambah FAQ</span></a>
</div>
<div class="backend-card" style="overflow-x:auto;">
  <table class="backend-table">
    <thead><tr><th>#</th><th>Pertanyaan</th><th>Kata Kunci</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <tr>
        <td><?php echo e($f->urutan); ?></td>
        <td><strong><?php echo e($f->pertanyaan); ?></strong><div class="service-meta-text"><?php echo e(\Illuminate\Support\Str::limit(strip_tags($f->jawaban), 80)); ?></div></td>
        <td><span class="service-meta-text"><?php echo e($f->keywords); ?></span></td>
        <td><?php echo e($f->is_active ? 'Aktif' : 'Mati'); ?></td>
        <td style="white-space:nowrap;">
          <a href="<?php echo e(route('superadmin.chatbot.edit', $f)); ?>" class="text-blue-700 underline" style="font-size:.82rem;">Edit</a>
          <form method="POST" action="<?php echo e(route('superadmin.chatbot.toggle', $f)); ?>" class="inline" style="display:inline;"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="underline" style="font-size:.82rem;color:#B45309;margin-left:8px;"><?php echo e($f->is_active ? 'Matikan' : 'Aktifkan'); ?></button></form>
          <form method="POST" action="<?php echo e(route('superadmin.chatbot.destroy', $f)); ?>" style="display:inline;" onsubmit="return confirm('Hapus FAQ ini?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="underline" style="font-size:.82rem;color:#B91C1C;margin-left:8px;">Hapus</button></form>
        </td>
      </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <tr><td colspan="5" class="service-desc">Belum ada FAQ kustom. Bot memakai jawaban bawaan (best seller, motif, ongkir, dll otomatis dari database).</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>
<div style="margin-top:16px"><?php echo e($faqs->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Proyek-Batik-Binar-final\backend\resources\views\superadmin\chatbot\index.php ENDPATH**/ ?>