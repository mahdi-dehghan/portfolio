<?php
/**
 * Mehdi Dehghan Portfolio — Theme Functions & Engine
 * 
 * @package Mehdi_Dehghan
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * 01. Theme Setup
 */
function mehdi_dehghan_setup() {
    // Add default WordPress title tag support
    add_theme_support('title-tag');

    // Add support for responsive embeds
    add_theme_support('responsive-embeds');

    // Add post-thumbnails
    add_theme_support('post-thumbnails');

    // HTML5 markup support
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ));
}
add_action('after_setup_theme', 'mehdi_dehghan_setup');

/**
 * 02. Enqueue Styles & Scripts (Vite Integration)
 */
function mehdi_dehghan_scripts() {
    $theme_dir = get_template_directory();
    $theme_uri = get_template_directory_uri();

    // Enqueue Google Fonts
    wp_enqueue_style(
        'mehdi-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Space+Grotesk:wght@400;500;600;700&family=Syne:wght@600;700;800&family=Vazirmatn:wght@300;400;500;600;700;800;900&display=swap',
        array(),
        null
    );

    // Dynamic discovery of compiled Vite CSS chunk
    $css_files = glob($theme_dir . '/assets/index-*.css');
    if (!empty($css_files)) {
        $css_file = basename($css_files[0]);
        wp_enqueue_style(
            'mehdi-portfolio-css',
            $theme_uri . '/assets/' . $css_file,
            array(),
            filemtime($css_files[0])
        );
    }

    // Dynamic discovery of compiled Vite JS chunks (vendor + main)
    $vendor_files = glob($theme_dir . '/assets/vendor-*.js');
    if (!empty($vendor_files)) {
        $vendor_file = basename($vendor_files[0]);
        wp_enqueue_script(
            'mehdi-portfolio-vendor',
            $theme_uri . '/assets/' . $vendor_file,
            array(),
            filemtime($vendor_files[0]),
            true
        );
    }

    $js_files = glob($theme_dir . '/assets/index-*.js');
    if (!empty($js_files)) {
        $js_file = basename($js_files[0]);
        $deps = !empty($vendor_files) ? array('mehdi-portfolio-vendor') : array();
        
        wp_enqueue_script(
            'mehdi-portfolio-main',
            $theme_uri . '/assets/' . $js_file,
            $deps,
            filemtime($js_files[0]),
            true
        );

        // Inject configuration object for dynamic WordPress integration
        wp_localize_script('mehdi-portfolio-main', '__WP_PORTFOLIO_CONFIG__', array(
            'themeUri'   => $theme_uri,
            'siteUrl'    => home_url(),
            'ajaxUrl'    => admin_url('admin-ajax.php'),
            'nonce'      => wp_create_nonce('mehdi_portfolio_contact_nonce'),
            'siteTitle'  => get_bloginfo('name'),
        ));
    }
}
add_action('wp_enqueue_scripts', 'mehdi_dehghan_scripts');

/**
 * 03. Add type="module" to script tags for modern Vite ES modules
 */
function mehdi_dehghan_script_loader_tag($tag, $handle, $src) {
    if (in_array($handle, array('mehdi-portfolio-main', 'mehdi-portfolio-vendor'))) {
        // Add type="module" and crossorigin attributes
        $tag = str_replace('<script ', '<script type="module" crossorigin ', $tag);
    }
    return $tag;
}
add_filter('script_loader_tag', 'mehdi_dehghan_script_loader_tag', 10, 3);

/**
 * 04. Inject global theme URI before any scripts run
 */
function mehdi_dehghan_inject_theme_uri() {
    $theme_uri = esc_url(get_template_directory_uri());
    echo '<script>window.__WP_THEME_URI__ = "' . $theme_uri . '";</script>' . "\n";
}
add_action('wp_head', 'mehdi_dehghan_inject_theme_uri', 1);

/**
 * 05. Optional: Disable WordPress Admin Bar for clean full-screen portfolio presentation
 */
add_filter('show_admin_bar', '__return_false');

/**
 * 06. AJAX Contact Form Handler (Direct wp_mail integration)
 */
function mehdi_dehghan_ajax_contact() {
    // Verify nonce
    $nonce = isset($_POST['nonce']) ? sanitize_text_field($_POST['nonce']) : '';
    if (!wp_verify_nonce($nonce, 'mehdi_portfolio_contact_nonce')) {
        wp_send_json_error(array('message' => 'Security token invalid.'));
    }

    $name    = isset($_POST['name']) ? sanitize_text_field($_POST['name']) : '';
    $email   = isset($_POST['email']) ? sanitize_email($_POST['email']) : '';
    $service = isset($_POST['service']) ? sanitize_text_field($_POST['service']) : 'General Inquiry';
    $message = isset($_POST['message']) ? sanitize_textarea_field($_POST['message']) : '';

    if (empty($name) || empty($email) || !is_email($email) || empty($message)) {
        wp_send_json_error(array('message' => 'Please fill all required fields with a valid email.'));
    }

    // Target email recipient
    $to = 'mehdidehghan.services@gmail.com';
    $subject = sprintf('[Portfolio Inquiry] %s from %s', $service, $name);
    
    $body  = "You received a new inquiry from your portfolio website:\n\n";
    $body .= "Name: " . $name . "\n";
    $body .= "Email: " . $email . "\n";
    $body .= "Service: " . $service . "\n\n";
    $body .= "Message Outline:\n" . $message . "\n\n";
    $body .= "---\nTransmitted via WordPress REST/AJAX Engine\n" . home_url();

    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . $name . ' <' . $email . '>',
        'Reply-To: ' . $email
    );

    $sent = wp_mail($to, $subject, $body, $headers);

    if ($sent) {
        wp_send_json_success(array('message' => 'Message transmitted successfully.'));
    } else {
        // If wp_mail failed due to host SMTP, still return mailto-friendly flag
        wp_send_json_error(array('message' => 'Mail delivery could not complete directly. Please email mehdidehghan.services@gmail.com'));
    }
}
add_action('wp_ajax_portfolio_contact', 'mehdi_dehghan_ajax_contact');
add_action('wp_ajax_nopriv_portfolio_contact', 'mehdi_dehghan_ajax_contact');
