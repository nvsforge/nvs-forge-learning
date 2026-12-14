<?php
/** NVS Forge responsive header controls. */
if ( ! defined( 'ABSPATH' ) ) exit;
function nvs_forge_header_mod( $key, $default = true ) { return get_theme_mod( 'nvs_header_' . $key, $default ); }
add_action( 'after_setup_theme', function() { register_nav_menu( 'nvs-topbar', __( 'NVS Top Bar', 'nvs-forge-learning' ) ); } );
add_action( 'customize_register', function( $c ) {
 $c->add_section( 'nvs_header', array( 'title' => __( 'NVS Header & Top Bar', 'nvs-forge-learning' ), 'priority' => 35 ) );
 foreach ( array( 'topbar'=>array(__('Enable top bar','nvs-forge-learning'),false), 'mobile_topbar'=>array(__('Show top bar on mobile','nvs-forge-learning'),true), 'mobile_topbar_menu'=>array(__('Move top bar menu into mobile navigation','nvs-forge-learning'),true), 'account'=>array(__('Show account icon','nvs-forge-learning'),true), 'cart'=>array(__('Show cart icon','nvs-forge-learning'),true), 'search'=>array(__('Show search icon','nvs-forge-learning'),true), 'cart_dropdown'=>array(__('Enable mini-cart dropdown','nvs-forge-learning'),true), 'cart_count'=>array(__('Display cart item count','nvs-forge-learning'),true) ) as $key=>$data ) {
  $id='nvs_header_'.$key; $c->add_setting($id,array('default'=>$data[1],'sanitize_callback'=>'rest_sanitize_boolean')); $c->add_control($id,array('section'=>'nvs_header','label'=>$data[0],'type'=>'checkbox','active_callback'=>in_array($key,array('account','cart','cart_dropdown','cart_count'),true)?function(){return class_exists('WooCommerce');}:'__return_true'));
 }
 foreach(array('email'=>array(__('Contact email','nvs-forge-learning'),'','sanitize_email'),'phone'=>array(__('Telephone','nvs-forge-learning'),'','sanitize_text_field'),'message'=>array(__('Announcement','nvs-forge-learning'),'','sanitize_text_field')) as $key=>$data){
  $id='nvs_header_'.$key; $c->add_setting($id,array('default'=>$data[1],'sanitize_callback'=>$data[2])); $c->add_control($id,array('section'=>'nvs_header','label'=>$data[0],'type'=>'text'));
 }

 foreach(array('background'=>array(__('Top bar background','nvs-forge-learning'),'#102536'),'color'=>array(__('Top bar text','nvs-forge-learning'),'#ffffff')) as $key=>$data){$id='nvs_header_'.$key;$c->add_setting($id,array('default'=>$data[1],'sanitize_callback'=>'sanitize_hex_color'));$c->add_control(new WP_Customize_Color_Control($c,$id,array('section'=>'nvs_header','label'=>$data[0])));}
} );
function nvs_forge_header_stripped(){return function_exists('nvs_forge_learning_page_setting') && nvs_forge_learning_page_setting('layout')==='stripped';}
add_action('nvs_forge_header_before',function(){
 if(!nvs_forge_header_mod('topbar',false)||nvs_forge_header_stripped())return;
 $bg=sanitize_hex_color(nvs_forge_header_mod('background','#102536'))?:'#102536';$fg=sanitize_hex_color(nvs_forge_header_mod('color','#ffffff'))?:'#ffffff';
 echo '<div class="nvs-topbar '.(nvs_forge_header_mod('mobile_topbar')?'':'nvs-topbar-desktop').'" style="background:'.esc_attr($bg).';color:'.esc_attr($fg).'"><div class="nvs-learning-container nvs-topbar-inner"><div class="nvs-topbar-contact">';
 $email=sanitize_email(nvs_forge_header_mod('email',''));$phone=nvs_forge_header_mod('phone','');if($email)echo '<a href="mailto:'.esc_attr($email).'">'.esc_html($email).'</a>';if($phone)echo '<a href="tel:'.esc_attr(preg_replace('/[^0-9+]/','',$phone)).'">'.esc_html($phone).'</a>';
 echo '<span>'.esc_html(nvs_forge_header_mod('message','')).'</span></div><div class="nvs-topbar-links">';
 if(has_nav_menu('nvs-topbar'))wp_nav_menu(array('theme_location'=>'nvs-topbar','container'=>false,'fallback_cb'=>false,'depth'=>1,'menu_class'=>'nvs-topbar-menu','menu_id'=>'nvs-topbar-menu'));
 if(get_theme_mod('nvs_social_topbar',true)) nvs_forge_social_icons('topbar');
 echo '</div></div></div>';
});
function nvs_forge_header_icon($type){$paths=array('account'=>'<circle cx="12" cy="7" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/>','cart'=>'<path d="M2 3h3l3 13h12l2-10H6"/><circle cx="9" cy="21" r="1"/><circle cx="19" cy="21" r="1"/>','search'=>'<circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/>');return '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">'.$paths[$type].'</svg>';}
function nvs_forge_header_cart_count(){return nvs_forge_header_mod('cart_count') ? '<span class="nvs-cart-count">'.esc_html(function_exists('WC')&&WC()->cart?WC()->cart->get_cart_contents_count():0).'</span>' : '';}
add_filter('woocommerce_add_to_cart_fragments',function($f){$f['.nvs-cart-count']=nvs_forge_header_cart_count();return $f;});
add_filter('nvs_forge_display_mini_cart',function($show){return get_theme_mod('header_menu',true)&&nvs_forge_header_mod('cart')?false:$show;});
add_action('nvs_forge_menu_after',function(){
 if(nvs_forge_header_stripped())return;
 echo '<section class="nvs-header-actions" aria-label="'.esc_attr__('Header shortcuts','nvs-forge-learning').'">';
 if(nvs_forge_header_mod('search')){echo '<details class="nvs-header-detail"><summary aria-label="'.esc_attr__('Search','nvs-forge-learning').'">'.nvs_forge_header_icon('search').'</summary><div class="nvs-header-panel">';get_search_form();echo '</div></details>';}
 if(function_exists('wc_get_page_permalink')&&nvs_forge_header_mod('account')){
 echo '<details class="nvs-header-detail"><summary aria-label="'.esc_attr__('My account','nvs-forge-learning').'">'.nvs_forge_header_icon('account').'</summary><div class="nvs-header-panel nvs-account-panel">';
 if(is_user_logged_in()){foreach(wc_get_account_menu_items() as $endpoint=>$label)echo '<a href="'.esc_url(wc_get_account_endpoint_url($endpoint)).'">'.esc_html($label).'</a>';}
 else{echo '<a href="'.esc_url(wc_get_page_permalink('myaccount')).'">'.( 'yes' === get_option( 'woocommerce_enable_myaccount_registration', 'no' ) ? esc_html__('Sign in / Register','nvs-forge-learning') : esc_html__('Sign in','nvs-forge-learning') ).'</a><a href="'.esc_url(wp_lostpassword_url()).'">'.esc_html__('Lost password','nvs-forge-learning').'</a>';}
 echo '</div></details>';}
 if(function_exists('wc_get_cart_url')&&nvs_forge_header_mod('cart')){if(!nvs_forge_header_mod('cart_dropdown')){echo '<a class="nvs-cart-direct" aria-label="'.esc_attr__('Shopping cart','nvs-forge-learning').'" href="'.esc_url(wc_get_cart_url()).'">'.nvs_forge_header_icon('cart').nvs_forge_header_cart_count().'</a>';}else{echo '<details class="nvs-header-detail"><summary aria-label="'.esc_attr__('Shopping cart','nvs-forge-learning').'">'.nvs_forge_header_icon('cart').nvs_forge_header_cart_count().'</summary><div class="nvs-header-panel nvs-cart-panel"><div class="widget_shopping_cart_content">';woocommerce_mini_cart();echo '</div></div></details>';}}
 echo '</section>';
});
add_action('wp_enqueue_scripts',function(){wp_enqueue_style('nvs-header',get_template_directory_uri().'/assets/css/header.css',array('nvs-forge-defaults'),NVS_LEARNING_THEME_VERSION);wp_enqueue_script('nvs-header',get_template_directory_uri().'/assets/js/header.js',array(),NVS_LEARNING_THEME_VERSION,true);if(function_exists('WC')&&nvs_forge_header_mod('cart'))wp_enqueue_script('wc-cart-fragments');},110);
add_filter('body_class',function($classes){if(get_theme_mod('header_menu',true)){if(nvs_forge_header_mod('search'))$classes[]='nvs-custom-search';if(function_exists('wc_get_page_permalink')&&nvs_forge_header_mod('account'))$classes[]='nvs-custom-account';}return $classes;});

