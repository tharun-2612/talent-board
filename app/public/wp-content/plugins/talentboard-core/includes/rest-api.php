<?php

if (! defined('ABSPATH')) {
    exit;
}

add_action('rest_api_init', 'talentboard_register_rest_routes');

function talentboard_register_rest_routes()
{
    register_rest_route('talentboard/v1', '/jobs', [
        'methods' => WP_REST_Server::READABLE,
        'callback' => 'talentboard_rest_get_jobs',
        'permission_callback' => '__return_true',
    ]);

    register_rest_route('talentboard/v1', '/applications', [
        'methods' => WP_REST_Server::CREATABLE,
        'callback' => 'talentboard_rest_create_application',
        'permission_callback' => '__return_true',
        'args' => [
            'job_id' => ['required' => true, 'sanitize_callback' => 'absint'],
            'name' => ['required' => true, 'sanitize_callback' => 'sanitize_text_field'],
            'email' => ['required' => true, 'sanitize_callback' => 'sanitize_email'],
            'message' => ['required' => false, 'sanitize_callback' => 'wp_kses_post'],
        ],
    ]);
}

function talentboard_rest_get_jobs($request)
{
    $jobs = get_posts([
        'post_type' => 'job',
        'post_status' => 'publish',
        'numberposts' => 20,
        's' => sanitize_text_field($request->get_param('search')),
    ]);

    return array_map(function ($job) {
        return [
            'id' => $job->ID,
            'title' => get_the_title($job),
            'link' => get_permalink($job),
            'company' => get_post_meta($job->ID, '_talentboard_company_name', true),
            'salary' => get_post_meta($job->ID, '_talentboard_salary', true),
            'type' => get_post_meta($job->ID, '_talentboard_job_type', true),
            'location' => wp_get_post_terms($job->ID, 'job_location', ['fields' => 'names']),
        ];
    }, $jobs);
}

function talentboard_rest_create_application($request)
{
    $job_id = absint($request->get_param('job_id'));
    $email = sanitize_email($request->get_param('email'));

    if (! get_post($job_id) || get_post_type($job_id) !== 'job' || ! is_email($email)) {
        return new WP_Error('talentboard_invalid_application', __('Invalid application data.', 'talentboard-core'), ['status' => 400]);
    }

    $application_id = wp_insert_post([
        'post_type' => 'application',
        'post_title' => sprintf(__('Application from %s', 'talentboard-core'), sanitize_text_field($request->get_param('name'))),
        'post_content' => wp_kses_post($request->get_param('message')),
        'post_status' => 'publish',
    ]);

    if (is_wp_error($application_id)) {
        return $application_id;
    }

    update_post_meta($application_id, '_talentboard_job_id', $job_id);
    update_post_meta($application_id, '_talentboard_candidate_email', $email);
    update_post_meta($application_id, '_talentboard_application_status', 'pending');

    return new WP_REST_Response(['id' => $application_id], 201);
}


