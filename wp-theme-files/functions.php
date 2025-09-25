<?php
namespace FFV;

if(!defined('ABSPATH')){ exit; }

switch(wp_get_environment_type()){
  case 'local':
  case 'development':
  case 'staging':
    if(current_user_can('manage_options')){
      //define('WP_DEBUG', true);
      add_action('wp_footer', __NAMESPACE__ . '\show_template');
    }
  break;

  case 'production':
  default:
    //hide acf Custom Fields menu item
    //add_filter('acf/settings/show_admin', '__return_false');
}

function show_template() {
	global $template;
  printf('<p style="font-size:12px;">%s</p>', $template);
}

/**
 * cache busting
 * Get theme version from style.css comments
 * 
 */
$theme = wp_get_theme();
define('THEME_VERSION', $theme->get('Version'));

/**
 * Use cdn jquery instead of WordPress'
 */
add_action('wp_enqueue_scripts', __NAMESPACE__ . '\jquery_cdn');
function jquery_cdn(){
  if(!is_admin()){
    wp_deregister_script('jquery');
    wp_register_script('jquery', 'https://code.jquery.com/jquery-3.7.0.min.js', false, null, true);
    wp_enqueue_script('jquery');
  }
}

/**
 * Adobe fonts javascript embed
 */
add_action('wp_head', __NAMESPACE__ . '\enqueue_adobe_fonts');
add_action('admin_head', __NAMESPACE__ . '\enqueue_adobe_fonts');
function enqueue_adobe_fonts(){ ?>
  <script>
    (function(d) {
      var config = {
        kitId: 'qkn2aur',
        scriptTimeout: 3000,
        async: true
      },
      h=d.documentElement,t=setTimeout(function(){h.className=h.className.replace(/\bwf-loading\b/g,"")+" wf-inactive";},config.scriptTimeout),tk=d.createElement("script"),f=false,s=d.getElementsByTagName("script")[0],a;h.className+=" wf-loading";tk.src='https://use.typekit.net/'+config.kitId+'.js';tk.async=true;tk.onload=tk.onreadystatechange=function(){a=this.readyState;if(f||a&&a!="complete"&&a!="loaded")return;f=true;clearTimeout(t);try{Typekit.load(config)}catch(e){}};s.parentNode.insertBefore(tk,s)
    })(document);
  </script> 
<?php }

/**
 * Enqueue scripts
 */
add_action('wp_enqueue_scripts', __NAMESPACE__ . '\enqueue_scripts');
function enqueue_scripts(){
  $handle = __NAMESPACE__ . '-scripts';

  wp_register_script(
    'bootstrap-scripts',
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js',
    array('jquery'),
    '5.3.1',
    true
  );

  wp_register_script(
    $handle,
    get_stylesheet_directory_uri() . '/js/custom-scripts.min.js',
    array('jquery', 'bootstrap-scripts'),
    THEME_VERSION,
    true
  );

  wp_register_script(
    'hero-slider-script',
    get_stylesheet_directory_uri() . '/blocks/hero-slider/script.js',
    array('jquery', $handle),
    THEME_VERSION,
    true
  );
  
  wp_register_script(
    'logo-slider-script',
    get_stylesheet_directory_uri() . '/blocks/logo-slider/script.js',
    array('jquery', $handle),
    THEME_VERSION,
    true
  );

  wp_register_script(
    'qtip-slider-script',
    get_stylesheet_directory_uri() . '/blocks/qtip-slider/script.js',
    array('jquery', $handle),
    THEME_VERSION,
    true
  );
  
  wp_register_script(
    'staff-script',
    get_stylesheet_directory_uri() . '/blocks/staff-cards/script.js',
    array('jquery', $handle),
    THEME_VERSION,
    true
  );

  wp_register_script(
    'tab-group-script',
    get_stylesheet_directory_uri() . '/blocks/tab-group/script.js',
    array('jquery', $handle),
    THEME_VERSION,
    true
  );

  wp_enqueue_script('bootstrap-scripts');
  wp_enqueue_script($handle);
}

/**
 * Enqueue block editor scripts
 */
