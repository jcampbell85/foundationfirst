<?php
  $align = $block['align'];
  $align_class = '';
  switch($align){
    case 'left':
      $align_class = ' justify-content-start';
      break;

    case 'right':
      $align_class = ' justify-content-end';
      break;

    case 'center':
      $align_class = ' justify-content-center';
      break;

    default:
  }
?>
<div class="spotlight-social<?php echo $align_class; ?>">
  <?php
    $facebook = get_field('facebook');
    $twitter = get_field('twitter');
    $linkedin = get_field('linkedin');
    $instagram = get_field('instagram');
    $reddit = get_field('reddit');
    $tiktok = get_field('tiktok');
    $youtube = get_field('youtube');
    $pinterest = get_field('pinterest');
    $discord = get_field('discord');
    $telegram = get_field('telegram');
    $google = get_field('google');
  ?>

  <?php if($facebook): ?>
    <a href="<?php echo esc_url($facebook); ?>" aria-label="Facebook" target="_blank">
      <i aria-hidden="true">
        <svg class="social-icon">
          <use href="#icon-facebook" />
        </svg>
      </i>
      <span class="visually-hidden">Facebook</span>
    </a>
  <?php endif; if($twitter): ?>
    <a href="<?php echo esc_url($twitter); ?>" aria-label="Twitter" target="_blank">
      <i aria-hidden="true">
        <svg class="social-icon">
          <use href="#icon-twitter" />
        </svg>
      </i>
      <span class="visually-hidden">Twitter</span>
    </a>
  <?php endif; if($linkedin): ?>
    <a href="<?php echo esc_url($linkedin); ?>" aria-label="LinkedIn" target="_blank">
      <i aria-hidden="true">
        <svg class="social-icon">
          <use href="#icon-linkedin" />
        </svg>
      </i>
      <span class="visually-hidden">LinkedIn</span>
    </a>
  <?php endif; if($instagram): ?>
    <a href="<?php echo esc_url($instagram); ?>" aria-label="Instagram" target="_blank">
      <i aria-hidden="true">
        <svg class="social-icon">
          <use href="#icon-instagram" />
        </svg>
      </i>
      <span class="visually-hidden">Instagram</span>
    </a>
  <?php endif; if($reddit): ?>
    <a href="<?php echo esc_url($reddit); ?>" aria-label="Reddit" target="_blank">
      <i aria-hidden="true">
        <svg class="social-icon">
          <use href="#icon-reddit" />
        </svg>
      </i>
      <span class="visually-hidden">Reddit</span>
    </a>
  <?php endif; if($tiktok): ?>
    <a href="<?php echo esc_url($tiktok); ?>" aria-label="TikTok" target="_blank">
      <i aria-hidden="true">
        <svg class="social-icon">
          <use href="#icon-tiktok" />
        </svg>
      </i>
      <span class="visually-hidden">TikTok</span>
    </a>
  <?php endif; if($discord): ?>
    <a href="<?php echo esc_url($discord); ?>" aria-label="Discord" target="_blank">
      <i aria-hidden="true">
        <svg class="social-icon">
          <use href="#icon-discord" />
        </svg>
      </i>
      <span class="visually-hidden">Discord</span>
    </a>
  <?php endif; if($youtube): ?>
    <a href="<?php echo esc_url($youtube); ?>" aria-label="YouTube" target="_blank">
      <i aria-hidden="true">
        <svg class="social-icon">
          <use href="#icon-youtube" />
        </svg>
      </i>
      <span class="visually-hidden">YouTube</span>
    </a>
  <?php endif; if($pinterest): ?>
    <a href="<?php echo esc_url($pinterest); ?>" aria-label="Pinterest" target="_blank">
      <i aria-hidden="true">
        <svg class="social-icon">
          <use href="#icon-pinterest" />
        </svg>
      </i>
      <span class="visually-hidden">Pinterest</span>
    </a>
  <?php endif; if($telegram): ?>
    <a href="<?php echo esc_url($telegram); ?>" aria-label="Telegram" target="_blank">
      <i aria-hidden="true">
        <svg class="social-icon">
          <use href="#icon-telegram" />
        </svg>
      </i>
      <span class="visually-hidden">Telegram</span>
    </a>
  <?php endif; if($google): ?>
    <a href="<?php echo esc_url($google); ?>" aria-label="Google" target="_blank">
      <i aria-hidden="true">
        <svg class="social-icon">
          <use href="#icon-google" />
        </svg>
      </i>
      <span class="visually-hidden">Google</span>
    </a>
  <?php endif; ?>  
</div>