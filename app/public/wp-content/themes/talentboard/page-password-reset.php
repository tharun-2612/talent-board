<?php
/*
Template Name: Password Reset
*/
get_header();
?>
<main class="tb-shell tb-auth">
    <h1><?php esc_html_e('Reset password', 'talentboard'); ?></h1>
    <form method="post" class="tb-form tb-wide-form">
        <?php wp_nonce_field('talentboard_reset_password', 'talentboard_reset_nonce'); ?>
        <input class="tb-hp" name="talentboard_company_website" tabindex="-1" autocomplete="off">
        <label><?php esc_html_e('Username or email', 'talentboard'); ?><input required name="user_login"></label>
        <button type="submit" name="talentboard_reset_password" value="1"><?php esc_html_e('Send reset email', 'talentboard'); ?></button>
    </form>
</main>
<?php get_footer(); ?>
