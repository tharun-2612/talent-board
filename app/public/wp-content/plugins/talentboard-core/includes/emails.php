<?php

if (! defined('ABSPATH')) {
    exit;
}

function talentboard_send_email($to, $subject, $message)
{
    $headers = ['Content-Type: text/html; charset=UTF-8'];
    return wp_mail($to, $subject, talentboard_email_template($message), $headers);
}

function talentboard_email_template($content)
{
    return '<div style="font-family:Arial,sans-serif;line-height:1.6;color:#18202a;max-width:640px">'
        . '<h1 style="margin-bottom:12px">Talent Board</h1>'
        . wp_kses_post(wpautop($content))
        . '<p style="color:#657080">This message was sent from the Talent Board demo platform.</p>'
        . '</div>';
}

function talentboard_email_application_received($candidate_email, $job_id)
{
    talentboard_send_email($candidate_email, __('Application received', 'talentboard-core'), sprintf(__('Your application for %s has been received.', 'talentboard-core'), get_the_title($job_id)));
}

function talentboard_email_employer_new_application($job_id, $candidate_name)
{
    $job = get_post($job_id);
    $employer = $job ? get_user_by('id', $job->post_author) : false;

    if ($employer && is_email($employer->user_email)) {
        talentboard_send_email($employer->user_email, __('New job application', 'talentboard-core'), sprintf(__('%s applied for %s.', 'talentboard-core'), $candidate_name, get_the_title($job_id)));
    }
}

function talentboard_email_application_status($application_id, $status)
{
    $email = get_post_meta($application_id, '_talentboard_candidate_email', true);

    if (is_email($email)) {
        talentboard_send_email($email, __('Application status updated', 'talentboard-core'), sprintf(__('Your application status is now: %s.', 'talentboard-core'), ucfirst($status)));
    }
}
