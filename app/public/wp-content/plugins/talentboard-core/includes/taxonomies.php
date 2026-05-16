<?php

if (! defined('ABSPATH')) {
    exit;
}

add_action('init', 'talentboard_register_taxonomies');

function talentboard_register_taxonomies()
{
    register_taxonomy('job_category', ['job'], [
        'labels' => [
            'name' => __('Job Categories', 'talentboard-core'),
            'singular_name' => __('Job Category', 'talentboard-core'),
        ],
        'hierarchical' => true,
        'show_admin_column' => true,
        'show_in_rest' => true,
        'rewrite' => ['slug' => 'job-category'],
    ]);

    register_taxonomy('job_location', ['job'], [
        'labels' => [
            'name' => __('Job Locations', 'talentboard-core'),
            'singular_name' => __('Job Location', 'talentboard-core'),
        ],
        'hierarchical' => false,
        'show_admin_column' => true,
        'show_in_rest' => true,
        'rewrite' => ['slug' => 'job-location'],
    ]);
}

