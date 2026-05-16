<?php
/*
Template Name: Dashboard
*/
get_header();
?>

<main class="tb-shell">
    <header class="tb-dashboard-hero">
        <div>
            <p class="tb-kicker"><?php esc_html_e('Workspace', 'talentboard'); ?></p>
            <h1><?php esc_html_e('Dashboard', 'talentboard'); ?></h1>
        </div>
        <?php $submit_page = get_page_by_path('submit-job'); ?>
        <?php if ($submit_page && current_user_can('edit_posts')) : ?>
            <a class="tb-link" href="<?php echo esc_url(get_permalink($submit_page)); ?>"><?php esc_html_e('Post a job', 'talentboard'); ?></a>
        <?php endif; ?>
    </header>

    <?php if (! is_user_logged_in()) : ?>
        <p><?php esc_html_e('Please log in to view your dashboard.', 'talentboard'); ?></p>
    <?php else : ?>
        <?php if (current_user_can('edit_posts')) : ?>
            <?php
            $jobs = new WP_Query([
                'post_type' => 'job',
                'post_status' => ['publish', 'pending', 'draft'],
                'author' => get_current_user_id(),
                'posts_per_page' => 20,
            ]);

            $job_ids = wp_list_pluck($jobs->posts, 'ID');
            $applications = new WP_Query([
                'post_type' => 'application',
                'post_status' => 'publish',
                'posts_per_page' => 30,
                'meta_query' => $job_ids ? [[
                    'key' => '_talentboard_job_id',
                    'value' => $job_ids,
                    'compare' => 'IN',
                ]] : [[
                    'key' => '_talentboard_job_id',
                    'value' => 0,
                ]],
            ]);

            $status_counts = ['pending' => 0, 'reviewed' => 0, 'shortlisted' => 0, 'rejected' => 0];

            foreach ($applications->posts as $application) {
                $status = get_post_meta($application->ID, '_talentboard_application_status', true) ?: 'pending';
                if (isset($status_counts[$status])) {
                    $status_counts[$status]++;
                }
            }
            ?>

            <section class="tb-stats">
                <article><strong><?php echo esc_html((string) $jobs->found_posts); ?></strong><span><?php esc_html_e('Jobs posted', 'talentboard'); ?></span></article>
                <article><strong><?php echo esc_html((string) $applications->found_posts); ?></strong><span><?php esc_html_e('Applications', 'talentboard'); ?></span></article>
                <article><strong><?php echo esc_html((string) $status_counts['shortlisted']); ?></strong><span><?php esc_html_e('Shortlisted', 'talentboard'); ?></span></article>
                <article><strong><?php echo esc_html((string) $status_counts['pending']); ?></strong><span><?php esc_html_e('Pending review', 'talentboard'); ?></span></article>
            </section>

            <section class="tb-dashboard-grid">
                <div>
                    <h2><?php esc_html_e('Manage Jobs', 'talentboard'); ?></h2>
                    <?php if ($jobs->have_posts()) : while ($jobs->have_posts()) : $jobs->the_post(); ?>
                        <?php $edit_page = get_page_by_path('edit-job'); ?>
                        <article class="tb-card tb-row-card">
                            <div>
                                <h3><?php the_title(); ?></h3>
                                <p><?php echo esc_html(get_post_status_object(get_post_status())->label); ?> · <?php echo esc_html(get_post_meta(get_the_ID(), '_talentboard_job_status', true) ?: 'open'); ?></p>
                            </div>
                            <div class="tb-actions">
                                <?php if ($edit_page) : ?>
                                    <a href="<?php echo esc_url(add_query_arg('job_id', get_the_ID(), get_permalink($edit_page))); ?>"><?php esc_html_e('Edit', 'talentboard'); ?></a>
                                <?php endif; ?>
                                <form method="post">
                                    <?php wp_nonce_field('talentboard_manage_job_' . get_the_ID(), 'talentboard_job_action_nonce'); ?>
                                    <input type="hidden" name="job_id" value="<?php echo esc_attr((string) get_the_ID()); ?>">
                                    <button type="submit" name="talentboard_close_job" value="1"><?php esc_html_e('Close', 'talentboard'); ?></button>
                                </form>
                                <form method="post">
                                    <?php wp_nonce_field('talentboard_manage_job_' . get_the_ID(), 'talentboard_job_action_nonce'); ?>
                                    <input type="hidden" name="job_id" value="<?php echo esc_attr((string) get_the_ID()); ?>">
                                    <button class="tb-danger" type="submit" name="talentboard_delete_job" value="1"><?php esc_html_e('Delete', 'talentboard'); ?></button>
                                </form>
                            </div>
                        </article>
                    <?php endwhile; else : ?>
                        <p><?php esc_html_e('No jobs submitted yet.', 'talentboard'); ?></p>
                    <?php endif; wp_reset_postdata(); ?>
                </div>

                <div>
                    <h2><?php esc_html_e('Applicants', 'talentboard'); ?></h2>
                    <?php if ($applications->have_posts()) : while ($applications->have_posts()) : $applications->the_post(); ?>
                        <?php
                        $application_status = get_post_meta(get_the_ID(), '_talentboard_application_status', true) ?: 'pending';
                        $job_id = (int) get_post_meta(get_the_ID(), '_talentboard_job_id', true);
                        ?>
                        <article class="tb-card tb-row-card">
                            <div>
                                <h3><?php the_title(); ?></h3>
                                <p><?php echo esc_html(get_the_title($job_id)); ?></p>
                            </div>
                            <span class="tb-status tb-status-<?php echo esc_attr($application_status); ?>"><?php echo esc_html(ucfirst($application_status)); ?></span>
                        </article>
                    <?php endwhile; else : ?>
                        <p><?php esc_html_e('No applications yet.', 'talentboard'); ?></p>
                    <?php endif; wp_reset_postdata(); ?>
                </div>
            </section>
        <?php else : ?>
            <?php $saved_jobs = array_map('absint', (array) get_user_meta(get_current_user_id(), '_talentboard_saved_jobs', true)); ?>
            <section>
                <h2><?php esc_html_e('Saved Jobs', 'talentboard'); ?></h2>
                <div class="tb-grid">
                    <?php if ($saved_jobs) : ?>
                        <?php foreach ($saved_jobs as $job_id) : ?>
                            <?php if (get_post($job_id)) : talentboard_render_job_card($job_id); endif; ?>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <p><?php esc_html_e('No saved jobs yet.', 'talentboard'); ?></p>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
