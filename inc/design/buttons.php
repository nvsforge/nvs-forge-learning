<?php
/** Optional, narrowly scoped button defaults. */
if ( ! defined( 'ABSPATH' ) ) exit;
function nvs_forge_button_categories() {
 return array(
 'theme'=>array('Theme buttons','body #content button:not([type="button"]):not([type="reset"]),body #content input[type="submit"],body #content a.button,body a.button.wp-element-button,body button.button.wp-element-button,#site-navigation .menu-button > a,#infinite-handle span > button'),
 'blocks'=>array('Gutenberg buttons','.wp-block-button:not(.is-style-outline) > .wp-block-button__link:not(.has-background):not(.has-text-color)'),
 'forms'=>array('Form submission buttons','body form button[type="submit"],body form input[type="submit"]'),
 'search'=>array('Search buttons','form.search-form > button[type="submit"],form.search-form > input[type="submit"],.wp-block-search .wp-block-search__button,form[role=search] button,form[role=search] input[type="submit"]'),
 'comments'=>array('Comment buttons','#commentform #submit'),
 'woo'=>array('WooCommerce buttons','body .woocommerce a.button,body .woocommerce button.button,body .woocommerce input.button,body .nvs-cart-panel .woocommerce-mini-cart__buttons a.button,body .wc-block-components-button,body .wc-block-components-checkout-place-order-button,body .wc-block-cart__submit-button,body.woocommerce-cart .wp-block-button__link,body.woocommerce-checkout .wp-block-button__link,body .woocommerce a.woocommerce-MyAccount-downloads-file')
 );
}
function nvs_forge_button_fields(){return array(
 'bg'=>array('Background','#B54D00'),'fg'=>array('Text','#FFFFFF'),'hover'=>array('Hover background','#102536'),'hover_fg'=>array('Hover text','#FFFFFF'),'border'=>array('Border color','#B54D00'),
 'border_width'=>array('Border thickness',0,0,8),'radius'=>array('Corner radius',10,0,40),'font'=>array('Font size',14,10,30),'weight'=>array('Font weight',600,100,900),'pad_x'=>array('Horizontal padding',20,0,60),'pad_y'=>array('Vertical padding',12,0,40));}
add_action('customize_register',function($c){
 $section='nvs_extended_buttons';
 $c->add_section($section,array('panel'=>'nvs_design','title'=>'Extended button defaults','description'=>'Optional broad styling for standard content and form buttons. Inline-styled elements and common utility controls are excluded. Existing WooCommerce settings remain available.'));
 foreach(array('enabled'=>'Enable extended button styling')+array_map(function($v){return $v[0];},nvs_forge_button_categories()) as $key=>$label){$id='nvs_btn_'.$key;$c->add_setting($id,array('default'=>$key!=='enabled','sanitize_callback'=>'rest_sanitize_boolean'));$c->add_control($id,array('section'=>$section,'label'=>$label,'type'=>'checkbox'));}
 foreach(nvs_forge_button_fields() as $key=>$f){$id='nvs_btn_'.$key;if(count($f)===2){$c->add_setting($id,array('default'=>$f[1],'sanitize_callback'=>'sanitize_hex_color'));$c->add_control(new WP_Customize_Color_Control($c,$id,array('section'=>$section,'label'=>$f[0])));}else{$c->add_setting($id,array('default'=>$f[1],'sanitize_callback'=>'nvs_forge_design_number'));$c->add_control($id,array('section'=>$section,'label'=>$f[0],'type'=>'number','input_attrs'=>array('min'=>$f[2],'max'=>$f[3],'step'=>$key==='weight'?100:1)));}}
 $c->add_setting('nvs_btn_case',array('default'=>'none','sanitize_callback'=>function($v){return in_array($v,array('none','uppercase','lowercase','capitalize'),true)?$v:'none';}));$c->add_control('nvs_btn_case',array('section'=>$section,'label'=>'Text capitalization','type'=>'select','choices'=>array('none'=>'None','uppercase'=>'Uppercase','lowercase'=>'Lowercase','capitalize'=>'Capitalize')));
},20);
add_action('wp_enqueue_scripts',function(){
 
 $selectors=array();foreach(nvs_forge_button_categories() as $key=>$data){if($key==='woo' ? get_theme_mod('nvs_design_buttons_enabled',false) : (!get_theme_mod('nvs_btn_enabled',false)||!get_theme_mod('nvs_btn_'.$key,true)))continue;foreach(explode(',',$data[1]) as $s)$selectors[]=$s.':not([style]):not(.show-password-input):not(.wc-block-components-quantity-selector__button):not(.remove):not(.remove_from_cart_button):not(.wc-block-cart-item__remove-link):not(.wc-block-components-panel__button):not(.wc-block-components-totals-coupon-link):not([disabled]):not(.disabled):not([aria-disabled="true"])';}
 if(!$selectors)return;
 $v=array();foreach(nvs_forge_button_fields() as $key=>$f){$raw=nvs_forge_inherited_value('nvs_btn_'.$key,$f[1],'nvs_btn_enabled');$v[$key]=count($f)===2?(sanitize_hex_color($raw)?:$f[1]):max($f[2],min($f[3],absint($raw)));}
 $case=get_theme_mod('nvs_btn_case','none');if(!in_array($case,array('none','uppercase','lowercase','capitalize'),true))$case='none';
 $css=implode(',',$selectors).'{background-color:'.$v['bg'].';color:'.$v['fg'].';border:'.$v['border_width'].'px solid '.$v['border'].';border-radius:'.$v['radius'].'px;font-size:'.$v['font'].'px;font-weight:'.$v['weight'].';padding:'.$v['pad_y'].'px '.$v['pad_x'].'px;text-transform:'.$case.';}';
 // Native purchase actions: do not depend on WooCommerce body classes or inline-style exclusions.
 if(!get_theme_mod('nvs_design_buttons_enabled',false)){
  $actions=array('body #page .wc-block-cart__submit-button','body #page .wc-block-components-checkout-place-order-button','body #page ul.products li.product a.added_to_cart','body #page ul.products li.product a.add_to_cart_button','body #masthead .nvs-cart-panel .woocommerce-mini-cart__buttons a');
  // Also support layouts without the parent page wrapper.
  $actions=array_merge($actions,array('body .wc-block-cart__submit-container a.wc-block-cart__submit-button','body .wc-block-checkout__actions button.wc-block-components-checkout-place-order-button','body ul.products li.product a.added_to_cart'));
  $actions=array_map(function($s){return $s.':not([disabled]):not([aria-disabled="true"]):not(.disabled)';},$actions);
  $css.=implode(',',$actions).'{background-color:'.$v['bg'].';color:'.$v['fg'].';border:'.$v['border_width'].'px solid '.$v['border'].';border-radius:'.$v['radius'].'px;font-size:'.$v['font'].'px;font-weight:'.$v['weight'].';padding:'.$v['pad_y'].'px '.$v['pad_x'].'px;text-transform:'.$case.';background-clip:padding-box;}';
  $css.=implode(',',array_map(function($s){return $s.':hover';},$actions)).'{background-color:'.$v['hover'].';color:'.$v['hover_fg'].';}';
 }
 $css.=implode(',',array_map(function($s){return $s.':hover';},$selectors)).'{background-color:'.$v['hover'].';color:'.$v['hover_fg'].';}'; $css=str_replace(';','!important;',$css); wp_add_inline_style('nvs-forge-defaults',$css);
},111);
