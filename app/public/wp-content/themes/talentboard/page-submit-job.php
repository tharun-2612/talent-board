<?php
/*
Template Name: Submit Job
*/
get_header();
?>

<main class="tb-shell">
    <h1><?php esc_html_e('Submit a Job', 'talentboard'); ?></h1>

    <?php if (! is_user_logged_in()) : ?>
        <p><?php esc_html_e('Please log in as an employer to submit a job.', 'talentboard'); ?></p>
    <?php else : ?>
        <form method="post" class="tb-form tb-wide-form">
            <?php wp_nonce_field('talentboard_submit_job', 'talentboard_job_nonce'); ?>
            <input class="tb-hp" name="talentboard_company_website" tabindex="-1" autocomplete="off">
            <label><?php esc_html_e('Job title', 'talentboard'); ?><input required name="job_title"></label>
            <label><?php esc_html_e('Company name', 'talentboard'); ?><input name="company_name"></label>
            <label><?php esc_html_e('Salary label', 'talentboard'); ?><input name="salary"></label>
            <label><?php esc_html_e('Salary min', 'talentboard'); ?><input type="number" name="salary_min"></label>
            <label><?php esc_html_e('Salary max', 'talentboard'); ?><input type="number" name="salary_max"></label>
            <label><?php esc_html_e('Job type', 'talentboard'); ?><input name="job_type" placeholder="<?php esc_attr_e('Full-time, Contract, Remote', 'talentboard'); ?>"></label>
            <label><?php esc_html_e('Work mode', 'talentboard'); ?><select name="work_mode"><option value="remote">Remote</option><option value="hybrid">Hybrid</option><option value="on-site">On-site</option></select></label>
            <label><?php esc_html_e('Experience', 'talentboard'); ?><select name="experience_level"><option value="junior">Junior</option><option value="mid">Mid</option><option value="senior">Senior</option></select></label>
            <label><?php esc_html_e('Apply email', 'talentboard'); ?><input type="email" name="apply_email"></label>
            <label><?php esc_html_e('Category', 'talentboard'); ?>
                <?php wp_dropdown_categories([
                    'taxonomy' => 'job_category',
                    'name' => 'job_category[]',
                    'show_option_none' => __('Select category', 'talentboard'),
                    'hide_empty' => false,
                ]); ?>
            </label>
            <label><?php esc_html_e('Location', 'talentboard'); ?><input name="job_location" placeholder="<?php esc_attr_e('London', 'talentboard'); ?>"></label>
            <label><?php esc_html_e('Description', 'talentboard'); ?><textarea required name="job_description" rows="9"></textarea></label>
            <button type="submit" name="talentboard_submit_job" value="1"><?php esc_html_e('Submit for review', 'talentboard'); ?></button>
        </form>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
