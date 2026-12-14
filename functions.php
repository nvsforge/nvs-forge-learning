<?php
/**
 * NVS Learning functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package nvsLearning
 * @license GPL 2.0 
 */

define( 'NVS_LEARNING_THEME_VERSION', '1.0.45' );
define( 'NVS_LEARNING_THEME_JS_PREFIX', defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min' );
define( 'NVS_LEARNING_THEME_CSS_PREFIX', '.min' );

if ( ! function_exists( 'nvs_forge_setup' ) ) :
/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function nvs_forge_setup() {
	/*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 * If you're building a theme based on NVS Learning, use a find and replace
	 * to change 'nvs-forge-learning' to the name of your theme in all the template files.
	 */
	load_theme_textdomain( 'nvs-forge-learning', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
	 * Let WordPress manage the document title.
	 * By adding theme support, we declare that this theme does not use a
	 * hard-coded <title> tag in the document head, and expect WordPress to
	 * provide it for us.
	 */
	add_theme_support( 'title-tag' );

	/*
	 * Enable support for Block Editor Wide Alignment.
	 *
	 * @link https://developer.wordpress.org/block-editor/developers/themes/theme-support/#wide-alignment
	 */
	add_theme_support( 'align-wide' );

	/*
	 * Enable support for Post Thumbnails on posts and pages.
	 *
	 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	 */
	add_theme_support( 'post-thumbnails' );

	// Custom image sizes.
	add_image_size( 'nvs-learning-247x164-crop', 247, 163, true );
	add_image_size( 'nvs-learning-354x234-crop', 354, 234, true );
	add_image_size( 'nvs-learning-720x480-crop', 720, 480, true );

	/*
	 * Enable support for the custom logo.
	 */
	add_theme_support( 'custom-logo' );

	// This theme uses wp_nav_menu() in two locations.
	register_nav_menus( array(
		'menu-1' => esc_html__( 'Header Menu', 'nvs-forge-learning' ),
		'menu-2' => esc_html__( 'Footer Menu', 'nvs-forge-learning' )
	) );

	/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
	add_theme_support( 'html5', array(
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
	) );

	/*
	 * Enable support for Post Formats.
	 * @link https://developer.wordpress.org/themes/functionality/post-formats/
	 */
	add_theme_support( 'post-formats', array(
		'gallery',
		'image',
		'video',
	) );

	// Setup the WordPress core custom background feature.
	add_theme_support( 'custom-background', apply_filters( 'nvs_forge_custom_background_args', array(
		'default-color' => 'ffffff',
		'default-image' => '',
	) ) );

	/*
	 * Enable support for Gutenberg Editor Styles.
	 * https://wordpress.org/gutenberg/handbook/extensibility/theme-support/#editor-styles
	 */
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_editor_style( 'style-editor.css' );

	// Disable WP 5.8+ Widget Area.
	if ( apply_filters( 'nvs_forge_disable_new_widget_area', true ) ) {
		remove_theme_support( 'widgets-block-editor' );
	}

}
endif;
// nvs_forge_setup
add_action( 'after_setup_theme', 'nvs_forge_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function nvs_forge_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'nvs_forge_content_width', 1140 );
}
add_action( 'after_setup_theme', 'nvs_forge_content_width', 0 );

/**
 * Add the viewport tag.
 */
function nvs_forge_viewport_tag() { ?>
	<meta name="viewport" content="width=device-width, initial-scale=1">
<?php }
add_action( 'wp_head', 'nvs_forge_viewport_tag' );

/**
 * Register widget areas.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function nvs_forge_widgets_init() {
	register_sidebar( array(
		'name'          => esc_html__( 'Sidebar', 'nvs-forge-learning' ),
		'id'            => 'sidebar-main',
		'description'   => esc_html__( 'Displays on posts and pages that use the default template.', 'nvs-forge-learning' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget'  => '</aside>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
	register_sidebar( array(
		'name'          => esc_html__( 'Footer', 'nvs-forge-learning' ),
		'id'            => 'sidebar-footer',
		'description'   => esc_html__( 'A column will be automatically assigned to each widget inserted.', 'nvs-forge-learning' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget'  => '</aside>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
	if ( function_exists( 'is_woocommerce' ) ) {
		register_sidebar( array(
			'name'          => esc_html__( 'Shop Sidebar', 'nvs-forge-learning' ),
			'id'            => 'sidebar-shop',
			'description'   => esc_html__( 'Displays on WooCommerce pages.', 'nvs-forge-learning' ),
			'before_widget' => '<aside id="%1$s" class="widget %2$s">',
			'after_widget'  => '</aside>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		) );
	}
}
add_action( 'widgets_init', 'nvs_forge_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function nvs_forge_scripts() {

	// Theme stylesheet.
	wp_enqueue_style( 'nvs-learning-style', get_template_directory_uri() . '/style' . NVS_LEARNING_THEME_CSS_PREFIX . '.css', array(), NVS_LEARNING_THEME_VERSION );

	// FitVids.
	wp_enqueue_script( 'jquery-fitvids', get_template_directory_uri() . '/js/jquery.fitvids' . NVS_LEARNING_THEME_JS_PREFIX . '.js', array( 'jquery' ), '1.1', true );

	// Flexslider.
	wp_register_script( 'jquery-flexslider', get_template_directory_uri() . '/js/jquery.flexslider' . NVS_LEARNING_THEME_JS_PREFIX . '.js', array( 'jquery' ), '2.6.3', true );

	if ( is_home() && nvs_forge_has_featured_posts() ) {
		wp_enqueue_script( 'jquery-flexslider' );
	}

	// Theme JavaScript.
	wp_enqueue_script( 'nvs-learning-script', get_template_directory_uri() . '/js/jquery.theme.js', array( 'jquery', 'jquery-fitvids' ), NVS_LEARNING_THEME_VERSION, true );

	// Mobile Menu Collapse and Sticky Logo Scaling localisation.
	$logo_sticky_scale = apply_filters( 'nvs_forge_logo_sticky_scale', 0.775 );
	wp_localize_script( 'nvs-learning-script', 'nvsLearning', array(
		'submenuLabel' => __( 'Toggle submenu', 'nvs-forge-learning' ),
		'collapse' => get_theme_mod( 'mobile_menu_collapse', 768 ),
		'logoScale' => is_numeric( $logo_sticky_scale ) ? $logo_sticky_scale : 0.775,
	) );

	// Theme icons.
	wp_enqueue_style( 'nvs-learning-icons', get_template_directory_uri() . '/css/nvs-learning-icons' . NVS_LEARNING_THEME_CSS_PREFIX . '.css', array(), NVS_LEARNING_THEME_VERSION );

	// Comment reply.
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}


}
add_action( 'wp_enqueue_scripts', 'nvs_forge_scripts' );

/**
 * Enqueue FlexSlider.
 */
function nvs_forge_enqueue_flexslider() {
	wp_enqueue_script( 'jquery-flexslider' );
}

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer-library/customizer-library.php';
require get_template_directory() . '/inc/customizer-options.php';
require get_template_directory() . '/inc/styles.php';
require get_template_directory() . '/inc/mods.php';

/**
 * NVS Forge Extras.
 */
require get_template_directory() . '/inc/extras/extras.php';
require get_template_directory() . '/inc/extras-options.php';

/**
 * Recommended plugins.
 */


/**
 * Custom template tags.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Custom functions that act independently of the theme templates.
 */
require get_template_directory() . '/inc/extras.php';

/**
 * Jetpack compatibility.
 */
if ( class_exists( 'Jetpack' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Page Builder by SiteOrigin compatibility.
 */
if ( defined( 'SITEORIGIN_PANELS_VERSION' ) ) {
	require get_template_directory() . '/inc/siteorigin-panels.php';
}

/**
 * Deprecated functions.
 */
require get_template_directory() . '/inc/deprecated.php';

/**
 * WooCommerce compatibility.
 */
if ( function_exists( 'is_woocommerce' ) ) {
	require get_template_directory() . '/woocommerce/functions.php';
}

/* IMPORTANT NOTICE: Please don't edit this file; any changes made here will be lost during the theme update process. 
If you need to add custom functions, use the Code Snippets plugin (https://wordpress.org/plugins/code-snippets/) or a child theme. */



/**
 * Enqueue theme scripts and styles.
 */
function nvs_forge_theme_scripts() {

	// Child theme stylesheet.
	wp_enqueue_style( 'nvs-forge-learning', get_template_directory_uri() . '/assets/css/nvs-custom.css', array( 'nvs-learning-style' ), NVS_LEARNING_THEME_VERSION );

}
add_action( 'wp_enqueue_scripts', 'nvs_forge_theme_scripts', 8 );

require_once __DIR__ . "/inc/learning-design/module.php";


/** Load website defaults after normal theme and plugin styles. */
function nvs_forge_theme_defaults() {
 wp_enqueue_style( 'nvs-forge-defaults', get_template_directory_uri() . '/assets/css/defaults.css', array( 'nvs-forge-learning' ), NVS_LEARNING_THEME_VERSION );
}
add_action( 'wp_enqueue_scripts', 'nvs_forge_theme_defaults', 100 );

require_once __DIR__ . "/inc/header/module.php";

require_once __DIR__ . "/inc/design/module.php";

require_once __DIR__ . "/inc/design/buttons.php";

require_once __DIR__ . "/inc/woocommerce/shop.php";

require_once __DIR__ . '/inc/design/forms.php';



require_once __DIR__ . "/inc/woocommerce/layout.php";

require_once __DIR__ . "/inc/woocommerce/account.php";

require_once __DIR__ . "/inc/footer/module.php";

require_once __DIR__ . "/inc/design/typography.php";
require_once __DIR__ . "/inc/customizer-consolidation.php";

// Copy previous theme settings without deleting the source.
add_action('after_switch_theme', function(){
 if (get_theme_mod('nvs_forge_migrated_105', false)) return;
 if (get_option('theme_mods_nvs-forge-learning-for-wordpress-theme', false) === false && get_theme_mods()) return;
 foreach (array('nvs-forge-learning-for-wordpress-theme','nvs-forge-polestar-child','polestar') as $old) {
  $mods = get_option('theme_mods_'.$old, false);
  if (is_array($mods) && $mods) { foreach ($mods as $key=>$value) { if ($key !== 'sidebars_widgets') set_theme_mod($key,$value); } set_theme_mod('nvs_forge_migrated_105', true); break; }
 }
});

/** Register the theme pattern category. Pattern files are discovered by WordPress. */
function nvs_forge_register_pattern_category() {
	register_block_pattern_category( 'nvs-forge-patterns', array( 'label' => __( 'NVS Forge Patterns', 'nvs-forge-learning' ) ) );
}
add_action( 'init', 'nvs_forge_register_pattern_category', 9 );

require_once __DIR__ . '/inc/block-styles.php';

require_once __DIR__ . "/inc/custom-header.php";

require_once __DIR__ . "/inc/social.php";
