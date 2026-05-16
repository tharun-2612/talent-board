<?php get_header(); ?>

<main class="tb-shell tb-home">
    <section class="tb-hero">
        <div>
            <p class="tb-kicker"><?php esc_html_e('Talent Board', 'talentboard'); ?></p>
            <h1><?php esc_html_e('Find serious roles from serious companies.', 'talentboard'); ?></h1>
            <p><?php esc_html_e('A custom WordPress job board built with clean data architecture, secure frontend flows, and employer-ready dashboards.', 'talentboard'); ?></p>
        </div>
        <form class="tb-search" action="<?php echo esc_url(get_post_type_archive_link('job')); ?>" method="get">
            <input type="search" name="keyword" placeholder="<?php esc_attr_e('Search jobs', 'talentboard'); ?>">
            <button type="submit"><?php esc_html_e('Search', 'talentboard'); ?></button>
        </form>
    </section>

    <section>
        <h2><?php esc_html_e('Latest Jobs', 'talentboard'); ?></h2>
        <div class="tb-grid">
            <?php
            $jobs = new WP_Query([
                'post_type' => 'job',
                'post_status' => 'publish',
                'posts_per_page' => 6,
            ]);
            ?>
            <?php while ($jobs->have_posts()) : $jobs->the_post(); ?>
                <article class="tb-card">
                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <p><?php echo esc_html(get_post_meta(get_the_ID(), '_talentboard_company_name', true)); ?></p>
                    <span><?php echo esc_html(get_post_meta(get_the_ID(), '_talentboard_job_type', true)); ?></span>
                </article>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>

