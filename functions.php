<?php
/**
 * Divi Child Theme Functions
 *
 * @package Divi Child
 */

defined('ABSPATH') || exit;

/**
 * Enqueue parent and child theme styles
 */
function divi_child_enqueue_styles() {
    // Enqueue parent theme stylesheet
    wp_enqueue_style(
        'divi-parent-style',
        get_template_directory_uri() . '/style.css'
    );

    // Enqueue child theme stylesheet, dependent on parent
    wp_enqueue_style(
        'divi-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        ['divi-parent-style'],
        wp_get_theme()->get('Version') // Cache-busting: loads the child theme's version
    );
}
add_action('wp_enqueue_scripts', 'divi_child_enqueue_styles');

/**
 * Setup theme support for child theme.
 */
function divi_child_theme_setup() {
    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Enable featured images
    add_theme_support('post-thumbnails');

    // Enable HTML5 markup for core elements
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption'
    ]);
}
add_action('after_setup_theme', 'divi_child_theme_setup');


/**
 * Disable WordPress emoji script
 */
function disable_emojis() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
}
add_action('init', 'disable_emojis');

/**
 * Disable Divi Project Post Type (if unused)
 */
function nbsgf_remove_project_post_type() {
    unregister_post_type( 'project' );
}
add_action( 'init', 'nbsgf_remove_project_post_type', 20 );

/**
 * Remove jQuery Migrate
 */
function remove_jquery_migrate($scripts) {
    if (!is_admin() && isset($scripts->registered['jquery'])) {
        $script = $scripts->registered['jquery'];
        if ($script->deps) {
            $script->deps = array_diff($script->deps, array('jquery-migrate'));
        }
    }
}
add_action('wp_default_scripts', 'remove_jquery_migrate');

/**
 * Remove WordPress version number
 */
remove_action('wp_head', 'wp_generator');

/**
 * Disable XML-RPC
 */
add_filter('xmlrpc_enabled', '__return_false');

/**
 * Remove wlwmanifest link
 */
remove_action('wp_head', 'wlwmanifest_link');

/**
 * Remove RSD link
 */
remove_action('wp_head', 'rsd_link');

/**
 * Disable self pingbacks
 */
function disable_self_pingbacks(&$links) {
    foreach ($links as $l => $link)
        if (0 === strpos($link, get_option('home')))
            unset($links[$l]);
}
add_action('pre_ping', 'disable_self_pingbacks');
