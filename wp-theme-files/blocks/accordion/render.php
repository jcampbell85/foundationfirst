<?php if(have_rows('accordion_items')): ?>
  <?php $accordion_id = uniqid(); ?>
  <div id="acc-<?php echo $accordion_id; ?>" class="accordion accordion-flush">
    <?php $i = 0; while(have_rows('accordion_items')): the_row(); ?>
      <?php
        $hide_accordion_item = get_sub_field('hide_accordion_item');
        if(!$hide_accordion_item): ?>
          <?php $accordion_id_i = $accordion_id . '-' . $i; ?>
          <?php $logo = get_sub_field('accordion_item_heading_logo'); ?>
          <div class="accordion-item<?php if($logo){ echo ' has-logo'; } ?>">
            <h3 id="heading-<?php echo $accordion_id_i; ?>" class="accordion-header">
              <?php if($logo): ?>
                <span class="accordion-header_logo">
                  <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt']); ?>" />
                </span>
              <?php endif; ?>
              <button type="button"
                  class="accordion-button collapsed"
                  data-bs-toggle="collapse"
                  data-bs-target="#content-<?php echo $accordion_id_i; ?>"
                  aria-expanded="false"
                  aria-controls="content-<?php echo $accordion_id_i; ?>">
                <?php the_sub_field('accordion_item_heading'); ?>
              </button>
            </h3>
            <div id="content-<?php echo $accordion_id_i; ?>"
                class="accordion-collapse collapse"
                aria-labelledby="heading-<?php echo $i; ?>"
                data-bs-parent="#acc-<?php echo $accordion_id; ?>">
              <div class="accordion-body">
                <?php the_sub_field('accordion_item_content'); ?>
                <?php
                  if(get_sub_field('show_apply_now_button')){
                    $opening = urlencode(get_sub_field('accordion_item_heading'));
                    echo '<a href="' . esc_url(add_query_arg('opening', $opening, home_url('apply-now'))) . '" class="btn-main">' . esc_html__('Apply Now', 'ffv') . '</a>';
                  }
                ?>
              </div>  
            </div>
          </div>
      <?php endif; ?>
    <?php $i++; endwhile; ?>
  </div>
<?php endif;