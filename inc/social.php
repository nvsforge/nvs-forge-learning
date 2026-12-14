<?php
/** Shared social profiles for the top bar and footer. */
if ( ! defined( 'ABSPATH' ) ) exit;
function nvs_forge_social_platforms() {
 return array(
 'facebook'=>array(__('Facebook','nvs-forge-learning'),'facebook-f'),
 'instagram'=>array(__('Instagram','nvs-forge-learning'),'instagram'),
 'linkedin'=>array(__('LinkedIn','nvs-forge-learning'),'linkedin-in'),
 'github'=>array(__('GitHub','nvs-forge-learning'),'github'),
 'youtube'=>array(__('YouTube','nvs-forge-learning'),'youtube'),
 'twitter'=>array(__('X (Twitter)','nvs-forge-learning'),'twitter'),
 'tiktok'=>array(__('TikTok','nvs-forge-learning'),'tiktok')
 );
}
function nvs_forge_social_url($value) { return esc_url_raw($value,array('http','https')); }
function nvs_forge_social_alignment($value) { return in_array($value,array('left','center','right'),true)?$value:'center'; }
add_action('customize_register',function($c){
 $c->add_section('nvs_social',array('title'=>__('Social Media','nvs-forge-learning'),'priority'=>21,'description'=>__('Enter profile URLs once for the top bar and footer. Empty fields are hidden.','nvs-forge-learning')));
 foreach(nvs_forge_social_platforms() as $key=>$platform){
  $id='nvs_header_'.$key;
  $c->add_setting($id,array('default'=>'','sanitize_callback'=>'nvs_forge_social_url'));
  $c->add_control($id,array('section'=>'nvs_social','label'=>$platform[0],'type'=>'url'));
 }
 foreach(array('topbar'=>array('nvs_header',true),'footer'=>array('nvs_fc_bar',false)) as $key=>$data){
  $id='nvs_social_'.$key;
  $c->add_setting($id,array('default'=>$data[1],'sanitize_callback'=>'rest_sanitize_boolean'));
  $c->add_control($id,array('section'=>$data[0],'label'=>__('Display social media icons','nvs-forge-learning'),'type'=>'checkbox','priority'=>90));
 }
 $c->add_setting('nvs_social_footer_align',array('default'=>'center','sanitize_callback'=>'nvs_forge_social_alignment'));
 $c->add_control('nvs_social_footer_align',array('section'=>'nvs_fc_bar','label'=>__('Social icon alignment','nvs-forge-learning'),'type'=>'select','priority'=>91,'choices'=>array('left'=>__('Left','nvs-forge-learning'),'center'=>__('Center','nvs-forge-learning'),'right'=>__('Right','nvs-forge-learning')),'active_callback'=>function($control){return (bool)$control->manager->get_setting('nvs_social_footer')->value();}));
},1300);
function nvs_forge_social_icons($location){
 $links=array();
 foreach(nvs_forge_social_platforms() as $key=>$platform){
  $url=esc_url(get_theme_mod('nvs_header_'.$key,''),array('http','https'));
  if(!$url)continue;
  $links[]='<a href="'.$url.'" target="_blank" rel="noopener noreferrer" aria-label="'.esc_attr($platform[0]).'" title="'.esc_attr($platform[0]).'"><span class="fab fa-'.esc_attr($platform[1]).'" aria-hidden="true"></span></a>';
 }
 if(!$links)return;
 $class=$location==='footer'?'nvs-social-footer nvs-social-'.nvs_forge_social_alignment(get_theme_mod('nvs_social_footer_align','center')):'nvs-social-topbar';
 echo '<span class="nvs-social-icons '.esc_attr($class).'">'.implode('',$links).'</span>'; // Links are escaped individually above.
}
add_action('wp_enqueue_scripts',function(){
 // Social icons remain available even when optional content icon support is disabled.
 if(!(get_theme_mod('nvs_header_topbar',false)&&get_theme_mod('nvs_social_topbar',true))&&!get_theme_mod('nvs_social_footer',false))return;
 $has_profile=false;foreach(nvs_forge_social_platforms() as $key=>$platform){if(nvs_forge_social_url(get_theme_mod('nvs_header_'.$key,''))){$has_profile=true;break;}}
 if(!$has_profile)return;
 if(!wp_style_is('nvs-theme-icons','enqueued'))wp_enqueue_style('nvs-theme-icons',get_template_directory_uri().'/assets/fontawesome/icons.css',array(),NVS_LEARNING_THEME_VERSION);
},120);
