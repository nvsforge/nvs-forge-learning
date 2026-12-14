<?php
if (!defined('ABSPATH')) exit;
/**
 * Defines premium Customizer options.
 *
 * @package nvs-learning-design-extensions
 * @license GPL 3.0
 */

/**
 * Add premium theme options to the customizer.
 *
 * @param array $options Existing options array.
 * @return array Modified options array.
 */
function nvs_forge_design_extensions_theme_options( $options ) {

	// Header.
	$section = 'header';

	$options['retina_logo'] = array(
		'id'          => 'retina_logo',
		'label'       => esc_html__( 'Retina Logo', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'media',
		'description' => esc_html__( 'A logo for use on high pixel density displays. Must be used in addition to standard logo and be exactly double the size.', 'nvs-forge-learning' ),
		'default'     => '',
		'mime_type'   => 'image',
		'priority'    => '15',
	);

	$options['header_background_color'] = array(
		'id'       => 'header_background_color',
		'label'    => esc_html__( 'Background Color', 'nvs-forge-learning' ),
		'section'  => $section,
		'type'     => 'color',
		'default'  => '#ffffff',
		'priority' => '60',
	);

	$options['header_border_color'] = array(
		'id'       => 'header_border_color',
		'label'    => esc_html__( 'Border Color', 'nvs-forge-learning' ),
		'section'  => $section,
		'type'     => 'color',
		'default'  => '#e6e6e6',
		'priority' => '70',
	);

	$options['header_padding'] = array(
		'id'          => 'header_padding',
		'label'       => esc_html__( 'Padding', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'number',
		'description' => esc_html__( 'Top and bottom padding in px.', 'nvs-forge-learning' ),
		'input_attrs' => array(
			'min'  => 0,
			'step' => 1,
		),
		'default'           => 25,
		'sanitize_callback' => 'customizer_library_sanitize_number_range',
		'priority'          => '80',
	);

	$options['header_margin'] = array(
		'id'          => 'header_margin',
		'label'       => esc_html__( 'Bottom Margin', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'number',
		'description' => esc_html__( 'Bottom margin in px.', 'nvs-forge-learning' ),
		'input_attrs' => array(
			'min'  => 0,
			'step' => 1,
		),
		'default'           => 60,
		'sanitize_callback' => 'customizer_library_sanitize_number_range',
		'priority'          => '90',
	);

	// Navigation.
	$section = 'navigation';



	$options['menu_link_color'] = array(
		'id'       => 'menu_link_color',
		'label'    => esc_html__( 'Link Color', 'nvs-forge-learning' ),
		'section'  => $section,
		'type'     => 'color',
		'default'  => '#2d2d2d',
		'priority' => '70',
	);

	$options['menu_link_hover_color'] = array(
		'id'       => 'menu_link_hover_color',
		'label'    => esc_html__( 'Link Hover Color', 'nvs-forge-learning' ),
		'section'  => $section,
		'type'     => 'color',
		'default'  => '#626262',
		'priority' => '80',
	);

	$options['current_link_color'] = array(
		'id'       => 'current_link_color',
		'label'    => esc_html__( 'Current Link Color', 'nvs-forge-learning' ),
		'section'  => $section,
		'type'     => 'color',
		'default'  => '#E66A00',
		'priority' => '90',
	);



	$options['drop_down_background_color'] = array(
		'id'       => 'drop_down_background_color',
		'label'    => esc_html__( 'Drop Down Background Color', 'nvs-forge-learning' ),
		'section'  => $section,
		'type'     => 'color',
		'default'  => '#ffffff',
		'priority' => '110',
	);



	$options['drop_down_menu_link_color'] = array(
		'id'       => 'drop_down_menu_link_color',
		'label'    => esc_html__( 'Drop Down Link Color', 'nvs-forge-learning' ),
		'section'  => $section,
		'type'     => 'color',
		'default'  => '#2d2d2d',
		'priority' => '130',
	);

	$options['drop_down_menu_link_hover_color'] = array(
		'id'       => 'drop_down_menu_link_hover_color',
		'label'    => esc_html__( 'Drop Down Link Hover Color', 'nvs-forge-learning' ),
		'section'  => $section,
		'type'     => 'color',
		'default'  => '#626262',
		'priority' => '130',
	);





	// Typography.
	$section = 'typography';











	

	// Blog.
	$section = 'blog';



	// Sidebar.
	$section = 'sidebar';

	$options['sidebar_width'] = array(
		'id'          => 'sidebar_width',
		'label'       => esc_html__( 'Width', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'number',
		'description' => esc_html__( 'Enter the sidebar width as a percentage.', 'nvs-forge-learning' ),
		'input_attrs' => array(
			'min'  => 20,
			'max'  => 50,
			'step' => 1,
		),
		'default'           => 30,
		'sanitize_callback' => 'nvs_forge_design_extensions_sanitize_sidebar_width',
		'priority'          => '20',
	);

	// Footer.
	$section = 'footer';

	$options['footer_widget_title_color'] = array(
		'id'       => 'footer_widget_title_color',
		'label'    => esc_html__( 'Widget Title Color', 'nvs-forge-learning' ),
		'section'  => $section,
		'type'     => 'color',
		'default'  => '#2d2d2d',
		'priority' => '30',
	);



	$options['footer_widget_text_color'] = array(
		'id'       => 'footer_widget_text_color',
		'label'    => esc_html__( 'Widget Text Color', 'nvs-forge-learning' ),
		'section'  => $section,
		'type'     => 'color',
		'default'  => '#626262',
		'priority' => '50',
	);

	$options['footer_widget_link_color'] = array(
		'id'       => 'footer_widget_link_color',
		'label'    => esc_html__( 'Widget Link Color', 'nvs-forge-learning' ),
		'section'  => $section,
		'type'     => 'color',
		'default'  => '#626262',
		'priority' => '60',
	);



	$options['footer_background_color'] = array(
		'id'       => 'footer_background_color',
		'label'    => esc_html__( 'Background Color', 'nvs-forge-learning' ),
		'section'  => $section,
		'type'     => 'color',
		'default'  => '#ffffff',
		'priority' => '80',
	);

	$options['footer_padding'] = array(
		'id'          => 'footer_padding',
		'label'       => esc_html__( 'Padding', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'number',
		'description' => esc_html__( 'Top and bottom padding in px.', 'nvs-forge-learning' ),
		'input_attrs' => array(
			'min'  => 0,
			'step' => 1,
		),
		'default'           => 50,
		'sanitize_callback' => 'customizer_library_sanitize_number_range',
		'priority'          => '90',
	);

	$options['footer_margin'] = array(
		'id'          => 'footer_margin',
		'label'       => esc_html__( 'Top Margin', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'number',
		'description' => esc_html__( 'Top margin in px.', 'nvs-forge-learning' ),
		'input_attrs' => array(
			'min'  => 0,
			'step' => 1,
		),
		'default'           => 75,
		'sanitize_callback' => 'customizer_library_sanitize_number_range',
		'priority'          => '100',
	);

	// Stores the premium sections to be added.
	// $premium_sections = array();

	// $options['sections'] = array_merge( $premium_sections, $options['sections'] );

	return $options;
}
add_filter( 'nvs_forge_additional_options', 'nvs_forge_design_extensions_theme_options', 10, 1 );

/**
 * Sanitize the sidebar width, clamping it to the 20-50 range.
 *
 * @param mixed                $value   The unsanitized value.
 * @param WP_Customize_Setting $setting The setting instance.
 * @return int The sanitized width.
 */
function nvs_forge_design_extensions_sanitize_sidebar_width( $value, $setting ) {
	if ( ! is_numeric( $value ) ) {
		return $setting->default;
	}

	return min( 50, max( 20, (int) $value ) );
}
