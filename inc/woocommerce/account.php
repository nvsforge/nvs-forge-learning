<?php
/** Optional styling for native WooCommerce account navigation. */
if ( ! defined( 'ABSPATH' ) ) exit;
function nvs_forge_account_fields() {
 return array(
 'icons'=>array('Display navigation icons',true), 'border_enabled'=>array('Display navigation border',true),
 'background'=>array('Navigation background','#ffffff'), 'text'=>array('Navigation text','#102536'), 'active'=>array('Active item background','#102536'), 'active_text'=>array('Active item text','#ffffff'), 'hover'=>array('Hover background','#f5f7f9'), 'hover_text'=>array('Hover text','#102536'), 'border'=>array('Navigation border color','#dddddd'),
 'radius'=>array('Navigation corner radius',10,0,40), 'spacing'=>array('Navigation spacing',8,0,24), 'padding'=>array('Item padding',12,4,24));
}
add_action('customize_register',function($c){
 if(!class_exists('WooCommerce'))return;
 $s='nvs_account_design';$c->add_section($s,array('title'=>__('NVS My Account','nvs-forge-learning'),'priority'=>39));
 $c->add_setting('nvs_account_enabled',array('default'=>false,'sanitize_callback'=>'rest_sanitize_boolean'));
 $c->add_control('nvs_account_enabled',array('section'=>$s,'label'=>__('Enable account navigation styling','nvs-forge-learning'),'type'=>'checkbox'));
 foreach(nvs_forge_account_fields() as $key=>$f){
  $id='nvs_account_'.$key;$label=translate($f[0],'nvs-forge-learning');
  if(is_bool($f[1])){$c->add_setting($id,array('default'=>$f[1],'sanitize_callback'=>'rest_sanitize_boolean'));$c->add_control($id,array('section'=>$s,'label'=>$label,'type'=>'checkbox'));}
  elseif(is_string($f[1])){$c->add_setting($id,array('default'=>$f[1],'sanitize_callback'=>'sanitize_hex_color'));$c->add_control(new WP_Customize_Color_Control($c,$id,array('section'=>$s,'label'=>$label)));}
  else{$c->add_setting($id,array('default'=>$f[1],'sanitize_callback'=>function($v)use($f){return max($f[2],min($f[3],(int)$v));}));$c->add_control($id,array('section'=>$s,'label'=>$label,'type'=>'number','input_attrs'=>array('min'=>$f[2],'max'=>$f[3],'step'=>1)));}
 }
});
add_action('wp_enqueue_scripts',function(){
 if(!function_exists('is_account_page')||!is_account_page())return;
 $v=array();foreach(nvs_forge_account_fields() as $key=>$f){$raw=nvs_forge_inherited_value('nvs_account_'.$key,$f[1],'nvs_account_enabled');$v[$key]=is_bool($f[1])?rest_sanitize_boolean($raw):(is_string($f[1])?(sanitize_hex_color($raw)?:$f[1]):max($f[2],min($f[3],(int)$raw)).'px');}
 $n='body.woocommerce-account .woocommerce .woocommerce-MyAccount-navigation';$a=$n.' ul li > a';
 $css="$n{border:0;box-shadow:none;min-width:0;} $n ul{list-style:none;margin:0;padding:{$v['spacing']};background:{$v['background']};border-radius:{$v['radius']};border:".($v['border_enabled']?'1px solid '.$v['border']:'0').";box-sizing:border-box;}";
 $css.="$n ul li{list-style:none;margin:0 0 {$v['spacing']};padding:0;border:0;} $n ul li:last-child{margin-bottom:0;} {$a}{display:flex;align-items:center;gap:10px;padding:{$v['padding']};border:0;border-radius:{$v['radius']};color:{$v['text']};text-decoration:none;line-height:1.4;box-sizing:border-box;}";
 $css.="{$a}:hover,{$a}:focus-visible{background:{$v['hover']};color:{$v['hover_text']};} $n ul li.is-active > a,$a".'[aria-current="page"]'."{background:{$v['active']};color:{$v['active_text']};font-weight:600;} {$a}:focus-visible{outline:2px solid currentColor;outline-offset:-3px;}";
 $css.="@media(max-width:767px){{$n}{float:none;width:100%;margin:0 0 24px;}body.woocommerce-account .woocommerce .woocommerce-MyAccount-content{float:none;width:100%;}}";
 if($v['icons']){
  $paths=array('dashboard'=>'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z','orders'=>'M4 7h16l1 14H3z M8 7V5a4 4 0 0 1 8 0v2','downloads'=>'M12 3v12m-5-5 5 5 5-5M4 16v5h16v-5','edit-address'=>'M20 10c0 6-8 11-8 11S4 16 4 10a8 8 0 1 1 16 0z M12 7a3 3 0 1 0 0 6 3 3 0 1 0 0-6','edit-account'=>'M12 3a4 4 0 1 0 0 8 4 4 0 1 0 0-8 M4 21v-2a8 8 0 0 1 16 0v2','customer-logout'=>'M10 3H4v18h6 M9 12h12m-5-5 5 5-5 5','restrict-pages-overview'=>'M2 8l10-5 10 5-10 5z M6 10v7l6 4 6-4v-7','forge-certificates'=>'M12 3a7 7 0 1 0 0 14 7 7 0 1 0 0-14 M8 16l-2 6 6-3 6 3-2-6','forge-results'=>'M4 20V12h4v8 M10 20V4h4v16 M16 20V8h4v12','licenses'=>'M14 3a6 6 0 1 0 4 10l3 3v4h-4v-3h-3l-3-3');
  $mask=function($p){return 'url("data:image/svg+xml,'.rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="black" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="'.$p.'"/></svg>').'")';};
  $css.="{$a}::before{content:'';display:block;flex:0 0 18px;width:18px;height:18px;background:currentColor;mask:".$mask('M4 6h16M4 12h16M4 18h16')." center/contain no-repeat;-webkit-mask:".$mask('M4 6h16M4 12h16M4 18h16')." center/contain no-repeat;}";
  foreach($paths as $key=>$p){$css.="$n li.woocommerce-MyAccount-navigation-link--$key > a::before{mask-image:".$mask($p).';-webkit-mask-image:'.$mask($p).';}';}
 }
 wp_add_inline_style('nvs-forge-defaults',$css);
},130);
