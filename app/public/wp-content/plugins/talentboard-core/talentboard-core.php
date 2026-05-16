<?php
/**
 * Plugin Name: Talent Board Core
 * Description: Core job board functionality for the Talent Board WordPress portfolio project.
 * Version: 1.0.0
 * Author: Tharun Mohite Vasanth
 * Plugin URI: https://tb.xo.je/wp/jobs/
 * Author URI: https://tharun-2612.github.io
 * Text Domain: talentboard-core
 */

if (! defined('ABSPATH')) {
    exit;
}

define('TALENTBOARD_CORE_VERSION', '1.0.0');
define('TALENTBOARD_CORE_PATH', plugin_dir_path(__FILE__));
define('TALENTBOARD_CORE_URL', plugin_dir_url(__FILE__));

$talentboard_core_files = [
    'includes/post-types.php',
    'includes/taxonomies.php',
    'includes/roles.php',
    'includes/setup.php',
    'includes/security.php',
    'includes/emails.php',
    'includes/auth.php',
    'includes/favorites.php',
    'includes/meta-boxes.php',
    'includes/forms.php',
    'includes/rest-api.php',
    'includes/seed-data.php',
];

foreach ($talentboard_core_files as $talentboard_core_file) {
    require_once TALENTBOARD_CORE_PATH . $talentboard_core_file;
}

register_activation_hook(__FILE__, 'talentboard_core_activate');
register_deactivation_hook(__FILE__, 'talentboard_core_deactivate');
add_action('admin_init', 'talentboard_core_maybe_run_setup');
add_action('admin_notices', 'talentboard_core_setup_notice');

function talentboard_core_activate()
{
    talentboard_register_post_types();
    talentboard_register_taxonomies();
    talentboard_add_roles();
    update_option('talentboard_needs_setup', 1);
    flush_rewrite_rules();
}

function talentboard_core_deactivate()
{
    flush_rewrite_rules();
}

function talentboard_core_maybe_run_setup()
{
    if (! current_user_can('manage_options') || ! get_option('talentboard_needs_setup')) {
        return;
    }

    try {
        if (function_exists('talentboard_seed_demo_data')) {
            talentboard_seed_demo_data();
        }

        if (function_exists('talentboard_run_install_setup')) {
            talentboard_run_install_setup();
        }

        delete_option('talentboard_needs_setup');
        delete_option('talentboard_setup_error');
        flush_rewrite_rules();
    } catch (Exception $error) {
        update_option('talentboard_setup_error', $error->getMessage());
        delete_option('talentboard_needs_setup');
    }
}

function talentboard_core_setup_notice()
{
    if (! current_user_can('manage_options')) {
        return;
    }

    $error = get_option('talentboard_setup_error');

    if ($error) {
        echo '<div class="notice notice-warning"><p><strong>Talent Board setup warning:</strong> ' . esc_html($error) . '</p></div>';
        return;
    }

    if (get_option('talentboard_setup_completed')) {
        echo '<div class="notice notice-success is-dismissible"><p><strong>Talent Board:</strong> setup completed. Demo jobs and required pages are ready.</p></div>';
    }
}
