<?php

if (! defined('ABSPATH')) {
    exit;
}

function talentboard_seed_demo_data()
{
    if (get_option('talentboard_demo_seeded')) {
        return;
    }

    foreach (['Engineering', 'Design', 'Marketing'] as $category) {
        if (! term_exists($category, 'job_category')) {
            wp_insert_term($category, 'job_category');
        }
    }

    foreach (['London', 'Remote', 'Manchester'] as $location) {
        if (! term_exists($location, 'job_location')) {
            wp_insert_term($location, 'job_location');
        }
    }

    $companies = [
        ['title' => 'Northstar Digital', 'content' => 'A product studio building operational tools for growing teams.'],
        ['title' => 'ClearPath Health', 'content' => 'A healthcare technology company improving patient coordination.'],
        ['title' => 'Atlas Commerce', 'content' => 'An ecommerce platform helping independent brands scale.'],
    ];

    foreach ($companies as $company) {
        wp_insert_post([
            'post_type' => 'company',
            'post_status' => 'publish',
            'post_title' => $company['title'],
            'post_content' => $company['content'],
        ]);
    }

    $jobs = [
        ['title' => 'WordPress Developer', 'company' => 'Northstar Digital', 'salary' => 'GBP 38,000 - GBP 48,000', 'salary_min' => 38000, 'salary_max' => 48000, 'type' => 'Full-time', 'work_mode' => 'on-site', 'experience' => 'mid', 'category' => 'Engineering', 'location' => 'London', 'content' => 'Build custom WordPress themes, plugins, REST API integrations, and polished editor experiences for client projects.'],
        ['title' => 'Frontend WordPress Engineer', 'company' => 'ClearPath Health', 'salary' => 'GBP 45,000 - GBP 58,000', 'salary_min' => 45000, 'salary_max' => 58000, 'type' => 'Remote', 'work_mode' => 'remote', 'experience' => 'mid', 'category' => 'Engineering', 'location' => 'Remote', 'content' => 'Own accessible frontend interfaces, AJAX search flows, and reusable components inside a modern WordPress stack.'],
        ['title' => 'Junior Product Designer', 'company' => 'Atlas Commerce', 'salary' => 'GBP 30,000 - GBP 36,000', 'salary_min' => 30000, 'salary_max' => 36000, 'type' => 'Hybrid', 'work_mode' => 'hybrid', 'experience' => 'junior', 'category' => 'Design', 'location' => 'Manchester', 'content' => 'Design dashboards, job listing flows, and conversion-focused product screens for ecommerce teams.'],
        ['title' => 'Growth Marketing Executive', 'company' => 'Northstar Digital', 'salary' => 'GBP 32,000 - GBP 40,000', 'salary_min' => 32000, 'salary_max' => 40000, 'type' => 'Contract', 'work_mode' => 'remote', 'experience' => 'junior', 'category' => 'Marketing', 'location' => 'Remote', 'content' => 'Plan campaigns, optimize landing pages, and measure acquisition funnels across job-board and SaaS clients.'],
    ];

    $created_job_ids = [];

    foreach ($jobs as $job) {
        $job_id = wp_insert_post([
            'post_type' => 'job',
            'post_status' => 'publish',
            'post_title' => $job['title'],
            'post_content' => $job['content'],
        ]);

        if (is_wp_error($job_id)) {
            continue;
        }

        $created_job_ids[] = $job_id;
        update_post_meta($job_id, '_talentboard_company_name', $job['company']);
        update_post_meta($job_id, '_talentboard_salary', $job['salary']);
        update_post_meta($job_id, '_talentboard_job_type', $job['type']);
        update_post_meta($job_id, '_talentboard_salary_min', $job['salary_min']);
        update_post_meta($job_id, '_talentboard_salary_max', $job['salary_max']);
        update_post_meta($job_id, '_talentboard_work_mode', $job['work_mode']);
        update_post_meta($job_id, '_talentboard_experience_level', $job['experience']);
        update_post_meta($job_id, '_talentboard_job_status', 'open');
        update_post_meta($job_id, '_talentboard_apply_email', 'careers@example.com');
        wp_set_object_terms($job_id, $job['category'], 'job_category');
        wp_set_object_terms($job_id, $job['location'], 'job_location');
    }

    $statuses = ['pending', 'reviewed', 'shortlisted', 'rejected'];
    $names = ['Aisha Patel', 'Daniel Brooks', 'Maya Chen', 'Sam Wilson'];

    foreach ($created_job_ids as $index => $job_id) {
        $application_id = wp_insert_post([
            'post_type' => 'application',
            'post_status' => 'publish',
            'post_title' => sprintf('Application from %s', $names[$index]),
            'post_content' => 'Demo candidate profile with relevant experience and a short cover note.',
        ]);

        if (is_wp_error($application_id)) {
            continue;
        }

        update_post_meta($application_id, '_talentboard_job_id', $job_id);
        update_post_meta($application_id, '_talentboard_candidate_email', sanitize_email(strtolower(str_replace(' ', '.', $names[$index])) . '@example.com'));
        update_post_meta($application_id, '_talentboard_application_status', $statuses[$index]);
    }

    update_option('talentboard_demo_seeded', 1);
}