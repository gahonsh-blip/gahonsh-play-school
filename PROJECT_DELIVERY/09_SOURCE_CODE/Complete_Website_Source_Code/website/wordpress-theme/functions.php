<?php
/**
 * Gahonsh Child Play School theme setup.
 *
 * @package Gahonsh_Child_Play_School
 */

if (!defined('ABSPATH')) {
    exit;
}

define('GAHONSH_THEME_VERSION', '1.3.2');

require_once get_template_directory() . '/inc/site-content.php';
require_once get_template_directory() . '/inc/photos.php';

function gahonsh_theme_setup()
{
    load_theme_textdomain('gahonsh-play-school', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array(
        'height'      => 80,
        'width'       => 240,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    register_nav_menus(array('primary' => __('Primary navigation', 'gahonsh-play-school')));
}
add_action('after_setup_theme', 'gahonsh_theme_setup');

function gahonsh_head_brand_assets()
{
    $brand_url = get_template_directory_uri() . '/assets/brand/';
    echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url($brand_url . 'favicon-32x32.png') . '">' . "\n";
    echo '<link rel="icon" type="image/png" sizes="16x16" href="' . esc_url($brand_url . 'favicon-16x16.png') . '">' . "\n";
    echo '<link rel="apple-touch-icon" sizes="180x180" href="' . esc_url($brand_url . 'apple-touch-icon.png') . '">' . "\n";
}
add_action('wp_head', 'gahonsh_head_brand_assets', 4);

function gahonsh_customize_register($customize)
{
    $customize->add_section('gahonsh_contact_settings', array(
        'title'       => __('School contact settings', 'gahonsh-play-school'),
        'description' => __('Only publish contact details confirmed by the school.', 'gahonsh-play-school'),
        'priority'    => 35,
    ));

    $customize->add_setting('gahonsh_whatsapp_phone', array(
        'default'           => '',
        'sanitize_callback' => 'gahonsh_sanitize_whatsapp_phone',
        'transport'         => 'refresh',
    ));
    $customize->add_control('gahonsh_whatsapp_phone', array(
        'label'       => __('WhatsApp number (international digits only)', 'gahonsh-play-school'),
        'description' => __('Leave blank to hide WhatsApp links. Verify this number is an active school WhatsApp account before publishing.', 'gahonsh-play-school'),
        'section'     => 'gahonsh_contact_settings',
        'type'        => 'tel',
    ));

    $customize->add_setting('gahonsh_admission_retention_notice', array(
        'default'           => '',
        'sanitize_callback' => 'gahonsh_sanitize_admission_retention_notice',
        'transport'         => 'refresh',
    ));
    $customize->add_control('gahonsh_admission_retention_notice', array(
        'label'       => __('Admission data retention notice', 'gahonsh-play-school'),
        'description' => __('Required before online admissions can be enabled. Enter the school-approved retention period and contact route for deletion requests.', 'gahonsh-play-school'),
        'section'     => 'gahonsh_contact_settings',
        'type'        => 'textarea',
    ));
    $customize->add_setting('gahonsh_online_admissions_enabled', array(
        'default'           => false,
        'sanitize_callback' => 'gahonsh_sanitize_boolean',
        'transport'         => 'refresh',
    ));
    $customize->add_control('gahonsh_online_admissions_enabled', array(
        'label'       => __('Enable online admission submissions', 'gahonsh-play-school'),
        'description' => __('Leave off until the school owner approves email handling and retention in writing, HTTPS and encrypted mail transport are verified, and the administrator inbox is confirmed as school-controlled. The form emails child and parent details to the WordPress administrator.', 'gahonsh-play-school'),
        'section'     => 'gahonsh_contact_settings',
        'type'        => 'checkbox',
    ));
}
add_action('customize_register', 'gahonsh_customize_register');

function gahonsh_sanitize_whatsapp_phone($value)
{
    if (!is_string($value) && !is_numeric($value)) {
        return '';
    }

    $digits = preg_replace('/\D+/', '', (string) $value);
    if ($digits === '') {
        return '';
    }

    return preg_match('/^[1-9][0-9]{9,14}$/', $digits) ? $digits : '';
}

function gahonsh_sanitize_boolean($value)
{
    return in_array($value, array(true, 1, '1', 'true', 'yes', 'on'), true);
}

function gahonsh_sanitize_admission_retention_notice($value)
{
    if (!is_string($value)) {
        return '';
    }

    $value = sanitize_textarea_field($value);
    if (gahonsh_text_length($value) > 500) {
        $value = function_exists('mb_substr')
            ? mb_substr($value, 0, 500, 'UTF-8')
            : substr($value, 0, 500);
    }

    return trim($value);
}

function gahonsh_online_admissions_ready()
{
    return (bool) get_theme_mod('gahonsh_online_admissions_enabled', false)
        && gahonsh_sanitize_admission_retention_notice(
            get_theme_mod('gahonsh_admission_retention_notice', '')
        ) !== '';
}

function gahonsh_text_length($value)
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }

    $matched = preg_match_all('/./us', $value, $unused);
    return $matched === false ? strlen($value) : $matched;
}

