<?php

if (! defined('ABSPATH')) {
    exit;
}

add_action('template_redirect', 'talentboard_handle_frontend_forms');

function talentboard_handle_frontend_forms()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }

    if (isset($_POST['talentboard_submit_job'])) {
        talentboard_handle_job_submission();
    }

    if (isset($_POST['talentboard_apply_job'])) {
        talentboard_handle_job_application();
    }

    if (isset($_POST['talentboard_update_job'])) {
        talentboard_handle_job_update();
    }

    if (isset($_POST['talentboard_close_job'])) {
        talentboard_handle_job_close();
    }

    if (isset($_POST['talentboard_delete_job'])) {
        talentboard_handle_job_delete();
    }
}

function talentboard_handle_job_submission()
{
    if (! is_user_logged_in() || ! current_user_can('edit_posts')) {
        wp_die(esc_html__('You must be logged in as an employer to submit jobs.', 'talentboard-core'));
    }

    if (! talentboard_honeypot_passed() || ! talentboard_check_rate_limit('submit_job', 6, 600)) {
        wp_die(esc_html__('Too many attempts. Please try again later.', 'talentboard-core'));
    }

    if (! isset($_POST['talentboard_job_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['talentboard_job_nonce'])), 'talentboard_submit_job')) {
        wp_die(esc_html__('Security check failed.', 'talentboard-core'));
    }

    $title = isset($_POST['job_title']) ? sanitize_text_field(wp_unslash($_POST['job_title'])) : '';
    $description = isset($_POST['job_description']) ? wp_kses_post(wp_unslash($_POST['job_description'])) : '';

    if ($title === '' || $description === '') {
        wp_safe_redirect(add_query_arg('tb_status', 'missing', wp_get_referer() ?: home_url('/')));
        exit;
    }

    $job_id = wp_insert_post([
        'post_type' => 'job',
        'post_title' => $title,
        'post_content' => $description,
        'post_status' => 'pending',
        'post_author' => get_current_user_id(),
    ]);

    if (is_wp_error($job_id)) {
        wp_safe_redirect(add_query_arg('tb_status', 'error', wp_get_referer() ?: home_url('/')));
        exit;
    }

    talentboard_save_frontend_job_meta($job_id);
    update_post_meta($job_id, '_talentboard_job_status', 'open');
    talentboard_send_email(wp_get_current_user()->user_email, __('Job submitted for review', 'talentboard-core'), sprintf(__('Your job "%s" has been submitted for approval.', 'talentboard-core'), $title));

    wp_safe_redirect(add_query_arg('tb_status', 'submitted', wp_get_referer() ?: get_permalink($job_id)));
    exit;
}

function talentboard_handle_job_update()
{
    $job_id = isset($_POST['job_id']) ? absint($_POST['job_id']) : 0;

    if (! $job_id || ! talentboard_user_can_manage_job($job_id)) {
        wp_die(esc_html__('You cannot manage this job.', 'talentboard-core'));
    }

    if (! isset($_POST['talentboard_update_job_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['talentboard_update_job_nonce'])), 'talentboard_update_job_' . $job_id)) {
        wp_die(esc_html__('Security check failed.', 'talentboard-core'));
    }

    $title = isset($_POST['job_title']) ? sanitize_text_field(wp_unslash($_POST['job_title'])) : '';
    $description = isset($_POST['job_description']) ? wp_kses_post(wp_unslash($_POST['job_description'])) : '';

    if ($title === '' || $description === '') {
        wp_safe_redirect(add_query_arg('tb_status', 'missing', wp_get_referer() ?: home_url('/')));
        exit;
    }

    wp_update_post([
        'ID' => $job_id,
        'post_title' => $title,
        'post_content' => $description,
    ]);

    talentboard_save_frontend_job_meta($job_id);
    wp_safe_redirect(add_query_arg('tb_status', 'updated', wp_get_referer() ?: get_permalink($job_id)));
    exit;
}

function talentboard_handle_job_close()
{
    $job_id = isset($_POST['job_id']) ? absint($_POST['job_id']) : 0;

    if (! $job_id || ! talentboard_user_can_manage_job($job_id)) {
        wp_die(esc_html__('You cannot manage this job.', 'talentboard-core'));
    }

    if (! isset($_POST['talentboard_job_action_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['talentboard_job_action_nonce'])), 'talentboard_manage_job_' . $job_id)) {
        wp_die(esc_html__('Security check failed.', 'talentboard-core'));
    }

    update_post_meta($job_id, '_talentboard_job_status', 'closed');
    wp_safe_redirect(add_query_arg('tb_status', 'closed', wp_get_referer() ?: home_url('/')));
    exit;
}

function talentboard_handle_job_delete()
{
    $job_id = isset($_POST['job_id']) ? absint($_POST['job_id']) : 0;

    if (! $job_id || ! talentboard_user_can_manage_job($job_id)) {
        wp_die(esc_html__('You cannot manage this job.', 'talentboard-core'));
    }

    if (! isset($_POST['talentboard_job_action_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['talentboard_job_action_nonce'])), 'talentboard_manage_job_' . $job_id)) {
        wp_die(esc_html__('Security check failed.', 'talentboard-core'));
    }

    wp_trash_post($job_id);
    $dashboard = get_page_by_path('dashboard');
    wp_safe_redirect(add_query_arg('tb_status', 'deleted', $dashboard ? get_permalink($dashboard) : home_url('/')));
    exit;
}

function talentboard_handle_job_application()
{
    if (! talentboard_honeypot_passed() || ! talentboard_check_rate_limit('apply_job', 4, 600)) {
        wp_die(esc_html__('Too many attempts. Please try again later.', 'talentboard-core'));
    }

    if (! isset($_POST['talentboard_application_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['talentboard_application_nonce'])), 'talentboard_apply_job')) {
        wp_die(esc_html__('Security check failed.', 'talentboard-core'));
    }

    $job_id = isset($_POST['job_id']) ? absint($_POST['job_id']) : 0;
    $name = isset($_POST['candidate_name']) ? sanitize_text_field(wp_unslash($_POST['candidate_name'])) : '';
    $email = isset($_POST['candidate_email']) ? sanitize_email(wp_unslash($_POST['candidate_email'])) : '';
    $message = isset($_POST['candidate_message']) ? wp_kses_post(wp_unslash($_POST['candidate_message'])) : '';

    if (! $job_id || $name === '' || ! is_email($email) || get_post_meta($job_id, '_talentboard_job_status', true) === 'closed') {
        wp_safe_redirect(add_query_arg('tb_status', 'missing', wp_get_referer() ?: home_url('/')));
        exit;
    }

    $application_id = wp_insert_post([
        'post_type' => 'application',
        'post_title' => sprintf(__('Application from %s', 'talentboard-core'), $name),
        'post_content' => $message,
        'post_status' => 'publish',
        'post_author' => get_current_user_id(),
    ]);

    if (is_wp_error($application_id)) {
        wp_safe_redirect(add_query_arg('tb_status', 'error', wp_get_referer() ?: home_url('/')));
        exit;
    }

    update_post_meta($application_id, '_talentboard_job_id', $job_id);
    update_post_meta($application_id, '_talentboard_candidate_email', $email);
    update_post_meta($application_id, '_talentboard_application_status', 'pending');

    talentboard_email_application_received($email, $job_id);
    talentboard_email_employer_new_application($job_id, $name);

    wp_safe_redirect(add_query_arg('tb_status', 'applied', get_permalink($job_id)));
    exit;
}

function talentboard_save_frontend_job_meta($job_id)
{
    $text_fields = ['company_name', 'salary', 'job_type', 'apply_email', 'work_mode', 'experience_level'];

    foreach ($text_fields as $field) {
        $value = isset($_POST[$field]) ? sanitize_text_field(wp_unslash($_POST[$field])) : '';
        update_post_meta($job_id, "_talentboard_{$field}", $value);
    }

    $salary_min = isset($_POST['salary_min']) ? absint($_POST['salary_min']) : 0;
    $salary_max = isset($_POST['salary_max']) ? absint($_POST['salary_max']) : 0;
    update_post_meta($job_id, '_talentboard_salary_min', $salary_min);
    update_post_meta($job_id, '_talentboard_salary_max', $salary_max);

    if (! empty($_POST['job_category'])) {
        $categories = array_map('absint', (array) $_POST['job_category']);
        wp_set_object_terms($job_id, $categories, 'job_category');
    }

    if (! empty($_POST['job_location'])) {
        wp_set_object_terms($job_id, sanitize_text_field(wp_unslash($_POST['job_location'])), 'job_location');
    }
}