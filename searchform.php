<form method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ) ?>">
	
	<input type="search" name="s" aria-label="<?php esc_attr_e( 'Search for:', 'nvs-forge-learning' ); ?>" placeholder="<?php esc_attr_e( 'Search', 'nvs-forge-learning') ?>" value="<?php echo get_search_query(); ?>" />
	<button type="submit">
		<span class="screen-reader-text"><?php esc_html_e( 'Search', 'nvs-forge-learning' ); ?></span>
		<?php nvs_forge_display_icon( 'search' ); ?>
	</button>
</form>
