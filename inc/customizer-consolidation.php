<?php
/** Organize existing controls without changing their stored setting IDs. */
if ( ! defined( 'ABSPATH' ) ) exit;
add_action( 'customize_register', function( $c ) {
 $panels = array(
  'nvs_design'=>array(__('Global Design','nvs-forge-learning'),25,array('typography'=>__('Font families & base typography','nvs-forge-learning'),'nvs_design_palette'=>__('Colors & Palette','nvs-forge-learning'),'nvs_global_type'=>__('Content font sizes','nvs-forge-learning'),'nvs_fc_content'=>__('Paragraph spacing & overrides','nvs-forge-learning'),'nvs_global_links'=>__('Content links','nvs-forge-learning'),'nvs_extended_buttons'=>__('Buttons','nvs-forge-learning'),'nvs_global_forms'=>__('Forms','nvs-forge-learning'),'nvs_fa'=>__('Font Awesome','nvs-forge-learning'))),
  'nvs_header_panel'=>array(__('Header & Navigation','nvs-forge-learning'),30,array('header'=>__('Header','nvs-forge-learning'),'navigation'=>__('Navigation','nvs-forge-learning'),'nvs_header'=>__('Top bar','nvs-forge-learning'),'nvs_header_icons'=>__('Header icons','nvs-forge-learning'),'nvs_design_type'=>__('Navigation typography','nvs-forge-learning'))),
  'nvs_layout_panel'=>array(__('Layout & Content','nvs-forge-learning'),35,array('nvs_design_layout'=>__('Container layout','nvs-forge-learning'),'pages'=>__('Pages','nvs-forge-learning'),'sidebar'=>__('Sidebar','nvs-forge-learning'))),
  'nvs_footer_panel'=>array(__('Footer','nvs-forge-learning'),45,array('footer'=>__('Footer appearance','nvs-forge-learning'),'nvs_fc_widgets'=>__('Widget layout','nvs-forge-learning'),'nvs_fc_bar'=>__('Copyright bar','nvs-forge-learning'),'nvs_branding'=>__('Branding','nvs-forge-learning'))),
 );
 if ( class_exists('WooCommerce') ) $panels['woocommerce']=array(__('WooCommerce','nvs-forge-learning'),50,array('nvs_shop_cards'=>__('Shop & product cards','nvs-forge-learning'),'nvs_single_product'=>__('Single product','nvs-forge-learning'),'nvs_wc_layout'=>__('Cart, checkout & panels','nvs-forge-learning'),'nvs_account_design'=>__('My Account','nvs-forge-learning'),'nvs_design_buttons'=>__('Classic purchase buttons','nvs-forge-learning')));
 $c->add_section('nvs_branding',array('title'=>__('Branding','nvs-forge-learning')));
 $fields=array('enabled'=>array(__('Display branding','nvs-forge-learning'),true,'checkbox','rest_sanitize_boolean'),'text'=>array(__('Branding text','nvs-forge-learning'),'Powered by NVS Forge Learning for WooCommerce','text','sanitize_text_field'),'url'=>array(__('Branding URL','nvs-forge-learning'),'https://nvsforge.com/','url','esc_url_raw'),'color'=>array(__('Text color','nvs-forge-learning'),'#607D8B','color','sanitize_hex_color'),'link'=>array(__('Link color','nvs-forge-learning'),'#007F83','color','sanitize_hex_color'),'size'=>array(__('Font size','nvs-forge-learning'),12,'number','nvs_forge_design_number'),'align'=>array(__('Alignment','nvs-forge-learning'),'center','select',function($v){return in_array($v,array('left','center','right'),true)?$v:'center';}));
 foreach($fields as $key=>$f){$id='nvs_branding_'.$key;$c->add_setting($id,array('default'=>$f[1],'sanitize_callback'=>$f[3]));$args=array('section'=>'nvs_branding','label'=>$f[0],'type'=>$f[2]);if($key==='size')$args['input_attrs']=array('min'=>10,'max'=>24,'step'=>1);if($key==='align')$args['choices']=array('left'=>__('Left','nvs-forge-learning'),'center'=>__('Center','nvs-forge-learning'),'right'=>__('Right','nvs-forge-learning'));if($f[2]==='color')$c->add_control(new WP_Customize_Color_Control($c,$id,$args));else $c->add_control($id,$args);}
 $c->add_section('nvs_header_icons',array('title'=>__('Header icons','nvs-forge-learning')));
 foreach(array('search','account','cart','cart_dropdown','cart_count') as $key) if($control=$c->get_control('nvs_header_'.$key)) $control->section='nvs_header_icons';
 $c->remove_control('menu_search'); $c->remove_control('mini_cart');
 if(class_exists('WooCommerce')){
  $c->add_section('nvs_single_product',array('title'=>__('Single product','nvs-forge-learning')));
  foreach(array('archive_columns','woocommerce_sidebar_position','quick_view','add_to_cart') as $i=>$id) if($control=$c->get_control($id)){ $control->section='nvs_shop_cards'; $control->priority=$i-10; }
  if($control=$c->get_control('product_gallery')) $control->section='nvs_single_product';
  $c->remove_section('woocommerce');
 }
 foreach($panels as $id=>$p){$panel=$c->get_panel($id);if(!$panel){$c->add_panel($id,array('title'=>$p[0],'priority'=>$p[1]));}else{$panel->title=$p[0];$panel->priority=$p[1];} $priority=10;foreach($p[2] as $sid=>$title){$s=$c->get_section($sid);if($s){$s->panel=$id;$s->title=$title;$s->priority=$priority;$priority+=10;}}}
 foreach(array('accent_color','heading_color','text_color','secondary_text_color') as $i=>$id) if($control=$c->get_control($id)){ $control->section='nvs_design_palette'; $control->priority=20+$i; }
 if($control=$c->get_control('accent_color')) { $control->label=__('Accent color','nvs-forge-learning'); $control->priority=3; }
 $c->remove_control('nvs_design_orange');
 $c->remove_control('nvs_design_palette_enabled');
 if($section=$c->get_section('nvs_design_palette')) $section->description=__('Set global colors and reusable editor presets. Component overrides are grouped in Global Design.','nvs-forge-learning');
 if($s=$c->get_section('blog')){$s->panel='nvs_layout_panel';$s->title=__('Blog & Archives','nvs-forge-learning');$s->priority=40;}
 $c->remove_control('ep_hide_credits');$c->remove_section('ep_footer');$c->remove_panel('theme_settings');
 if($s=$c->get_section('title_tagline'))$s->priority=20;
}, 999 );
function nvs_forge_branding_credit(){
 if(!get_theme_mod('nvs_branding_enabled',true))return;
 $text=get_theme_mod('nvs_branding_text',__('Powered by NVS Forge Learning for WooCommerce','nvs-forge-learning'));if(!trim($text))return;
 $url=get_theme_mod('nvs_branding_url','https://nvsforge.com/');$color=sanitize_hex_color(get_theme_mod('nvs_branding_color','#607D8B'))?:'#607D8B';$link=sanitize_hex_color(get_theme_mod('nvs_branding_link','#007F83'))?:'#007F83';$size=max(10,min(24,absint(get_theme_mod('nvs_branding_size',12))));$align=get_theme_mod('nvs_branding_align','center');if(!in_array($align,array('left','center','right'),true))$align='center';
 echo '<p class="nvs-footer-branding" style="clear:both;margin:8px 0 0;text-align:'.esc_attr($align).';font-size:'.esc_attr($size).'px;color:'.esc_attr($color).'">';
 $prefix='Powered by ';if($url){if(strpos($text,$prefix)===0){echo esc_html($prefix);$text=substr($text,strlen($prefix));}echo '<a style="color:'.esc_attr($link).'" href="'.esc_url($url).'">'.esc_html($text).'</a>';}else echo esc_html($text);echo '</p>';
}

