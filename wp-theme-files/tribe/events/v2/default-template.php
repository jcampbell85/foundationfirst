<?php
/**
 * View: Default Template for Events
 *
 * Override this template in your own theme by creating a file at:
 * [your-theme]/tribe/events/v2/default-template.php
 *
 * See more documentation about our views templating system.
 *
 * @link http://evnt.is/1aiy
 *
 * @version 5.0.0
 */

use Tribe\Events\Views\V2\Template_Bootstrap;

get_header(); ?>

<?php if(is_post_type_archive('tribe_events')): ?>
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-8 col-lg-6">
        <div class="events-calendar-intro" style="margin-top:40px;">
          <?php the_field('events_calendar_intro', 'option'); ?>
          <?php 
            if(have_rows('events_calendar_intro_buttons', 'option')){
              while(have_rows('events_calendar_intro_buttons', 'option')){
                the_row();
                $link = get_sub_field('button_link');
                echo '<a href="' . esc_url($link['url']) . '" class="btn-main">';
                  echo esc_html($link['title']); 
                echo '</a>';
              }
            }
          ?>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>

<?php
echo tribe( Template_Bootstrap::class )->get_view_html();

get_footer();