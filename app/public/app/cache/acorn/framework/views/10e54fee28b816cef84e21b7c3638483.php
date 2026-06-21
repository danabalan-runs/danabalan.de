<header class="banner is-layout-constrained">
  <h1 class="sr-only">Dana Balan - Contemporary Artist</h1>
  <div class="alignwide !mt-0">
    <a class="brand" href="<?php echo e(home_url('/')); ?>">
      <?php echo $siteName; ?>

    </a>

    <div id="banner-right">
      <?php if(has_nav_menu('primary_navigation')): ?>
        <nav class="nav-primary" aria-label="<?php echo e(wp_get_nav_menu_name('primary_navigation')); ?>">
          <?php echo wp_nav_menu(['theme_location' => 'primary_navigation', 'menu_class' => 'nav', 'echo' => false]); ?>

        </nav>
      <?php endif; ?>

      <button id="burger-menu" class="flex h-11 w-11 items-center justify-center" aria-label="Meniu">
        <div class="relative h-[1px] w-[20px] bg-current duration-300 [.closed_&]:bg-transparent 
                    before:absolute before:left-0 before:h-[1px] before:w-[20px] before:-translate-y-[4.5px] before:bg-current before:content-[''] before:duration-300 [.closed_&]:before:translate-y-0 [.closed_&]:before:rotate-45 
                    after:absolute after:left-0 after:h-[1px] after:w-[20px] after:translate-y-[4.5px] after:bg-current after:content-[''] after:duration-300 [.closed_&]:after:translate-y-0 [.closed_&]:after:-rotate-45">
        </div>
      </button>
    </div>

  </div>


</header>

  <div id="mobile-menu" class="closed">
    <?php if(has_nav_menu('primary_navigation')): ?>
      <nav class="nav-primary" aria-label="<?php echo e(wp_get_nav_menu_name('primary_navigation')); ?>">
        <?php echo wp_nav_menu(['theme_location' => 'primary_navigation', 'menu_class' => 'nav', 'echo' => false]); ?>

      </nav>
    <?php endif; ?>
  </div><?php /**PATH C:\Users\drdig\Local Sites\painting-final\app\public\app\themes\sage-main\resources\views/sections/header.blade.php ENDPATH**/ ?>