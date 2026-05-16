<?php

if (! defined('ABSPATH')) {
    exit;
}

add_action('add_meta_boxes', 'talentboard_add_meta_boxes');
add_action('save_post_job', 'talentboard_save_job_meta');
add_action('save_post_application', 'talentboard_save_application_meta');

function talentboard_add_meta_boxes()
{
    add_meta_box('talentboard_job_details', __('Job Details', 'talentboard-core'), 'talentboard_render_job_meta_box', 'job');
    add_meta_box('talentboard_application_details', __('Application Details', 'talentboard-core'), 'talentboard_render_application_meta_box', 'application');
}

function talentboard_render_job_meta_box($post)
{
    wp_nonce_field('talentboard_save_job_meta', 'talentboard_job_meta_nonce');

    $fields = [
        'company_name' => __('Company Name', 'talentboard-core'),
        'salary' => __('Salary', 'talentboard-core'),
        'job_type' => __('Job Type', 'talentboard-core'),
        'apply_email' => __('Apply Email', 'talentboard-core'),
        'salary_min' => __('Salary Min', 'talentboard-core'),
        'salary_max' => __('Salary Max', 'talentboard-core'),
        'work_mode' => __('Work Mode', 'talentboard-core'),
        'experience_level' => __('Experience Level', 'talentboard-core'),
    ];

    foreach ($fields as $key => $label) {
        $value = get_post_meta($post->ID, "_talentboard_{$key}", true);
        echo '<p><label for="talentboard_' . esc_attr($key) . '">' . esc_html($label) . '</label>';
        echo '<input class="widefat" id="talentboard_' . esc_attr($key) . '" name="talentboard_' . esc_attr($key) . '" value="' . esc_attr($value) . '"></p>';
    }
}

function talentboard_render_application_meta_box($post)
{
    wp_nonce_field('talentboard_save_application_meta', 'talentboard_application_meta_nonce');

    $job_id = (int) get_post_meta($post->ID, '_talentboard_job_id', true);
    $email = get_post_meta($post->ID, '_talentboard_candidate_email', true);
    $status = get_post_meta($post->ID, '_talentboard_application_status', true) ?: 'pending';

    echo '<p><strong>' . esc_html__('Job ID:', 'talentboard-core') . '</strong> ' . esc_html((string) $job_id) . '</p>';
    echo '<p><strong>' . esc_html__('Candidate Email:', 'talentboard-core') . '</strong> ' . esc_html($email) . '</p>';
    echo '<p><label for="talentboard_application_status"><strong>' . esc_html__('Status', 'talentboard-core') . '</strong></label>';
    echo '<select class="widefat" id="talentboard_application_status" name="talentboard_application_status">';

    foreach (talentboard_get_application_statuses() as $key => $label) {
        echo '<option value="' . esc_attr($key) . '"' . selected($status, $key, false) . '>' . esc_html($label) . '</option>';
    }

    echo '</select></p>';
}

function talentboard_save_job_meta($post_id)
{
    if (! isset($_POST['talentboard_job_meta_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['talentboard_job_meta_nonce'])), 'talentboard_save_job_meta')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (! current_user_can('edit_post', $post_id)) {
        return;
    }

    $fields = ['company_name', 'salary', 'job_type', 'apply_email', 'salary_min', 'salary_max', 'work_mode', 'experience_level'];

    foreach ($fields as $field) {
        $value = isset($_POST["talentboard_{$field}"]) ? sanitize_text_field(wp_unslash($_POST["talentboard_{$field}"])) : '';
        update_post_meta($post_id, "_talentboard_{$field}", $value);
    }
}

function talentboard_save_application_meta($post_id)
{
    if (! isset($_POST['talentboard_application_meta_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['talentboard_application_meta_nonce'])), 'talentboard_save_application_meta')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (! current_user_can('edit_post', $post_id)) {
        return;
    }

    $status = isset($_POST['talentboard_application_status']) ? sanitize_key(wp_unslash($_POST['talentboard_application_status'])) : 'pending';
    $statuses = talentboard_get_application_statuses();

    if (! isset($statuses[$status])) {
        $status = 'pending';
    }

    $old_status = get_post_meta($post_id, '_talentboard_application_status', true);
    update_post_meta($post_id, '_talentboard_application_status', $status);

    if ($old_status && $old_status !== $status) {
        talentboard_email_application_status($post_id, $status);
    }
}

function talentboard_get_application_statuses()
{
    return [
        'pending' => __('Pending', 'talentboard-core'),
        'reviewed' => __('Reviewed', 'talentboard-core'),
        'shortlisted' => __('Shortlisted', 'talentboard-core'),
        'rejected' => __('Rejected', 'talentboard-core'),
    ];
}
