<?php

if (! defined('ABSPATH')) {
    exit;
}

add_action('wp_ajax_talentboard_toggle_favorite', 'talentboard_toggle_favorite');

function talentboard_toggle_favorite()
{
    check_ajax_referer('talentboard_favorite_job', 'nonce');

    if (! is_user_logged_in()) {
        wp_send_json_error(['message' => __('Please log in to save jobs.', 'talentboard-core')], 401);
    }

    $job_id = isset($_POST['job_id']) ? absint($_POST['job_id']) : 0;

    if (! $job_id || get_post_type($job_id) !== 'job') {
        wp_send_json_error(['message' => __('Invalid job.', 'talentboard-core')], 400);
    }

    $saved = array_map('absint', (array) get_user_meta(get_current_user_id(), '_talentboard_saved_jobs', true));

    if (in_array($job_id, $saved, true)) {
        $saved = array_values(array_diff($saved, [$job_id]));
        $active = false;
    } else {
        $saved[] = $job_id;
        $active = true;
    }

    update_user_meta(get_current_user_id(), '_talentboard_saved_jobs', array_values(array_unique($saved)));

    wp_send_json_success(['active' => $active, 'label' => $active ? __('Saved', 'talentboard-core') : __('Save job', 'talentboard-core')]);
}

function talentboard_user_saved_job($job_id)
{
    if (! is_user_logged_in()) {
        return false;
    }

    $saved = array_map('absint', (array) get_user_meta(get_current_user_id(), '_talentboard_saved_jobs', true));
    return in_array((int) $job_id, $saved, true);
}
