<?php

if (! defined('ABSPATH')) {
    exit;
}

add_action('template_redirect', 'talentboard_handle_auth_forms');
add_filter('login_redirect', 'talentboard_login_redirect_by_role', 10, 3);

function talentboard_handle_auth_forms()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }

    if (isset($_POST['talentboard_login'])) {
        talentboard_handle_login();
    }

    if (isset($_POST['talentboard_register'])) {
        talentboard_handle_register();
    }

    if (isset($_POST['talentboard_reset_password'])) {
        talentboard_handle_password_reset();
    }
}

function talentboard_handle_login()
{
    if (! talentboard_honeypot_passed() || ! talentboard_check_rate_limit('login')) {
        wp_die(esc_html__('Too many attempts. Please try again later.', 'talentboard-core'));
    }

    if (! isset($_POST['talentboard_login_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['talentboard_login_nonce'])), 'talentboard_login')) {
        wp_die(esc_html__('Security check failed.', 'talentboard-core'));
    }

    $creds = [
        'user_login' => isset($_POST['log']) ? sanitize_user(wp_unslash($_POST['log'])) : '',
        'user_password' => isset($_POST['pwd']) ? (string) wp_unslash($_POST['pwd']) : '',
        'remember' => ! empty($_POST['rememberme']),
    ];

    $user = wp_signon($creds, is_ssl());

    if (is_wp_error($user)) {
        wp_safe_redirect(add_query_arg('tb_auth', 'failed', wp_get_referer() ?: home_url('/')));
        exit;
    }

    wp_safe_redirect(talentboard_get_role_redirect($user));
    exit;
}

function talentboard_handle_register()
{
    if (! talentboard_honeypot_passed() || ! talentboard_check_rate_limit('register', 3, 600)) {
        wp_die(esc_html__('Too many attempts. Please try again later.', 'talentboard-core'));
    }

    if (! isset($_POST['talentboard_register_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['talentboard_register_nonce'])), 'talentboard_register')) {
        wp_die(esc_html__('Security check failed.', 'talentboard-core'));
    }

    $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $username = isset($_POST['username']) ? sanitize_user(wp_unslash($_POST['username'])) : '';
    $password = isset($_POST['password']) ? (string) wp_unslash($_POST['password']) : '';
    $role = isset($_POST['account_type']) && $_POST['account_type'] === 'employer' ? 'employer' : 'candidate';

    if (! is_email($email) || username_exists($username) || email_exists($email) || strlen($password) < 8) {
        wp_safe_redirect(add_query_arg('tb_auth', 'invalid', wp_get_referer() ?: home_url('/')));
        exit;
    }

    $user_id = wp_create_user($username, $password, $email);

    if (is_wp_error($user_id)) {
        wp_safe_redirect(add_query_arg('tb_auth', 'failed', wp_get_referer() ?: home_url('/')));
        exit;
    }

    $user = new WP_User($user_id);
    $user->set_role($role);
    wp_set_current_user($user_id);
    wp_set_auth_cookie($user_id);

    wp_safe_redirect(talentboard_get_role_redirect($user));
    exit;
}

function talentboard_handle_password_reset()
{
    if (! talentboard_honeypot_passed() || ! talentboard_check_rate_limit('password_reset', 3, 600)) {
        wp_die(esc_html__('Too many attempts. Please try again later.', 'talentboard-core'));
    }

    if (! isset($_POST['talentboard_reset_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['talentboard_reset_nonce'])), 'talentboard_reset_password')) {
        wp_die(esc_html__('Security check failed.', 'talentboard-core'));
    }

    $login = isset($_POST['user_login']) ? sanitize_text_field(wp_unslash($_POST['user_login'])) : '';
    $user = get_user_by('email', $login) ?: get_user_by('login', $login);

    if ($user) {
        $key = get_password_reset_key($user);

        if (! is_wp_error($key)) {
            $url = network_site_url('wp-login.php?action=rp&key=' . rawurlencode($key) . '&login=' . rawurlencode($user->user_login), 'login');
            talentboard_send_email($user->user_email, __('Password reset', 'talentboard-core'), sprintf(__('Reset your password here: %s', 'talentboard-core'), esc_url($url)));
        }
    }

    wp_safe_redirect(add_query_arg('tb_auth', 'reset-sent', wp_get_referer() ?: home_url('/')));
    exit;
}

function talentboard_login_redirect_by_role($redirect_to, $requested_redirect_to, $user)
{
    if ($user instanceof WP_User) {
        return talentboard_get_role_redirect($user);
    }

    return $redirect_to;
}

function talentboard_get_role_redirect($user)
{
    if (in_array('employer', (array) $user->roles, true)) {
        $dashboard = get_page_by_path('dashboard');
        return $dashboard ? get_permalink($dashboard) : home_url('/');
    }

    return get_post_type_archive_link('job') ?: home_url('/');
}