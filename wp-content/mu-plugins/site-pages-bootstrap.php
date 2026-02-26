<?php
/**
 * Plugin Name: Site Pages Bootstrap
 * Description: Ensures Home, About Us, and Contact pages exist and sets Home as the static front page.
 * Version: 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('init', static function (): void {
    if (get_option('site_pages_bootstrap_done')) {
        return;
    }

    $pages = [
        [
            'title' => 'Home',
            'content' => 'Welcome to our website.',
            'slug' => 'home',
        ],
        [
            'title' => 'About Us',
            'content' => 'Learn more about our team and mission.',
            'slug' => 'about-us',
        ],
        [
            'title' => 'Contact',
            'content' => 'Get in touch with us through this page.',
            'slug' => 'contact',
        ],
    ];

    $created_page_ids = [];

    foreach ($pages as $page) {
        $existing_page = get_page_by_path($page['slug']);
        if ($existing_page instanceof WP_Post) {
            $created_page_ids[$page['slug']] = $existing_page->ID;
            continue;
        }

        $page_id = wp_insert_post([
            'post_title' => $page['title'],
            'post_name' => $page['slug'],
            'post_content' => $page['content'],
            'post_status' => 'publish',
            'post_type' => 'page',
        ], true);

        if (!is_wp_error($page_id)) {
            $created_page_ids[$page['slug']] = $page_id;
        }
    }

    if (!empty($created_page_ids['home'])) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', (int) $created_page_ids['home']);
    }

    update_option('site_pages_bootstrap_done', 1);
});
