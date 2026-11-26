<?php
/**
 * Header template for Mehdi Dehghan Portfolio
 * 
 * @package Mehdi_Dehghan
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> data-theme="light">
<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0" />
  <meta name="theme-color" content="#F4F1EA" media="(prefers-color-scheme: light)" />
  <meta name="theme-color" content="#121312" media="(prefers-color-scheme: dark)" />
  <link rel="icon" type="image/svg+xml" href="<?php echo esc_url(get_template_directory_uri() . '/favicon.svg'); ?>" />
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