/** Relocate controls after all theme and native sections have registered. */
add_action('customize_register', function($c){
 $groups=array(
 'header'=>__('Colors: Header','nvs-forge-learning'), 'header_image'=>__('Colors: Header image','nvs-forge-learning'), 'navigation'=>__('Colors: Navigation','nvs-forge-learning'), 'nvs_header'=>__('Colors: Top bar','nvs-forge-learning'), 'footer'=>__('Colors: Footer','nvs-forge-learning'), 'nvs_fc_bar'=>__('Colors: Copyright','nvs-forge-learning'), 'nvs_branding'=>__('Colors: Branding','nvs-forge-learning'), 'nvs_extended_buttons'=>__('Colors: Buttons','nvs-forge-learning'), 'nvs_global_forms'=>__('Colors: Forms','nvs-forge-learning'), 'nvs_global_links'=>__('Colors: Content links','nvs-forge-learning'));
 $priority=11;
 foreach($groups as $source=>$title){
  $target='nvs_colors_'.$source; $added=false;
  foreach($c->controls() as $control){
   if($control->section!==$source || !($control instanceof WP_Customize_Color_Control || $control->type==='color' || $source==='nvs_global_links'))continue;
   if(!$added){$c->add_section($target,array('panel'=>'nvs_design','title'=>$title,'priority'=>$priority++));$added=true;}
   $control->section=$target;
  }
 }
 $moves=array('nvs_design_type'=>'typography','nvs_global_type'=>'typography','nvs_fc_content'=>'typography');
 foreach($moves as $source=>$target){foreach($c->controls() as $control){if($control->section!==$source)continue;$control->section=$target;$control->priority+=($source==='nvs_design_type'?100:($source==='nvs_global_type'?200:300));if(substr($control->id,-8)==='_enabled')$control->label=$source==='nvs_design_type'?__('Override navigation typography','nvs-forge-learning'):($source==='nvs_global_type'?__('Override content font sizes','nvs-forge-learning'):__('Override paragraph typography and spacing','nvs-forge-learning'));}$c->remove_section($source);}
 if($section=$c->get_section('typography')){$section->title=__('Typography','nvs-forge-learning');$section->priority=30;}
 if($section=$c->get_section('nvs_design_palette'))$section->priority=10;
 if($control=$c->get_control('retina_logo'))$control->section='title_tagline';
 if($section=$c->get_section('nvs_fc_bar'))$section->title=__('Copyright & branding','nvs-forge-learning');
 foreach($c->controls() as $control)if($control->section==='nvs_branding'){$control->section='nvs_fc_bar';$control->priority+=100;}
 $c->remove_section('nvs_branding');
 if(class_exists('WooCommerce')){
  $c->add_section('nvs_wc_header',array('panel'=>'woocommerce','title'=>__('Store header icons','nvs-forge-learning'),'priority'=>65));
  foreach(array('account','cart','cart_dropdown','cart_count') as $key)if($control=$c->get_control('nvs_header_'.$key))$control->section='nvs_wc_header';
  if($control=$c->get_control('nvs_btn_woo')){$control->section='nvs_design_buttons';$control->label=__('Include store buttons in global button styling','nvs-forge-learning');}
 }
},1100);