// The parent clones the primary menu when the mobile menu first opens.
add_filter('wp_nav_menu_items', function($items,$args){
 if($args->theme_location !== 'menu-1' || !nvs_forge_header_mod('topbar',false) || !nvs_forge_header_mod('mobile_topbar_menu') || !get_theme_mod('mobile_menu',true) || nvs_forge_header_stripped() || !has_nav_menu('nvs-topbar')) return $items;
 $extra=wp_nav_menu(array('theme_location'=>'nvs-topbar','container'=>false,'fallback_cb'=>false,'depth'=>1,'echo'=>false,'items_wrap'=>'%3$s'));
 if($extra) $items .= '<li class="nvs-mobile-topbar-heading" aria-hidden="true"><span>'.esc_html__('More links','nvs-forge-learning').'</span></li>'.preg_replace('/<li\b/', '<li data-nvs-topbar-link="true"', preg_replace('/\s+id="[^"]*"/', '', $extra));
 return $items;
}, 20, 2);
add_filter('body_class',function($classes){if(nvs_forge_header_mod('topbar',false)&&nvs_forge_header_mod('mobile_topbar_menu')&&get_theme_mod('mobile_menu',true)&&get_theme_mod('header_menu',true)&&has_nav_menu('menu-1')&&has_nav_menu('nvs-topbar'))$classes[]='nvs-mobile-topbar-menu';return $classes;});
