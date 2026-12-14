<?php
if (!defined('ABSPATH')) exit;
/**
 * Display the Retina logo.
 *
 * @param array $attr Image attributes.
 * @return array Modified image attributes.
 */
function nvs_forge_design_extensions_display_retina_logo( $attr ) {
	if ( current_filter() === 'wp_get_attachment_image_attributes' ) {
		if ( ! isset( $attr['class'] ) || $attr['class'] !== 'custom-logo' ) {
			return $attr;
		}
	}
	$retina_logo = get_theme_mod( 'retina_logo' );
	if ( ! empty( $retina_logo ) ) {
		$logo = get_theme_mod( 'logo' );
		// Check if the user set a Theme Settings > Header > Logo and if they didn't, default to Site Identity > Logo.
		if ( empty( $logo ) ) {
			$logo = get_theme_mod( 'custom_logo' );
		}

		$srcset = array();
		$logo_src = wp_get_attachment_image_src( $logo, 'full' );
		$retina_src = wp_get_attachment_image_src( $retina_logo, 'full' );

		if ( ! empty( $logo_src ) && ! empty( $retina_src ) ) {
			$srcset[] = $logo_src[0] . ' 1x';
			$srcset[] = $retina_src[0] . ' 2x';
		}

		if ( ! empty( $srcset ) ) {
			$attr['srcset'] = implode( ',', $srcset );
		}
	}

	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'nvs_forge_design_extensions_display_retina_logo' );

/**
 * Remove the footer attribution link.
 *
 * @return string Empty string to remove credits.
 */
function nvs_forge_design_extensions_remove_credits( $credits ) {
	return get_theme_mod( 'ep_hide_credits', true ) ? '' : $credits;
}
add_filter( 'nvs_forge_footer_credits', 'nvs_forge_design_extensions_remove_credits' );

