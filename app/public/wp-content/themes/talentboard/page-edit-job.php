<?php
/*
Template Name: Edit Job
*/
get_header();
$job_id = isset($_GET['job_id']) ? absint($_GET['job_id']) : 0;
$job = $job_id ? get_post($job_id) : null;
?>
<main class="tb-shell">
    <h1><?php esc_html_e('Edit Job', 'talentboard'); ?></h1>
    <?php if (! $job || ! function_exists('talentboard_user_can_manage_job') || ! talentboard_user_can_manage_job($job_id)) : ?>
        <p><?php esc_html_e('You cannot edit this job.', 'talentboard'); ?></p>
    <?php else : ?>
        <form method="post" class="tb-form tb-wide-form">
            <?php wp_nonce_field('talentboard_update_job_' . $job_id, 'talentboard_update_job_nonce'); ?>
            <input type="hidden" name="job_id" value="<?php echo esc_attr((string) $job_id); ?>">
            <label><?php esc_html_e('Job title', 'talentboard'); ?><input required name="job_title" value="<?php echo esc_attr($job->post_title); ?>"></label>
            <label><?php esc_html_e('Company name', 'talentboard'); ?><input name="company_name" value="<?php echo esc_attr(get_post_meta($job_id, '_talentboard_company_name', true)); ?>"></label>
            <label><?php esc_html_e('Salary label', 'talentboard'); ?><input name="salary" value="<?php echo esc_attr(get_post_meta($job_id, '_talentboard_salary', true)); ?>"></label>
            <label><?php esc_html_e('Salary min', 'talentboard'); ?><input type="number" name="salary_min" value="<?php echo esc_attr(get_post_meta($job_id, '_talentboard_salary_min', true)); ?>"></label>
            <label><?php esc_html_e('Salary max', 'talentboard'); ?><input type="number" name="salary_max" value="<?php echo esc_attr(get_post_meta($job_id, '_talentboard_salary_max', true)); ?>"></label>
            <label><?php esc_html_e('Work mode', 'talentboard'); ?><select name="work_mode"><option value="remote">Remote</option><option value="hybrid">Hybrid</option><option value="on-site">On-site</option></select></label>
            <label><?php esc_html_e('Experience', 'talentboard'); ?><select name="experience_level"><option value="junior">Junior</option><option value="mid">Mid</option><option value="senior">Senior</option></select></label>
            <label><?php esc_html_e('Description', 'talentboard'); ?><textarea required name="job_description" rows="9"><?php echo esc_textarea($job->post_content); ?></textarea></label>
            <button type="submit" name="talentboard_update_job" value="1"><?php esc_html_e('Save changes', 'talentboard'); ?></button>
        </form>
    <?php endif; ?>
</main>
<?php get_footer(); ?>
