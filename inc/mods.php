<?php
/**
 * Functions used to implement options.
 *
 * @package nvsLearning
 * @license GPL 2.0 
 */
 
 /**
 * Enqueue Google Fonts.
 */
function nvs_forge_fonts() {
	// Font options.
	$fonts = array(
		get_theme_mod( 'heading_font', customizer_library_get_default( 'heading_font' ) ),
		get_theme_mod( 'body_font', customizer_library_get_default( 'body_font' ) )
	);
	// External font requests require an explicit site administrator opt-in.
	if ( get_theme_mod( 'nvs_forge_external_fonts', false ) ) {
		$font_uri = customizer_library_get_google_font_uri( $fonts );
		if ( $font_uri ) {
			wp_enqueue_style( 'nvs-learning-fonts', $font_uri, array(), null, 'screen' );
		}
	}

	// Store the loaded fonts in a global variable.
	global $nvs_forge_fonts;
	$nvs_forge_fonts = $fonts;
}
add_action( 'wp_enqueue_scripts', 'nvs_forge_fonts' );
