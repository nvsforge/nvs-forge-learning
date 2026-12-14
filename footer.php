<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package nvsLearning
 * @license GPL 2.0 
 */

$footer_widgets = is_active_sidebar( 'sidebar-footer' ) == true;
$footer_widgets_page_setting = nvs_forge_learning_page_setting( 'footer_widgets', true );

?>

		</div><!-- .nvs-learning-container -->
	</div><!-- #content -->

	<?php do_action( 'nvs_forge_footer_before' ); ?>

	<footer id="colophon" class="site-footer <?php if ( ! is_page() && $footer_widgets || is_page() && ( $footer_widgets && $footer_widgets_page_setting ) ) echo 'footer-active-sidebar'; if ( get_theme_mod( 'footer_layout' ) == 'full-width' ) echo ' full-width';  ?>">

		<?php do_action( 'nvs_forge_footer_top' ); ?>

		<?php if ( $footer_widgets_page_setting ) : ?>
			<div class="nvs-learning-container">
				<?php
					if ( is_active_sidebar( 'sidebar-footer' ) ) {
						$nvs_forge_footer_sidebars = wp_get_sidebars_widgets();
						?>
						<div class="widgets widgets-<?php echo count( $nvs_forge_footer_sidebars['sidebar-footer'] ) ?>" aria-label="<?php esc_attr_e( 'Footer Widgets', 'nvs-forge-learning' ); ?>">
							<?php dynamic_sidebar( 'sidebar-footer' ); ?>
						</div>
						<?php
					}
				?>
			</div><!-- .nvs-learning-container -->
		<?php endif; ?>	

		<div class="bottom-bar">
			<div class="nvs-learning-container">
				<?php if ( get_theme_mod( 'nvs_social_footer', false ) ) nvs_forge_social_icons( 'footer' ); ?>
				<div class="site-info">
					<?php
					nvs_forge_footer_text();

					$credit_text = apply_filters(
						'nvs_forge_footer_credits',
						''
					);

					if ( function_exists( 'the_privacy_policy_link' ) && get_theme_mod( 'footer_privacy_policy_link', true ) ) {
						the_privacy_policy_link( '<span>', '</span>' );
					}

					if ( ! empty( $credit_text ) ) {
						echo wp_kses_post( $credit_text );
					}
					?>
				</div><!-- .site-info -->
				<?php wp_nav_menu( array( 'theme_location' => 'menu-2', 'container_class' => 'footer-menu', 'depth' => 1, 'fallback_cb' => '' ) ); ?>
                <?php nvs_forge_branding_credit(); ?>
			</div><!-- .nvs-learning-container -->
		</div><!-- .bottom-bar -->

		<?php do_action( 'nvs_forge_footer_bottom' ); ?>

	</footer><!-- #colophon -->
</div><!-- #page -->

<?php if ( get_theme_mod( 'scroll_to_top', true ) ) : ?>
	<div id="scroll-to-top" role="button" tabindex="-1">
		<span class="screen-reader-text"><?php esc_html_e( 'Scroll to top', 'nvs-forge-learning' ); ?></span>
		<?php nvs_forge_display_icon( 'up-arrow' ); ?>
	</div>
<?php endif; ?>

<?php wp_footer(); ?>
<?php do_action( 'nvs_forge_footer_after' ); ?>

</body>
</html>