/** Unsaved component colors inherit the global palette. Explicit theme mods win. */
add_action('after_setup_theme',function(){
 $map=array('header_background_color'=>'nvs_design_white','menu_link_color'=>'heading_color','menu_link_hover_color'=>'accent_color','current_link_color'=>'accent_color','drop_down_background_color'=>'nvs_design_white','drop_down_menu_link_color'=>'heading_color','drop_down_menu_link_hover_color'=>'accent_color','footer_widget_title_color'=>'heading_color','footer_widget_text_color'=>'text_color','footer_widget_link_color'=>'accent_color','footer_background_color'=>'nvs_design_light-gray','nvs_header_background'=>'nvs_design_navy','nvs_header_color'=>'nvs_design_white','nvs_branding_color'=>'secondary_text_color','nvs_branding_link'=>'accent_color','nvs_global_links_color'=>'accent_color','nvs_global_links_hover'=>'nvs_design_navy','nvs_forge_header_image_overlay'=>'nvs_design_navy');
 $defaults=array('nvs_design_white'=>'#FFFFFF','heading_color'=>'#2d2d2d','accent_color'=>'#E66A00','text_color'=>'#626262','secondary_text_color'=>'#828282','nvs_design_light-gray'=>'#F5F7F9','nvs_design_navy'=>'#102536');
 foreach($map as $id=>$source)add_filter('theme_mod_'.$id,function($value)use($id,$source,$defaults){$mods=get_theme_mods();if(isset($mods[$id]) && $mods[$id]!=='')return $value;return sanitize_hex_color(get_theme_mod($source,$defaults[$source]))?:$defaults[$source];});
},20);

