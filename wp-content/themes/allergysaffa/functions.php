<?php
/**
 * Allergysaffa Theme Functions
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme setup
 */
function allergysaffa_setup() {
    // Add theme support for various features
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    
    // Add support for custom background
    add_theme_support('custom-background');
    
    // Add support for custom header
    add_theme_support('custom-header');
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'allergysaffa'),
        'footer' => __('Footer Menu', 'allergysaffa'),
    ));
}
add_action('after_setup_theme', 'allergysaffa_setup');

/**
 * Enqueue scripts and styles
 */
function allergysaffa_scripts() {
    // Enqueue main stylesheet
    wp_enqueue_style('allergysaffa-style', get_stylesheet_uri(), array(), '1.0.0');
    
    // Enqueue Google Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap', array(), null);
    
    // Enqueue main JavaScript file
    wp_enqueue_script('allergysaffa-script', get_template_directory_uri() . '/js/main.js', array('jquery'), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'allergysaffa_scripts');

/**
 * Add custom image sizes
 */
function allergysaffa_image_sizes() {
    add_image_size('service-thumbnail', 400, 300, true);
    add_image_size('hero-image', 1200, 600, true);
}
add_action('after_setup_theme', 'allergysaffa_image_sizes');

/**
 * Custom excerpt length
 */
function allergysaffa_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'allergysaffa_excerpt_length');

/**
 * Custom excerpt more
 */
function allergysaffa_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'allergysaffa_excerpt_more');

/**
 * Add custom body classes
 */
function allergysaffa_body_classes($classes) {
    if (is_front_page()) {
        $classes[] = 'front-page';
    }
    return $classes;
}
add_filter('body_class', 'allergysaffa_body_classes');

/**
 * Register widget areas
 */
function allergysaffa_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar', 'allergysaffa'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here.', 'allergysaffa'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer Widget Area', 'allergysaffa'),
        'id'            => 'footer-1',
        'description'   => __('Add widgets here.', 'allergysaffa'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'allergysaffa_widgets_init');

/**
 * Customize the main query
 */
function allergysaffa_custom_query($query) {
    if (!is_admin() && $query->is_main_query()) {
        if (is_home()) {
            $query->set('posts_per_page', 6);
        }
    }
}
add_action('pre_get_posts', 'allergysaffa_custom_query');

/**
 * Add theme customizer options
 */
function allergysaffa_customize_register($wp_customize) {
    // Add section for contact information
    $wp_customize->add_section('allergysaffa_contact', array(
        'title'    => __('Contact Information', 'allergysaffa'),
        'priority' => 30,
    ));
    
    // Phone number setting
    $wp_customize->add_setting('allergysaffa_phone', array(
        'default'           => '(555) 123-4567',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('allergysaffa_phone', array(
        'label'   => __('Phone Number', 'allergysaffa'),
        'section' => 'allergysaffa_contact',
        'type'    => 'text',
    ));
    
    // Address setting
    $wp_customize->add_setting('allergysaffa_address', array(
        'default'           => '123 Medical Center Dr, Suite 100',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('allergysaffa_address', array(
        'label'   => __('Address', 'allergysaffa'),
        'section' => 'allergysaffa_contact',
        'type'    => 'text',
    ));
}
add_action('customize_register', 'allergysaffa_customize_register');