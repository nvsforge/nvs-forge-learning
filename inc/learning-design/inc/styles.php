<?php
if (!defined('ABSPATH')) exit;
/**
 * Implements styles set in the theme Customizer.
 *
 * @package nvs-learning-design-extensions
 * @license GPL 3.0 
 */

if ( ! function_exists( 'nvs_forge_design_extensions_build_styles' ) ) :
/**
 * Process user options to generate CSS needed to implement the choices.
 *
 * @return void
 */
function nvs_forge_design_extensions_build_styles() {


	// Header Border Color.
	$setting = 'header_border_color';
	$mod = get_theme_mod( $setting, customizer_library_get_default( $setting ) );

	if ( $mod !== customizer_library_get_default( $setting ) ) {

		$color = sanitize_hex_color( $mod );

		Customizer_Library_Styles()->add( array(
			'selectors' => array(
				'.site-header'
			),
			'declarations' => array(
				'border-color' => $color
			)
		) );
	}

	// Header Background Color.
	$setting = 'header_background_color';
	$mod = get_theme_mod( $setting, customizer_library_get_default( $setting ) );

	if ( $mod !== customizer_library_get_default( $setting ) ) {

		$color = sanitize_hex_color( $mod );

		Customizer_Library_Styles()->add( array(
			'selectors' => array(
				'.site-header',
				'#header-search form',
				'#mobile-navigation'
			),
			'declarations' => array(
				'background' => $color
			)
		) );
	}	

	// Header Padding.
	$setting = 'header_padding';
	$mod = get_theme_mod( $setting, customizer_library_get_default( $setting ) );

	if ( $mod !== customizer_library_get_default( $setting ) ) {

		$number = absint( $mod );

		Customizer_Library_Styles()->add( array(
			'selectors' => array(
				'.site-header'
			),
			'declarations' => array(
				'padding-top'    => $number . 'px',
				'padding-bottom' => $number . 'px',
			)
		) );
	}

	// Header Margin.
	$setting = 'header_margin';
	$mod = get_theme_mod( $setting, customizer_library_get_default( $setting ) );

	if ( $mod !== customizer_library_get_default( $setting ) ) {

		$number = absint( $mod );

		Customizer_Library_Styles()->add( array(
			'selectors' => array(
				'.site-header',
				'.masthead-sentinel'
			),
			'declarations' => array(
				'margin-bottom' => $number . 'px',
			)
		) );
	}

	// Link Color.
	$setting = 'menu_link_color';
	$mod = get_theme_mod( $setting, customizer_library_get_default( $setting ) );

	if ( $mod !== customizer_library_get_default( $setting ) ) {

		$color = sanitize_hex_color( $mod );

		// Color.
		Customizer_Library_Styles()->add( array(
			'selectors' => array(
				'.main-navigation li a',
				'#mobile-navigation ul li a',
				'#mobile-navigation ul li .dropdown-toggle'
			),
			'declarations' => array(
				'color' => $color
			)
		) );

		// Background.
		Customizer_Library_Styles()->add( array(
			'selectors' => array(
				'#mobile-menu-button span'
			),
			'declarations' => array(
				'background' => $color
			)
		) );

		// Fill.
		Customizer_Library_Styles()->add( array(
			'selectors' => array(
				'.main-navigation .search-icon svg path',
				'.site-header #header-search #close-search svg path'
			),
			'declarations' => array(
				'fill' => $color
			)
		) );

		// WooCommerce
		if ( function_exists( 'is_woocommerce' ) ) {

			// Color.
			Customizer_Library_Styles()->add( array(
				'selectors' => array(
					'.site-header #mobile-navigation .shopping-cart-text'
				),
				'declarations' => array(
					'color' => $color
				)
			) );

			// Fill.
			Customizer_Library_Styles()->add( array(
				'selectors' => array(
					'.site-header .shopping-cart-link svg'
				),
				'declarations' => array(
					'fill' => $color
				)
			) );

		} // endif is_woocommerce.

	}

	// Link Hover Color.
	$setting = 'menu_link_hover_color';
	$mod = get_theme_mod( $setting, customizer_library_get_default( $setting ) );

	if ( $mod !== customizer_library_get_default( $setting ) ) {

		$color = sanitize_hex_color( $mod );

		// Color.
		Customizer_Library_Styles()->add( array(
			'selectors' => array(
				'.main-navigation li:hover > a',
				'.main-navigation li.focus > a',
				'#mobile-navigation ul li a:hover',
				'#mobile-navigation ul li .dropdown-toggle:hover'
			),
			'declarations' => array(
				'color' => $color
			)
		) );

		// Fill.
		Customizer_Library_Styles()->add( array(
			'selectors' => array(
				'.main-navigation .search-icon svg:hover path',
				'.site-header #header-search #close-search svg:hover path'
			),
			'declarations' => array(
				'fill' => $color
			)
		) );

		// WooCommerce
		if ( function_exists( 'is_woocommerce' ) ) {

			// Color.
			Customizer_Library_Styles()->add( array(
				'selectors' => array(
					'.site-header #mobile-navigation .shopping-cart-link:hover .shopping-cart-text'
				),
				'declarations' => array(
					'color' => $color
				)
			) );

			// Fill.
			Customizer_Library_Styles()->add( array(
				'selectors' => array(
					'.site-header .shopping-cart-link:hover svg'
				),
				'declarations' => array(
					'fill' => $color
				)
			) );

		} // endif is_woocommerce.

	}

	// Current Link Color.
	$setting = 'current_link_color';
	$mod = get_theme_mod( $setting, customizer_library_get_default( $setting ) );

	if ( $mod !== customizer_library_get_default( $setting ) ) {

		$color = sanitize_hex_color( $mod );

		Customizer_Library_Styles()->add( array(
			'selectors' => array(
				'.main-navigation .current a',
				'.main-navigation .current_page_item > a',
				'.main-navigation .current-menu-item > a',
				'.main-navigation .current_page_ancestor > a',
				'.main-navigation .current-menu-ancestor > a'

			),
			'declarations' => array(
				'color' => $color
			)
		) );

	}

	// Drop Down Background Color.
	$setting = 'drop_down_background_color';
	$mod = get_theme_mod( $setting, customizer_library_get_default( $setting ) );

	if ( $mod !== customizer_library_get_default( $setting ) ) {

		$color = sanitize_hex_color( $mod );

		Customizer_Library_Styles()->add( array(
			'selectors' => array(
				'.main-navigation ul ul.sub-menu'
			),
			'declarations' => array(
				'background' => $color
			)
		) );

		if ( function_exists( 'is_woocommerce' ) ) {

			// Background.
			Customizer_Library_Styles()->add( array(
				'selectors' => array(
					'.site-header .shopping-cart-dropdown'
				),
				'declarations' => array(
					'background' => $color
				)
			) );

		} // endif is_woocommerce.

	}

	// Drop Down Link Color.
	$setting = 'drop_down_menu_link_color';
	$mod = get_theme_mod( $setting, customizer_library_get_default( $setting ) );

	if ( $mod !== customizer_library_get_default( $setting ) ) {

		$color = sanitize_hex_color( $mod );

		Customizer_Library_Styles()->add( array(
			'selectors' => array(
				'.main-navigation ul ul a',

			),
			'declarations' => array(
				'color' => $color
			)
		) );

		if ( function_exists( 'is_woocommerce' ) ) {

			// Color.
			Customizer_Library_Styles()->add( array(
				'selectors' => array(
					'.site-header .shopping-cart-dropdown .cart_list li',
					'.site-header .shopping-cart-dropdown .widget li a',
					'.site-header .shopping-cart-dropdown .total',
				),
				'declarations' => array(
					'color' => $color
				)
			) );

		} // endif is_woocommerce.

	}

	// Drop Down Link Hover Color.
	$setting = 'drop_down_menu_link_hover_color';
	$mod = get_theme_mod( $setting, customizer_library_get_default( $setting ) );

	if ( $mod !== customizer_library_get_default( $setting ) ) {

		$color = sanitize_hex_color( $mod );

		Customizer_Library_Styles()->add( array(
			'selectors' => array(
				'.main-navigation ul ul li:hover > a',

			),
			'declarations' => array(
				'color' => $color
			)
		) );

		if ( function_exists( 'is_woocommerce' ) ) {

			// Color.
			Customizer_Library_Styles()->add( array(
				'selectors' => array(
					'.site-header .shopping-cart-dropdown .widget li a:hover'
				),
				'declarations' => array(
					'color' => $color
				)
			) );

		} // endif is_woocommerce.

	}

	// Sidebar Width.
	$setting = 'sidebar_width';
	$mod = get_theme_mod( $setting, customizer_library_get_default( $setting ) );

	if ( $mod !== customizer_library_get_default( $setting ) ) {

		$number = min( 50, max( 20, absint( $mod ) ) );

		Customizer_Library_Styles()->add( array(
			'selectors' => array(
				'.sidebar .content-area',
				'.woocommerce.woocommerce-sidebar .content-area'
			),
			'declarations' => array(
				'width' => ( 100 - $number ) . '%',
			),
			'media' => '(min-width: 769px)'
		) );

		Customizer_Library_Styles()->add( array(
			'selectors' => array(
				'.widget-area',
			),
			'declarations' => array(
				'width' => $number . '%',
			),
			'media' => '(min-width: 769px)'
		) );

	}

	// Footer Widget Title Color.
	$setting = 'footer_widget_title_color';
	$mod = get_theme_mod( $setting, customizer_library_get_default( $setting ) );

	if ( $mod !== customizer_library_get_default( $setting ) ) {

		$color = sanitize_hex_color( $mod );

		Customizer_Library_Styles()->add( array(
			'selectors' => array(
				'.site-footer .widget .widget-title',
			),
			'declarations' => array(
				'color' => $color
			)
		) );
	}

	// Footer Widget Text Color.
	$setting = 'footer_widget_text_color';
	$mod = get_theme_mod( $setting, customizer_library_get_default( $setting ) );

	if ( $mod !== customizer_library_get_default( $setting ) ) {

		$color = sanitize_hex_color( $mod );
		$color_rgb = join( ', ', customizer_library_hex_to_rgb( $color ) );	

		Customizer_Library_Styles()->add( array(
			'selectors' => array(
				'.site-footer .widget .widget-title ~ *',
				'.site-footer .bottom-bar',
				'.site-footer .bottom-bar a'
			),
			'declarations' => array(
				'color' => $color
			)
		) );
	}

	// Footer Widget Link Color.
	$setting = 'footer_widget_link_color';
	$mod = get_theme_mod( $setting, customizer_library_get_default( $setting ) );

	if ( $mod !== customizer_library_get_default( $setting ) ) {

		$color = sanitize_hex_color( $mod );
		$color_rgb = join( ', ', customizer_library_hex_to_rgb( $color ) );

		Customizer_Library_Styles()->add( array(
			'selectors' => array(
				'.site-footer .widget a',
				'.site-footer .bottom-bar a:hover',
				'.footer-menu .menu li a:hover:before'
			),
			'declarations' => array(
				'color' => $color
			)
		) );
	}

	// Footer Background Color.
	$setting = 'footer_background_color';
	$mod = get_theme_mod( $setting, customizer_library_get_default( $setting ) );

	if ( $mod !== customizer_library_get_default( $setting ) ) {

		$color = sanitize_hex_color( $mod );

		Customizer_Library_Styles()->add( array(
			'selectors' => array(
				'.site-footer',
			),
			'declarations' => array(
				'background' => $color
			)
		) );
	}

	// Footer Padding.
	$setting = 'footer_padding';
	$mod = get_theme_mod( $setting, customizer_library_get_default( $setting ) );

	if ( $mod !== customizer_library_get_default( $setting ) ) {

		$number = absint( $mod );

		Customizer_Library_Styles()->add( array(
			'selectors' => array(
				'.site-footer .widgets'
			),
			'declarations' => array(
				'padding-top' => $number . 'px',
				'padding-bottom' => $number . 'px',
			)
		) );
	}

	// Footer Margin.
	$setting = 'footer_margin';
	$mod = get_theme_mod( $setting, customizer_library_get_default( $setting ) );

	if ( $mod !== customizer_library_get_default( $setting ) ) {

		$number = absint( $mod );

		Customizer_Library_Styles()->add( array(
			'selectors' => array(
				'.site-footer'
			),
			'declarations' => array(
				'margin-top' => $number . 'px',
			)
		) );
	}
}
endif;
add_action( 'customizer_library_styles', 'nvs_forge_design_extensions_build_styles' );
