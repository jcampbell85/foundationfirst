<?php
  if(have_rows('header_quick_links', 'option')){
    while(have_rows('header_quick_links', 'option')){
      the_row();
      $link = get_sub_field('quick_link');
      if($link){
        echo '<a href="' . esc_url($link['url']) . '" class="btn-main">' . esc_html($link['title']) . '</a>';
      }
    }
  }
?>
<a href="<?php echo esc_url(home_url('search-page')); ?>" class="btn-search">
  <svg class="btn-search-icon">
    <use href="#icon-search" />
  </svg>
  <span class="visually-hidden"><?php echo esc_html__('Search', 'ffv'); ?></span>
</a>