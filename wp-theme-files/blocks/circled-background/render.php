<?php
  $link = get_field('item_link');
  $style = get_field('item_style');
  $icon = get_field('item_icon');
  $title = get_field('item_title');

  $bg_image = '';
  if($style){
    $bg_image = 'bg-icon-' . $style;
  }

  $onclick = '';
  if(is_admin() || is_customize_preview()){
    $onclick = 'pointer-events:none;';
  }

  if($link): ?>
    <a href="<?php echo esc_url($link['url']); ?>" class="circled-bg" style="<?php echo $onclick; ?>">
<?php else: ?>
    <div class="circled-bg">
<?php endif; ?>

    <svg class="circled-bg_image">
      <use href="#<?php echo $bg_image; ?>" />
    </svg>
    <div class="circled-bg_content">
      <img src="<?php echo esc_url($icon['url']); ?>" alt="" />
      <h3><?php echo esc_html($title); ?></h3>
    </div>

<?php echo ($link) ? '</a>' : '</div>'; 