function gahonsh_whatsapp_url()
{
    $phone = get_theme_mod('gahonsh_whatsapp_phone', '');
    $phone = gahonsh_sanitize_whatsapp_phone($phone);
    return $phone ? 'https://wa.me/' . $phone : '';
}

function gahonsh_authorized_image_field($form_fields, $post)
{
    $authorized = get_post_meta($post->ID, '_gahonsh_photo_authorized', true) === '1';
    $name = 'attachments[' . (int) $post->ID . '][gahonsh_photo_authorized]';
    $description = __('Only check this after the school has verified the image licence and obtained all required parent/guardian permissions. Add meaningful alt text separately.', 'gahonsh-play-school');
    $form_fields['gahonsh_photo_authorized'] = array(
        'label' => __('Photo rights and consent confirmed', 'gahonsh-play-school'),
        'input' => 'html',
        'html'  => '<label><input type="checkbox" name="' . esc_attr($name) . '" value="1"' . checked($authorized, true, false) . '> ' . esc_html__('Approved for public school website use', 'gahonsh-play-school') . '</label>',
        'helps' => esc_html($description),
    );
    return $form_fields;
}
add_filter('attachment_fields_to_edit', 'gahonsh_authorized_image_field', 10, 2);

function gahonsh_save_authorized_image_field($post, $attachment)
{
    $attachment_id = isset($post['ID']) ? absint($post['ID']) : 0;
    if (!$attachment_id || !current_user_can('edit_post', $attachment_id) || !array_key_exists('gahonsh_photo_authorized', $attachment)) {
        return $post;
    }

    if ($attachment['gahonsh_photo_authorized'] === '1') {
        update_post_meta($attachment_id, '_gahonsh_photo_authorized', '1');
    } else {
        delete_post_meta($attachment_id, '_gahonsh_photo_authorized');
    }
    return $post;
}
add_filter('attachment_fields_to_save', 'gahonsh_save_authorized_image_field', 10, 2);

function gahonsh_authorized_featured_image($post_id, $size = 'large', $priority = false)
{
    $attachment_id = get_post_thumbnail_id($post_id);
    if (
        !$attachment_id ||
        get_post_meta($attachment_id, '_gahonsh_photo_authorized', true) !== '1' ||
        !get_post_meta($attachment_id, '_wp_attachment_image_alt', true)
    ) {
        return '';
    }

    return wp_get_attachment_image($attachment_id, $size, false, array(
        'loading'       => $priority ? 'eager' : 'lazy',
        'fetchpriority' => $priority ? 'high' : 'auto',
        'decoding'      => 'async',
    ));
}

