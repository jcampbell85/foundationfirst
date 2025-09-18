<?php
$resource_audience = get_field('resource_audience');
$resource_category = get_field('resource_category');

$resource_args = array(
  'post_type' => 'resource',
  'post_status' => 'publish',
  'posts_per_page' => -1,
  'tax_query' => array(
    'relation' => 'AND',
    array(
      'taxonomy' => 'resource_audience',
      'field' => 'term_id',
      'terms' => $resource_audience,
    ),
    array(
      'taxonomy' => 'resource_category',
      'field' => 'term_id',
      'terms' => $resource_category,
    ),
  ),
);

$resources = new WP_Query($resource_args);
if ($resources->have_posts()) : ?>
  <div class="resources">
    <?php while ($resources->have_posts()) : $resources->the_post(); ?>
      <?php
        $resource_id = get_the_ID();
        $resource_card_bg_color = get_field('resource_card_bg_color', $resource_id);
        if(!$resource_card_bg_color) {
          $resource_card_bg_color = '#ffffff';
        }

        $resource_link = '';
        $resource_caption = '';
        $file_or_url = get_field('resource_file_or_url', $resource_id);
        if ($file_or_url === 'file') {
          $resource_file = get_field('resource_file', $resource_id);
          $resource_link = $resource_file ? $resource_file['url'] : '';
          $resource_caption = $resource_file ? $resource_file['caption'] : '';
          $resource_file_id = $resource_file ? $resource_file['id'] : '';
          $resource_thumbnail_url = wp_get_attachment_image_url($resource_file_id, 'medium');
        } else {
          $resource_link = get_field('resource_url', $resource_id);
        }

        $resource_type = get_field('resource_type', $resource_id); // PDF, DOCX, website, etc.
        $resource_type_bg_color = get_field('resource_type_bg_color', $resource_id);
        if (!$resource_type_bg_color) {
          $resource_type_bg_color = '#f0f0f0'; // Default color
        }

        //$resource_thumbnail_url = '';
        $resource_thumbnail_alt = '';
        $resource_thumbnail = get_field('resource_thumbnail', $resource_id);
        if ($resource_thumbnail) {
          $resource_thumbnail_url = $resource_thumbnail['url'];
          $resource_thumbnail_alt = $resource_thumbnail['alt'];
        } 
        // else {
        //   $default_resource_thumbnail = get_field('default_resource_thumbnail', 'option');
        //   //$resource_thumbnail_url = $default_resource_thumbnail['url'];
        //   $resource_thumbnail_alt = $default_resource_thumbnail['alt'];
        // }
      ?>
      
      <div class="resource-card" style="background-color:<?php echo esc_attr($resource_card_bg_color); ?>;">
        <h4><?php the_title(); ?></h4>
        <a href="<?php echo esc_url($resource_link) ?>" class="resource-card_link">
          <img src="<?php echo esc_url($resource_thumbnail_url); ?>" alt="<?php echo esc_attr($resource_thumbnail_alt); ?>" class="resource-card_thumbnail" />
          <?php if($resource_type): ?>
            <span class="resource-card_type" style="background-color:<?php echo esc_attr($resource_type_bg_color); ?>"><?php echo esc_html($resource_type); ?></span>
          <?php endif; ?>
        </a>
        <?php if($resource_caption !== ''): ?>
          <span class="resource-card_caption">
            <?php echo esc_html($resource_caption); ?>
          </span>
        <?php endif; ?>
      </div>
    <?php endwhile; ?>
  </div>
<?php endif; wp_reset_postdata();