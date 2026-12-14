<?php
/**
 * The theme header.
 *
 * This is the template that displays all of the <head> section and everything up until <div class="nvs-learning-container">.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package nvsLearning
 * @license GPL 2.0 
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php if ( function_exists( 'wp_body_open' ) ) {
	wp_body_open();
}
do_action( 'nvs_forge_body_top' );
?>

<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'nvs-forge-learning' ); ?></a>

		<?php if ( class_exists( 'Woocommerce' ) && is_store_notice_showing() ) : ?>
			<div id="topbar">
				<?php nvs_forge_woocommerce_demo_store(); ?>
			</div><!-- #topbar -->
		<?php endif; ?>

		<?php do_action( 'nvs_forge_header_before' ); ?>

		<header id="masthead" class="site-header<?php if ( get_theme_mod( 'header_layout' ) == 'centered' ) echo ' centered'; if ( get_theme_mod( 'sticky_header', true ) ) echo ' sticky'; if ( get_theme_mod( 'tagline' ) && get_bloginfo( 'description' ) ) echo ' tagline'; if ( get_theme_mod( 'mobile_menu', true ) ) echo ' mobile-menu'; ?>" <?php if ( get_theme_mod( 'sticky_header_scaling' ) ) echo 'data-scale-logo="true"' ?> >

			<div class="nvs-learning-container">

					<?php if ( function_exists( 'nvs_forge_premium_setup' ) && is_active_sidebar( 'sidebar-nvs-learning-header' ) ) : ?>
						<?php $nvs_forge_header_sidebars = wp_get_sidebars_widgets(); ?>
						<div class="widgets widgets-<?php echo count( $nvs_forge_header_sidebars['sidebar-nvs-learning-header'] ) ?>" aria-label="<?php esc_attr_e( 'Header Widgets', 'nvs-forge-learning' ); ?>">
							<?php dynamic_sidebar( 'sidebar-nvs-learning-header' ); ?>
						</div>
					<?php else : ?>

					<div class="site-header-inner">

						<div class="site-branding">
							<?php nvs_forge_display_logo(); ?>
						</div><!-- .site-branding -->

						<nav id="site-navigation" class="main-navigation">

							<?php if ( nvs_forge_learning_page_setting( 'layout' ) !== 'stripped' ) : ?>

								<?php $mega_menu_active = function_exists( 'ubermenu' ) || function_exists( 'max_mega_menu_is_enabled' ) && max_mega_menu_is_enabled( 'menu-1' ); ?>

								<?php if ( get_theme_mod( 'mobile_menu', true ) && ! $mega_menu_active ) : ?>
									<a href="#menu" id="mobile-menu-button" role="button" aria-expanded="false">
										<?php nvs_forge_display_icon( 'menu' ); ?>
										<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'nvs-forge-learning' ); ?></span>
									</a>
								<?php endif; ?>
							
								<?php if ( get_theme_mod( 'header_menu', true ) ) : ?>

									<?php do_action( 'nvs_forge_menu_before' ); ?>

									<?php wp_nav_menu( array( 'theme_location' => 'menu-1', 'menu_id' => 'primary-menu' ) ); ?>

									<?php do_action( 'nvs_forge_menu_after' ); ?>
								
								<?php endif; ?>

								<?php if ( function_exists( 'is_woocommerce' ) && ! get_theme_mod( 'header_menu', true ) && get_theme_mod( 'mini_cart', false ) && nvs_forge_header_mod('cart') && ! $mega_menu_active ) nvs_forge_mini_cart(); ?>

								<?php if ( nvs_forge_header_mod('search') && ! get_theme_mod( 'header_menu', true ) && ! $mega_menu_active ) : ?>
									<button type="button" class="search-icon" aria-expanded="false" aria-controls="header-search">
										<span class="screen-reader-text"><?php esc_html_e( 'Open search bar', 'nvs-forge-learning' ); ?></span>
										<?php nvs_forge_display_icon( 'search' ); ?>
									</button>
								<?php endif; ?>

							<?php endif; ?>

							<?php if ( nvs_forge_learning_page_setting( 'layout' ) == 'stripped' ) : ?>
								<ul>
									<li>
										<a href="" class="stripped-backlink" onclick="window.history.go( -1 ); return false;">
											<?php esc_html_e( 'Go back', 'nvs-forge-learning' ); ?>
										</a>
									</li>
								</ul>
							<?php endif; ?>

						</nav><!-- #site-navigation -->

						<?php if ( nvs_forge_header_mod('search') && ! get_theme_mod( 'header_menu', true ) ) : ?>
							<div id="header-search">
								<div class="nvs-learning-container">
									
									<?php get_search_form(); ?>
									<a id="close-search" href="#" role="button">
										<span class="screen-reader-text"><?php esc_html_e( 'Close search bar', 'nvs-forge-learning' ); ?></span>
										<?php nvs_forge_display_icon( 'close' ); ?>
									</a>
								</div>
							</div><!-- #header-search -->
						<?php endif; ?>

					</div><!-- .site-header-inner -->

				<?php endif; // is_active_sidebar ?>
		
			</div><!-- .nvs-learning-container -->
		
		</header><!-- #masthead -->

		<?php do_action( 'nvs_forge_content_before' ); ?>

		<div id="content" class="site-content" tabindex="-1">

			<div class="nvs-learning-container">

				<?php do_action( 'nvs_forge_content_top' ); ?>