function gahonsh_enqueue_assets()
{
    $css_path = get_template_directory() . '/assets/site.css';
    $js_path = get_template_directory() . '/assets/site.js';

    wp_enqueue_style(
        'gahonsh-site',
        get_template_directory_uri() . '/assets/site.css',
        array(),
        file_exists($css_path) ? (string) filemtime($css_path) : GAHONSH_THEME_VERSION
    );
    wp_enqueue_script(
        'gahonsh-site',
        get_template_directory_uri() . '/assets/site.js',
        array(),
        file_exists($js_path) ? (string) filemtime($js_path) : GAHONSH_THEME_VERSION,
        true
    );
}
add_action('wp_enqueue_scripts', 'gahonsh_enqueue_assets');

function gahonsh_current_language()
{
    if (isset($_GET['lang']) && is_string($_GET['lang'])) {
        $requested = sanitize_key(wp_unslash($_GET['lang']));
        if (in_array($requested, array('en', 'hi'), true)) {
            return $requested;
        }
    }

    if (isset($_COOKIE['gahonsh_lang']) && is_string($_COOKIE['gahonsh_lang'])) {
        $saved = sanitize_key(wp_unslash($_COOKIE['gahonsh_lang']));
        if (in_array($saved, array('en', 'hi'), true)) {
            return $saved;
        }
    }

    return 'en';
}

function gahonsh_t($key)
{
    $copy = gahonsh_ui_copy();
    $language = gahonsh_current_language();
    if (!isset($copy[$key][$language])) {
        return '';
    }
    return $copy[$key][$language];
}

function gahonsh_page_url($slug)
{
    $page = get_page_by_path($slug);
    $url = $page ? get_permalink($page) : home_url('/');
    if (gahonsh_current_language() === 'hi') {
        $url = add_query_arg('lang', 'hi', $url);
    }
    return $url;
}

function gahonsh_language_url($language)
{
    $url = remove_query_arg('lang');
    if ($language === 'hi') {
        $url = add_query_arg('lang', 'hi', $url);
    }
    return $url;
}

function gahonsh_page_label($slug)
{
    $pages = gahonsh_site_pages();
    $language = gahonsh_current_language();
    return isset($pages[$slug]['title'][$language]) ? $pages[$slug]['title'][$language] : '';
}

function gahonsh_create_pages_on_theme_switch()
{
    $pages = gahonsh_site_pages();
    $home_id = 0;
    $complete = true;

    foreach ($pages as $slug => $page) {
        $existing = get_page_by_path($slug, OBJECT, 'page');
        if ($existing) {
            if ($slug === 'home') {
                $home_id = (int) $existing->ID;
            }
            continue;
        }

        $page_id = wp_insert_post(array(
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_name'    => $slug,
            'post_title'   => $page['title']['en'],
            'post_content' => '',
        ), true);

        if (is_wp_error($page_id)) {
            $complete = false;
        } elseif ($slug === 'home') {
            $home_id = (int) $page_id;
        }
    }

    if ($home_id && get_option('show_on_front') !== 'page' && !get_option('page_on_front')) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $home_id);
    }

    return $complete;
}
add_action('after_switch_theme', 'gahonsh_create_pages_on_theme_switch');

function gahonsh_create_pages_after_theme_update()
{
    if (!current_user_can('manage_options')) {
        return;
    }

    $missing_page = false;
    foreach (gahonsh_site_pages() as $slug => $page) {
        if (!get_page_by_path($slug, OBJECT, 'page')) {
            $missing_page = true;
            break;
        }
    }

    if (
        ($missing_page || get_option('gahonsh_pages_theme_version') !== GAHONSH_THEME_VERSION) &&
        gahonsh_create_pages_on_theme_switch()
    ) {
        update_option('gahonsh_pages_theme_version', GAHONSH_THEME_VERSION, false);
    }
}
add_action('admin_init', 'gahonsh_create_pages_after_theme_update');

function gahonsh_virtual_page_slug()
{
    if (!empty($_SERVER['REQUEST_URI']) && is_string($_SERVER['REQUEST_URI'])) {
        $path = wp_parse_url(wp_unslash($_SERVER['REQUEST_URI']), PHP_URL_PATH);
        if (is_string($path)) {
            $slug = trim($path, '/');
            $slug = preg_replace('#^index\.php/#', '', $slug);
            if (isset(gahonsh_site_pages()[$slug]) &&
                in_array($slug, array('teachers', 'gallery'), true) &&
                !get_page_by_path($slug, OBJECT, 'page')) {
                return $slug;
            }
        }
    }
    return '';
}

