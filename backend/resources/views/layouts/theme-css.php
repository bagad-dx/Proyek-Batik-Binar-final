
<link rel="stylesheet" href="<?php echo e(asset('style.css')); ?>?v=<?php echo e(filemtime(public_path('style.css'))); ?>">
<?php $__currentLoopData = ['01-base','02-splash','03-header','04-buttons','05-home','06-footer','07-auth','08-components','09-shop','10-gallery','11-overlays','12-dashboard','13-profile','14-animations','15-responsive','16-native']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<link rel="stylesheet" href="<?php echo e(asset('css/'.$m.'.css')); ?>?v=<?php echo e(filemtime(public_path('css/'.$m.'.css'))); ?>">
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH C:\laragon\www\Proyek-Batik-Binar-final\backend\resources\views\layouts\theme-css.php ENDPATH**/ ?>