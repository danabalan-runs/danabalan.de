<article <?php (post_class('h-entry')); ?>>

  <div class="e-content">
    <?php (the_content()); ?>
  </div>

  <?php if($pagination()): ?>
    <footer>
      <nav class="page-nav" aria-label="Page">
        <?php echo $pagination; ?>

      </nav>
    </footer>
  <?php endif; ?>


</article>
<?php /**PATH C:\Users\drdig\Local Sites\painting-final\app\public\app\themes\sage-main\resources\views/partials/content-single.blade.php ENDPATH**/ ?>