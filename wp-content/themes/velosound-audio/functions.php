<?php
/**
 * VeloSound Acoustics Commerce Theme Functions
 *
 * @package VeloSound_Audio
 */

if (!defined('ABSPATH')) {
    exit;
}

function velosound_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('custom-logo');
    register_nav_menus(array(
        'primary' => __('Primary Navigation', 'velosound-audio'),
        'footer'  => __('Footer Navigation', 'velosound-audio'),
    ));
}
add_action('after_setup_theme', 'velosound_theme_setup');

function velosound_enqueue_assets() {
    wp_enqueue_style('velosound-style', get_stylesheet_uri(), array(), '1.0.0');
    wp_enqueue_script('velosound-main', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'velosound_enqueue_assets');

/**
 * Register Audio Product Custom Post Type & Category Taxonomy
 */
function velosound_register_product_cpt() {
    register_post_type('audio_product', array(
        'labels' => array(
            'name'          => '声学产品库',
            'singular_name' => '声学产品',
            'add_new'       => '新增产品',
            'add_new_item'  => '新增声学产品',
            'edit_item'     => '编辑声学产品',
            'menu_name'     => '产品中心 (Store)',
        ),
        'public'       => true,
        'has_archive'  => 'products',
        'rewrite'      => array('slug' => 'products'),
        'menu_icon'    => 'dashicons-format-audio',
        'supports'     => array('title', 'editor', 'excerpt', 'thumbnail', 'custom-fields'),
        'show_in_rest' => true,
    ));

    register_taxonomy('audio_category', array('audio_product'), array(
        'labels' => array(
            'name'          => '产品分类',
            'singular_name' => '产品分类',
        ),
        'public'       => true,
        'hierarchical' => true,
        'rewrite'      => array('slug' => 'audio-category'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'velosound_register_product_cpt');

function velosound_meta($post_id, $key, $default = '') {
    $val = get_post_meta($post_id, $key, true);
    return ($val !== '' && $val !== false) ? $val : $default;
}

/**
 * Output JSON-LD Structured Data (Product & Organization)
 */
function velosound_seo_head() {
    $site_name = get_bloginfo('name');
    if (is_singular('audio_product')) {
        $post_id = get_the_ID();
        $price = velosound_meta($post_id, '_vs_price_num', '299');
        $sku = velosound_meta($post_id, '_vs_sku', 'VS-AUD-001');
        $img = get_template_directory_uri() . '/assets/images/' . velosound_meta($post_id, '_vs_image', 'hero-headphones.jpg');
        $json = array(
            '@context'    => 'https://schema.org/',
            '@type'       => 'Product',
            'name'        => get_the_title($post_id),
            'sku'         => $sku,
            'image'       => $img,
            'description' => wp_strip_all_tags(get_the_excerpt($post_id)),
            'brand'       => array('@type' => 'Brand', 'name' => 'VeloSound Acoustics'),
            'offers'      => array(
                '@type'         => 'Offer',
                'priceCurrency' => 'USD',
                'price'         => $price,
                'availability'  => 'https://schema.org/InStock',
            ),
        );
        echo '<script type="application/ld+json">' . wp_json_encode($json, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
    } else {
        $org = array(
            '@context' => 'https://schema.org',
            '@type'    => 'Organization',
            'name'     => $site_name,
            'url'      => home_url('/'),
            'sameAs'   => array('https://github.com/outhsics/velosound-wp-showcase'),
        );
        echo '<script type="application/ld+json">' . wp_json_encode($org, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
    }
}
add_action('wp_head', 'velosound_seo_head', 5);
