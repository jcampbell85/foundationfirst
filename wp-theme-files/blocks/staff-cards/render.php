<?php
use function FFV\create_staff_card;

$cards_layout = get_field('staff_cards_layout');
$cards_style = get_field('staff_cards_style');
if(!$cards_style){
  $cards_style = 'horizontal';
}
if($cards_layout == 'single-staff-card'){
  $staff_id = get_field('staff_card');

  if($staff_id){
    create_staff_card($staff_id, $cards_style);
  }
}
else if($cards_layout == 'staff-cards-category'){
  $staff_cats = get_field('staff_category');
  $staff_args = array(
    'post_type' => 'staff',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'tax_query' => array(
      array(
        'taxonomy' => 'staff_category',
        'field' => 'term_id',
        'terms' => $staff_cats
      )
    )
  );

  $staff = new WP_Query($staff_args);
  if($staff->have_posts()){
    echo '<div class="row same-height staff-cards">';
      while($staff->have_posts()){
        $staff->the_post();
        $staff_id = get_the_id();

        if($staff_id){
          if($cards_style == 'horizontal'){
            echo '<div class="col-md-6"><div class="p-3">';
              create_staff_card($staff_id, $cards_style);
            echo '</div></div>';
          }
          elseif($cards_style == 'vertical'){
            echo '<div class="col-md-6 col-lg-4"><div class="p-3">';
              create_staff_card($staff_id, $cards_style);
            echo '</div></div>';
          }
        }
      }
    echo '</div>';
    wp_reset_postdata();
  }
}