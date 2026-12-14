<?php
// Module: learning-design
if (!defined('ABSPATH')) exit;
add_action('after_setup_theme', function(){

 require __DIR__.'/inc/customizer-options.php';
 require __DIR__.'/inc/styles.php';
 require __DIR__.'/main.php';
}, 5);
add_action('customize_register', function($c){
 if (!function_exists('nvs_forge_design_extensions_remove_credits')) return;
 $c->add_setting('ep_hide_credits',array('default'=>true,'sanitize_callback'=>function($v){return (bool)$v;}));
 if (!$c->get_section('footer')) $c->add_section('ep_footer',array('title'=>'NVS Learning Essentials'));
 $c->add_control('ep_hide_credits',array('label'=>'Hide theme footer credits','type'=>'checkbox','section'=>$c->get_section('footer')?'footer':'ep_footer'));
});

// Validate scalar color values without passing arrays to WordPress's sanitizer.
function nvs_forge_safe_brand_color( $value, $fallback ) {
 return is_string( $value ) ? ( sanitize_hex_color( $value ) ?: $fallback ) : $fallback;
}

// Shared brand presets; independent of the optional frontend palette override.
function nvs_forge_brand_presets() {
 $fields = array(
  'navy' => array( __( 'Primary', 'nvs-forge-learning' ), '#102536' ),
  'orange' => array( __( 'Accent', 'nvs-forge-learning' ), '#E66A00' ),
  'gold' => array( __( 'Highlight', 'nvs-forge-learning' ), '#FFB000' ),
  'teal' => array( __( 'Teal', 'nvs-forge-learning' ), '#007F83' ),
  'light-gray' => array( __( 'Secondary background', 'nvs-forge-learning' ), '#F5F7F9' ),
  'white' => array( __( 'White', 'nvs-forge-learning' ), '#FFFFFF' ),
 );
 $palette = array();
 foreach ( $fields as $key => $field ) {
  $id = 'orange' === $key ? 'accent_color' : 'nvs_design_' . $key;
  $palette[] = array( 'id' => $id, 'slug' => 'nvs-brand-' . $key, 'name' => $field[0], 'color' => nvs_forge_safe_brand_color( get_theme_mod( $id, $field[1] ), $field[1] ), 'fallback' => $field[1] );
 }
 foreach ( array(
  'heading_color' => array( __( 'Heading', 'nvs-forge-learning' ), '#2d2d2d' ),
  'text_color' => array( __( 'Body text', 'nvs-forge-learning' ), '#626262' ),
  'secondary_text_color' => array( __( 'Secondary text', 'nvs-forge-learning' ), '#828282' ),
 ) as $id => $field ) {
  $palette[] = array( 'id' => $id, 'slug' => 'nvs-brand-' . str_replace( '_', '-', $id ), 'name' => $field[0], 'color' => nvs_forge_safe_brand_color( get_theme_mod( $id, $field[1] ), $field[1] ), 'fallback' => $field[1] );
 }
 return $palette;
}
add_action( 'after_setup_theme', function() {
 $palette = array();
 foreach ( nvs_forge_brand_presets() as $entry ) {
  $palette[] = array( 'name' => $entry['name'], 'slug' => $entry['slug'], 'color' => $entry['color'] );
 }
 add_theme_support( 'editor-color-palette', $palette );
}, 100 );
add_action( 'customize_controls_enqueue_scripts', function() {
 wp_enqueue_script( 'ep-nvs-learning-palette', get_template_directory_uri() . '/inc/learning-design/palette.js', array( 'customize-controls', 'wp-color-picker' ), NVS_LEARNING_THEME_VERSION, true );
 wp_localize_script( 'ep-nvs-learning-palette', 'nvsForgeBrandPresets', array( 'colors' => nvs_forge_brand_presets(), 'label' => __( 'Set color to %s', 'nvs-forge-learning' ) ) );
});

// Keep the original accent setting for theme and plugin compatibility.
function nvs_forge_accent_fallback( $value ) {
 // WordPress may request an array root while registering multidimensional settings.
 if ( is_array( $value ) ) {
  return $value;
 }
 return nvs_forge_safe_brand_color( $value, '#E66A00' );
}
add_filter( 'theme_mod_accent_color', 'nvs_forge_accent_fallback' );
// Prefer an explicitly saved legacy accent; otherwise inherit the former brand accent.
add_action( 'after_setup_theme', function() {
 $mods = get_theme_mods();
 if ( ! isset( $mods['accent_color'] ) && ! empty( $mods['nvs_design_orange'] ) ) {
  $legacy = nvs_forge_safe_brand_color( $mods['nvs_design_orange'], '' );
  if ( $legacy ) add_filter( 'theme_mod_accent_color', function( $value ) use ( $legacy ) { return is_array( $value ) ? $value : $legacy; }, 5 );
 }
}, 1 );
