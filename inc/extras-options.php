<?php
/**
 * Options for NVS Forge's Extras framework.
 *
 * @package nvsLearning
 * @license GPL 2.0 
 */

/**
 * Page Settings options.
 *
 * @package nvsLearning
 * @license GPL 2.0 
 */

/**
 * Setup Page Settings.
 */
function nvs_forge_page_settings( $settings, $type, $id ) {

	$settings['layout'] = array(
		'type'    => 'select',
		'label'   => esc_html__( 'Page Layout', 'nvs-forge-learning' ),
		'options' => array(
			'default'               => esc_html__( 'Default', 'nvs-forge-learning' ),
			'no-sidebar'            => esc_html__( 'No Sidebar', 'nvs-forge-learning' ),
			'full-width-no-sidebar' => esc_html__( 'Full Width, No Sidebar', 'nvs-forge-learning' ),
			'constrained'           => esc_html__( 'Constrained', 'nvs-forge-learning' ),
			'stripped'              => esc_html__( 'Stripped', 'nvs-forge-learning' ),
		),
	);

	$settings['overlap'] = array(
		'type'    => 'select',
		'label'   => esc_html__( 'Header Overlap', 'nvs-forge-learning' ),
		'options' => array(
			'disabled' => esc_html__( 'Disabled', 'nvs-forge-learning' ),
			'enabled'  => esc_html__( 'Enabled', 'nvs-forge-learning' ),
			'light'    => esc_html__( 'Enabled - Light Text', 'nvs-forge-learning' ),
			'dark'     => esc_html__( 'Enabled - Dark Text', 'nvs-forge-learning' ),
		),
	);

	$settings['header_margin'] = array(
		'type'           => 'checkbox',
		'label'          => esc_html__( 'Header Bottom Margin', 'nvs-forge-learning' ),
		'checkbox_label' => esc_html__( 'Enable', 'nvs-forge-learning' ),
		'description'    => esc_html__( 'Display the margin below the header.', 'nvs-forge-learning' )
	);

	$settings['page_title'] = array(
		'type'           => 'checkbox',
		'label'          => esc_html__( 'Page Title', 'nvs-forge-learning' ),
		'checkbox_label' => esc_html__( 'Enable', 'nvs-forge-learning' ),
		'description'    => esc_html__( 'Display the page title.', 'nvs-forge-learning' )
	);

	$settings['footer_margin'] = array(
		'type'           => 'checkbox',
		'label'          => esc_html__( 'Footer Top Margin', 'nvs-forge-learning' ),
		'checkbox_label' => esc_html__( 'Enable', 'nvs-forge-learning' ),
		'description'    => esc_html__( 'Display the margin above the footer.', 'nvs-forge-learning' )
	);

	$settings['footer_widgets'] = array(
		'type'           => 'checkbox',
		'label'          => esc_html__( 'Footer Widgets', 'nvs-forge-learning' ),
		'checkbox_label' => esc_html__( 'Enable', 'nvs-forge-learning' ),
		'description'    => esc_html__( 'Display the footer widgets.', 'nvs-forge-learning' )
	);

	return $settings;
}
add_action( 'nvs_learning_page_settings', 'nvs_forge_page_settings', 10, 3 );

/**
 * Add the defaults.
 */
function nvs_forge_setup_page_setting_defaults( $defaults, $type, $id ) {
	$defaults['layout']         = 'default';
	$defaults['overlap']        = 'disabled';
	$defaults['page_title']     = true;
	$defaults['header_margin']  = true;
	$defaults['footer_margin']  = true;
	$defaults['footer_widgets'] = true;

	return $defaults;
}
add_filter( 'nvs_learning_page_settings_defaults', 'nvs_forge_setup_page_setting_defaults', 10, 3 );

