<?php
/**
 * Plugin Name: VRED Map
 * Description: A standalone OpenStreetMap widget for Elementor.
 * Version: 1.0.0
 * Author: VRED
 * Author URI: https://viviendoenred.com
 * Text Domain: vred-map
 * Domain Path: /languages
 * Requires PHP: 7.4
 * Requires Plugins: elementor
 * Update URI: false
 */

if (! defined('ABSPATH')) {
	exit;
}

define('VRED_MAP_VERSION', '1.0.0');
define('VRED_MAP_URL', plugin_dir_url(__FILE__));

add_action('init', static function () {
	load_plugin_textdomain('vred-map', false, dirname(plugin_basename(__FILE__)) . '/languages');
});

add_action('elementor/widgets/register', static function ($widgets_manager) {
	require_once __DIR__ . '/includes/widget.php';
	$widgets_manager->register(new VRED_Map_Standalone_Widget());
});
