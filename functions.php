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
/** REFORM Studio - On-page SEO metadata. */

/**
 * Return SEO data for each main page.
 */
function reform_studio_seo_data() {

    $data = array(
        'title' => get_bloginfo( 'name' ),
        'description' => 'REFORM Studio creates meaningful digital experiences through creative design, intelligent technology and thoughtful engineering for ambitious businesses.',
        'url' => home_url( '/' ),
        'image' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1200&q=85'
    );

    if ( is_front_page() ) {

        $data['title'] = 'REFORM Studio | Creative Design & Digital Experiences';
        $data['url'] = home_url( '/' );

    } elseif ( is_page( 'about' ) ) {

        $data['title'] = 'About REFORM Studio | Our Creative Vision & Approach';
        $data['description'] = 'Discover the vision behind REFORM Studio, an independent digital innovation studio combining creative design, intelligent technology and thoughtful engineering.';
        $data['url'] = get_permalink();

    } elseif ( is_page( 'contact' ) ) {

        $data['title'] = 'Contact REFORM Studio | Start Your Creative Project';
        $data['description'] = 'Have a project in mind? Contact REFORM Studio to discuss creative design, digital experiences and intelligent technology for your next big idea. Let\'s connect.';
        $data['url'] = get_permalink();

    } elseif ( is_post_type_archive( 'reform_project' ) ) {

        $data['title'] = 'Creative Projects & Work | REFORM Studio Portfolio';
        $data['description'] = 'Explore REFORM Studio\'s selected creative projects, featuring digital experiences, innovative design explorations and thoughtful technology solutions.';
        $data['url'] = get_post_type_archive_link( 'reform_project' );

    }

    return $data;
}


/**
 * Set unique SEO page titles.
 */
function reform_studio_seo_title( $title ) {

    $seo = reform_studio_seo_data();

    return $seo['title'];
}
add_filter( 'pre_get_document_title', 'reform_studio_seo_title', 20 );


/**
 * Output meta description, canonical URL and Open Graph tags.
 */
function reform_studio_seo_meta_tags() {

    if ( is_admin() ) {
        return;
    }

    $seo = reform_studio_seo_data();

    echo "\n<!-- REFORM Studio SEO -->\n";

    echo '<meta name="description" content="' . esc_attr( $seo['description'] ) . '">' . "\n";

    echo '<link rel="canonical" href="' . esc_url( $seo['url'] ) . '">' . "\n";

    echo '<meta property="og:title" content="' . esc_attr( $seo['title'] ) . '">' . "\n";

    echo '<meta property="og:description" content="' . esc_attr( $seo['description'] ) . '">' . "\n";

    echo '<meta property="og:image" content="' . esc_url( $seo['image'] ) . '">' . "\n";

    echo '<meta property="og:url" content="' . esc_url( $seo['url'] ) . '">' . "\n";

    echo '<meta property="og:type" content="website">' . "\n";

    echo '<meta property="og:site_name" content="REFORM Studio">' . "\n";

    echo '<meta property="og:locale" content="en_US">' . "\n";

    echo "<!-- End REFORM Studio SEO -->\n";
}
add_action( 'wp_head', 'reform_studio_seo_meta_tags', 5 );


/**
 * Add Organization structured data using JSON-LD.
 */
function reform_studio_organization_schema() {

    if ( is_admin() ) {
        return;
    }

    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'REFORM Studio',
        'url' => home_url( '/' ),
        'description' => 'An independent digital innovation studio combining creative design, intelligent technology and thoughtful engineering.'
    );

    echo "\n<script type=\"application/ld+json\">\n";

    echo wp_json_encode(
        $schema,
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
    );

    echo "\n</script>\n";
}
add_action( 'wp_head', 'reform_studio_organization_schema', 6 );