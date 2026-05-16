<?php

if (! defined('ABSPATH')) {
    exit;
}

function talentboard_get_required_pages()
{
    return [
        'login' => [
            'title' => __('Login', 'talentboard-core'),
            'template' => 'page-login.php',
        ],
        'register' => [
            'title' => __('Register', 'talentboard-core'),
            'template' => 'page-register.php',
        ],
        'password-reset' => [
            'title' => __('Password Reset', 'talentboard-core'),
            'template' => 'page-password-reset.php',
        ],
        'dashboard' => [
            'title' => __('Dashboard', 'talentboard-core'),
            'template' => 'page-dashboard.php',
        ],
        'submit-job' => [
            'title' => __('Submit Job', 'talentboard-core'),
            'template' => 'page-submit-job.php',
        ],
        'edit-job' => [
            'title' => __('Edit Job', 'talentboard-core'),
            'template' => 'page-edit-job.php',
        ],
    ];
}

function talentboard_run_install_setup()
{
    $page_ids = talentboard_create_required_pages();
    talentboard_configure_permalink_structure();
    talentboard_create_primary_menu($page_ids);
    update_option('talentboard_setup_completed', time());
}

function talentboard_create_required_pages()
{
    $page_ids = [];

    foreach (talentboard_get_required_pages() as $slug => $page) {
        $existing = get_page_by_path($slug);

        if ($existing) {
            $page_id = (int) $existing->ID;
        } else {
            $page_id = wp_insert_post([
                'post_type' => 'page',
                'post_status' => 'publish',
                'post_title' => $page['title'],
                'post_name' => $slug,
                'post_content' => '',
            ]);
        }

        if (! is_wp_error($page_id) && $page_id) {
            update_post_meta($page_id, '_wp_page_template', $page['template']);
            $page_ids[$slug] = (int) $page_id;
        }
    }

    return $page_ids;
}

function talentboard_configure_permalink_structure()
{
    if (get_option('permalink_structure') !== '/%postname%/') {
        update_option('permalink_structure', '/%postname%/');
    }
}

function talentboard_create_primary_menu($page_ids)
{
    $menu_name = 'Talent Board Main Menu';
    $menu = wp_get_nav_menu_object($menu_name);

    if (! $menu) {
        $menu_id = wp_create_nav_menu($menu_name);
    } else {
        $menu_id = (int) $menu->term_id;
    }

    if (is_wp_error($menu_id) || ! $menu_id) {
        return;
    }

    $existing_items = wp_get_nav_menu_items($menu_id);
    $existing_titles = [];

    if ($existing_items) {
        foreach ($existing_items as $item) {
            $existing_titles[] = $item->title;
        }
    }

    $items = [
        'Jobs' => get_post_type_archive_link('job'),
        'Dashboard' => isset($page_ids['dashboard']) ? get_permalink($page_ids['dashboard']) : '',
        'Submit Job' => isset($page_ids['submit-job']) ? get_permalink($page_ids['submit-job']) : '',
        'Login' => isset($page_ids['login']) ? get_permalink($page_ids['login']) : '',
        'Register' => isset($page_ids['register']) ? get_permalink($page_ids['register']) : '',
    ];

    foreach ($items as $title => $url) {
        if (! $url || in_array($title, $existing_titles, true)) {
            continue;
        }

        wp_update_nav_menu_item($menu_id, 0, [
            'menu-item-title' => $title,
            'menu-item-url' => esc_url_raw($url),
            'menu-item-status' => 'publish',
        ]);
    }

    $locations = (array) get_theme_mod('nav_menu_locations', []);
    $locations['primary'] = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);
}
