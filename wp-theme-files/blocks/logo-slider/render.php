<div class="logos-slider">
  <?php
    $bottom_margin = '';
    if(have_rows('logos_bottom_row')){
      $bottom_margin = ' style="margin-bottom:60px;"';
    }

    if(have_rows('logos_top_row')){
      echo '<div class="swiper swiper__top"><div class="swiper-wrapper"' . $bottom_margin . '>';
        while(have_rows('logos_top_row')){
          the_row();
          $logo = get_sub_field('logo');
          if($logo){
            echo '<div class="swiper-slide">';
              echo '<img src="' . esc_url($logo['url']) . '" alt="' . esc_attr($logo['alt']) . '" />';
            echo '</div>';
          }
        }
      echo '</div></div>';
    }

    if(have_rows('logos_bottom_row')){
      echo '<div class="swiper swiper__bottom"><div class="swiper-wrapper"' . $bottom_margin . '>';
        while(have_rows('logos_bottom_row')){
          the_row();
          $logo = get_sub_field('logo');
          if($logo){
            echo '<div class="swiper-slide">';
              echo '<img src="' . esc_url($logo['url']) . '" alt="' . esc_attr($logo['alt']) . '" />';
            echo '</div>';
          }
        }
      echo '</div></div>';
    }
  ?>
</div>