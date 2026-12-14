<?php
/** Optional native block styles. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
function nvs_forge_register_block_styles() {
	register_block_style( 'core/button', array( 'name' => 'nvs-forge-rounded', 'label' => __( 'Rounded', 'nvs-forge-learning' ) ) );
	register_block_style( 'core/button', array( 'name' => 'nvs-forge-pill', 'label' => __( 'Pill', 'nvs-forge-learning' ) ) );
	register_block_style( 'core/button', array( 'name' => 'nvs-forge-accent', 'label' => __( 'Accent', 'nvs-forge-learning' ) ) );
	register_block_style( 'core/group', array( 'name' => 'nvs-forge-card', 'label' => __( 'Card', 'nvs-forge-learning' ) ) );
	register_block_style( 'core/group', array( 'name' => 'nvs-forge-elevated-card', 'label' => __( 'Elevated Card', 'nvs-forge-learning' ) ) );
	register_block_style( 'core/group', array( 'name' => 'nvs-forge-bordered', 'label' => __( 'Bordered', 'nvs-forge-learning' ) ) );
	register_block_style( 'core/heading', array( 'name' => 'nvs-forge-accent-underline', 'label' => __( 'Accent Underline', 'nvs-forge-learning' ) ) );
	register_block_style( 'core/heading', array( 'name' => 'nvs-forge-left-accent', 'label' => __( 'Left Accent', 'nvs-forge-learning' ) ) );
	register_block_style( 'core/quote', array( 'name' => 'nvs-forge-modern', 'label' => __( 'Modern', 'nvs-forge-learning' ) ) );
	register_block_style( 'core/quote', array( 'name' => 'nvs-forge-highlighted', 'label' => __( 'Highlighted', 'nvs-forge-learning' ) ) );
	register_block_style( 'core/table', array( 'name' => 'nvs-forge-modern', 'label' => __( 'Modern', 'nvs-forge-learning' ) ) );
	register_block_style( 'core/table', array( 'name' => 'nvs-forge-bordered', 'label' => __( 'Bordered', 'nvs-forge-learning' ) ) );
	register_block_style( 'core/table', array( 'name' => 'nvs-forge-striped', 'label' => __( 'Striped', 'nvs-forge-learning' ) ) );
	register_block_style( 'core/image', array( 'name' => 'nvs-forge-rounded', 'label' => __( 'Rounded', 'nvs-forge-learning' ) ) );
	register_block_style( 'core/image', array( 'name' => 'nvs-forge-shadow', 'label' => __( 'Shadow', 'nvs-forge-learning' ) ) );
	register_block_style( 'core/separator', array( 'name' => 'nvs-forge-accent', 'label' => __( 'Accent', 'nvs-forge-learning' ) ) );
	register_block_style( 'core/separator', array( 'name' => 'nvs-forge-gradient', 'label' => __( 'Gradient', 'nvs-forge-learning' ) ) );
	register_block_style( 'core/details', array( 'name' => 'nvs-forge-card', 'label' => __( 'Card', 'nvs-forge-learning' ) ) );
	register_block_style( 'core/details', array( 'name' => 'nvs-forge-bordered', 'label' => __( 'Bordered', 'nvs-forge-learning' ) ) );
	register_block_style( 'core/list', array( 'name' => 'nvs-forge-checkmark', 'label' => __( 'Checkmark', 'nvs-forge-learning' ) ) );
	register_block_style( 'core/list', array( 'name' => 'nvs-forge-accent-bullets', 'label' => __( 'Accent Bullets', 'nvs-forge-learning' ) ) );
}
add_action( 'init', 'nvs_forge_register_block_styles' );
/**
 * The editor iframe can reuse registered styles with a separate enqueue queue.
 * Keep both queues intact and attach each identical CSS fragment only once.
 */
function nvs_forge_add_block_css_once( $handle, $css ) {
	$attached = wp_styles()->get_data( $handle, 'after' );
	if ( ! is_array( $attached ) || ! in_array( $css, $attached, true ) ) {
		wp_add_inline_style( $handle, $css );
	}
}

function nvs_forge_enqueue_block_styles() {
	wp_enqueue_style( 'nvs-forge-block-styles', get_template_directory_uri() . '/assets/block-styles.css', array(), NVS_LEARNING_THEME_VERSION );
 $css = ':root{';
 foreach ( nvs_forge_brand_presets() as $entry ) {
  $css .= '--nvs-style-' . $entry['slug'] . ':' . $entry['color'] . ';';
 }
 $accent = sanitize_hex_color( get_theme_mod( 'accent_color', '#E66A00' ) ) ?: '#E66A00';
 $css .= '--wp--preset--color--nvs-brand-accent-color:' . $accent . ';--nvs-orange:' . $accent . ';}';
 $css .= '.has-nvs-brand-accent-color-color{color:var(--wp--preset--color--nvs-brand-accent-color)!important;}.has-nvs-brand-accent-color-background-color{background-color:var(--wp--preset--color--nvs-brand-accent-color)!important;}.has-nvs-brand-accent-color-border-color{border-color:var(--wp--preset--color--nvs-brand-accent-color)!important;}';
 nvs_forge_add_block_css_once( 'nvs-forge-block-styles', $css );
}
add_action( 'enqueue_block_assets', 'nvs_forge_enqueue_block_styles' );