function gahonsh_virtual_page_template($template)
{
    $slug = gahonsh_virtual_page_slug();
    if ($slug === '') {
        return $template;
    }

    global $gahonsh_virtual_page_slug;
    $gahonsh_virtual_page_slug = $slug;
    status_header(200);
    nocache_headers();
    return get_template_directory() . '/page.php';
}
add_filter('template_include', 'gahonsh_virtual_page_template', 5);

function gahonsh_render_virtual_page()
{
    $slug = gahonsh_virtual_page_slug();
    if ($slug === '') {
        return;
    }

    $existing = get_page_by_path($slug, OBJECT, 'page');
    if (!$existing) {
        $page = gahonsh_site_pages()[$slug];
        $page_id = wp_insert_post(array(
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_name'    => $slug,
            'post_title'   => $page['title']['en'],
            'post_content' => '',
        ), true);
        if (is_wp_error($page_id) || !$page_id) {
            return;
        }
    } else {
        $page_id = (int) $existing->ID;
    }

    global $wp_query;
    $wp_query = new WP_Query(array(
        'post_type'      => 'page',
        'page_id'        => $page_id,
        'post_status'    => 'publish',
        'posts_per_page' => 1,
    ));

    global $gahonsh_virtual_page_slug;
    $gahonsh_virtual_page_slug = $slug;
    status_header(200);
    nocache_headers();
    include get_template_directory() . '/page.php';
    exit;
}
add_action('template_redirect', 'gahonsh_render_virtual_page', 0);

function gahonsh_page_seo_data()
{
    $language = gahonsh_current_language();
    $slug = '';

    if (is_front_page()) {
        $slug = 'home';
    } elseif (is_page()) {
        $slug = get_post_field('post_name', get_queried_object_id());
    }
    if ($slug === '') {
        $slug = gahonsh_virtual_page_slug();
    }

    $pages = gahonsh_site_pages();
    if (!$slug || !isset($pages[$slug])) {
        return null;
    }

    $data = gahonsh_content($slug);
    $description = $data && isset($data['intro'][$language])
        ? $data['intro'][$language]
        : gahonsh_t('home_description');

    if ($slug === 'home') {
        $description = gahonsh_t('home_description');
    }

    $description = wp_strip_all_tags($description);
    if (function_exists('mb_strlen') && mb_strlen($description, 'UTF-8') > 160) {
        $description = rtrim(mb_substr($description, 0, 157, 'UTF-8')) . '…';
    } elseif (!function_exists('mb_strlen') && strlen($description) > 160) {
        $description = rtrim(substr($description, 0, 157)) . '...';
    }

    $title = $pages[$slug]['title'][$language];
    if ($slug === 'home') {
        $title = gahonsh_t('school_name');
    }

    return array(
        'title'       => $title,
        'description' => $description,
        'url'         => $slug === 'home' ? home_url('/') : get_permalink(get_queried_object_id()),
        'language'    => $language === 'hi' ? 'hi_IN' : 'en_IN',
    );
}

