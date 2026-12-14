<?php
/** Optional native header background. */
if ( ! defined( 'ABSPATH' ) ) exit;
add_action( 'after_setup_theme', function() {
 add_theme_support( 'custom-header', array( 'width'=>1920, 'height'=>320, 'flex-width'=>true, 'flex-height'=>true, 'header-text'=>false, 'default-image'=>'' ) );
} );
add_action( 'customize_register', function( $c ) {
 $section = $c->get_section( 'header_image' );
 if ( ! $section ) return;
 $section->panel = 'nvs_header_panel';
 $section->priority = 60;
 $fields = array(
 'enabled'=>array( __( 'Enable header background image', 'nvs-forge-learning' ), false, 'checkbox', 'rest_sanitize_boolean' ),
 'mobile'=>array( __( 'Show image on mobile', 'nvs-forge-learning' ), true, 'checkbox', 'rest_sanitize_boolean' ),
 'size'=>array( __( 'Background size', 'nvs-forge-learning' ), 'cover', 'select', function($v){return in_array($v,array('cover','contain','auto'),true)?$v:'cover';} ),
 'position'=>array( __( 'Image position', 'nvs-forge-learning' ), 'center', 'select', function($v){return in_array($v,array('top','center','bottom'),true)?$v:'center';} ),
 'overlay'=>array( __( 'Overlay color', 'nvs-forge-learning' ), '#102536', 'color', 'sanitize_hex_color' ),
 'opacity'=>array( __( 'Overlay opacity (%)', 'nvs-forge-learning' ), 0, 'number', function($v){return max(0,min(100,(int)$v));} ),
 'height'=>array( __( 'Minimum header height (px)', 'nvs-forge-learning' ), 120, 'number', function($v){return max(0,min(600,(int)$v));} ),
 );
 foreach($fields as $key=>$f){
 $id='nvs_forge_header_image_'.$key;
 $c->add_setting($id,array('default'=>$f[1],'sanitize_callback'=>$f[3]));
 $args=array('section'=>'header_image','label'=>$f[0],'type'=>$f[2]);
 if($key==='size') $args['choices']=array('cover'=>__('Cover','nvs-forge-learning'),'contain'=>__('Contain','nvs-forge-learning'),'auto'=>__('Original','nvs-forge-learning'));
 if($key==='position') $args['choices']=array('top'=>__('Top','nvs-forge-learning'),'center'=>__('Center','nvs-forge-learning'),'bottom'=>__('Bottom','nvs-forge-learning'));
 if($key==='opacity'||$key==='height') $args['input_attrs']=array('min'=>0,'max'=>$key==='opacity'?100:600,'step'=>1);
 if($key==='overlay') $c->add_control(new WP_Customize_Color_Control($c,$id,$args)); else $c->add_control($id,$args);
 }
}, 1000 );
add_action('wp_enqueue_scripts',function(){
 if(!get_theme_mod('nvs_forge_header_image_enabled',false)||!get_header_image()) return;
 $url=esc_url_raw(get_header_image());
 if(!$url)return;
 $size=get_theme_mod('nvs_forge_header_image_size','cover'); if(!in_array($size,array('cover','contain','auto'),true))$size='cover';
 $pos=get_theme_mod('nvs_forge_header_image_position','center'); if(!in_array($pos,array('top','center','bottom'),true))$pos='center';
 $hex=sanitize_hex_color(get_theme_mod('nvs_forge_header_image_overlay','#102536'))?:'#102536';
 if(strlen($hex)===4)$hex='#'.$hex[1].$hex[1].$hex[2].$hex[2].$hex[3].$hex[3];
 $rgb=sscanf($hex,'#%02x%02x%02x');
 $opacity=max(0,min(100,(int)get_theme_mod('nvs_forge_header_image_opacity',0)))/100;
 $height=max(0,min(600,(int)get_theme_mod('nvs_forge_header_image_height',120)));
 $rgba='rgba('.implode(',',$rgb).','.$opacity.')';
 $url=str_replace(array('"',"\\", "\n", "\r"),array('%22','%5C','',''),$url);
 $css='#masthead.site-header{background-image:linear-gradient('.$rgba.','.$rgba.'),url("'.$url.'");background-size:'.$size.';background-position:center '.$pos.';background-repeat:no-repeat;min-height:'.$height.'px;}';
 if(!get_theme_mod('nvs_forge_header_image_mobile',true))$css.='@media(max-width:768px){#masthead.site-header{background-image:none;min-height:0;}}';
 wp_add_inline_style('nvs-forge-defaults',$css);
},101);
