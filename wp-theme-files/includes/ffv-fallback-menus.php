<?php 
if(!defined('ABSPATH')){ exit; }

function ffv_header_fallback_menu(){ ?>
  <ul class="navbar-nav">
    <li class="nav-item dropdown">
      <a href="#"
          class="nav-link dropdown-toggle<?php if(is_page('about')){ echo ' active'; } ?>"
          role="button"
          data-bs-toggle="dropdown"
          aria-haspopup="true"
          aria-expanded="false">
        <?php echo esc_html__('About', 'ffv'); ?>
        <svg class="dropdown-toggle_icon">
          <use href="#icon-menu-open" />
        </svg> 
      </a>
      <ul class="dropdown-menu">
        <li class="nav-item">
          <a href="<?php echo esc_url(home_url('about')); ?>" class="dropdown-item<?php if(is_page('about')){ echo ' active'; } ?>">
            <?php echo esc_html__('About Foundation First', 'ffv'); ?>
          </a>
        </li>
      </ul>
    </li>
    <li class="nav-item dropdown">
      <a href="#"
          class="nav-link dropdown-toggle<?php if(is_page('our-service-areas')){ echo ' active'; } ?>"
          role="button"
          data-bs-toggle="dropdown"
          aria-haspopup="true"
          aria-expanded="false">
        <?php echo esc_html__('Who We Serve', 'ffv'); ?>
        <svg class="dropdown-toggle_icon">
          <use href="#icon-menu-open" />
        </svg> 
      </a>
      <ul class="dropdown-menu">
        <li class="nav-item">
          <a href="<?php echo esc_url(home_url('our-service-areas')); ?>" class="dropdown-item<?php if(is_page('our-service-areas')){ echo ' active'; } ?>">
            <?php echo esc_html__('Our Service Areas', 'ffv'); ?>
          </a>
        </li>
      </ul>
    </li>
    <li class="nav-item dropdown">
      <a href="#"
          class="nav-link dropdown-toggle<?php if(is_page('all-services')){ echo ' active'; } ?>"
          role="button"
          data-bs-toggle="dropdown"
          aria-haspopup="true"
          aria-expanded="false">
        <?php echo esc_html__('Services', 'ffv'); ?>
        <svg class="dropdown-toggle_icon">
          <use href="#icon-menu-open" />
        </svg> 
      </a>
      <ul class="dropdown-menu">
        <li class="nav-item">
          <a href="<?php echo esc_url(home_url('all-services')); ?>" class="dropdown-item<?php if(is_page('all-services')){ echo ' active'; } ?>">
            <?php echo esc_html__('All Services', 'ffv'); ?>
          </a>
        </li>
      </ul>
    </li>
    <li class="nav-item dropdown">
      <a href="#"
          class="nav-link dropdown-toggle<?php if(is_page('ready-region-initiative')){ echo ' active'; } ?>"
          role="button"
          data-bs-toggle="dropdown"
          aria-haspopup="true"
          aria-expanded="false">
        <?php echo esc_html__('Initiatives', 'ffv'); ?>
        <svg class="dropdown-toggle_icon">
          <use href="#icon-menu-open" />
        </svg> 
      </a>
      <ul class="dropdown-menu">
        <li class="nav-item">
          <a href="<?php echo esc_url(home_url('ready-region-initiatives')); ?>" class="dropdown-item<?php if(is_page('ready-region-initiatives')){ echo ' active'; } ?>">
            <?php echo esc_html__('Ready Region Initiative', 'ffv'); ?>
          </a>
        </li>
      </ul>
    </li>
    <li class="nav-item dropdown">
      <a href="#"
          class="nav-link dropdown-toggle<?php if(is_page('faqs')){ echo ' active'; } ?>"
          role="button"
          data-bs-toggle="dropdown"
          aria-haspopup="true"
          aria-expanded="false">
        <?php echo esc_html__('Resources', 'ffv'); ?>
        <svg class="dropdown-toggle_icon">
          <use href="#icon-menu-open" />
        </svg> 
      </a>
      <ul class="dropdown-menu">
        <li class="nav-item">
          <a href="<?php echo esc_url(home_url('faqs')); ?>" class="dropdown-item<?php if(is_page('faqs')){ echo ' active'; } ?>">
            <?php echo esc_html__('FAQs', 'ffv'); ?>
          </a>
        </li>
      </ul>
    </li>
    <li class="nav-item dropdown">
      <a href="#"
          class="nav-link dropdown-toggle<?php if(is_page('events-training')){ echo ' active'; } ?>"
          role="button"
          data-bs-toggle="dropdown"
          aria-haspopup="true"
          aria-expanded="false">
        <?php echo esc_html__('News & Events', 'ffv'); ?>
        <svg class="dropdown-toggle_icon">
          <use href="#icon-menu-open" />
        </svg> 
      </a>
      <ul class="dropdown-menu">
        <li class="nav-item">
          <a href="<?php echo esc_url(home_url('events-training')); ?>" class="dropdown-item<?php if(is_page('events-training')){ echo ' active'; } ?>">
            <?php echo esc_html__('Events & Training', 'ffv'); ?>
          </a>
        </li>
      </ul>
    </li>
  </ul>
<?php }

function ffv_footer_fallback_menu(){ ?>
  <ul id="footer-nav" class="nav justify-content-center">
    <li class="nav-item">
      <a href="<?php echo esc_url(home_url('about')); ?>" class="nav-link">
        <?php echo esc_html__('About', 'ffv'); ?>
      </a>
    </li>
    <li class="nav-item">
      <a href="<?php echo esc_url(home_url('who-we-serve')); ?>" class="nav-link">
        <?php echo esc_html__('Who We Serve', 'ffv'); ?>
      </a>
    </li>
    <li class="nav-item">
      <a href="<?php echo esc_url(home_url('all-services')); ?>" class="nav-link">
        <?php echo esc_html__('Services', 'ffv'); ?>
      </a>
    </li>
    <li class="nav-item">
      <a href="<?php echo esc_url(home_url('initiatives')); ?>" class="nav-link">
        <?php echo esc_html__('Initiatives', 'ffv'); ?>
      </a>
    </li>
    <li class="nav-item">
      <a href="<?php echo esc_url(home_url('resources')); ?>" class="nav-link">
        <?php echo esc_html__('Resources', 'ffv'); ?>
      </a>
    </li>
    <li class="nav-item">
      <a href="<?php echo esc_url(home_url('news-events')); ?>" class="nav-link">
        <?php echo esc_html__('News & Events', 'ffv'); ?>
      </a>
    </li>
    <li class="nav-item">
      <a href="<?php echo esc_url(home_url('donate')); ?>" class="nav-link">
        <?php echo esc_html__('Donate Now', 'ffv'); ?>
      </a>
    </li>
    <li class="nav-item">
      <a href="<?php echo esc_url(home_url('contact')); ?>" class="nav-link">
        <?php echo esc_html__('Contact Us', 'ffv'); ?>
      </a>
    </li>
  </ul>
<?php }