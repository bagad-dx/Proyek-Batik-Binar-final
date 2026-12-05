<?php $__env->startSection('title', 'Balas Chat'); ?>
<?php $__env->startSection('content'); ?>
<div class="services-header">
  <span class="section-eyebrow-pill">Admin &bull; Chat</span>
  <h2 class="section-main-heading"><?php echo e($chat->user->name ?? '-'); ?> <?php if($chat->order): ?><span style="font-size:1rem;">• Pesanan #<?php echo e($chat->order_id); ?> (<?php echo e($chat->order->product->nama ?? ''); ?>)</span><?php endif; ?></h2>
</div>
<div class="backend-card" style="max-width:720px;">
  <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:18px;max-height:420px;overflow-y:auto;">
    <?php $__empty_1 = true; $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div style="align-self:<?php echo e((int)$m->pengirim_id === (int)auth()->id() ? 'flex-end' : 'flex-start'); ?>;max-width:80%;padding:10px 14px;border-radius:16px;font-size:.9rem;<?php echo e((int)$m->pengirim_id === (int)auth()->id() ? 'background:var(--color-accent);color:#fff;' : 'background:var(--color-bg-alt);'); ?>">
        <div style="font-size:.72rem;opacity:.75;margin-bottom:2px;"><?php echo e($m->pengirim->name ?? ''); ?> • <?php echo e($m->created_at->format('d M H:i')); ?></div>
        <?php echo e($m->pesan); ?>

      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <p class="service-desc">Belum ada pesan.</p>
    <?php endif; ?>
  </div>
  <form method="POST" action="<?php echo e(route('admin.chats.reply', $chat)); ?>"><?php echo csrf_field(); ?>
    <div class="form-group"><div class="input-wrapper" style="display:flex;gap:8px;"><input type="text" name="pesan" class="form-control" placeholder="Tulis balasan..." required maxlength="1000" style="flex:1;"><button class="btn-pill btn-pill-blue" style="padding:10px 22px;"><span>Kirim</span></button></div></div>
  </form>
  <a href="<?php echo e(route('admin.chats.index')); ?>" class="underline" style="font-size:.85rem;">← Kembali</a>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Proyek-Batik-Binar-final\backend\resources\views\admin\chats\show.php ENDPATH**/ ?>