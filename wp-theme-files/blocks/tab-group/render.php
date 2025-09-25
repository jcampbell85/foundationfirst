<?php
  $tab_block_id = get_field('tab_block_id');
  if(empty($tab_block_id)){
    $tab_block_id = 'tab-block-' . rand(1, 1000);
  }

  $border = '';
  if(get_field('border')){
    $border = ' content-border';
  }
?>

<div id="<?php echo sanitize_title($tab_block_id); ?>-content" class="tab-block tab-group tab-content tabbed-content-content<?php echo $border; ?>">
  <InnerBlocks allowedBlocks="<?php echo esc_attr(wp_json_encode(['ffv/tab-pane'])); ?>" />
</div>