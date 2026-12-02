<?php
/**
 * Plugin Name: Server Turizm – Program PDF Studio
 * Description: Print existing STPPI program cards in selectable paper layouts, without changing the original program renderer or styles.
 * Version: 1.0.3
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Author: Server Turizm
 * Text Domain: stpdf-studio
 */
if (!defined('ABSPATH')) { exit; }
add_action('wp_enqueue_scripts', function () {
    if (!is_user_logged_in() || !current_user_can('manage_options')) { return; }
    // No public-facing controls; JS mounts only if real STPPI cards exist.
    wp_enqueue_style('stpdf-studio', plugins_url('assets/studio.css', __FILE__), array(), '1.0.3');
    wp_enqueue_script('stpdf-studio', plugins_url('assets/studio.js', __FILE__), array(), '1.0.3', true);
});
