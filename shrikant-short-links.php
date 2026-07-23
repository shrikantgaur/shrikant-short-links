<?php
/**
 * Plugin Name:       Shrikant Short Links
 * Plugin URI:        https://github.com/shrikantgaur/shrikant-short-links
 * Description:       Create branded short URLs, manage redirects, and track clicks directly inside WordPress.
 * Version:           1.0.0
 * Author:            shrikantgaur
 * Author URI:        https://profiles.wordpress.org/shrikantgaur/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       shrikant-short-links
 * Domain Path:       /languages
 * Requires at least: 5.8
 * Requires PHP:      7.4
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Define plugin constants
define( 'SHRIKANT_SHORT_LINKS_VERSION', '1.0.0' );
define( 'SHRIKANT_SHORT_LINKS_FILE', __FILE__ );
define( 'SHRIKANT_SHORT_LINKS_PATH', plugin_dir_path( __FILE__ ) );
define( 'SHRIKANT_SHORT_LINKS_URL', plugin_dir_url( __FILE__ ) );

/**
 * The code that runs during plugin activation.
 */
function shrikant_short_links_activate_plugin() {
	require_once SHRIKANT_SHORT_LINKS_PATH . 'includes/class-loader.php';
	// Trigger DB table creation
	Shrikant_Short_Links_Loader::activate();
}
register_activation_hook( __FILE__, 'shrikant_short_links_activate_plugin' );

/**
 * The code that runs during plugin deactivation.
 */
function shrikant_short_links_deactivate_plugin() {
	require_once SHRIKANT_SHORT_LINKS_PATH . 'includes/class-loader.php';
	Shrikant_Short_Links_Loader::deactivate();
}
register_deactivation_hook( __FILE__, 'shrikant_short_links_deactivate_plugin' );

/**
 * Initialize the loader class to begin execution.
 */
require_once SHRIKANT_SHORT_LINKS_PATH . 'includes/class-loader.php';
function shrikant_short_links_run_plugin() {
	$loader = new Shrikant_Short_Links_Loader();
	$loader->run();
}
shrikant_short_links_run_plugin();
