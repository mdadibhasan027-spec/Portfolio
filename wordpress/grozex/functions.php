<?php
const GX_ADDRESS = 'House 8, Road 1, Future Town, Mohammadpur, Dhaka';
const GX_EMAIL   = 'hello@grozex.com';

// Keep group blocks free of the extra inner wrapper, so the card grids work.
remove_filter('render_block_core/group', 'wp_restore_group_inner_container', 10);

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('editor-styles');
    add_editor_style('style.css');
    register_nav_menu('main', 'Main menu');
});
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('grozex', get_stylesheet_uri(), [], filemtime(get_stylesheet_directory() . '/style.css'));
});
add_action('wp_head', function () {
    if (!has_site_icon()) echo '<link rel="icon" href="' . esc_url(get_theme_file_uri('favicon.svg')) . '">';
});
// Every enquiry is also kept in the dashboard, so none is lost if email fails.
add_action('init', function () {
    register_post_type('gx_enquiry', ['label' => 'Enquiries', 'public' => false, 'show_ui' => true, 'menu_icon' => 'dashicons-email', 'supports' => ['title', 'editor'], 'map_meta_cap' => true, 'capability_type' => 'page']);
});

add_shortcode('grozex_contact', function () {
    $note = '';
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['gx_name'])) {
        $name = sanitize_text_field(wp_unslash($_POST['gx_name']));
        $email = sanitize_email(wp_unslash($_POST['gx_email'] ?? ''));
        $phone = sanitize_text_field(wp_unslash($_POST['gx_phone'] ?? ''));
        $service = sanitize_text_field(wp_unslash($_POST['gx_service'] ?? ''));
        $msg = sanitize_textarea_field(wp_unslash($_POST['gx_message'] ?? ''));
        if (!empty($_POST['gx_website'])) {
            $note = '<p class="gx-note">Thank you. We have received your message.</p>';
        } elseif ($name === '' || !is_email($email) || $msg === '') {
            $note = '<p class="gx-note bad">Please fill in your name, a valid email and your message.</p>';
        } else {
            $body = "Name: $name\nEmail: $email\nPhone: $phone\nService: $service\n\n$msg";
            $saved = wp_insert_post(['post_type' => 'gx_enquiry', 'post_status' => 'private', 'post_title' => "$name - $service", 'post_content' => $body]);
            $sent = wp_mail(GX_EMAIL, 'New enquiry from grozex.com', $body, ['Reply-To: ' . $email]);
            $note = ($saved || $sent) ? '<p class="gx-note">Thank you. We have received your message.</p>' : '<p class="gx-note bad">Your message was not sent. Please email us instead.</p>';
        }
    }
    $options = '';
    foreach (['Website design and development', 'E-commerce', 'Software development', 'Mobile app', 'SEO', 'Digital marketing', 'Branding and design', 'Project management tool', 'Something else'] as $o) $options .= "<option>$o</option>";
    return $note . '<form class="gx-form" method="post">'
        . '<label>Your name<input name="gx_name" required maxlength="100"></label>'
        . '<label>Email<input type="email" name="gx_email" required maxlength="150"></label>'
        . '<label>Phone (optional)<input type="tel" name="gx_phone" maxlength="30"></label>'
        . '<label>Service<select name="gx_service">' . $options . '</select></label>'
        . '<label>Tell us about your project<textarea name="gx_message" rows="5" required maxlength="3000"></textarea></label>'
        . '<div class="hp" aria-hidden="true"><input name="gx_website" tabindex="-1" autocomplete="off"></div>'
        . '<div><button type="submit">Send message</button></div></form>';
});