function gahonsh_render_seo_metadata()
{
    if (defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('SEOPRESS_VERSION')) {
        return;
    }

    $seo = gahonsh_page_seo_data();
    if (!$seo) {
        return;
    }

    $description = esc_attr($seo['description']);
    $title = esc_attr($seo['title']);
    $url = esc_url($seo['url']);
    $site_name = esc_attr(gahonsh_t('school_name'));
    $hindi_url = is_front_page()
        ? add_query_arg('lang', 'hi', home_url('/'))
        : add_query_arg('lang', 'hi', get_permalink(get_queried_object_id()));
    $english_url = is_front_page() ? home_url('/') : get_permalink(get_queried_object_id());
    if (gahonsh_current_language() === 'hi') {
        $url = esc_url(add_query_arg('lang', 'hi', $seo['url']));
    }

    remove_action('wp_head', 'rel_canonical');

    echo '<meta name="description" content="' . $description . '">' . "\n";
    echo '<link rel="canonical" href="' . $url . '">' . "\n";
    echo '<link rel="alternate" hreflang="en-IN" href="' . esc_url($english_url) . '">' . "\n";
    echo '<link rel="alternate" hreflang="hi-IN" href="' . esc_url($hindi_url) . '">' . "\n";
    echo '<link rel="alternate" hreflang="x-default" href="' . esc_url($english_url) . '">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";
    echo '<meta property="og:locale" content="' . esc_attr($seo['language']) . '">' . "\n";
    echo '<meta property="og:site_name" content="' . $site_name . '">' . "\n";
    echo '<meta property="og:title" content="' . $title . '">' . "\n";
    echo '<meta property="og:description" content="' . $description . '">' . "\n";
    echo '<meta property="og:url" content="' . $url . '">' . "\n";
    echo '<meta name="twitter:card" content="summary">' . "\n";
}
add_action('wp_head', 'gahonsh_render_seo_metadata', 2);

function gahonsh_no_cache_contact_page()
{
    if (is_page(array('contact', 'admissions'))) {
        nocache_headers();
    }
}
add_action('template_redirect', 'gahonsh_no_cache_contact_page', 0);

function gahonsh_register_contact_handlers()
{
    add_action('admin_post_nopriv_gahonsh_contact', 'gahonsh_handle_contact_submission');
    add_action('admin_post_gahonsh_contact', 'gahonsh_handle_contact_submission');
}
add_action('init', 'gahonsh_register_contact_handlers');

function gahonsh_contact_redirect($status)
{
    $referer = wp_get_referer();
    $destination = $referer ? wp_validate_redirect($referer, home_url('/contact/')) : home_url('/contact/');
    $destination = remove_query_arg('enquiry', $destination);
    wp_safe_redirect(add_query_arg('enquiry', $status, $destination));
    exit;
}

function gahonsh_handle_contact_submission()
{
    check_admin_referer('gahonsh_contact', 'gahonsh_contact_nonce');

    if (!empty($_POST['website'])) {
        gahonsh_contact_redirect('sent');
    }

    $name = isset($_POST['guardian_name']) && is_string($_POST['guardian_name'])
        ? sanitize_text_field(wp_unslash($_POST['guardian_name']))
        : '';
    $phone_raw = isset($_POST['guardian_phone']) && is_string($_POST['guardian_phone'])
        ? sanitize_text_field(wp_unslash($_POST['guardian_phone']))
        : '';
    $phone = preg_replace('/[^0-9+().\\-\\s]/', '', $phone_raw);
    $phone_digits = preg_replace('/\D+/', '', $phone);
    $email = isset($_POST['guardian_email']) && is_string($_POST['guardian_email'])
        ? sanitize_email(wp_unslash($_POST['guardian_email']))
        : '';
    $message = isset($_POST['message']) && is_string($_POST['message'])
        ? sanitize_textarea_field(wp_unslash($_POST['message']))
        : '';
    $topic = isset($_POST['enquiry_topic']) && is_string($_POST['enquiry_topic'])
        ? sanitize_key(wp_unslash($_POST['enquiry_topic']))
        : '';

    if (
        $name === '' || gahonsh_text_length($name) > 120 ||
        strlen($phone_digits) < 7 || strlen($phone_digits) > 15 || gahonsh_text_length($phone) > 30 ||
        gahonsh_text_length($message) < 5 || gahonsh_text_length($message) > 1200 ||
        ($email !== '' && (!is_email($email) || gahonsh_text_length($email) > 254)) ||
        !in_array($topic, array('general', 'admissions'), true)
    ) {
        gahonsh_contact_redirect('invalid');
    }

    $ip = isset($_SERVER['REMOTE_ADDR']) && is_string($_SERVER['REMOTE_ADDR'])
        ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR']))
        : '';
    $rate_key = 'gahonsh_contact_' . hash_hmac('sha256', $ip, wp_salt('auth'));
    if (get_transient($rate_key)) {
        gahonsh_contact_redirect('limited');
    }

    set_transient($rate_key, 1, 10 * MINUTE_IN_SECONDS);
    $recipient = sanitize_email(get_option('admin_email'));
    if (!is_email($recipient)) {
        gahonsh_contact_redirect('unavailable');
    }

    $site_title = sanitize_text_field(wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES));
    $subject_label = $topic === 'admissions' ? 'Admission enquiry' : 'General parent enquiry';
    $subject = sprintf('[%s] %s', $site_title, $subject_label);
    $body = implode("\n", array(
        'A parent enquiry was submitted on the school website.',
        '',
        'Enquiry type: ' . ($topic === 'admissions' ? 'Admissions' : 'General information'),
        'Parent/guardian: ' . $name,
        'Phone: ' . $phone,
        'Email: ' . ($email !== '' ? $email : 'Not provided'),
        '',
        'Message:',
        $message,
        '',
        'This enquiry is not stored in the website database.',
    ));
    $headers = array();
    if ($email !== '') {
        $headers[] = 'Reply-To: ' . $email;
    }

    if (!wp_mail($recipient, $subject, $body, $headers)) {
        gahonsh_contact_redirect('unavailable');
    }

    gahonsh_contact_redirect('sent');
}

