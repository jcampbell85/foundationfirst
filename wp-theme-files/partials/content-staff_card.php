<?php
  $card_style = 'staff-card';
  if($args['staff_card_style'] == 'horizontal'){
    $card_style = 'staff-card staff-card_horizontal';
  }
  elseif($args['staff_card_style'] == 'vertical'){
    $card_style = 'staff-card staff-card_vertical';
  }
?>
<div class="<?php echo $card_style; ?>">
  <?php if(!empty($args['staff_card_image_url'])): ?>
    <img src="<?php echo esc_url($args['staff_card_image_url']); ?>" alt="<?php echo esc_attr($args['staff_card_image_alt']); ?>" />
  <?php endif; ?>
  <div class="staff-card_content">
    <h3 class="staff-card_name">
      <?php //echo esc_html($args['staff_card_name']); ?>
      <?php 
        if($args['staff_card_title'] !== ''){
          echo esc_html($args['staff_card_name']) . ', <span class="staff-card_title">' . esc_html($args['staff_card_title']) . '</span>';
        }
        else{
          echo esc_html($args['staff_card_name']);
        }
      ?>
    </h3>
    <p class="staff-card_position"><?php echo esc_html($args['staff_card_position']); ?></p>
    <?php if($args['staff_card_bio'] !== ''): ?>
      <button type="button" 
          class="staff-card_bio"
          data-bs-toggle="modal"
          data-bs-target="#staff-modal"
          data-staff_name="<?php echo esc_attr($args['staff_card_name']); ?>"
          data-staff_title="<?php echo esc_attr($args['staff_card_title']); ?>"
          data-staff_position="<?php echo esc_attr($args['staff_card_position']); ?>"
          data-staff_image="<?php echo esc_attr($args['staff_card_image_url']); ?>"
          data-staff_email="<?php echo esc_attr($args['staff_card_email']); ?>"
          data-staff_bio="<?php echo esc_attr($args['staff_card_bio']); ?>">
        <svg class="staff-card_bio-icon">
          <use href="#icon-staff-card" />
        </svg>
      </button>
    <?php endif; ?>
    <?php
      if($args['staff_card_email'] !== ''){
        echo '<a href="' . esc_url('mailto:' . $args['staff_card_email']) . '" class="staff-card_email">';
          echo '<svg class="staff-card_email-icon"><use href="#icon-email" /></svg>';
        echo '</a>';
      }
    ?>
  </div>
</div>