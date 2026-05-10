<?php

/**
 * The theme setup function.
 * 
 * @since 1.0
 */
/************__________________acf options age code___________________************/
if( function_exists('acf_add_options_page') ) {
	
	acf_add_options_page();
	
}
if( function_exists('acf_set_options_page_title') ) {
    acf_set_options_page_title( __('Website Settings') );
}
function time_ago( $type = 'post' ) {
    $d = 'comment' == $type ? 'get_comment_time' : 'get_post_time';

    return human_time_diff($d('U'), current_time('timestamp')) . " " . __('ago');

}
function excerpt($length){
	$content = get_the_excerpt();
    $content = strip_tags($content);    
    return substr($content, 0, $length)."...";
}
function title($length){
	$content = get_the_title();
    $content = strip_tags($content);    
    return substr($content, 0, $length)."...";
}
function my_theme_setup(){
    add_theme_support('post-thumbnails');
}

add_action('after_setup_theme', 'my_theme_setup');
function nude_setup() {

	// Set text domain.
	load_theme_textdomain( 'nude', get_template_directory() . '/languages' );

	// Add theme support.
	add_theme_support( 'html5' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support('post-thumbnails');
	add_theme_support( 'custom-background', array( 'default-color' => 'eeeeee' ) );
	add_theme_support('post-formats', array('aside', 'image', 'video'));

	// Set content width.
	$GLOBALS['content_width'] = 768;

	/**
	 * Fires after the theme setup has finished.
	 * 
	 * @since 1.0
	 */
	do_action( 'nude_theme_setup' );

}

add_action( 'after_setup_theme', 'nude_setup', 10, 0 );
add_theme_support( 'custom-logo', array(
	// 'height'      => 90,
	// 'width'       => 300,
	'flex-width'  => true,
	'flex-height' => true,
) );
function register_menu()
{

	add_theme_support('menus');

	register_nav_menus( array(
		'primary_menu' => esc_html__( 'Main Menu', 'nerd' ),
		'footer_links' => esc_html__( 'Footer Short Menu', 'nerd' ),
	) );
}
add_action('init', 'register_menu');

/************__________________load stylesheets___________________************/
function load_stylesheets()
{
	$theme_version = wp_get_theme()->get( 'Version' );
	$version_string = is_string( $theme_version ) ? $theme_version : false;
	wp_register_style('bootstrap.min', get_template_directory_uri() . '/css/bootstrap.min.css', array(), $version_string, 'all');
	wp_enqueue_style('bootstrap.min');

	

	wp_register_style('animate', get_template_directory_uri() . '/css/animate.css', array(), $version_string, 'all');
	wp_enqueue_style('animate');

	wp_register_style('App', get_template_directory_uri() . '/css/App.css', array(), $version_string, 'all');
	wp_enqueue_style('App');
	
	wp_register_style('commonCss', get_template_directory_uri() . '/css/commonCss.css', array(), $version_string, 'all');
	wp_enqueue_style('commonCss');
}
add_action('wp_enqueue_scripts', 'load_stylesheets');

/************__________________load scripts___________________************/
function load_scripts()
{
	$theme_version = wp_get_theme()->get( 'Version' );
	$version_string = is_string( $theme_version ) ? $theme_version : false;

	wp_register_script("aos", get_template_directory_uri() . "/js/aos.js", array(), $version_string, true);
	wp_enqueue_script("aos");

	wp_register_script("commonJs", get_template_directory_uri() . "/js/commonJs.js", array(), $version_string, true);
	wp_enqueue_script("commonJs");


	wp_register_script("jquery.easeScroll", get_template_directory_uri() . "/js/jquery.easeScroll.js", array(), $version_string, true);
	wp_enqueue_script("jquery.easeScroll");

	wp_register_script("main", get_template_directory_uri() . "/js/main.js", array(), $version_string, true);
	wp_enqueue_script("main");

}
add_action('wp_enqueue_scripts', 'load_scripts');



/***_____________remove contact form input container______________*****/
// add_filter('wpcf7_form_elements', function ($content) {
// 	$content = preg_replace('/<(span).*?class="\s*(?:.*\s)?wpcf7-form-control-wrap(?:\s[^"]+)?\s*"[^\>]*>(.*)<\/\1>/i', '\2', $content);

// 	return $content;
// });

add_filter('body_class', 'homePage');
function homePage($classes)
{

	if (is_page_template('front-page.php')) {
		$classes[] = 'homePage';
	}

	return $classes;
}
// Register a slider block.
remove_filter('the_content', 'wpautop');
remove_filter('the_excerpt', 'wpautop');
add_filter('nav_menu_css_class', 'special_nav_class', 10, 2);

function special_nav_class($classes, $item)
{
	if (in_array('current-menu-item', $classes)) {
		$classes[] = 'active ';
	}
	return $classes;
}
//remove width and height from img tag
add_filter( 'post_thumbnail_html', 'remove_width_attribute', 10 );
add_filter( 'image_send_to_editor', 'remove_width_attribute', 10 );

function remove_width_attribute( $html ) {
   $html = preg_replace( '/(width|height)="\d*"\s/', "", $html );
   return $html;
}
function short_text($str, $length = 150)
{
    $str = strip_tags($str);
    return strlen($str) > $length ? substr($str, 0, $length).'...' : $str;
}
add_filter('wpcf7_form_elements', function($content) {
	$content = preg_replace('/<(span).*?class="\s*(?:.*\s)?wpcf7-form-control-wrap(?:\s[^"]+)?\s*"[^\>]*>(.*)<\/\1>/i', '\2', $content);

	return $content;
});