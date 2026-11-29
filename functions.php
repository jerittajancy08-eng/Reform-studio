<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Enqueue Astra parent and REFORM Studio child stylesheets. */
function reform_studio_child_enqueue_styles() {
    wp_enqueue_style(
        'astra-theme-css',
        get_template_directory_uri() . '/style.css',
        array(),
        wp_get_theme( get_template() )->get( 'Version' )
    );

    wp_enqueue_style(
        'reform-studio-child-style',
        get_stylesheet_uri(),
        array( 'astra-theme-css' ),
        wp_get_theme()->get( 'Version' )
    );
}
add_action( 'wp_enqueue_scripts', 'reform_studio_child_enqueue_styles', 20 );


/** Enqueue REFORM Studio JavaScript interactions. */
function reform_studio_child_enqueue_scripts() {
    $script_path = get_stylesheet_directory() . '/assets/js/interactions.js';

    if ( file_exists( $script_path ) ) {
        wp_enqueue_script(
            'reform-studio-interactions',
            get_stylesheet_directory_uri() . '/assets/js/interactions.js',
            array(),
            filemtime( $script_path ),
            true
        );
    }
}
add_action( 'wp_enqueue_scripts', 'reform_studio_child_enqueue_scripts', 30 );


/** Custom navigation menu location. */
function reform_studio_child_register_menus() {
    register_nav_menus( array(
        'reform-studio-menu' => __( 'REFORM Studio Main Menu', 'reform-studio-child' )
    ) );
}
add_action( 'after_setup_theme', 'reform_studio_child_register_menus' );


/** Custom post type: Studio Projects. */
function reform_studio_child_register_projects() {
    register_post_type( 'reform_project', array(
        'labels' => array(
            'name' => __( 'Studio Projects', 'reform-studio-child' ),
            'singular_name' => __( 'Studio Project', 'reform-studio-child' ),
            'add_new_item' => __( 'Add New Studio Project', 'reform-studio-child' ),
            'menu_name' => __( 'Studio Projects', 'reform-studio-child' )
        ),
        'public' => true,
        'has_archive' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-lightbulb',
        'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'rewrite' => array( 'slug' => 'studio-projects' )
    ) );
}
add_action( 'init', 'reform_studio_child_register_projects' );


/** Custom footer widget area. */
function reform_studio_child_register_footer_widget() {
    register_sidebar( array(
        'name' => __( 'REFORM Studio Footer Note', 'reform-studio-child' ),
        'id' => 'reform-studio-footer-note',
        'description' => __( 'Optional footer content for REFORM Studio.', 'reform-studio-child' ),
        'before_widget' => '<div class="reform-footer-widget">',
        'after_widget' => '</div>',
        'before_title' => '<h3>',
        'after_title' => '</h3>'
    ) );
}
add_action( 'widgets_init', 'reform_studio_child_register_footer_widget' );


function reform_studio_child_footer_note() {
    if ( is_active_sidebar( 'reform-studio-footer-note' ) ) {
        echo '<div class="reform-wrap" style="padding:24px 0;">';
        dynamic_sidebar( 'reform-studio-footer-note' );
        echo '</div>';
    }
}
add_action( 'astra_footer_before', 'reform_studio_child_footer_note' );