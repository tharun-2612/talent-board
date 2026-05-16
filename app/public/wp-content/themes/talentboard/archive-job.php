<?php get_header(); ?>

<main class="tb-shell">
    <header class="tb-page-header">
        <h1><?php esc_html_e('Open Jobs', 'talentboard'); ?></h1>
        <form class="tb-filters tb-advanced-filters" method="get" data-ajax-search="true">
            <input type="search" name="keyword" value="<?php echo esc_attr(isset($_GET['keyword']) ? sanitize_text_field(wp_unslash($_GET['keyword'])) : ''); ?>" placeholder="<?php esc_attr_e('Live search jobs', 'talentboard'); ?>">
            <select name="job_category[]" multiple size="3">
                <?php foreach (get_terms(['taxonomy' => 'job_category', 'hide_empty' => false]) as $term) : ?>
                    <option value="<?php echo esc_attr((string) $term->term_id); ?>"><?php echo esc_html($term->name); ?></option>
                <?php endforeach; ?>
            </select>
            <input type="search" name="job_location" value="<?php echo esc_attr(isset($_GET['job_location']) ? sanitize_text_field(wp_unslash($_GET['job_location'])) : ''); ?>" placeholder="<?php esc_attr_e('Location slug', 'talentboard'); ?>">
            <select name="work_mode">
                <option value=""><?php esc_html_e('Any work mode', 'talentboard'); ?></option>
                <option value="remote"><?php esc_html_e('Remote', 'talentboard'); ?></option>
                <option value="hybrid"><?php esc_html_e('Hybrid', 'talentboard'); ?></option>
                <option value="on-site"><?php esc_html_e('On-site', 'talentboard'); ?></option>
            </select>
            <select name="experience_level">
                <option value=""><?php esc_html_e('Any experience', 'talentboard'); ?></option>
                <option value="junior"><?php esc_html_e('Junior', 'talentboard'); ?></option>
                <option value="mid"><?php esc_html_e('Mid', 'talentboard'); ?></option>
                <option value="senior"><?php esc_html_e('Senior', 'talentboard'); ?></option>
            </select>
            <input type="number" name="salary_min" placeholder="<?php esc_attr_e('Min salary', 'talentboard'); ?>">
            <input type="number" name="salary_max" placeholder="<?php esc_attr_e('Max salary', 'talentboard'); ?>">
            <button type="submit"><?php esc_html_e('Filter', 'talentboard'); ?></button>
        </form>
        <p class="tb-results-count" data-results-count><?php echo esc_html(sprintf(_n('%s open role', '%s open roles', (int) $wp_query->found_posts, 'talentboard'), number_format_i18n((int) $wp_query->found_posts))); ?></p>
    </header>

    <div class="tb-grid" data-job-results>
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <?php talentboard_render_job_card(get_the_ID()); ?>
        <?php endwhile; else : ?>
            <p class="tb-empty"><?php esc_html_e('No jobs match your filters.', 'talentboard'); ?></p>
        <?php endif; ?>
    </div>

    <?php the_posts_pagination(); ?>
</main>

<?php get_footer(); ?>
