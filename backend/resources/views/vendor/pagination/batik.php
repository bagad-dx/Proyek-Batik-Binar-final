<?php if($paginator->hasPages()): ?>
<nav role="navigation" aria-label="Navigasi halaman" class="batik-pager">
  <div class="batik-pager-links">
    
    <?php if($paginator->onFirstPage()): ?>
      <span class="batik-page-btn is-disabled">&laquo;</span>
    <?php else: ?>
      <a href="<?php echo e($paginator->previousPageUrl()); ?>" class="batik-page-btn" rel="prev">&laquo;</a>
    <?php endif; ?>
    
    <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php if(is_string($element)): ?>
        <span class="batik-page-btn is-disabled">...</span>
      <?php endif; ?>
      <?php if(is_array($element)): ?>
        <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php if($page == $paginator->currentPage()): ?>
            <span class="batik-page-btn is-current"><?php echo e($page); ?></span>
          <?php else: ?>
            <a href="<?php echo e($url); ?>" class="batik-page-btn"><?php echo e($page); ?></a>
          <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    
    <?php if($paginator->hasMorePages()): ?>
      <a href="<?php echo e($paginator->nextPageUrl()); ?>" class="batik-page-btn" rel="next">&raquo;</a>
    <?php else: ?>
      <span class="batik-page-btn is-disabled">&raquo;</span>
    <?php endif; ?>
  </div>
</nav>
<style>
  .batik-pager { margin-top: 18px; display: flex; justify-content: center; }
  .batik-pager-links { display: flex; gap: 8px; flex-wrap: wrap; }
  .batik-page-btn { min-width: 40px; height: 40px; padding: 0 12px; border-radius: 9999px; display: inline-flex; align-items: center; justify-content: center; font-weight: 800; font-size: .9rem; color: var(--color-primary); background: #fff; border: 1px solid var(--color-border); text-decoration: none; }
  a.batik-page-btn:hover { background: var(--color-accent); border-color: var(--color-accent); color: #fff; }
  .batik-page-btn.is-current { background: var(--color-primary); border-color: var(--color-primary); color: #fff; box-shadow: 0 4px 12px var(--color-primary-glow); }
  .batik-page-btn.is-disabled { opacity: .45; }
</style>
<?php endif; ?>
<?php /**PATH C:\laragon\www\Proyek-Batik-Binar-final\backend\resources\views\vendor\pagination\batik.php ENDPATH**/ ?>