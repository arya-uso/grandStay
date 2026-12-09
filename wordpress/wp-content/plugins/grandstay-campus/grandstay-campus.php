<?php
/**
 * Plugin Name: GrandStay Campus
 * Description: Campus accommodation, seminar, rental office, and guest services for WordPress.
 * Version: 1.0.0
 * Requires at least: 6.4
 * Requires PHP: 8.1
 * Author: GrandStay
 * Text Domain: grandstay-campus
 */

/** File purpose: load the GrandStay plugin modules and register its shortcode and frontend assets. */
defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/includes/class-grandstay-data.php';
require_once __DIR__ . '/includes/class-grandstay-database.php';
require_once __DIR__ . '/includes/class-grandstay-api.php';
require_once __DIR__ . '/includes/class-grandstay-plugin.php';

/** Purpose: initialize the plugin once WordPress has loaded its hooks and services. */
add_action( 'plugins_loaded', array( 'GrandStay_Plugin', 'init' ) );

/** Purpose: create plugin tables and roles when an administrator activates this plugin. */
register_activation_hook( __FILE__, array( 'GrandStay_Database', 'activate' ) );
