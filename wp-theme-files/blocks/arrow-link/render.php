<?php 
  $link = get_field('button_link');
  if(!$link){
    $link['url'] = '#';
    $link['target'] = '_self';
    $link['title'] = 'Arrow Link';
  }

  $target = ($link['target']) ? $link['target'] : '_self';

  $onclick = '';
  if(is_admin() || is_customize_preview()){
    $onclick = 'pointer-events:none;';
  }

  echo '<a href="' . esc_url($link['url']) . '"
            class="arrow-link"
            target="' . $target . '"
            style="' . $onclick . '">' .
          $link['title'] . 
          '<svg class="arrow-link_icon"><use href="#icon-link-arrow" /></svg>' .
        '</a>';