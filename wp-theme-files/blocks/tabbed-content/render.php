<?php if(have_rows('tabbed_content')): ?>
  <?php
    $tab_block_id = get_field('tab_block_id');
    if(empty($tab_block_id)){
      $tab_block_id = 'tabbed-content-' . rand(1, 1000);
    } 
    $tab_block_id = sanitize_title($tab_block_id);

    $style = get_field('choose_style');
    if($style == 'strategies'): ?>
      <div class="strategies-tabs">
  <?php else: ?>
      <div class="timeline-tabs">
  <?php endif; ?>

    <ul id="<?php echo $tab_block_id; ?>-tabs" class="nav nav-pills tabbed-content_tabs" role="tablist">
      <?php $t = 0; while(have_rows('tabbed_content')): the_row(); ?>
        <?php
          $tab_title = get_sub_field('tab_title'); 
          if(empty($tab_title)){
            $tab_title = 'tab-' . (get_row_index());
          }
          $tab_title = sanitize_title($tab_title);
        ?>
        <li class="nav-item" role="presentation">
          <button id="tab-<?php echo $tab_title; ?>"
              class="nav-link<?php if($t == 0){ echo ' active'; } ?>"
              data-bs-toggle="pill"
              data-bs-target="#content-<?php echo $tab_title; ?>"
              type="button"
              role="tab"
              aria-controls="content-<?php echo $tab_title; ?>"
              aria-selected="<?php echo ($t == 0) ? 'true' : 'false'; ?>">
            <?php the_sub_field('tab_title'); ?>
          </button>
        </li>
      <?php $t++; endwhile; ?>
    </ul>
    <div id="<?php echo $tab_block_id; ?>-content" class="tab-content tabbed-content-content">
      <?php $c = 0; while(have_rows('tabbed_content')): the_row(); ?>
        <?php
          $tab_title = get_sub_field('tab_title'); 
          if(empty($tab_title)){
            $tab_title = 'tab-' . (get_row_index());
          }
          $tab_title = sanitize_title($tab_title);
        ?>
        <div id="content-<?php echo $tab_title; ?>"
            class="tab-pane fade<?php if($c == 0){ echo ' show active'; } ?>"
            role="tabpanel"
            aria-labelledby="tab-<?php echo $tab_title; ?>"
            tabindex="0">
          <div class="tabbed-content_panel">
            <?php if($style == 'strategies'): ?>
              <div class="row">
                <div class="col-md-4">
                  <?php
                    $image = get_sub_field('tab_panel_image');
                    if($image): ?>
                      <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
                  <?php endif; ?>
                </div>
                <div class="col-md-8">
                  <?php the_sub_field('tab_panel_content'); ?>
                </div>
              </div>
            <?php else: ?>
              <?php the_sub_field('tab_panel_content'); ?>
            <?php endif; ?>
          </div>
        </div>
      <?php $c++; endwhile; ?>
    </div>

  </div>
<?php endif; 