add_action('enqueue_block_editor_assets', __NAMESPACE__ . '\enqueue_block_editor_scripts');
function enqueue_block_editor_scripts(){
  $handle = __NAMESPACE__ . '-editor-scripts';

  wp_register_script(
    'bootstrap-scripts',
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js',
    array('jquery'),
    '5..3.1',
    true
  );

  wp_register_script(
    $handle,
    get_template_directory_uri() . '/js/custom-scripts.min.js',
    array('wp-blocks', 'wp-element', 'wp-i18n', 'jquery', 'bootstrap-scripts'),
    THEME_VERSION,
    true
  );

  wp_register_script(
    'hero-slider-script',
    get_stylesheet_directory_uri() . '/blocks/hero-slider/script.js',
    array('jquery', $handle),
    THEME_VERSION,
    true
  );   

  wp_register_script(
    'logo-slider-script',
    get_stylesheet_directory_uri() . '/blocks/logo-slider/script.js',
    array('jquery', $handle),
    THEME_VERSION,
    true
  );

  wp_register_script(
    'qtip-slider-script',
    get_stylesheet_directory_uri() . '/blocks/qtip-slider/script.js',
    array('jquery', $handle),
    THEME_VERSION,
    true
  );

  wp_register_script(
    'resources-script',
    get_stylesheet_directory_uri() . '/blocks/resources/script.js',
    array('jquery', $handle),
    THEME_VERSION,
    true
  );
  
  wp_register_script(
    'staff-script',
    get_stylesheet_directory_uri() . '/blocks/staff-cards/script.js',
    array('jquery', $handle),
    THEME_VERSION,
    true
  );

  wp_register_script(
    'tab-group-script',
    get_stylesheet_directory_uri() . '/blocks/tab-group/script.js',
    array('jquery', $handle),
    THEME_VERSION,
    true
  );  
    
  wp_enqueue_script('bootstrap-scripts');
  wp_enqueue_script($handle);
}

/**
 * Add integrity check to cdn scripts
 */
add_filter('script_loader_tag', __NAMESPACE__ . '\add_script_meta', 10, 2);
function add_script_meta($tag, $handle){
  switch($handle){
    case 'bootstrap-scripts':
      $tag = str_replace('></script>', ' integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>', $tag);
      break;
  }

  return $tag;
}

/**
 * Enqueue styles
 * 
 * Order is set 8 so BootStrap loads before WordPress
 */
add_action('wp_enqueue_scripts', __NAMESPACE__ . '\enqueue_styles', 8);
function enqueue_styles(){
  $handle = __NAMESPACE__ . '-css';

  // wp_register_style(
  //   'google-fonts',
  //   'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap',
  //   array(),
  //   THEME_VERSION
  // );

  wp_register_style(
    $handle,
    get_stylesheet_directory_uri() . '/style.css',
    array(),
    THEME_VERSION
  );

  //wp_enqueue_style('google-fonts');
  wp_enqueue_style($handle);
}

/**
 * Setup theme options and support
 */
add_action('after_setup_theme', __NAMESPACE__ . '\theme_setup');
function theme_setup(){
  add_theme_support('post-thumbnails');
  //add_image_size( string $name, int $width, int $height, bool|array $crop = false )
  add_image_size('circle-card', 315, 315, true);
  add_image_size('staff-card', 500, 500, true);

  add_theme_support(
    'html5',
    array(
      'comment-form',
      'comment-list',
      'gallery',
      'caption',
      'style',
      'script',
      'navigation-widgets'
    )
  );

  add_theme_support('editor-styles');
  add_theme_support('wp-block-styles');
  add_theme_support('responsive-embeds');
  add_theme_support('align-wide');
  add_theme_support('custom-line-height');
  add_theme_support('custom-spacing');

  add_editor_style('editor.css');

  /**
   * Register Navs
   */
  register_nav_menus(array(
    'header-nav' => 'Header Navigation',
    'footer-nav' => 'Footer Navigation',
  ));

  load_theme_textdomain('ffv', get_stylesheet_directory_uri() . '/languages');
}

/**
 * required files
 */
require_once dirname(__FILE__) . '/includes/class-wp-bootstrap-navwalker.php';
require_once dirname(__FILE__) . '/includes/ffv-fallback-menus.php';
require_once dirname(__FILE__) . '/includes/ffv-custom-post-types.php';
require_once dirname(__FILE__) . '/includes/ffv-blocks.php';
require_once dirname(__FILE__) . '/includes/ffv-options-pages.php';
require_once dirname(__FILE__) . '/includes/ffv-widgets.php';
require_once dirname(__FILE__) . '/includes/ffv-register-shortcodes.php';

/**
 * Register Custom Post Types
 * 
 * @param string $post_type Post Type
 * @param string $plural Plural Label
 * @param string $single Single Label
 * @param string $menu_icon Default is dashicons-admin-post
 * @param array $options Post Type Arguments
 */
add_action('init', __NAMESPACE__ . '\register_post_types');
function register_post_types(){
  cpts\create_post_type(
    'service',
    esc_html__('Services', 'ffv'),
    esc_html__('Service', 'ffv'),
    'dashicons-hammer'
  );

  cpts\create_post_type(
    'staff',
    esc_html__('Staff', 'ffv'),
    esc_html__('Staff', 'ffv'),
    'dashicons-groups',
    array(
      'supports' => array(
        'title',
        'custom-fields',
        'revisions',
      )
    )
  );

  cpts\create_post_type(
    'resource',
    esc_html__('Resources', 'ffv'),
    esc_html__('Resources', 'ffv'),
    'dashicons-sos',
    array(
      'supports' => array(
        'title',
        'custom-fields',
        'revisions',
        'thumbnail',
        'editor'
      )
    )
  );
}

