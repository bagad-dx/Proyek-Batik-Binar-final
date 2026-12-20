<?php $__env->startSection('title', 'Pesanan Masuk'); ?>
<?php $__env->startSection('content'); ?>
<div class="services-header">
  <!-- <span class="section-eyebrow-pill">Admin &bull; Transaksi</span> -->
  <h2 class="section-main-heading">Pesanan Masuk</h2>
</div>
<div class="backend-card" style="margin-bottom:18px">
  <form method="GET">
    <div class="form-group" style="margin-bottom:0"><label class="form-label">Filter Status</label><div class="input-wrapper"><select name="status" class="form-control" onchange="this.form.submit()">
      <option value="">Semua status</option>
      <?php $__currentLoopData = ['pending','diproses','dikirim','selesai','batal']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($s); ?>" <?php if(request('status')==$s): echo 'selected'; endif; ?>><?php echo e($s); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select></div></div>
  </form>
</div>
<div class="backend-card" style="overflow-x:auto">
  <table class="backend-table">
    <thead><tr><th>Pembeli</th><th>Produk</th><th>Pembayaran / Ekspedisi</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <tr>
        <td><strong><?php echo e($o->user->name ?? '-'); ?></strong><div class="service-meta-text"><?php echo e($o->no_hp); ?> &bull; <?php echo e($o->alamat); ?></div></td>
        <td><?php echo e($o->product->nama ?? '-'); ?> x<?php echo e($o->jumlah); ?></td>
        <td><div><?php echo e($o->payment_label); ?></div><div class="service-meta-text"><?php echo e($o->expedition_label); ?> (Rp <?php echo e(number_format($o->shipping_cost,0,',','.')); ?>)</div></td>
        <td>Rp <?php echo e(number_format($o->grand_total,0,',','.')); ?><div class="service-meta-text">barang Rp <?php echo e(number_format($o->total_harga,0,',','.')); ?></div></td>
        <td><span class="role-pill"><?php echo e($o->status); ?></span></td>
        <td style="white-space:nowrap">
          <form method="POST" action="<?php echo e(route('admin.orders.update',$o)); ?>" style="display:inline-flex;gap:6px;align-items:center"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <select name="status" class="form-control" style="width:auto"><?php $__currentLoopData = ['pending','diproses','dikirim','selesai','batal']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($s); ?>" <?php if($o->status==$s): echo 'selected'; endif; ?>><?php echo e($s); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
            <button type="submit" class="btn-pill btn-pill-blue" style="padding:6px 14px;font-size:.8rem"><span>Update</span></button>
          </form>
        </td>
      </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
  </table>
</div>
<div style="margin-top:16px"><?php echo e($orders->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Proyek-Batik-Binar-final\backend\resources\views\admin\orders\index.php ENDPATH**/ ?>