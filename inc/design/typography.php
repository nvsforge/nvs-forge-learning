<?php
if ( ! defined( 'ABSPATH' ) ) exit;
function nvs_forge_global_type_fields() {
 return array('body'=>array('Body size',16,12,24),'leading'=>array('Body line height (%)',165,120,220),'h1'=>array('H1 size',40,20,80),'h2'=>array('H2 size',32,18,64),'h3'=>array('H3 size',26,16,48),'h4'=>array('H4 size',20,14,40),'h5'=>array('H5 size',18,12,36),'h6'=>array('H6 size',16,12,32));
}
add_action('customize_register',function($c){
 foreach(array('nvs_global_type'=>'Global typography','nvs_global_links'=>'Content links','nvs_fa'=>'Font Awesome') as $id=>$title){
  $c->add_section($id,array('panel'=>'nvs_design','title'=>$title));
  $c->add_setting($id.'_enabled',array('default'=>$id!=='nvs_global_links','sanitize_callback'=>'rest_sanitize_boolean'));
  $c->add_control($id.'_enabled',array('section'=>$id,'label'=>'Enable '.$title,'type'=>'checkbox'));
 }
 foreach(nvs_forge_global_type_fields() as $key=>$f){$id='nvs_global_type_'.$key;$c->add_setting($id,array('default'=>$f[1],'sanitize_callback'=>'nvs_forge_design_number'));$c->add_control($id,array('section'=>'nvs_global_type','label'=>$f[0],'type'=>'number','input_attrs'=>array('min'=>$f[2],'max'=>$f[3],'step'=>1)));}
 foreach(array('color'=>'#007F83','hover'=>'#B54D00') as $key=>$default){$id='nvs_global_links_'.$key;$c->add_setting($id,array('default'=>$default,'sanitize_callback'=>'sanitize_hex_color'));$c->add_control(new WP_Customize_Color_Control($c,$id,array('section'=>'nvs_global_links','label'=>$key==='color'?'Link color':'Hover color')));}
 foreach(array('frontend'=>'Frontend','editor'=>'Block editor') as $key=>$label){$id='nvs_fa_'.$key;$c->add_setting($id,array('default'=>true,'sanitize_callback'=>'rest_sanitize_boolean'));$c->add_control($id,array('section'=>'nvs_fa','label'=>$label,'type'=>'checkbox'));}
});
/** Smaller screens inherit an explicitly saved base size unless overridden. */
function nvs_forge_device_sizes() {
	return array(
		'tablet' => array( 'body' => 16, 'h1' => 34, 'h2' => 28, 'h3' => 24, 'h4' => 20, 'h5' => 18, 'h6' => 16 ),
		'mobile' => array( 'body' => 15, 'h1' => 28, 'h2' => 24, 'h3' => 20, 'h4' => 18, 'h5' => 16, 'h6' => 15 ),
	);
}

function nvs_forge_device_size_sanitize( $value, $setting ) {
	return '' === $value ? '' : nvs_forge_design_number( $value, $setting );
}

add_action( 'customize_register', function ( $manager ) {
	$fields = nvs_forge_global_type_fields();
	$labels = array(
		'tablet' => __( 'Tablet (768–1024px)', 'nvs-forge-learning' ),
		'mobile' => __( 'Mobile (up to 767px)', 'nvs-forge-learning' ),
	);
	foreach ( nvs_forge_device_sizes() as $device => $sizes ) {
		foreach ( $sizes as $key => $size ) {
			$id = 'nvs_global_type_' . $device . '_' . $key;
			$manager->add_setting( $id, array(
				'default' => '',
				'sanitize_callback' => 'nvs_forge_device_size_sanitize',
			) );
			$manager->add_control( $id, array(
				'section' => 'nvs_global_type',
				'priority' => 'tablet' === $device ? 20 : 30,
				'label' => $labels[ $device ] . ' · ' . ( 'body' === $key ? __( 'Body', 'nvs-forge-learning' ) : strtoupper( $key ) ) . ' (px)',
				'description' => 'body' === $key ? __( 'Leave blank to inherit a saved base size or use the recommended size.', 'nvs-forge-learning' ) : '',
				'type' => 'number',
				'input_attrs' => array(
					'min' => $fields[ $key ][2], 'max' => $fields[ $key ][3], 'step' => 1,
					'placeholder' => absint( get_theme_mod( 'nvs_global_type_' . $key, $size ) ),
				),
			) );
		}
	}
} );

