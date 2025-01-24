<?php if(have_rows('hero_slides')): ?>
  <section id="hero-slider" class="hero container-breakout">
    <div class="swiper">
      <div class="swiper-wrapper">
        <?php while(have_rows('hero_slides')): the_row(); ?>
          <?php
            $hero_image = get_sub_field('hero_slide_image');
            if(!$hero_image){
              $hero_image = get_field('default_hero_slide_image', 'option');
            }
            $slide_speed = get_sub_field('hero_slide_speed');
            if(!$slide_speed){ $slide_speed = 3; }
            $slide_speed = $slide_speed * 1000;

            $overlay_class = '';
            $overlay_color = get_sub_field('hero_slide_overlay_color');
            if($overlay_color == 'green'){
              $overlay_class = ' green-overlay';
            }
          ?>
          <div class="swiper-slide<?php echo esc_attr($overlay_class); ?>" 
              data-swiper-autoplay="<?php echo esc_attr($slide_speed); ?>" 
              style="background-image:url(<?php echo esc_url($hero_image['url']); ?>);">
            <div class="row">
              <div class="col-lg-6">
                <div class="hero-slide-content">
                  <?php 
                    $title = get_sub_field('hero_slide_title');
                    $caption = get_sub_field('hero_slide_caption');
                  ?>
                  <?php if($title): ?>
                    <span class="hero-slide-title"><?php echo esc_html($title); ?></span>
                  <?php endif; if($caption): ?>
                    <p class="hero-slide-caption"><?php echo wp_kses_post($caption); ?></p>
                  <?php endif; ?>

                  <?php if(have_rows('hero_slide_buttons')): ?>
                    <?php
                      $onclick = '';
                      if(is_admin() || is_customize_preview()){
                        $onclick = 'pointer-events:none;';
                      }
                    ?>
                    <?php while(have_rows('hero_slide_buttons')): the_row(); ?>
                      <?php
                        $btn_link = get_sub_field('button_link');
                        if($btn_link): ?>
                          <a href="<?php echo esc_url($btn_link['url']); ?>" class="btn-main my-3" style="<?php echo $onclick; ?>">
                            <?php echo esc_html($btn_link['title']); ?>
                          </a>
                      <?php endif; ?>
                    <?php endwhile; ?>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>
    <div class="hero-slider-pager swiper-pagination"></div>
  </section>
<?php endif;