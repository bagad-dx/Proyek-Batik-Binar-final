<?php $__env->startSection('title', 'Chat Pembeli'); ?>
<?php $__env->startSection('content'); ?>
<div class="services-header">
  <!-- <span class="section-eyebrow-pill">Admin &bull; Chat</span> -->
  <h2 class="section-main-heading">Chat Pembeli</h2>
  <p style="color:var(--color-text-muted)">Balas pertanyaan pembeli seputar transaksi mereka.</p>
</div>
<div class="backend-card" style="overflow-x:auto;">
  <table class="backend-table">
    <thead><tr><th>Pembeli</th><th>Pesanan</th><th>Pesan Terakhir</th><th>Belum Dibaca</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $chats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <?php $unread = $c->pesan()->where('pengirim_id', '!=', auth()->id())->whereNull('dibaca_at')->count(); ?>
      <tr>
        <td><strong><?php echo e($c->user->name ?? '-'); ?></strong><div class="service-meta-text"><?php echo e($c->user->email ?? ''); ?></div></td>
        <td><?php echo e($c->order?->product?->nama ?? '-'); ?><div class="service-meta-text">#<?php echo e($c->order_id); ?> • <?php echo e($c->order?->status); ?></div></td>
        <td><?php echo e(\Illuminate\Support\Str::limit($c->pesanTerakhir?->pesan ?? '-', 60)); ?></td>
        <td style="text-align:center;"><?php if($unread): ?><span class="role-pill superadmin"><?php echo e($unread); ?></span><?php else: ?> - <?php endif; ?></td>
        <td><a href="<?php echo e(route('admin.chats.show', $c)); ?>" class="btn-pill btn-pill-blue" style="padding:6px 14px;font-size:.8rem;"><span>Buka</span></a></td>
      </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <tr><td colspan="5" class="service-desc">Belum ada percakapan.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>
<div style="margin-top:16px"><?php echo e($chats->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Proyek-Batik-Binar-final\backend\resources\views\admin\chats\index.php ENDPATH**/ ?>