<header class="banner">
  <a class="brand" href="#home">
    <?php echo $siteName; ?>

  </a>

  <div class="banner-right">
    <div id="current-page">
      <?php if(has_nav_menu('primary_navigation')): ?>
        <?php
          $locations = get_nav_menu_locations();
          $menu_id   = $locations['primary_navigation'] ?? null;
          $items     = $menu_id ? wp_get_nav_menu_items($menu_id) : [];
        ?>

        <?php if(!empty($items)): ?>
          <div id="current-page-items">
            <div></div>
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              
              <div>
                <?php echo e(esc_html($item->title)); ?>

              </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>

    <div id="burger-menu">
      <?php echo $__env->make('partials.burger', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
  </div>
</header>

    <div id="menu-card" class="closed">
      <div id="close-menu"></div>
      <?php if(has_nav_menu('primary_navigation')): ?>
        <nav class="nav-primary" aria-label="<?php echo e(wp_get_nav_menu_name('primary_navigation')); ?>">
          <?php echo wp_nav_menu(['theme_location' => 'primary_navigation', 'menu_class' => 'nav', 'echo' => false]); ?>

        </nav>
      <?php endif; ?>
      <a href="mailto:hi@dana-balan.de">hi@dana-balan.de</a>
  </div><?php /**PATH C:\Users\drdig\Local Sites\painting-final\app\public\app\themes\_____db\resources\views/sections/header.blade.php ENDPATH**/ ?>