function gahonsh_register_admission_handlers()
{
    add_action('admin_post_nopriv_gahonsh_admission', 'gahonsh_handle_admission_submission');
    add_action('admin_post_gahonsh_admission', 'gahonsh_handle_admission_submission');
}
add_action('init', 'gahonsh_register_admission_handlers');

function gahonsh_admission_redirect($status, $language = 'en')
{
    $page = get_page_by_path('admissions', OBJECT, 'page');
    $destination = $page ? get_permalink($page) : home_url('/admissions/');
    $destination = remove_query_arg(array('lang', 'admission_status'), $destination);
    if ($language === 'hi') {
        $destination = add_query_arg('lang', 'hi', $destination);
    }

    wp_safe_redirect(add_query_arg('admission_status', $status, $destination));
    exit;
}

function gahonsh_admission_post_value($key, $textarea = false)
{
    if (!isset($_POST[$key]) || !is_string($_POST[$key])) {
        return '';
    }

    $value = wp_unslash($_POST[$key]);
    return $textarea ? sanitize_textarea_field($value) : sanitize_text_field($value);
}

function gahonsh_valid_admission_date($value, $allow_future)
{
    if ($value === '') {
        return true;
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
        return false;
    }

    $parts = array_map('intval', explode('-', $value));
    if (count($parts) !== 3 || !checkdate($parts[1], $parts[2], $parts[0])) {
        return false;
    }

    $today = current_time('Y-m-d');
    return $allow_future ? $value >= $today : $value <= $today;
}

