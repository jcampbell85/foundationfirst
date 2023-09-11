<?php 
/**
 * Template file to show search results
 * 
 * @notes
 *  get_search_form();
 *  $result = get_search_query();
 *  echo sprintf(esc_html__('Showing results for "%s"', 'cai'), $result);
 */
get_header(); ?>
<main id="main">
  <div class="container-fluid">
    <?php $keyword = get_search_query(); ?>
    <div style="margin-top:40px;margin-bottom:40px;">
      <?php get_search_form(); ?>
    </div>
    <h1>
      <?php
        printf(
          esc_html__('Showing results for "%s"', 'ffv'),
          '<em>' . $keyword . '</em>'
        );
      ?>
    </h1>
    <?php
      if(have_posts()){
        while(have_posts()){
          the_post();
          get_template_part('partials/content', 'post_summary');
        }
        get_template_part('partials/content', 'pagination');
      }
      else{
        get_template_part('partials/content', 'none');
      }
    ?>
  </div>
</main>
<?php get_footer();