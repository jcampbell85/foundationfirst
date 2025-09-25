  <footer id="footer">
    <?php
      $show_links = get_field('show_footer_contact_links');
      if($show_links || is_search() || is_post_type_archive('tribe_events')): ?>
        <?php if(have_rows('footer_contact_links', 'option')): ?>
          <div class="footer-contact-links">
            <div class="container-fluid">
              <?php the_field('footer_contact_links_intro', 'option'); ?>
              <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 same-height">
                <?php while(have_rows('footer_contact_links', 'option')): the_row(); ?>
                  <div class="col">
                    <div class="p-3">
                      <?php
                        $contact_link_bg = get_sub_field('contact_link_background_image');
                        $contact_link_bg_style = '';
                        if($contact_link_bg){
                          $contact_link_bg_style = 'background-image:url(' . esc_url($contact_link_bg['url']) . ');';
                        }
                        $contact_link_icon = get_sub_field('contact_link_icon');

                        $contact_link_title = get_sub_field('contact_link_title');
                        $contact_location = urlencode($contact_link_title);
                        $contact_link = add_query_arg('location', $contact_location, home_url('contact-' . $contact_location));
                      ?>
                      <a href="<?php echo esc_url($contact_link); ?>" class="contact-location" style="<?php echo $contact_link_bg_style; ?>">
                        <?php if($contact_link_icon): ?>
                          <img src="<?php echo esc_url($contact_link_icon['url']); ?>" alt="<?php echo esc_attr($contact_link_icon['alt']); ?>" />
                        <?php endif; ?>
                        <h3><?php echo esc_html($contact_link_title); ?></h3>
                        <p><?php the_sub_field('contact_link_description'); ?></p>
                      </a>
                    </div>
                  </div>
                <?php endwhile; ?>
              </div>
            </div>
          </div>
        <?php endif; ?>
    <?php endif; ?>

    <?php
      $newsletter_signup_bg = get_field('newsletter_signup_form_background', 'option');
      $newsletter_signup_bg_style = '';
      if($newsletter_signup_bg){
        $newsletter_signup_bg_style = 'background-image:url(' . esc_url($newsletter_signup_bg['url']) . ');';
      }
    ?>
    <div class="newsletter-nav<?php if($show_links || is_search() || is_post_type_archive('tribe_events')){ echo ' pt-220'; } ?>" style="<?php echo $newsletter_signup_bg_style; ?>">
      <div class="container-fluid">
        <div class="newsletter-form">
          <?php the_field('newsletter_signup_intro', 'option'); ?>
          <?php echo do_shortcode(get_field('newsletter_signup_form_shortcode', 'option')); ?>
        </div>

        <div style="height:40px;"></div>

        <?php
          $footer_nav_args = array(
            'theme_location' => 'footer-nav',
            'menu' => '',
            'container' => '',
            'container_id' => '',
            'container_class' => '',
            'menu_id' => 'footer-nav',
            'menu_class' => 'nav justify-content-center',
            'echo' => true,
            'fallback_cb' => 'ffv_footer_fallback_menu',
            'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
            'depth' => 1,
            'walker' => new bootstrap_5_wp_nav_menu_walker()
          );
          wp_nav_menu($footer_nav_args);
        ?>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="container-fluid">
        <div class="copyright-social">
          <div class="row">
            <div class="col-md-4 order-md-3">
              <div class="social justify-content-center justify-content-md-end">
                <?php get_template_part('partials/social_links'); ?>
              </div>
            </div>
            <div class="col-md-4 order-md-1 text-center text-md-start">
              <p>&copy;<?php echo date('Y'); ?> <?php echo esc_html(bloginfo('name')); ?></p>
              <?php echo apply_filters('the_content', get_field('extra_footer_links', 'option')); ?>
            </div>
            <div class="col-md-4 order-md-2 text-center">
              <p style="margin-bottom:10px;">website powered by <a href="https://staffordtechnologies.net" target="_blank">Stafford Technologies</a></p>
				      <p><a href="/privacy-policy" target="_blank"><?php echo esc_html__('Privacy Policy', 'ffv'); ?></a>&nbsp;|&nbsp;<a href="/terms-of-service" target="_blank"><?php echo esc_html__('Terms of Service', 'ffv'); ?></a>&nbsp;|&nbsp;<a href="/cookie-policy" target="_blank"><?php echo esc_html__('Cookie Policy', 'ffv'); ?></a>&nbsp;|&nbsp;<a href="/disclaimer" target="_blank"><?php echo esc_html__('Disclaimer', 'ffv'); ?></a></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <?php
    if(has_block('ffv/staff-cards')){
      get_template_part('partials/modal', 'staff');
    }
  ?>
  <?php get_template_part('partials/sprites.svg'); ?>
  <?php wp_footer(); ?>
</body>
</html>