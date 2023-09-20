<?php
  $link = get_field('circle_card_link');
  $image = get_field('circle_card_image');
  $title = get_field('circle_card_title');

  $onclick = '';
  if(is_admin() || is_customize_preview()){
    $onclick = 'pointer-events:none;';
  }
?>
<?php if($link): ?>
  <a href="<?php echo esc_url($link['url']); ?>" class="circle-card" style="<?php echo $onclick; ?>">
<?php else: ?>
  <div class="circle-card">
<?php endif; ?>
  <img src="<?php echo esc_url($image['sizes']['circle-card']); ?>" alt="" />
  <h3><?php echo esc_html($title); ?></h3>
<?php echo ($link) ? '</a>' : '</div>';