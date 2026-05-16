<?php

if (! defined('ABSPATH')) {
    exit;
}

add_action('after_setup_theme', 'talentboard_theme_setup');
add_action('wp_enqueue_scripts', 'talentboard_enqueue_assets');
add_action('pre_get_posts', 'talentboard_filter_job_archive');
add_action('wp_ajax_talentboard_search_jobs', 'talentboard_ajax_search_jobs');
add_action('wp_ajax_nopriv_talentboard_search_jobs', 'talentboard_ajax_search_jobs');

function talentboard_theme_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);

    register_nav_menus([
        'primary' => __('Primary Menu', 'talentboard'),
    ]);
}

function talentboard_enqueue_assets()
{
    wp_enqueue_style('talentboard-style', get_stylesheet_uri(), [], '1.0.0');
    wp_enqueue_style('talentboard-main', get_template_directory_uri() . '/assets/css/main.css', ['talentboard-style'], '1.0.0');
    wp_enqueue_script('talentboard-main', get_template_directory_uri() . '/assets/js/main.js', [], '1.0.0', true);
    wp_localize_script('talentboard-main', 'TalentBoard', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'searchNonce' => wp_create_nonce('talentboard_ajax_search'),
        'favoriteNonce' => wp_create_nonce('talentboard_favorite_job'),
        'loginUrl' => ($login = get_page_by_path('login')) ? get_permalink($login) : wp_login_url(),
    ]);
}

function talentboard_filter_job_archive($query)
{
    if (is_admin() || ! $query->is_main_query() || ! is_post_type_archive('job')) {
        return;
    }

    $filters = talentboard_get_job_filter_args($_GET);

    if ($filters['search'] !== '') {
        $query->set('s', $filters['search']);
    }

    if ($filters['tax_query']) {
        $query->set('tax_query', $filters['tax_query']);
    }

    if ($filters['meta_query']) {
        $query->set('meta_query', $filters['meta_query']);
    }
}

function talentboard_ajax_search_jobs()
{
    check_ajax_referer('talentboard_ajax_search', 'nonce');

    $filters = talentboard_get_job_filter_args($_POST);
    $args = [
        'post_type' => 'job',
        'post_status' => 'publish',
        'posts_per_page' => 12,
        's' => $filters['search'],
    ];

    if ($filters['tax_query']) {
        $args['tax_query'] = $filters['tax_query'];
    }

    if ($filters['meta_query']) {
        $args['meta_query'] = $filters['meta_query'];
    }

    $jobs = new WP_Query($args);

    ob_start();

    if ($jobs->have_posts()) {
        while ($jobs->have_posts()) {
            $jobs->the_post();
            talentboard_render_job_card(get_the_ID());
        }
        wp_reset_postdata();
    } else {
        echo '<p class="tb-empty">' . esc_html__('No jobs match your filters.', 'talentboard') . '</p>';
    }

    wp_send_json_success([
        'html' => ob_get_clean(),
        'count' => (int) $jobs->found_posts,
    ]);
}

function talentboard_get_job_filter_args($source)
{
    $search = isset($source['keyword']) ? sanitize_text_field(wp_unslash($source['keyword'])) : '';
    $categories = isset($source['job_category']) ? array_filter(array_map('absint', (array) wp_unslash($source['job_category']))) : [];
    $location = isset($source['job_location']) ? sanitize_title(wp_unslash($source['job_location'])) : '';
    $work_mode = isset($source['work_mode']) ? sanitize_key(wp_unslash($source['work_mode'])) : '';
    $experience = isset($source['experience_level']) ? sanitize_key(wp_unslash($source['experience_level'])) : '';
    $salary_min = isset($source['salary_min']) ? absint($source['salary_min']) : 0;
    $salary_max = isset($source['salary_max']) ? absint($source['salary_max']) : 0;

    $tax_query = [];
    $meta_query = [
        [
            'key' => '_talentboard_job_status',
            'value' => 'closed',
            'compare' => '!=',
        ],
    ];

    if ($categories) {
        $tax_query[] = [
            'taxonomy' => 'job_category',
            'field' => 'term_id',
            'terms' => $categories,
            'operator' => 'IN',
        ];
    }

    if ($location !== '') {
        $tax_query[] = [
            'taxonomy' => 'job_location',
            'field' => 'slug',
            'terms' => $location,
        ];
    }

    if ($work_mode !== '') {
        $meta_query[] = [
            'key' => '_talentboard_work_mode',
            'value' => $work_mode,
        ];
    }

    if ($experience !== '') {
        $meta_query[] = [
            'key' => '_talentboard_experience_level',
            'value' => $experience,
        ];
    }

    if ($salary_min) {
        $meta_query[] = [
            'key' => '_talentboard_salary_max',
            'value' => $salary_min,
            'type' => 'NUMERIC',
            'compare' => '>=',
        ];
    }

    if ($salary_max) {
        $meta_query[] = [
            'key' => '_talentboard_salary_min',
            'value' => $salary_max,
            'type' => 'NUMERIC',
            'compare' => '<=',
        ];
    }

    return [
        'search' => $search,
        'tax_query' => $tax_query,
        'meta_query' => $meta_query,
    ];
}

function talentboard_render_job_card($job_id)
{
    $locations = wp_get_post_terms($job_id, 'job_location', ['fields' => 'names']);
    $saved = function_exists('talentboard_user_saved_job') && talentboard_user_saved_job($job_id);
    ?>
    <article class="tb-card tb-job-card">
        <div>
            <p class="tb-kicker"><?php echo esc_html(get_post_meta($job_id, '_talentboard_company_name', true)); ?></p>
            <h2><a href="<?php echo esc_url(get_permalink($job_id)); ?>"><?php echo esc_html(get_the_title($job_id)); ?></a></h2>
        </div>
        <div class="tb-meta">
            <span><?php echo esc_html(get_post_meta($job_id, '_talentboard_salary', true)); ?></span>
            <span><?php echo esc_html(get_post_meta($job_id, '_talentboard_job_type', true)); ?></span>
            <span><?php echo esc_html(ucfirst((string) get_post_meta($job_id, '_talentboard_work_mode', true))); ?></span>
            <?php if (! empty($locations)) : ?>
                <span><?php echo esc_html(implode(', ', $locations)); ?></span>
            <?php endif; ?>
        </div>
        <div class="tb-card-actions">
            <a class="tb-link" href="<?php echo esc_url(get_permalink($job_id)); ?>"><?php esc_html_e('View role', 'talentboard'); ?></a>
            <button class="tb-save-job<?php echo $saved ? ' is-saved' : ''; ?>" type="button" data-job-id="<?php echo esc_attr((string) $job_id); ?>"><?php echo esc_html($saved ? __('Saved', 'talentboard') : __('Save job', 'talentboard')); ?></button>
        </div>
    </article>
    <?php
}
