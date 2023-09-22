<div class="staff-card">
  <h3 class="staff-card_name">
    <?php echo esc_html($args['staff_card_name']); ?>
    <?php 
      if($args['staff_card_title'] !== ''){
        echo ', <span class="staff-card_title">' . esc_html($args['staff_card_title']) . '</span>';
      }
    ?>
  </h3>
  <p class="staff-card_position"><?php echo esc_html($args['staff_card_position']); ?></p>
  <?php
    if($args['staff_card_email'] !== ''){
      echo '<a href="' . esc_url('mailto:' . $args['staff_card_email']) . '" class="staff-card_email">';
        echo '<svg class="staff-card_email-icon"><use href="#icon-email" /></svg>';
      echo '</a>';
    }
  ?>
</div>