function gahonsh_handle_admission_submission()
{
    check_admin_referer('gahonsh_admission', 'gahonsh_admission_nonce');

    $language = gahonsh_admission_post_value('language');
    if (!in_array($language, array('en', 'hi'), true)) {
        $language = 'en';
    }
    if (!gahonsh_online_admissions_ready()) {
        gahonsh_admission_redirect('disabled', $language);
    }
    if (!is_ssl()) {
        gahonsh_admission_redirect('unavailable', $language);
    }
    if (gahonsh_admission_post_value('website') !== '') {
        gahonsh_admission_redirect('spam', $language);
    }

    $guardian_email_input = gahonsh_admission_post_value('guardian_email');
    $fields = array(
        'child_name'       => gahonsh_admission_post_value('child_name'),
        'child_dob'        => gahonsh_admission_post_value('child_dob'),
        'child_gender'     => gahonsh_admission_post_value('child_gender'),
        'father_name'      => gahonsh_admission_post_value('father_name'),
        'mother_name'      => gahonsh_admission_post_value('mother_name'),
        'guardian_name'    => gahonsh_admission_post_value('guardian_name'),
        'relationship'     => gahonsh_admission_post_value('relationship'),
        'guardian_phone'   => gahonsh_admission_post_value('guardian_phone'),
        'guardian_email'   => sanitize_email($guardian_email_input),
        'address'          => gahonsh_admission_post_value('address', true),
        'emergency_name'   => gahonsh_admission_post_value('emergency_name'),
        'emergency_phone'  => gahonsh_admission_post_value('emergency_phone'),
        'program'          => gahonsh_admission_post_value('program'),
        'previous_school'  => gahonsh_admission_post_value('previous_school'),
        'admission_date'   => gahonsh_admission_post_value('admission_date'),
        'additional_info'  => gahonsh_admission_post_value('additional_info', true),
    );
    $phone = preg_replace('/[^0-9+().\\-\\s]/', '', $fields['guardian_phone']);
    $phone_digits = preg_replace('/\D+/', '', $phone);
    $emergency_phone = preg_replace('/[^0-9+().\\-\\s]/', '', $fields['emergency_phone']);
    $emergency_digits = preg_replace('/\D+/', '', $emergency_phone);
    $phone_has_valid_characters = preg_match('/^[0-9+().\\-\\s]+$/', $fields['guardian_phone']) === 1;
    $emergency_has_valid_characters = $fields['emergency_phone'] === ''
        || preg_match('/^[0-9+().\\-\\s]+$/', $fields['emergency_phone']) === 1;
    $gender_options = array('', 'girl', 'boy', 'other', 'prefer_not_to_say');
    $has_emergency_details = $fields['emergency_name'] !== '' || $emergency_phone !== '';
    $has_valid_emergency_details = !$has_emergency_details
        || (
            $fields['emergency_name'] !== '' &&
            gahonsh_text_length($fields['emergency_name']) <= 120 &&
            $emergency_has_valid_characters &&
            strlen($emergency_digits) >= 7 &&
            strlen($emergency_digits) <= 15
        );

    if (
        $fields['child_name'] === '' || gahonsh_text_length($fields['child_name']) > 120 ||
        !gahonsh_valid_admission_date($fields['child_dob'], false) || $fields['child_dob'] === '' ||
        !in_array($fields['child_gender'], $gender_options, true) ||
        $fields['guardian_name'] === '' || gahonsh_text_length($fields['guardian_name']) > 120 ||
        gahonsh_text_length($fields['father_name']) > 120 ||
        gahonsh_text_length($fields['mother_name']) > 120 ||
        $fields['relationship'] === '' || gahonsh_text_length($fields['relationship']) > 80 ||
        !$phone_has_valid_characters || strlen($phone_digits) < 7 || strlen($phone_digits) > 15 || gahonsh_text_length($phone) > 30 ||
        ($guardian_email_input !== '' && (!is_email($fields['guardian_email']) || gahonsh_text_length($guardian_email_input) > 254)) ||
        $fields['address'] === '' || gahonsh_text_length($fields['address']) > 600 ||
        !$has_valid_emergency_details ||
        gahonsh_text_length($fields['program']) > 120 ||
        gahonsh_text_length($fields['previous_school']) > 160 ||
        !gahonsh_valid_admission_date($fields['admission_date'], true) ||
        gahonsh_text_length($fields['additional_info']) > 600 ||
        gahonsh_admission_post_value('privacy_consent') !== '1'
    ) {
        gahonsh_admission_redirect('invalid', $language);
    }

    $ip = isset($_SERVER['REMOTE_ADDR']) && is_string($_SERVER['REMOTE_ADDR'])
        ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR']))
        : '';
    $rate_key = 'gahonsh_admission_' . hash_hmac('sha256', $ip, wp_salt('auth'));
    if (get_transient($rate_key)) {
        gahonsh_admission_redirect('limited', $language);
    }
    set_transient($rate_key, 1, 10 * MINUTE_IN_SECONDS);

    $recipient = sanitize_email(get_option('admin_email'));
    if (!is_email($recipient)) {
        gahonsh_admission_redirect('unavailable', $language);
    }

    $gender_labels = array(
        '' => 'Not provided',
        'girl' => 'Girl',
        'boy' => 'Boy',
        'other' => 'Other',
        'prefer_not_to_say' => 'Prefer not to say',
    );
    $body = implode("\n", array(
        'Online admission information submitted through the GAHONSH website.',
        'Contains child and parent personal information. Restrict access and follow the school-approved retention process.',
        'This website does not save the submission in its database; the configured email service may retain it.',
        '',
        'Child name: ' . $fields['child_name'],
        'Date of birth: ' . $fields['child_dob'],
        'Gender: ' . $gender_labels[$fields['child_gender']],
        'Father name: ' . ($fields['father_name'] !== '' ? $fields['father_name'] : 'Not provided'),
        'Mother name: ' . ($fields['mother_name'] !== '' ? $fields['mother_name'] : 'Not provided'),
        'Parent/guardian: ' . $fields['guardian_name'],
        'Relationship: ' . $fields['relationship'],
        'Contact phone: ' . $phone,
        'Email: ' . ($fields['guardian_email'] !== '' ? $fields['guardian_email'] : 'Not provided'),
        'Address: ' . $fields['address'],
        'Emergency contact: ' . ($fields['emergency_name'] !== '' ? $fields['emergency_name'] : 'Not provided'),
        'Emergency phone: ' . ($emergency_phone !== '' ? $emergency_phone : 'Not provided'),
        'Preferred program: ' . ($fields['program'] !== '' ? $fields['program'] : 'Not provided'),
        'Previous school: ' . ($fields['previous_school'] !== '' ? $fields['previous_school'] : 'Not provided'),
        'Preferred admission date: ' . ($fields['admission_date'] !== '' ? $fields['admission_date'] : 'Not provided'),
        'Additional information: ' . ($fields['additional_info'] !== '' ? $fields['additional_info'] : 'Not provided'),
        '',
        'The parent/guardian checked the online admission privacy consent on the form.',
        'Do not forward this message to personal accounts. Confirm receipt with the family through the supplied contact details.',
    ));
    $site_title = sanitize_text_field(wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES));
    $headers = array();
    if ($fields['guardian_email'] !== '') {
        $headers[] = 'Reply-To: ' . $fields['guardian_email'];
    }

    if (!wp_mail($recipient, sprintf('[%s] Online admission submission', $site_title), $body, $headers)) {
        gahonsh_admission_redirect('unavailable', $language);
    }

    gahonsh_admission_redirect('accepted', $language);
}

