<?php if(have_rows('table_of_contents')): ?>
  <?php
    $onclick = '';
    if(is_admin() || is_customize_preview()){
      $onclick = 'pointer-events:none;';
    }
  ?>
  <ul class="table-of-contents">
    <?php while(have_rows('table_of_contents')): the_row(); ?>
      <li>
        <a href="#<?php echo esc_attr(get_sub_field('anchor_id')); ?>" style="<?php echo $onclick; ?>">
          <?php echo esc_html(get_sub_field('title')); ?>
        </a>
      </li>
    <?php endwhile; ?>
  </ul>
<?php endif;