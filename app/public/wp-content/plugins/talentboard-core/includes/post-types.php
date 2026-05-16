<?php

if (! defined('ABSPATH')) {
    exit;
}

add_action('init', 'talentboard_register_post_types');

function talentboard_register_post_types()
{
    register_post_type('job', [
        'labels' => [
            'name' => __('Jobs', 'talentboard-core'),
            'singular_name' => __('Job', 'talentboard-core'),
            'add_new_item' => __('Add New Job', 'talentboard-core'),
            'edit_item' => __('Edit Job', 'talentboard-core'),
        ],
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-id',
        'rewrite' => ['slug' => 'jobs'],
        'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'author'],
        'show_in_rest' => true,
    ]);

    register_post_type('company', [
        'labels' => [
            'name' => __('Companies', 'talentboard-core'),
            'singular_name' => __('Company', 'talentboard-core'),
            'add_new_item' => __('Add New Company', 'talentboard-core'),
            'edit_item' => __('Edit Company', 'talentboard-core'),
        ],
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-building',
        'rewrite' => ['slug' => 'companies'],
        'supports' => ['title', 'editor', 'thumbnail', 'author'],
        'show_in_rest' => true,
    ]);

    register_post_type('application', [
        'labels' => [
            'name' => __('Applications', 'talentboard-core'),
            'singular_name' => __('Application', 'talentboard-core'),
            'edit_item' => __('Edit Application', 'talentboard-core'),
        ],
        'public' => false,
        'show_ui' => true,
        'menu_icon' => 'dashicons-media-document',
        'supports' => ['title', 'editor', 'author'],
        'capability_type' => 'post',
        'show_in_rest' => true,
    ]);
}

