<?php
/** Optional footer and content refinements. */
if ( ! defined( 'ABSPATH' ) ) exit;
function nvs_forge_footer_content_groups() {
 return array(
  'bar'=>array('Copyright bar',array('background'=>array('Background','#ffffff'),'text'=>array('Text','#102536'),'link'=>array('Links','#102536'),'hover'=>array('Link hover','#B54D00'),'border'=>array('Top border','#e6e6e6'),'padding'=>array('Vertical padding',25,0,80),'size'=>array('Font size',13,10,24))),
  'widgets'=>array('Footer widget layout',array('columns'=>array('Desktop columns',4,1,10),'tablet'=>array('Tablet columns',2,1,4),'gap'=>array('Widget gap',25,0,80))),
  'content'=>array('Content typography',array('size'=>array('Body font size',16,12,24),'leading'=>array('Line height (%)',165,120,220),'spacing'=>array('Paragraph spacing',20,0,48)))
 );
}
add_action('customize_register',function($c){
 foreach(nvs_forge_footer_content_groups() as $group=>$data){
  $section='nvs_fc_'.$group;
  $c->add_section($section,array('panel'=>'nvs_design','title'=>$data[0],'description'=>'Optional overrides. Existing appearance is preserved when disabled.'));
  $id=$section.'_enabled';
  $c->add_setting($id,array('default'=>false,'sanitize_callback'=>'rest_sanitize_boolean'));
  $c->add_control($id,array('section'=>$section,'label'=>'Enable customization','type'=>'checkbox'));
  foreach($data[1] as $key=>$field){
   $id=$section.'_'.$key;
   if(count($field)===2){$c->add_setting($id,array('default'=>$field[1],'sanitize_callback'=>'sanitize_hex_color'));$c->add_control(new WP_Customize_Color_Control($c,$id,array('section'=>$section,'label'=>$field[0])));}
   else {$c->add_setting($id,array('default'=>$field[1],'sanitize_callback'=>'nvs_forge_design_number'));$c->add_control($id,array('section'=>$section,'label'=>$field[0],'type'=>'number','input_attrs'=>array('min'=>$field[2],'max'=>$field[3],'step'=>1)));}
  }
 }
},20);
add_action('wp_enqueue_scripts',function(){
 $css='';
 foreach(nvs_forge_footer_content_groups() as $group=>$data){
  $section='nvs_fc_'.$group;
  if(!get_theme_mod($section.'_enabled',false))continue;
  $v=array();
  foreach($data[1] as $key=>$field){$raw=get_theme_mod($section.'_'.$key,$field[1]);$v[$key]=count($field)===2?(sanitize_hex_color($raw)?:$field[1]):max($field[2],min($field[3],absint($raw)));}
  if($group==='bar'){
   $css.='#colophon.site-footer .bottom-bar{background-color:'.$v['background'].';color:'.$v['text'].';border-top-color:'.$v['border'].';padding:'.$v['padding'].'px 0;}#colophon .bottom-bar .site-info,#colophon .bottom-bar .footer-menu{font-size:'.$v['size'].'px;}#colophon .bottom-bar a{color:'.$v['link'].';}#colophon .bottom-bar a:hover,#colophon .bottom-bar a:focus-visible{color:'.$v['hover'].';}';
  }elseif($group==='widgets'){
   $css.='#colophon.site-footer .widgets{display:grid;grid-template-columns:repeat('.$v['columns'].',minmax(0,1fr));gap:'.$v['gap'].'px;}#colophon.site-footer .widgets::after{display:none;}#colophon.site-footer .widgets .widget{float:none;width:auto!important;min-width:0;margin:0;box-sizing:border-box;}@media(max-width:1024px){#colophon.site-footer .widgets{grid-template-columns:repeat('.$v['tablet'].',minmax(0,1fr));}}@media(max-width:767px){#colophon.site-footer .widgets{grid-template-columns:minmax(0,1fr);}}';
  }elseif($group==='content'){
   $css.='body:not(.woocommerce):not(.woocommerce-page) .entry-content > p:not([style]):not([class*="font-size"]){font-size:'.$v['size'].'px;line-height:'.$v['leading'].'%;margin-bottom:'.$v['spacing'].'px;}';
  }
 }
 if($css)wp_add_inline_style('nvs-forge-defaults',$css);
},120);