/** Global component defaults and opt-in store overrides. */
function nvs_forge_inheritance_map(){
 return array(
 'nvs_shop_background'=>array('nvs_design_white','#FFFFFF'),'nvs_shop_border'=>array('nvs_global_border','#E5E7EB'),'nvs_shop_title_color'=>array('heading_color','#2D2D2D'),'nvs_shop_price_color'=>array('accent_color','#E66A00'),'nvs_shop_border_width'=>array('nvs_global_border_width',1),'nvs_shop_radius'=>array('nvs_global_radius',10),
 'nvs_wc_panel_background'=>array('nvs_design_white','#FFFFFF'),'nvs_wc_panel_border'=>array('nvs_global_border','#E5E7EB'),'nvs_wc_panel_border_width'=>array('nvs_global_border_width',1),'nvs_wc_panel_radius'=>array('nvs_global_radius',10),
 'nvs_account_background'=>array('nvs_design_white','#FFFFFF'),'nvs_account_text'=>array('text_color','#626262'),'nvs_account_active'=>array('nvs_design_navy','#102536'),'nvs_account_active_text'=>array('nvs_global_contrast','#FFFFFF'),'nvs_account_hover'=>array('nvs_design_light-gray','#F5F7F9'),'nvs_account_hover_text'=>array('accent_color','#E66A00'),'nvs_account_border'=>array('nvs_global_border','#E5E7EB'),'nvs_account_radius'=>array('nvs_global_radius',10),
 'nvs_btn_bg'=>array('accent_color','#E66A00'),'nvs_btn_hover'=>array('nvs_design_navy','#102536'),'nvs_btn_fg'=>array('nvs_global_contrast','#FFFFFF'),'nvs_btn_hover_fg'=>array('nvs_global_contrast','#FFFFFF'),'nvs_btn_border'=>array('nvs_global_border','#E5E7EB'),'nvs_btn_radius'=>array('nvs_global_radius',10));
}
function nvs_forge_inherited_value($id,$default,$flag){
 $map=nvs_forge_inheritance_map();
 if(!isset($map[$id]))return get_theme_mod($id,$default);
 if(get_theme_mod($flag,false))return get_theme_mod($id,$default);
 return get_theme_mod($map[$id][0],$map[$id][1]);
}
add_action('customize_register',function($c){
 foreach(array('colors','background_image') as $id)if($s=$c->get_section($id)){$s->panel='nvs_design';$s->priority=15;}
 foreach($c->controls() as $control)if($control->section==='colors')$control->section='nvs_design_palette';
 $c->remove_section('colors');
 $c->add_section('nvs_global_edges',array('panel'=>'nvs_design','title'=>__('Borders & Corners','nvs-forge-learning'),'priority'=>31));
 foreach(array('nvs_global_border'=>array(__('Border color','nvs-forge-learning'),'#E5E7EB'),'nvs_global_contrast'=>array(__('Contrast text','nvs-forge-learning'),'#FFFFFF')) as $id=>$f){$c->add_setting($id,array('default'=>$f[1],'sanitize_callback'=>'sanitize_hex_color'));$c->add_control(new WP_Customize_Color_Control($c,$id,array('section'=>'nvs_design_palette','label'=>$f[0])));}
 foreach(array('nvs_global_border_width'=>array(__('Border thickness','nvs-forge-learning'),1,5),'nvs_global_radius'=>array(__('Corner radius','nvs-forge-learning'),10,40)) as $id=>$f){$c->add_setting($id,array('default'=>$f[1],'sanitize_callback'=>function($v)use($f){return min($f[2],absint($v));}));$c->add_control($id,array('section'=>'nvs_global_edges','label'=>$f[0],'type'=>'number','input_attrs'=>array('min'=>0,'max'=>$f[2])));}
 foreach(array('nvs_shop_cards_enabled'=>'nvs_shop_','nvs_wc_panels_enabled'=>'nvs_wc_panel_','nvs_account_enabled'=>'nvs_account_','nvs_design_buttons_enabled'=>'nvs_design_button_') as $flag=>$prefix){
 if($control=$c->get_control($flag))$control->label=__('Override global appearance','nvs-forge-learning');
 foreach($c->controls() as $control){if(strpos($control->id,$prefix)!==0 || $control->id===$flag)continue;if(!isset(nvs_forge_inheritance_map()[$control->id]) && $flag!=='nvs_design_buttons_enabled')continue;$control->active_callback=function($control)use($flag){return (bool)$control->manager->get_setting($flag)->value();};}
 }
 $c->remove_control('nvs_btn_woo');
},1200);
