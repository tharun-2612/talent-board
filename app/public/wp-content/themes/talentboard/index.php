<?php get_header(); ?>

<main class="tb-shell">
    <?php if (have_posts()) : ?>
        <div class="tb-grid">
            <?php while (have_posts()) : the_post(); ?>
                <article <?php post_class('tb-card'); ?>>
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <div class="tb-muted"><?php the_excerpt(); ?></div>
                </article>
            <?php endwhile; ?>
        </div>
        <?php the_posts_pagination(); ?>
    <?php else : ?>
        <p><?php esc_html_e('No content found.', 'talentboard'); ?></p>
    <?php endif; ?>
</main>

<?php get_footer(); ?>

