<?php
  $tab_block_id = get_field('tab_block_id');
  if(empty($tab_block_id)){
    $tab_block_id = 'tab-block-' . rand(1, 1000);
  }

  $image_tabs = '';
  if(get_field('image_tabs')){
    $image_tabs = ' image-tabs';
  }
?>

<?php if(have_rows('tabs')): ?>
  <div class="timeline-tabs<?php echo $image_tabs; ?>">
    <ul id="<?php echo sanitize_title($tab_block_id); ?>-tabs" class="nav nav-pills tabbed-content_tabs" role="tablist">
      <?php $i = 0; while(have_rows('tabs')): the_row(); ?>
        <?php 
          $tab_item_name = get_sub_field('tab_item_name');
          if(!empty($tab_item_name)){
            $tab_pane_id = sanitize_title($tab_item_name);
          } 
          else{
            $tab_pane_id = 'tab-' . (get_row_index());
          }

          $tab_image = get_sub_field('tab_image');
        ?>
        <li class="nav-item" role="presentation">
          <button id="<?php echo esc_attr($tab_pane_id); ?>-tab"
              class="nav-link<?php if($i == 0){ echo ' active'; } ?>"
              data-bs-toggle="pill"
              data-bs-target="#<?php echo esc_attr($tab_pane_id); ?>-pane"
              type="button"
              role="tab"
              aria-controls="<?php echo esc_attr($tab_pane_id); ?>-pane"
              aria-selected="<?php echo ($i == 0) ? 'true' : 'false'; ?>">
            <?php
              if(!empty($tab_image)){
                echo '<img src="' . esc_url($tab_image['url']) . '" alt="' . esc_attr($tab_image['alt'] ?? $tab_item_name) . '" class="tab-list-image" />';
              }
              else{
                echo wp_kses_post($tab_item_name);
              }
            ?>
          </button>
        </li>
      <?php $i++; endwhile; ?>
    </ul>
  </div>
<?php endif;