/**
 * Register Taxonomies
 * 
 * @param string $taxonomy Taxonomy
 * @param string $plural Plural Label
 * @param string $single Single Label
 * @param string $post_type Post Type for Taxonomy
 * @param boolean $hierarchical Default is true
 * @param array $options Taxonomy arguments
 */
add_action('init', __NAMESPACE__ . '\register_taxonomies');
function register_taxonomies(){
  cpts\create_taxonomy(
    'service_category',
    esc_html__('Service Categories', 'ffv'),
    esc_html__('Service Category', 'ffv'),
    'service'
  );

  cpts\create_taxonomy(
    'staff_category',
    esc_html__('Staff Categories', 'ffv'),
    esc_html__('Staff Category', 'ffv'),
    'staff'
  );

  // cpts\create_taxonomy(
  //   'resource_area',
  //   esc_html__('Areas', 'ffv'),
  //   esc_html__('Area', 'ffv'),
  //   'resource'
  // );

  cpts\create_taxonomy(
    'resource_audience',
    esc_html__('Audiences', 'ffv'),
    esc_html__('Audience', 'ffv'),
    'resource'
  );

  cpts\create_taxonomy(
    'resource_category',
    esc_html__('Categories', 'ffv'),
    esc_html__('Category', 'ffv'),
    'resource'
  );
}

/**
 * Create acf options pages
 */
add_action('acf/init', __NAMESPACE__ . '\options_pages\create_options_pages');

/**
 * Register Widgets
 */
//add_action('widgets_init', __NAMESPACE__ . '\widgets\register_widgets');

/**
 * Register Shortcodes
 */
//add_action('init', __NAMESPACE__ . '\shortcodes\register_shortcode');

/**
 * Add reusable blocks menu item
 */
add_action('admin_menu', __NAMESPACE__ . '\reusable_blocks_admin_menu');
function reusable_blocks_admin_menu(){
  add_menu_page(
    esc_html__('Reusable Blocks', 'ffv'),
    esc_html__('Reusable Blocks', 'ffv'),
    'edit_posts',
    'edit.php?post_type=wp_block',
    '',
    'dashicons-editor-table',
    22
  );
}

/**
 * Custom login logo
 */
add_action('login_enqueue_scripts', __NAMESPACE__ . '\login_logo');
function login_logo(){
  $image_width = '590';
  $image_height = '123';
  $image_url = get_stylesheet_directory_uri() . '/images/logo.png'; ?>

  <style>
	  #login{
      width: auto !important;
		  max-width: <?php echo ((int)$image_width > 320) ? $image_width : '320'; ?>px !important;
	  }
    #login h1 a, 
    .login h1 a{
      background-image: url(<?php echo $image_url; ?>);
      height: <?php echo $image_height; ?>px;
      width: <?php echo $image_width; ?>px;
      background-size: contain;
      background-repeat: no-repeat;
      padding-bottom: 30px;
    }
  </style>
<?php }

/**
 * Custom login logo link
 */
add_filter('login_headerurl', __NAMESPACE__ . '\login_headerurl');
function login_headerurl($url){
  return home_url();
}

/**
 * Show svg sprite in editor
 */
add_action('admin_footer', __NAMESPACE__ . '\add_svg_sprite_to_editor');
function add_svg_sprite_to_editor(){
  get_template_part('partials/sprites.svg');
}

function create_staff_card($staff_id, $style){
  $args['staff_card_name'] = get_the_title($staff_id);

  $staff_card_title = get_field('staff_title', $staff_id);
  $args['staff_card_title'] = ($staff_card_title) ? $staff_card_title : '';

  $staff_card_position = get_field('staff_position', $staff_id);
  $args['staff_card_position'] = ($staff_card_position) ? $staff_card_position : '';

  $staff_card_email = get_field('staff_email', $staff_id);
  $args['staff_card_email'] = ($staff_card_email) ? $staff_card_email : '';

  $args['staff_card_style'] = $style;

  $staff_image = get_field('staff_image', $staff_id);
  if(!$staff_image){
    $staff_image = get_field('staff_default_image', 'option');
  }

  $args['staff_card_image_url'] = $staff_image['sizes']['staff-card'];
  $args['staff_card_image_alt'] = $staff_image['alt'];

  $staff_card_bio = get_field('staff_bio', $staff_id);
  $args['staff_card_bio'] = ($staff_card_bio) ? $staff_card_bio : '';

  get_template_part('partials/content', 'staff_card', $args);
}

/**
 * Add theme colors to acf color picker
 */
add_action('acf/input/admin_footer', __NAMESPACE__ . '\add_acf_color_palette');
function add_acf_color_palette(){ ?>
  <script>
    (function($){
      acf.add_filter('color_picker_args', function($args, $field){
        const $settings = wp.data.select('core/editor').getEditorSettings();
        let $colors = $settings.colors.map(x => x.color);

        $args.palettes = $colors;
        return $args;
      });
    })(jQuery);
  </script>
<?php }