<?php
/** Opt-in design controls. */
if ( ! defined( 'ABSPATH' ) ) exit;
function nvs_forge_design_number( $value, $setting ) {
 $attrs = $setting->manager->get_control( $setting->id )->input_attrs;
 return max( $attrs['min'], min( $attrs['max'], absint( $value ) ) );
}
function nvs_forge_design_groups() {
 return array(
 'palette'=>array('Brand palette',array('navy'=>array('Primary','#102536'),'orange'=>array('Accent','#E66A00'),'gold'=>array('Highlight','#FFB000'),'teal'=>array('Teal','#007F83'),'light-gray'=>array('Secondary background','#F5F7F9'),'white'=>array('White','#FFFFFF'))),
 'layout'=>array('Container layout',array('header_width'=>array('Header width',1190,600,2000),'content_width'=>array('Content width',1190,600,2000),'desktop_padding'=>array('Desktop side padding',25,0,80),'mobile_padding'=>array('Mobile side padding',25,0,50))),
 'type'=>array('Navigation typography',array('menu_size'=>array('Main menu font size',14,10,24),'topbar_size'=>array('Top bar font size',13,10,22))),
 'buttons'=>array('Classic WooCommerce purchase buttons',array('button_color'=>array('Background','#B54D00'),'button_hover'=>array('Hover background','#102536'),'button_text'=>array('Text','#FFFFFF'),'button_radius'=>array('Corner radius',10,0,40)))
 );
}
add_action('customize_register',function($c){
 $c->add_panel('nvs_design',array('title'=>__('NVS Global Design','nvs-forge-learning'),'priority'=>36));
 foreach(nvs_forge_design_groups() as $group=>$data){
  $section='nvs_design_'.$group;
  $c->add_section($section,array('panel'=>'nvs_design','title'=>$data[0],'description'=>__('Disabled by default. Enable only if you want to change the existing appearance.','nvs-forge-learning')));
  $id=$section.'_enabled'; $c->add_setting($id,array('default'=>false,'sanitize_callback'=>'rest_sanitize_boolean')); $c->add_control($id,array('section'=>$section,'label'=>__('Enable customization','nvs-forge-learning'),'type'=>'checkbox'));
  foreach($data[1] as $key=>$field){
   $id='nvs_design_'.$key;
   if(count($field)===2){$c->add_setting($id,array('default'=>$field[1],'sanitize_callback'=>'sanitize_hex_color'));$c->add_control(new WP_Customize_Color_Control($c,$id,array('section'=>$section,'label'=>$field[0])));}
   else {$c->add_setting($id,array('default'=>$field[1],'sanitize_callback'=>'nvs_forge_design_number'));$c->add_control($id,array('section'=>$section,'label'=>$field[0],'type'=>'number','input_attrs'=>array('min'=>$field[2],'max'=>$field[3],'step'=>1)));}
  }
 }
});
add_action('wp_enqueue_scripts',function(){
 $css=''; $values=array();
 foreach(nvs_forge_design_groups() as $group=>$data){if('palette' !== $group && !get_theme_mod('nvs_design_'.$group.'_enabled',false))continue;
 foreach($data[1] as $key=>$field){$v=get_theme_mod('orange' === $key && 'palette' === $group ? 'accent_color' : 'nvs_design_'.$key,$field[1]);$values[$key]=count($field)===2?(sanitize_hex_color($v)?:$field[1]):max($field[2],min($field[3],absint($v))).'px';}
 if($group==='palette'){ $css.=':root{';foreach($data[1] as $key=>$field)$css.='--nvs-'.$key.':'.$values[$key].';';$css.='}'; }
 if($group==='layout'){$css.='#masthead:not(.full-width) > .nvs-learning-container,.nvs-topbar > .nvs-learning-container{max-width:'.$values['header_width'].';}body:not(.page-layout-full-width-no-sidebar) #content > .nvs-learning-container{max-width:'.$values['content_width'].';}#masthead > .nvs-learning-container,.nvs-topbar > .nvs-learning-container,body:not(.page-layout-full-width-no-sidebar) #content > .nvs-learning-container{padding-left:'.$values['desktop_padding'].';padding-right:'.$values['desktop_padding'].';}@media(max-width:767px){#masthead > .nvs-learning-container,.nvs-topbar > .nvs-learning-container,body:not(.page-layout-full-width-no-sidebar) #content > .nvs-learning-container{padding-left:'.$values['mobile_padding'].';padding-right:'.$values['mobile_padding'].';}}';}
 if($group==='type'){$css.='#masthead #site-navigation ul.menu > li > a{font-size:'.$values['menu_size'].';}.nvs-topbar,.nvs-topbar a{font-size:'.$values['topbar_size'].';}';}
 if($group==='buttons'){$s='body.woocommerce .products a.add_to_cart_button,body.single-product .summary button.single_add_to_cart_button,body.woocommerce-cart .wc-proceed-to-checkout a.checkout-button,body.woocommerce-checkout #payment button#place_order';$css.=$s.'{background-color:'.$values['button_color'].'!important;color:'.$values['button_text'].'!important;border-radius:'.$values['button_radius'].';}';$css.=implode(',',array_map(function($s){return $s.':hover';},explode(',',$s))).'{background-color:'.$values['button_hover'].'!important;}';}
 }
 if($css)wp_add_inline_style('nvs-forge-defaults',$css);
},110);
