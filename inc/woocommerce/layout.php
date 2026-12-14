<?php
/** Optional WooCommerce summary panel styling. */
if ( ! defined( 'ABSPATH' ) ) exit;
function nvs_forge_wc_layout_page() {
 if ( ! did_action('wp') || ! function_exists('is_cart') ) return '';
 if ( is_cart() ) return 'cart';
 if ( is_checkout() ) return 'checkout';
 if ( is_account_page() ) return 'account';
 return '';
}
function nvs_forge_wc_layout_fields() {
 return array('radius'=>array('Panel corner radius',10,0,40),'padding'=>array('Panel padding',16,0,40),'border_width'=>array('Panel border thickness',1,0,5),'border'=>array('Panel border color','#dddddd'),'background'=>array('Panel background','#ffffff'));
}
add_action('customize_register',function($c){
 if(!class_exists('WooCommerce')) return;
 $s='nvs_wc_layout'; $c->add_section($s,array('title'=>__('NVS WooCommerce Panels','nvs-forge-learning'),'priority'=>38));
 $c->add_setting('nvs_wc_panels_enabled',array('default'=>false,'sanitize_callback'=>'rest_sanitize_boolean'));
 $c->add_control('nvs_wc_panels_enabled',array('section'=>$s,'label'=>__('Customize checkout and cart summary panels','nvs-forge-learning'),'type'=>'checkbox'));
 foreach(nvs_forge_wc_layout_fields() as $key=>$f){
  $id='nvs_wc_panel_'.$key;
  if(count($f)===2){$c->add_setting($id,array('default'=>$f[1],'sanitize_callback'=>'sanitize_hex_color'));$c->add_control(new WP_Customize_Color_Control($c,$id,array('section'=>$s,'label'=>$f[0])));}
  else{$c->add_setting($id,array('default'=>$f[1],'sanitize_callback'=>function($v)use($f){return max($f[2],min($f[3],absint($v)));}));$c->add_control($id,array('section'=>$s,'label'=>$f[0],'type'=>'number','input_attrs'=>array('min'=>$f[2],'max'=>$f[3],'step'=>1)));}
 }
});
add_action('wp_enqueue_scripts',function(){
 $page=nvs_forge_wc_layout_page(); if(!$page)return;
 $css='';
 if($page!=='account'){
  $v=array();foreach(nvs_forge_wc_layout_fields() as $key=>$f){$raw=nvs_forge_inherited_value('nvs_wc_panel_'.$key,$f[1],'nvs_wc_panels_enabled');$v[$key]=count($f)===2?(sanitize_hex_color($raw)?:$f[1]):max($f[2],min($f[3],absint($raw))).'px';}
  $css.='body #content .wc-block-components-address-card,body #content .wc-block-components-totals-wrapper,body #content .wc-block-components-sidebar .wp-block-woocommerce-checkout-order-summary-block,body #content .wp-block-woocommerce-cart-order-summary-block,body #content .woocommerce .cart_totals,body #content .woocommerce #order_review{border-radius:'.$v['radius'].';background-color:'.$v['background'].';}';
  $css.='body #content .wc-block-components-address-card,body #content .wc-block-components-sidebar .wp-block-woocommerce-checkout-order-summary-block,body #content .wp-block-woocommerce-cart-order-summary-block,body #content .woocommerce .cart_totals,body #content .woocommerce #order_review{border:'.$v['border_width'].' solid '.$v['border'].';padding:'.$v['padding'].';box-sizing:border-box;}';
 }
 if($css)wp_add_inline_style('nvs-forge-defaults',$css);
},125);
