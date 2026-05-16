<?php
/*
Template Name: Register
*/
get_header();
?>
<main class="tb-shell tb-auth">
    <h1><?php esc_html_e('Create account', 'talentboard'); ?></h1>
    <form method="post" class="tb-form tb-wide-form">
        <?php wp_nonce_field('talentboard_register', 'talentboard_register_nonce'); ?>
        <input class="tb-hp" name="talentboard_company_website" tabindex="-1" autocomplete="off">
        <label><?php esc_html_e('Account type', 'talentboard'); ?>
            <select name="account_type">
                <option value="candidate"><?php esc_html_e('Candidate', 'talentboard'); ?></option>
                <option value="employer"><?php esc_html_e('Employer', 'talentboard'); ?></option>
            </select>
        </label>
        <label><?php esc_html_e('Username', 'talentboard'); ?><input required name="username"></label>
        <label><?php esc_html_e('Email', 'talentboard'); ?><input required type="email" name="email"></label>
        <label><?php esc_html_e('Password', 'talentboard'); ?><input required type="password" minlength="8" name="password"></label>
        <button type="submit" name="talentboard_register" value="1"><?php esc_html_e('Register', 'talentboard'); ?></button>
    </form>
</main>
<?php get_footer(); ?>