function gahonsh_document_title_parts($parts)
{
    $slug = '';
    if (is_front_page()) {
        $slug = 'home';
    } elseif (is_page()) {
        $slug = get_post_field('post_name', get_queried_object_id());
    }
    if ($slug === '') {
        $slug = gahonsh_virtual_page_slug();
    }

    if ($slug) {
        $label = gahonsh_page_label($slug);
        if ($label !== '') {
            $parts['title'] = $label;
        }
    }
    return $parts;
}
add_filter('document_title_parts', 'gahonsh_document_title_parts');

function gahonsh_resource_url($file_name)
{
    $allowed = array(
        'PARENT-ADMISSION-FORM.pdf',
        'PARENT-HANDBOOK-HINDI.pdf',
        'PARENT-HANDBOOK-ENGLISH.pdf',
        'DAILY-ACTIVITY-TIMETABLE-HINDI.pdf',
        'DAILY-ACTIVITY-TIMETABLE-ENGLISH.pdf',
        'CHILD-SAFETY-GUIDELINES.pdf',
        'GOVERNMENT-GUIDELINES-RESEARCH.pdf',
    );
    if (!in_array($file_name, $allowed, true)) {
        return '';
    }
    if (!file_exists(get_template_directory() . '/downloads/' . $file_name)) {
        return '';
    }
    return get_template_directory_uri() . '/downloads/' . rawurlencode($file_name);
}

function gahonsh_body_language_attributes()
{
    echo ' lang="' . esc_attr(gahonsh_current_language() === 'hi' ? 'hi-IN' : 'en-IN') . '" dir="ltr"';
}
