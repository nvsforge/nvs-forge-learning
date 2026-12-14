<?php
/**
 * Defines Customizer options.
 *
 * @package nvsLearning
 * @license GPL 2.0 
 */

function nvs_forge_theme_options() {

	// Stores all the controls that will be added.
	$options = array();

	// Stores all the sections to be added.
	$sections = array();

	// Stores all the panels to be added.
	$panels = array();

	// Adds the sections to the $options array.
	$options['sections'] = $sections;

	// Theme Settings.
	$panel = 'theme_settings';

	$panels[] = array(
		'id'       => $panel,
		'title'    => esc_html__( 'Theme Settings', 'nvs-forge-learning' ),
		'priority' => '10',
	);

	// Header.
	$section = 'header';

	$sections[] = array(
		'id'       => $section,
		'title'    => esc_html__( 'Header', 'nvs-forge-learning' ),
		'priority' => '10',
		'panel'    => $panel,
	);

	$options['logo'] = array(
		'id'          => 'logo',
		'label'       => esc_html__( 'Logo', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'media',
		'description' => esc_html__( 'A logo to be displayed instead of the site title.', 'nvs-forge-learning' ),
		'default'     => '',
		'mime_type'   => 'image',
		'priority'    => '10',
	);

	$options['tagline'] = array(
		'id'          => 'tagline',
		'label'       => esc_html__( 'Tagline', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'checkbox',
		'description' => esc_html__( 'Display the website tagline below the logo or site title.', 'nvs-forge-learning' ),
		'default'     => false,
		'priority'    => '20',
	);

	$options['header_layout'] = array(
		'id'          => 'header_layout',
		'label'       => esc_html__( 'Header Layout', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'select',
		'choices' => array(
			'default'  => 'Default',
			'centered' => 'Centered',
		),
		'description' => esc_html__( 'Select the header layout.', 'nvs-forge-learning' ),
		'default'     => 'default',
		'priority'    => '30',
	);

	$options['sticky_header'] = array(
		'id'          => 'sticky_header',
		'label'       => esc_html__( 'Sticky Header', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'checkbox',
		'description' => esc_html__( 'Sticks the header to the top of the screen on scroll.', 'nvs-forge-learning' ),
		'default'     => true,
		'priority'    => '40',
	);

	$options['sticky_header_scaling'] = array(
		'id'          => 'sticky_header_scaling',
		'label'       => esc_html__( 'Sticky Header Scales Logo', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'checkbox',
		'description' => esc_html__( 'Scales the logo down as the header becomes sticky.', 'nvs-forge-learning' ),
		'default'     => false,
		'priority'    => '50',
	);

	// Navigation.
	$section = 'navigation';

	$sections[] = array(
		'id'       => $section,
		'title'    => esc_html__( 'Navigation', 'nvs-forge-learning' ),
		'priority' => '20',
		'panel'    => $panel,
	);

	$options['header_menu'] = array(
		'id'          => 'header_menu',
		'label'       => esc_html__( 'Header Menu', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'checkbox',
		'description' => esc_html__( 'Display the header menu.', 'nvs-forge-learning' ),
		'default'     => true,
		'priority'    => '10',
	);

	$options['mobile_menu'] = array(
		'id'          => 'mobile_menu',
		'label'       => esc_html__( 'Mobile Menu', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'checkbox',
		'description' => esc_html__( 'Use a mobile menu for small screen devices. Header Menu setting must be enabled.', 'nvs-forge-learning' ),
		'default'     => true,
		'priority'    => '20',
	);

	$options['menu_search'] = array(
		'id'          => 'menu_search',
		'label'       => esc_html__( 'Menu Search', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'checkbox',
		'description' => esc_html__( 'Display a search icon in the main menu.', 'nvs-forge-learning' ),
		'default'     => true,
		'priority'    => '30',
	);

	$options['post_navigation'] = array(
		'id'          => 'post_navigation',
		'label'       => esc_html__( 'Post Navigation', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'checkbox',
		'description' => esc_html__( 'Display next/previous navigation on single post pages.', 'nvs-forge-learning' ),
		'default'     => true,
		'priority'    => '40',
	);

	$options['scroll_to_top'] = array(
		'id'          => 'scroll_to_top',
		'label'       => esc_html__( 'Scroll to Top', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'checkbox',
		'description' => esc_html__( 'Display the scroll to top button.', 'nvs-forge-learning' ),
		'default'     => true,
		'priority'    => '50',
	);

	// Typography.
	$section = 'typography';

	$sections[] = array(
		'id'       => $section,
		'title'    => esc_html__( 'Typography', 'nvs-forge-learning' ),
		'priority' => '30',
		'panel'    => $panel,
	);

	$options['heading_font'] = array(
		'id'       => 'heading_font',
		'label'    => esc_html__( 'Heading Font', 'nvs-forge-learning' ),
		'section'  => $section,
		'type'     => 'select',
		'choices'  => customizer_library_get_font_choices(),
		'default'  => 'Montserrat',
		'priority' => '10',
	);

	$options['body_font'] = array(
		'id'       => 'body_font',
		'label'    => esc_html__( 'Body Font', 'nvs-forge-learning' ),
		'section'  => $section,
		'type'     => 'select',
		'choices'  => customizer_library_get_font_choices(),
		'default'  => 'Open Sans',
		'priority' => '20',
	);

	$options['nvs_forge_external_fonts'] = array(
		'id' => 'nvs_forge_external_fonts',
		'label' => esc_html__( 'Allow external Google Fonts', 'nvs-forge-learning' ),
		'description' => esc_html__( 'Optional. Sends font requests to Google servers, which may receive visitor IP addresses. When disabled, selected fonts use local system fallbacks if unavailable.', 'nvs-forge-learning' ),
		'section' => $section,
		'type' => 'checkbox',
		'default' => false,
		'priority' => '25',
	);

	$options['accent_color'] = array(
		'id'       => 'accent_color',
		'label'    => esc_html__( 'Accent Color', 'nvs-forge-learning' ),
		'section'  => $section,
		'type'     => 'color',
		'default'  => '#E66A00',
		'priority' => '30',
	);

	$options['heading_color'] = array(
		'id'       => 'heading_color',
		'label'    => esc_html__( 'Heading Color', 'nvs-forge-learning' ),
		'section'  => $section,
		'type'     => 'color',
		'default'  => '#2d2d2d',
		'priority' => '40',
	);

	$options['text_color'] = array(
		'id'       => 'text_color',
		'label'    => esc_html__( 'Text Color', 'nvs-forge-learning' ),
		'section'  => $section,
		'type'     => 'color',
		'default'  => '#626262',
		'priority' => '50',
	);

	$options['secondary_text_color'] = array(
		'id'       => 'secondary_text_color',
		'label'    => esc_html__( 'Secondary Text Color', 'nvs-forge-learning' ),
		'section'  => $section,
		'type'     => 'color',
		'default'  => '#828282',
		'priority' => '60',
	);

	// Blog.
	$section = 'blog';

	$sections[] = array(
		'id'       => $section,
		'title'    => esc_html__( 'Blog', 'nvs-forge-learning' ),
		'priority' => '50',
		'panel'    => $panel,
	);

	$options['archive_featured_image'] = array(
		'id'          => 'archive_featured_image',
		'label'       => esc_html__( 'Archive Featured Image', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'checkbox',
		'description' => esc_html__( 'Display the featured image on blog and archive pages.', 'nvs-forge-learning' ),
		'default'     => true,
	);

	$options['archive_post_content'] = array(
		'id'      => 'archive_post_content',
		'label'   => esc_html__( 'Archive Post Content', 'nvs-forge-learning' ),
		'section' => $section,
		'type'    => 'select',
		'choices' => array(
			'full'    => 'Full Post Content',
			'excerpt' => 'Post Excerpt',
		),
		'description' => esc_html__( 'Choose how to display your post content on blog and archive pages. Select Full Post Content if using the "more" quicktag.', 'nvs-forge-learning' ),
		'default'     => 'full',
	);

	$options['read_more_text'] = array(
		'id'          => 'read_more_text',
		'label'       => esc_html__( 'Read More Text', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'text',
		'description' => esc_html__( 'The link text displayed when posts are split using the "more" quicktag.', 'nvs-forge-learning' ),
		'default'     => esc_html__( 'Continue reading', 'nvs-forge-learning' ),
	);

	$options['excerpt_length'] = array(
		'id'          => 'excerpt_length',
		'label'       => esc_html__( 'Excerpt Length', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'number',
		'description' => esc_html__( 'If no manual post excerpt is added one will be generated. How many words should it be?', 'nvs-forge-learning' ),
		'default'     => 55,
	);

	$options['excerpt_more'] = array(
		'id'          => 'excerpt_more',
		'label'       => esc_html__( 'Post Excerpt Read More Link', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'checkbox',
		'description' => esc_html__( 'Display the Read More link below the post excerpt.', 'nvs-forge-learning' ),
		'default'     => true,
	);

	$options['post_featured_image'] = array(
		'id'          => 'post_featured_image',
		'label'       => esc_html__( 'Post Featured Image', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'checkbox',
		'description' => esc_html__( 'Display the featured image on single post pages.', 'nvs-forge-learning' ),
		'default'     => true,
	);

	$options['post_date'] = array(
		'id'          => 'post_date',
		'label'       => esc_html__( 'Post Date', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'checkbox',
		'description' => esc_html__( 'Display the post date on blog, archive and single post pages.', 'nvs-forge-learning' ),
		'default'     => true,
	);

	$options['post_author'] = array(
		'id'          => 'post_author',
		'label'       => esc_html__( 'Post Author', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'checkbox',
		'description' => esc_html__( 'Display the post author on blog, archive and single post pages.', 'nvs-forge-learning' ),
		'default'     => true,
	);

	$options['post_categories'] = array(
		'id'          => 'post_categories',
		'label'       => esc_html__( 'Post Categories', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'checkbox',
		'description' => esc_html__( 'Display the post categories on blog, archive and single post pages. Select where with Post Categories Location.', 'nvs-forge-learning' ),
		'default'     => true,
	);

	$options['post_categories_location'] = array(
		'id'          => 'post_categories_location',
		'label'       => esc_html__( 'Post Categories Location', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'select',
		'choices'     => array(
			'thumbnail' => esc_html__( 'On Featured Image', 'nvs-forge-learning' ),
			'meta'      => esc_html__( 'In Post Meta', 'nvs-forge-learning' ),
		),
		'description' => esc_html__( 'Select where to display the post categories. Posts without a featured image display them in the post meta.', 'nvs-forge-learning' ),
		'default'     => 'thumbnail',
	);

	$options['post_comment_count'] = array(
		'id'          => 'post_comment_count',
		'label'       => esc_html__( 'Post Comment Count', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'checkbox',
		'description' => esc_html__( 'Display the post comment count on blog, archive and single post pages.', 'nvs-forge-learning' ),
		'default'     => true,
	);

	$options['post_tags'] = array(
		'id'          => 'post_tags',
		'label'       => esc_html__( 'Post Tags', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'checkbox',
		'description' => esc_html__( 'Display the post tags on single post pages.', 'nvs-forge-learning' ),
		'default'     => true,
	);

	$options['post_author_box'] = array(
		'id'          => 'post_author_box',
		'label'       => esc_html__( 'Post Author Box', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'checkbox',
		'description' => esc_html__( 'Display the post author biographical info on single post pages.', 'nvs-forge-learning' ),
		'default'     => true,
	);

	$options['related_posts'] = array(
		'id'          => 'related_posts',
		'label'       => esc_html__( 'Related Posts', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'checkbox',
		'description' => esc_html__( 'Display related posts on single post pages.', 'nvs-forge-learning' ),
		'default'     => true,
	);

	// Pages
	$section = 'pages';

	$sections[] = array(
		'id'       => $section,
		'title'    => esc_html__( 'Pages', 'nvs-forge-learning' ),
		'priority' => '55',
		'panel'    => $panel,
	);	

	$options['page_featured_image'] = array(
		'id'          => 'page_featured_image',
		'label'       => esc_html__( 'Featured Image', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'checkbox',
		'description' => esc_html__( 'Display the featured image on single pages.', 'nvs-forge-learning' ),
		'default'     => true,
	);

	// Sidebar.
	$section = 'sidebar';

	$sections[] = array(
		'id'       => $section,
		'title'    => esc_html__( 'Sidebar', 'nvs-forge-learning' ),
		'priority' => '60',
		'panel'    => $panel,
	);

	$options['sidebar_position'] = array(
		'id'      => 'sidebar_position',
		'label'   => esc_html__( 'Position', 'nvs-forge-learning' ),
		'section' => $section,
		'type'    => 'select',
		'choices' => array(
			'right' => 'Right',
			'left'  => 'Left',
		),
		'description' => esc_html__( 'Choose the sidebar position.', 'nvs-forge-learning' ),
		'default'     => 'right',
		'priority'    => '10',
	);

	// Footer.
	$section = 'footer';

	$sections[] = array(
		'id'       => $section,
		'title'    => esc_html__( 'Footer', 'nvs-forge-learning' ),
		'priority' => '70',
		'panel'    => $panel,
	);

	$options['footer_layout'] = array(
		'id'      => 'footer_layout',
		'label'   => esc_html__( 'Footer Layout', 'nvs-forge-learning' ),
		'section' => $section,
		'type'    => 'select',
		'choices' => array(
			'default'    => 'Default',
			'full-width' => 'Full-Width',
		),
		'description' => esc_html__( 'Choose the footer layout.', 'nvs-forge-learning' ),
		'default'     => 'default',
		'priority'    => '10',
	);

	$options['footer_text'] = array(
		'id'          => 'footer_text',
		'label'       => esc_html__( 'Footer Text', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'text',
		'description' => esc_html__( '{sitename} and {year} can be used to display your website title and the current year.', 'nvs-forge-learning' ),
		'default'     => esc_html__( 'Copyright &copy; {year} {sitename}.', 'nvs-forge-learning' ),
		'priority'    => '20',
	);

	$options['footer_privacy_policy_link'] = array(
		'id'          => 'footer_privacy_policy_link',
		'label'       => esc_html__( 'Privacy Policy Link', 'nvs-forge-learning' ),
		'section'     => $section,
		'type'        => 'checkbox',
		'description' => esc_html__( 'Display the Privacy Policy page link.', 'nvs-forge-learning' ),
		'default'     => true,
		'priority'    => '25',
	);

	// WooCommerce.
	if ( function_exists( 'is_woocommerce' ) ) {

		$section = 'woocommerce';

		$sections[] = array(
			'id'       => $section,
			'title'    => esc_html__( 'WooCommerce', 'nvs-forge-learning' ),
			'priority' => '80',
			'panel'    => $panel,
		);

		$options['archive_columns'] = array(
			'id'          => 'archive_columns',
			'label'       => esc_html__( 'Products Per Row', 'nvs-forge-learning' ),
			'section'     => $section,
			'type'        => 'range',
			'description' => esc_html__( 'Set the number of products per row on shop archive pages.', 'nvs-forge-learning' ),
			'input_attrs' => array(
				'min'  => 2,
				'max'  => 5,
				'step' => 1
			),
			'default'  => 3,
			'priority' => '10',
		);

		$options['woocommerce_sidebar_position'] = array(
			'id'      => 'woocommerce_sidebar_position',
			'label'   => esc_html__( 'Shop Sidebar Position', 'nvs-forge-learning' ),
			'section' => $section,
			'type'    => 'select',
			'choices' => array(
				'left'  => 'Left',
				'right' => 'Right',
			),
			'description' => esc_html__( 'Choose the shop sidebar position.', 'nvs-forge-learning' ),
			'default'     => 'left',
			'priority'    => '20',
		);

		$options['product_gallery'] = array(
			'id'      => 'product_gallery',
			'label'   => esc_html__( 'Product Gallery', 'nvs-forge-learning' ),
			'section' => $section,
			'type'    => 'select',
			'choices' => array(
				'slider'               => 'Gallery Slider',
				'slider_lightbox'      => 'Gallery Slider + Lightbox',
				'slider_zoom'          => 'Gallery Slider + Zoom',
				'slider_lightbox_zoom' => 'Gallery Slider + Lightbox + Zoom',
			),
			'default'  => 'slider_lightbox',
			'priority' => '30',
		);

		$options['mini_cart'] = array(
			'id'          => 'mini_cart',
			'label'       => esc_html__( 'Mini Cart', 'nvs-forge-learning' ),
			'section'     => $section,
			'type'        => 'checkbox',
			'description' => esc_html__( 'Display the WooCommerce mini cart in the header menu.', 'nvs-forge-learning' ),
			'default'     => false,
			'priority'    => '40',
		);

		$options['quick_view'] = array(
			'id'          => 'quick_view',
			'label'       => esc_html__( 'Quick View', 'nvs-forge-learning' ),
			'section'     => $section,
			'type'        => 'checkbox',
			'description' => esc_html__( 'Display a Quick View button on hover on product archive pages.', 'nvs-forge-learning' ),
			'default'     => true,
			'priority'    => '50',
		);

		$options['add_to_cart'] = array(
			'id'          => 'add_to_cart',
			'label'       => esc_html__( 'Add to Cart', 'nvs-forge-learning' ),
			'section'     => $section,
			'type'        => 'checkbox',
			'description' => esc_html__( 'Display an Add to Cart button on hover on product archive pages.', 'nvs-forge-learning' ),
			'default'     => true,
			'priority'    => '60',
		);
	}



	// Adds the sections to the $options array.
	$options['sections'] = $sections;

	// Adds the panels to the $options array.
	$options['panels'] = $panels;

	// Adds a hook that can be used by child themes or plugins.
	$options = apply_filters( 'nvs_forge_additional_options', $options );

	$customizer_library = Customizer_Library::Instance();
	$customizer_library->add_options( $options );

}
add_action( 'init', 'nvs_forge_theme_options' );
