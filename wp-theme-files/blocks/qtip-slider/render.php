<?php if(have_rows('qtip_slides')): ?>
  <section id="qtip-slider" class="">
    <div class="swiper">
      <div class="swiper-wrapper">
        <?php while(have_rows('qtip_slides')): the_row(); ?>
          <?php
            $slide_image = get_sub_field('qtip_slide_image');
            $slide_speed = get_sub_field('qtip_slide_speed');
            if(!$slide_speed){ $slide_speed = 3; }
            $slide_speed = $slide_speed * 1000;
          ?>
          <div class="swiper-slide" data-swiper-autoplay="<?php echo esc_attr($slide_speed); ?>">
            <div class="qtip-slide">
              <div class="row">
                <div class="col-md-4">
                  <?php if($slide_image): ?>
                    <img src="<?php echo esc_url($slide_image['url']); ?>" class="qtip-slide_image" alt="<?php echo esc_attr($slide_image['alt']); ?>" />
                  <?php endif; ?>
                </div>
                <div class="col-md-8">
                  <div class="qtip-slide_content">
                    <?php the_sub_field('qtip_slide_content'); ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>
    <div class="qtip-slider-pager swiper-pagination"></div>
  </section>
<?php endif; ?>