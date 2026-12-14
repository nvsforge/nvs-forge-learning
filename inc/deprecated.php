<?php
/**
 * Deprecated functions.
 *
 * @package nvsLearning
 * @license GPL 2.0
 */

if ( ! function_exists( 'nvs_forge_excerpt_more' ) ) :
/**
 * Add a more link to the excerpt.
 * @deprecated 1.2.7 Use nvs_forge_excerpt() 
 */
function nvs_forge_excerpt_more( $more ) {
	if ( is_search() ) return;
	if ( get_theme_mod( 'archive_post_content', 'full' ) == 'excerpt' && get_theme_mod( 'excerpt_more', true ) ) {
		$read_more_text = get_theme_mod( 'read_more_text', esc_html__( 'Continue reading', 'nvs-forge-learning' ) );
		return the_title( '<span class="screen-reader-text">"', '"</span>', false ) . '<p><span class="more-wrapper"><a href="' . esc_url( get_permalink() ) . '">' . $read_more_text . ' <span class="icon-long-arrow-right"></span></a></span></p>';
	}
}
endif;
