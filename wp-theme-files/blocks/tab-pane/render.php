<?php
  $tab_item_name = get_field('tab_item_name');
  if(!empty($tab_item_name)){
    $tab_pane_id = sanitize_title($tab_item_name);
  } else {
    $tab_pane_id = 'tab-item-' . rand(1, 1000);
  }
?>

<div id="<?php echo esc_attr($tab_pane_id); ?>-pane" 
    class="tab-pane fade timeline-tabs" 
    role="tabpanel" 
    aria-labelledby="<?php echo esc_attr($tab_pane_id); ?>-tab" 
    tabindex="0">
  <div class="tabbed-content_panel">
    <InnerBlocks />
  </div>
</div>