function nvs_forge_editor_fonts_css() {
	$body = get_theme_mod( 'body_font', 'Open Sans' );
	$heading = get_theme_mod( 'heading_font', 'Montserrat' );
	$body_stack = 'Open Sans' === $body ? '"Open Sans",sans-serif' : customizer_library_get_font_stack( $body );
	$heading_stack = 'Montserrat' === $heading ? '"Montserrat",sans-serif' : customizer_library_get_font_stack( $heading );
	$text = sanitize_hex_color( get_theme_mod( 'text_color', '#626262' ) ) ?: '#626262';
	$title = sanitize_hex_color( get_theme_mod( 'heading_color', '#2d2d2d' ) ) ?: '#2d2d2d';
	$css = '.editor-styles-wrapper{font-family:' . $body_stack . ';color:' . $text . ';font-size:15px;line-height:1.7333;}';
	$selector = '.editor-styles-wrapper :where(h1,h2,h3,h4,h5,h6):not(.editor-post-title__input)';
	$css .= $selector . ':where(:not(.has-text-color)){color:' . $title . ';}';
	$css .= $selector . ':where(:not([class*="-font-family"])){font-family:' . $heading_stack . ';font-weight:600;}';
	return $css;
}

function nvs_forge_global_type_css( $root ) {
	$css = '';
	if ( get_theme_mod( 'nvs_global_type_enabled', true ) ) {
		$fields = nvs_forge_global_type_fields();
		$devices = nvs_forge_device_sizes();
		$queries = array( 'desktop' => '', 'tablet' => '(max-width:1024px)', 'mobile' => '(max-width:767px)' );
		$exclude = ':not([style*="font-size"]):not([class*="font-size"]):not(.editor-post-title__input)';
		$leading = max( 120, min( 220, absint( get_theme_mod( 'nvs_global_type_leading', 165 ) ) ) );
		$previous = array();
		$selectors = '';
		foreach ( $queries as $device => $query ) {
			$rules = '';
			foreach ( $fields as $key => $field ) {
				if ( 'leading' === $key ) {
					continue;
				}
				$default = $devices[ $device ][ $key ] ?? $field[1];
				$size = get_theme_mod( 'nvs_global_type_' . $key, $default );
				if ( $query ) {
					$override = get_theme_mod( 'nvs_global_type_' . $device . '_' . $key, '' );
					if ( '' !== $override ) {
						$size = $override;
					}
				}
				$size = max( $field[2], min( $field[3], absint( $size ) ) );
				$property = '--nvs-content-size-' . $key;
				if ( ! $query ) {
					$selector = 'body' === $key ? $root . ' p' . $exclude . ',' . $root . ' li' . $exclude : $root . ' ' . $key . $exclude;
					$selectors .= $selector . '{font-size:var(' . $property . ');' . ( 'body' === $key ? 'line-height:' . $leading . '%;' : '' ) . '}';
				}
				if ( ! isset( $previous[ $key ] ) || $previous[ $key ] !== $size ) {
					$rules .= $property . ':' . $size . 'px;';
					$previous[ $key ] = $size;
				}
			}
			if ( $rules ) {
				$rules = $root . '{' . $rules . '}';
				$css .= $query ? '@media ' . $query . '{' . $rules . '}' : $rules;
			}
		}
		$css .= $selectors;
	}
 if(get_theme_mod('nvs_global_links_enabled',false)){
  $s=$root.' a:not(.wp-block-button__link):not(.button):not([style*="color"]):not(.has-text-color)';
  $css.=$s.'{color:'.(sanitize_hex_color(get_theme_mod('nvs_global_links_color','#007F83'))?:'#007F83').';}'.$s.':hover,'.$s.':focus-visible{color:'.(sanitize_hex_color(get_theme_mod('nvs_global_links_hover','#B54D00'))?:'#B54D00').';}';
 }
 return $css;
}
add_action('wp_enqueue_scripts',function(){ $css=nvs_forge_global_type_css('body:not(.woocommerce):not(.woocommerce-page) .entry-content');if($css)wp_add_inline_style('nvs-forge-defaults',$css);},125);
add_action('enqueue_block_assets',function(){
 if(get_theme_mod('nvs_fa_enabled',true) && get_theme_mod(is_admin()?'nvs_fa_editor':'nvs_fa_frontend',true) && !wp_style_is('epee-icons','enqueued')) wp_enqueue_style('nvs-theme-icons',get_template_directory_uri().'/assets/fontawesome/icons.css',array(),NVS_LEARNING_THEME_VERSION);
	if ( is_admin() ) {
		if ( get_theme_mod( 'nvs_forge_external_fonts', false ) ) {
			nvs_forge_fonts();
		}
		$css = nvs_forge_editor_fonts_css() . nvs_forge_global_type_css( '.editor-styles-wrapper' );
		if ( $css ) {
			wp_register_style( 'nvs-editor-type', false, array(), NVS_LEARNING_THEME_VERSION );
			wp_enqueue_style( 'nvs-editor-type' );
			nvs_forge_add_block_css_once( 'nvs-editor-type', $css );
		}
	}
},30);
