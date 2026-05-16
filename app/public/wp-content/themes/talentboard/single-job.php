<?php get_header(); ?>

<main class="tb-shell tb-job-detail">
    <?php while (have_posts()) : the_post(); ?>
        <article>
            <p class="tb-kicker"><?php echo esc_html(get_post_meta(get_the_ID(), '_talentboard_company_name', true)); ?></p>
            <h1><?php the_title(); ?></h1>
            <div class="tb-meta">
                <span><?php echo esc_html(get_post_meta(get_the_ID(), '_talentboard_salary', true)); ?></span>
                <span><?php echo esc_html(get_post_meta(get_the_ID(), '_talentboard_job_type', true)); ?></span>
                <span><?php echo esc_html(ucfirst((string) get_post_meta(get_the_ID(), '_talentboard_work_mode', true))); ?></span>
            </div>
            <div class="tb-content"><?php the_content(); ?></div>
        </article>

        <aside class="tb-panel">
            <button class="tb-save-job<?php echo function_exists('talentboard_user_saved_job') && talentboard_user_saved_job(get_the_ID()) ? ' is-saved' : ''; ?>" type="button" data-job-id="<?php echo esc_attr((string) get_the_ID()); ?>"><?php echo esc_html(function_exists('talentboard_user_saved_job') && talentboard_user_saved_job(get_the_ID()) ? __('Saved', 'talentboard') : __('Save job', 'talentboard')); ?></button>
            <h2><?php esc_html_e('Apply for this job', 'talentboard'); ?></h2>
            <?php if (get_post_meta(get_the_ID(), '_talentboard_job_status', true) === 'closed') : ?>
                <p><?php esc_html_e('This job is closed.', 'talentboard'); ?></p>
            <?php else : ?>
                <form method="post" class="tb-form">
                    <?php wp_nonce_field('talentboard_apply_job', 'talentboard_application_nonce'); ?>
                    <input class="tb-hp" name="talentboard_company_website" tabindex="-1" autocomplete="off">
                    <input type="hidden" name="job_id" value="<?php echo esc_attr((string) get_the_ID()); ?>">
                    <label><?php esc_html_e('Name', 'talentboard'); ?><input required name="candidate_name"></label>
                    <label><?php esc_html_e('Email', 'talentboard'); ?><input required type="email" name="candidate_email"></label>
                    <label><?php esc_html_e('Message', 'talentboard'); ?><textarea name="candidate_message" rows="5"></textarea></label>
                    <button type="submit" name="talentboard_apply_job" value="1"><?php esc_html_e('Submit application', 'talentboard'); ?></button>
                </form>
            <?php endif; ?>
        </aside>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>
