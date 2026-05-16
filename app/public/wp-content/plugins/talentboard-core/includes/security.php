<?php

if (! defined('ABSPATH')) {
    exit;
}

function talentboard_check_rate_limit($action, $limit = 5, $window = 300)
{
    $user_key = is_user_logged_in() ? 'user_' . get_current_user_id() : 'ip_' . md5(talentboard_get_request_ip());
    $transient_key = 'talentboard_rate_' . md5($action . '_' . $user_key);
    $attempts = (int) get_transient($transient_key);

    if ($attempts >= $limit) {
        return false;
    }

    set_transient($transient_key, $attempts + 1, $window);
    return true;
}

function talentboard_get_request_ip()
{
    return isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : 'unknown';
}

function talentboard_honeypot_passed($field = 'talentboard_company_website')
{
    return empty($_POST[$field]);
}

function talentboard_user_has_role($role)
{
    $user = wp_get_current_user();
    return $user && in_array($role, (array) $user->roles, true);
}

function talentboard_user_can_manage_job($job_id)
{
    $job = get_post($job_id);

    if (! $job || $job->post_type !== 'job') {
        return false;
    }

    return current_user_can('manage_options') || ((int) $job->post_author === get_current_user_id() && current_user_can('edit_posts'));
}
