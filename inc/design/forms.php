<?php
/** Optional shared form field defaults. */
if ( ! defined( 'ABSPATH' ) ) exit;
function nvs_forge_form_fields() {
 return array(
 'radius'=>array('Corner radius',10,0,40),
 'border_width'=>array('Border thickness',1,0,5),
 'border'=>array('Border color','#CCCCCC'),
 'background'=>array('Background','#FFFFFF'),
 'focus'=>array('Focus border color','#B54D00'),
 'padding'=>array('Field padding',12,4,30),
 'spacing'=>array('Field spacing',16,0,40),
 );
}
add_action('customize_register',function($c){
 $section='nvs_global_forms';
 $c->add_section($section,array('panel'=>'nvs_design','title'=>__('Global Form Styling','nvs-forge-learning'),'description'=>__('Optional styling for standard text fields, selects and textareas. Explicit inline styles and utility controls are excluded.','nvs-forge-learning')));
 foreach(array('enabled'=>'Enable global form styling','text_override'=>'Customize field text color') as $key=>$label){
 $id='nvs_form_'.$key;$c->add_setting($id,array('default'=>false,'sanitize_callback'=>'rest_sanitize_boolean'));$c->add_control($id,array('section'=>$section,'label'=>$label,'type'=>'checkbox'));
 }
 foreach(nvs_forge_form_fields()+array('text'=>array('Text color','#102536')) as $key=>$f){
 $id='nvs_form_'.$key;
 if(count($f)===2){$c->add_setting($id,array('default'=>$f[1],'sanitize_callback'=>'sanitize_hex_color'));$c->add_control(new WP_Customize_Color_Control($c,$id,array('section'=>$section,'label'=>$f[0])));}
 else{$c->add_setting($id,array('default'=>$f[1],'sanitize_callback'=>'nvs_forge_design_number'));$c->add_control($id,array('section'=>$section,'label'=>$f[0],'type'=>'number','input_attrs'=>array('min'=>$f[2],'max'=>$f[3],'step'=>1)));}
 }
},20);
add_action('wp_enqueue_scripts',function(){
 if(!get_theme_mod('nvs_form_enabled',false))return;
 $v=array();foreach(nvs_forge_form_fields()+array('text'=>array('Text color','#102536')) as $key=>$f){$raw=get_theme_mod('nvs_form_'.$key,$f[1]);$v[$key]=count($f)===2?(sanitize_hex_color($raw)?:$f[1]):max($f[2],min($f[3],absint($raw))).'px';}
 $types=array('text','email','password','search','tel','url','date','number');
 $fields=array('input:not([type])','textarea','select');foreach($types as $type)$fields[]='input[type="'.$type.'"]';
 $exclude=':not([style]):not([disabled]):not(.qty):not(.wc-block-components-quantity-selector__input):not(.select2-search__field):not([class*="audio"]):not([class*="forge-audio"]):not([class*="forge-audio"] *)';
 $selectors=array();foreach($fields as $field)$selectors[]='body #content form '.$field.$exclude;
 // Block checkout fields can live outside a conventional form element.
 foreach(array('.wc-block-components-text-input input','.wc-blocks-components-select__select','.wc-block-components-textarea','.wc-block-components-combobox .components-combobox-control__input') as $field)$selectors[]='body '.$field.$exclude;
 $css=implode(',',$selectors).'{border-radius:'.$v['radius'].'!important;border-width:'.$v['border_width'].'!important;border-style:solid!important;border-color:'.$v['border'].'!important;background-color:'.$v['background'].'!important;box-sizing:border-box;';
 if(get_theme_mod('nvs_form_text_override',false))$css.='color:'.$v['text'].'!important;';
 $css.='}';
 // Preserve WooCommerce floating-label padding and native control geometry.
 $padding=array();foreach($fields as $field)$padding[]='body #content form '.$field.$exclude.':not(.wc-blocks-components-select__select):not(.components-combobox-control__input):not(.wc-block-components-textarea):not(.wc-block-components-text-input input):not(.wc-block-components-form *)';
 $css.=implode(',',$padding).'{padding:'.$v['padding'].'!important;}';
 $css.=implode(',',array_map(function($s){return $s.':focus';},$selectors)).'{border-color:'.$v['focus'].'!important;outline:2px solid '.$v['focus'].';outline-offset:2px;}';
 $css.='body #content .woocommerce form .form-row,body .wc-block-components-address-form > .wc-block-components-text-input,body .wc-block-components-address-form > .wc-block-components-country-input,body .wc-block-components-address-form > .wc-block-components-state-input{margin-bottom:'.$v['spacing'].';}';
 // Reserve room for the native password visibility control.
 $css.='body #content .woocommerce form .password-input input:not([style]){padding-right:45px!important;}';
 // Keep invalid field indicators visible.
 $css.='body .wc-block-components-text-input.has-error input,body #content .woocommerce form .woocommerce-invalid input{border-color:#b32d2e!important;}';
 wp_add_inline_style('nvs-forge-defaults',$css);
},112);
