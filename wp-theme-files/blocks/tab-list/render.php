<?php
  $tab_block_id = get_field('tab_block_id');
  if(empty($tab_block_id)){
    $tab_block_id = 'tab-block-' . rand(1, 1000);
  }

  $tab_style_class = '';
  $tab_style = get_field('tab_style');
  if($tab_style){
    switch($tab_style){
      case 'normal':
        $tab_style_class = ' normal-tabs';
        break;
      case 'card':
        $tab_style_class = ' card-tabs';
        break;
      case 'image':
        $tab_style_class = ' image-tabs';
        break;
    }
  }
?>

<?php if(have_rows('tabs')): ?>
  <div class="timeline-tabs<?php echo $tab_style_class; ?>">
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

          $tab_sub_text = get_sub_field('tab_sub_text');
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

              if(!empty($tab_sub_text)){
                echo '<span class="tab-sub-text">' . esc_html($tab_sub_text) . '</span>';
              }
            ?>
          </button>
        </li>
      <?php $i++; endwhile; ?>
    </ul>
  </div>
<?php endif;