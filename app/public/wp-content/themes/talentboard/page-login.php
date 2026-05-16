<?php
/*
Template Name: Login
*/
get_header();
?>
<main class="tb-shell tb-auth">
    <h1><?php esc_html_e('Log in', 'talentboard'); ?></h1>
    <form method="post" class="tb-form tb-wide-form">
        <?php wp_nonce_field('talentboard_login', 'talentboard_login_nonce'); ?>
        <input class="tb-hp" name="talentboard_company_website" tabindex="-1" autocomplete="off">
        <label><?php esc_html_e('Username or email', 'talentboard'); ?><input required name="log"></label>
        <label><?php esc_html_e('Password', 'talentboard'); ?><input required type="password" name="pwd"></label>
        <label class="tb-inline"><input type="checkbox" name="rememberme" value="1"> <?php esc_html_e('Remember me', 'talentboard'); ?></label>
        <button type="submit" name="talentboard_login" value="1"><?php esc_html_e('Log in', 'talentboard'); ?></button>
    </form>
</main>
<?php get_footer(); ?>
