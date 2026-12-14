<?php
/** Optional classic WooCommerce catalog presentation. */
if ( ! defined( 'ABSPATH' ) ) exit;
function nvs_forge_shop_fields() {
 return array(
 'background'=>array('Card background','#ffffff'), 'border'=>array('Border color','#e5e7eb'), 'title_color'=>array('Product title color','#102536'), 'price_color'=>array('Price color','#B54D00'),
 'border_width'=>array('Border thickness',1,0,5), 'radius'=>array('Card corner radius',10,0,40), 'padding'=>array('Card padding',18,0,40), 'gap'=>array('Grid spacing',24,8,60), 'image_radius'=>array('Image corner radius',6,0,40), 'title_size'=>array('Title font size',18,12,32), 'price_size'=>array('Price font size',16,12,32), 'columns'=>array('Desktop columns',3,1,5), 'tablet_columns'=>array('Tablet columns',2,1,4), 'mobile_columns'=>array('Mobile columns',1,1,2)
 );
}
add_action('customize_register',function($c){
 if(!class_exists('WooCommerce')) return;
 $s='nvs_shop_cards';
 $c->add_section($s,array('title'=>__('NVS Shop & Product Cards','nvs-forge-learning'),'priority'=>37,'description'=>__('Optional styling for classic shop and product category grids. Product Collection blocks are unchanged.','nvs-forge-learning')));
 $c->add_setting( 'nvs_shop_catalog_list', array( 'default' => true, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
 $c->add_control( 'nvs_shop_catalog_list', array(
  'section' => $s,
  'label' => __( 'Use catalog list layout', 'nvs-forge-learning' ),
  'description' => __( 'Show one product per row with an image, short description and visible purchase action.', 'nvs-forge-learning' ),
  'type' => 'checkbox',
 ) );
 $c->add_setting($s.'_enabled',array('default'=>false,'sanitize_callback'=>'rest_sanitize_boolean'));
 $c->add_control($s.'_enabled',array('section'=>$s,'label'=>__('Enable shop customization','nvs-forge-learning'),'type'=>'checkbox'));
 foreach(nvs_forge_shop_fields() as $key=>$f){
 $id='nvs_shop_'.$key;
 if(count($f)===2){$c->add_setting($id,array('default'=>$f[1],'sanitize_callback'=>'sanitize_hex_color'));$c->add_control(new WP_Customize_Color_Control($c,$id,array('section'=>$s,'label'=>$f[0])));}
 else {$c->add_setting($id,array('default'=>$f[1],'sanitize_callback'=>function($v) use ($f){return max($f[2],min($f[3],(int)$v));}));$c->add_control($id,array('section'=>$s,'label'=>$f[0],'type'=>'number','input_attrs'=>array('min'=>$f[2],'max'=>$f[3],'step'=>1)));}
 }
 foreach(array('shadow'=>'Subtle card shadow','center'=>'Center product text','equal'=>'Align purchase buttons at bottom') as $key=>$label){$id='nvs_shop_'.$key;$c->add_setting($id,array('default'=>true,'sanitize_callback'=>'rest_sanitize_boolean'));$c->add_control($id,array('section'=>$s,'label'=>$label,'type'=>'checkbox'));}
});
add_action('wp_enqueue_scripts',function(){
 if(!function_exists('is_shop') || !(is_shop() || is_product_taxonomy())) return;
 $v=array();foreach(nvs_forge_shop_fields() as $key=>$f){$raw=nvs_forge_inherited_value('nvs_shop_'.$key,$f[1],'nvs_shop_cards_enabled');$v[$key]=count($f)===2?(sanitize_hex_color($raw)?:$f[1]):max($f[2],min($f[3],(int)$raw));}
 $g='body.woocommerce ul.products';$p=$g.' li.product';
 $css="{$g}{display:grid;grid-template-columns:repeat({$v['columns']},minmax(0,1fr));gap:{$v['gap']}px;} $g::before,$g::after{display:none;content:none;} {$p}{float:none!important;clear:none!important;width:auto!important;margin:0!important;min-width:0;box-sizing:border-box;background:{$v['background']};border:{$v['border_width']}px solid {$v['border']};border-radius:{$v['radius']}px;padding:{$v['padding']}px;position:relative;} $p a img{border-radius:{$v['image_radius']}px;} $p .woocommerce-loop-product__title{color:{$v['title_color']};font-size:{$v['title_size']}px;} $p .price{color:{$v['price_color']};font-size:{$v['price_size']}px;}";
 if(get_theme_mod('nvs_shop_shadow',true)) $css.="{$p}{box-shadow:0 3px 12px rgba(0,0,0,.06);}";
 if(get_theme_mod('nvs_shop_center',true)) $css.="{$p}{text-align:center;}";
 if(get_theme_mod('nvs_shop_equal',true)) $css.="{$p}{display:flex;flex-direction:column;} $p > .button{margin-top:auto;align-self:center;}";
 $css.="@media(max-width:1024px){{$g}{grid-template-columns:repeat({$v['tablet_columns']},minmax(0,1fr));}} @media(max-width:600px){{$g}{grid-template-columns:repeat({$v['mobile_columns']},minmax(0,1fr));}}";
 wp_add_inline_style('nvs-forge-defaults',$css);
},120);

/**
 * Apply the catalog layout to the classic storefront archive loop.
 */
function nvs_forge_is_catalog_list() {
	return function_exists( 'is_shop' )
		&& ( is_shop() || is_product_taxonomy() )
		&& get_theme_mod( 'nvs_shop_catalog_list', true )
		&& ! wc_get_loop_prop( 'is_shortcode' )
		&& ! wc_get_loop_prop( 'name' );
}

add_filter( 'woocommerce_product_loop_start', function ( $html ) {
	if ( nvs_forge_is_catalog_list() ) {
		$tags = new WP_HTML_Tag_Processor( $html );
		if ( $tags->next_tag( 'UL' ) ) {
			$tags->add_class( 'nvs-catalog-list' );
			return $tags->get_updated_html();
		}
	}
	return $html;
} );

add_action( 'woocommerce_before_shop_loop_item_title', function () {
	if ( nvs_forge_is_catalog_list() ) {
		echo '<div class="nvs-catalog-details">';
	}
}, 99 );

add_action( 'woocommerce_after_shop_loop_item_title', function () {
	if ( ! nvs_forge_is_catalog_list() ) {
		return;
	}

	woocommerce_template_single_excerpt();
}, 15 );

add_action( 'woocommerce_after_shop_loop_item', function () {
	if ( ! nvs_forge_is_catalog_list() ) {
		return;
	}

	global $product;
	$show_purchase = get_theme_mod( 'add_to_cart', true );
	$read_more = __( 'Read more', 'nvs-forge-learning' );
	echo '<div class="nvs-catalog-actions">';
	// WooCommerce links unavailable simple products to their details in any locale.
	$details_only = $show_purchase && (
		( $product->is_type( 'simple' ) && ( ! $product->is_purchasable() || ! $product->is_in_stock() ) )
		|| $read_more === $product->add_to_cart_text()
	);
	if ( ! $details_only ) {
		printf(
			'<a class="nvs-catalog-read-more" href="%1$s" aria-label="%2$s">%3$s</a>',
			esc_url( $product->get_permalink() ),
			/* translators: %s: product name. */
			esc_attr( sprintf( __( 'Read more about %s', 'nvs-forge-learning' ), $product->get_name() ) ),
			esc_html( $read_more )
		);
	}
	if ( $show_purchase ) {
		woocommerce_template_loop_add_to_cart();
	}
	echo '</div></div>';
}, 20 );

add_action( 'wp_enqueue_scripts', function () {
	if ( nvs_forge_is_catalog_list() ) {
		wp_enqueue_style(
			'nvs-forge-catalog',
			get_template_directory_uri() . '/assets/css/catalog.css',
			array( 'nvs-forge-defaults', 'nvs-learning-woocommerce-style' ),
			NVS_LEARNING_THEME_VERSION
		);
	}
}, 120 );
