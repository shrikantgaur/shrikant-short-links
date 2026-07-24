<?php
/**
 * Main loader class that initializes the plugin.
 *
 * @package    Shrikant_Short_Links
 * @subpackage Shrikant_Short_Links/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Shrikant_Short_Links_Loader {

	/**
	 * Activate hook callback.
	 * Creates database tables.
	 */
	public static function activate() {
		global $wpdb;
		$charset_collate = $wpdb->get_charset_collate();

		// Short links table
		$table_links = $wpdb->prefix . 'shrikant_short_links';
		$sql_links = "CREATE TABLE $table_links (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			post_id bigint(20) unsigned DEFAULT NULL,
			slug varchar(191) NOT NULL,
			target_url text NOT NULL,
			redirect_type varchar(10) DEFAULT '301' NOT NULL,
			clicks bigint(20) unsigned DEFAULT 0 NOT NULL,
			password varchar(255) DEFAULT NULL,
			expiry_date datetime DEFAULT NULL,
			max_clicks int(11) unsigned DEFAULT NULL,
			ab_target_url text DEFAULT NULL,
			ab_split_percent int(11) unsigned DEFAULT 50,
			utm_source varchar(100) DEFAULT NULL,
			utm_medium varchar(100) DEFAULT NULL,
			utm_campaign varchar(100) DEFAULT NULL,
			utm_term varchar(100) DEFAULT NULL,
			utm_content varchar(100) DEFAULT NULL,
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY slug (slug),
			KEY post_id (post_id)
		) $charset_collate;";

		// Redirect logs table
		$table_logs = $wpdb->prefix . 'shrikant_redirect_logs';
		$sql_logs = "CREATE TABLE $table_logs (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			link_id bigint(20) unsigned NOT NULL,
			referrer text DEFAULT NULL,
			ip_address varchar(45) NOT NULL,
			user_agent text DEFAULT NULL,
			country_code varchar(10) DEFAULT NULL,
			country_name varchar(100) DEFAULT NULL,
			device_type varchar(20) DEFAULT NULL,
			browser_name varchar(50) DEFAULT NULL,
			os_name varchar(50) DEFAULT NULL,
			created_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY link_id (link_id)
		) $charset_collate;";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql_links );
		dbDelta( $sql_logs );

		// Options
		add_option( 'shrikant_short_links_default_redirect_type', '301' );
		add_option( 'shrikant_short_links_anonymize_ips', '1' );
		add_option( 'shrikant_short_links_log_pruning_days', '30' );

		update_option( 'shrikant_short_links_db_version', '2.0.0' );
	}

	/**
	 * Deactivate hook callback.
	 */
	public static function deactivate() {
		// Flush rewrite rules
		flush_rewrite_rules();
	}

	/**
	 * Load dependencies and initialize.
	 */
	public function __construct() {
		// Run auto-upgrade migration checks
		if ( get_option( 'shrikant_short_links_db_version' ) !== '2.0.0' ) {
			self::activate();
		}
		$this->load_dependencies();
	}

	/**
	 * Load required files.
	 */
	private function load_dependencies() {
		require_once SHRIKANT_SHORT_LINKS_PATH . 'includes/helpers.php';
		require_once SHRIKANT_SHORT_LINKS_PATH . 'includes/class-shortlink.php';
		require_once SHRIKANT_SHORT_LINKS_PATH . 'includes/class-redirect.php';
		require_once SHRIKANT_SHORT_LINKS_PATH . 'includes/class-rest-api.php';

		if ( is_admin() ) {
			require_once SHRIKANT_SHORT_LINKS_PATH . 'includes/class-admin.php';
			require_once SHRIKANT_SHORT_LINKS_PATH . 'includes/class-export.php';
		}
	}

	/**
	 * Execute the loader - register hooks.
	 */
	public function run() {
		// Initialize the Redirect handler
		$redirect = new Shrikant_Short_Links_Redirect();
		add_action( 'parse_request', array( $redirect, 'handle_redirection' ), 5 );

		// Register REST API routes
		add_action( 'rest_api_init', array( $this, 'register_rest_api_routes' ) );

		// Initialize Admin features
		if ( is_admin() ) {
			$admin = new Shrikant_Short_Links_Admin();
			add_action( 'admin_menu', array( $admin, 'add_plugin_admin_menu' ) );
			add_action( 'admin_enqueue_scripts', array( $admin, 'enqueue_styles' ) );
			add_action( 'admin_enqueue_scripts', array( $admin, 'enqueue_scripts' ) );
			add_action( 'admin_init', array( $admin, 'handle_csv_export_action' ) );

			// Post/Page Metabox integration
			add_action( 'add_meta_boxes', array( $admin, 'add_shortlink_metabox' ) );
			add_action( 'save_post', array( $admin, 'save_shortlink_metabox' ) );

			// AJAX handlers
			add_action( 'wp_ajax_shrikant_short_links_check_slug_availability', array( $admin, 'ajax_check_slug_availability' ) );
			add_action( 'wp_ajax_shrikant_short_links_generate_slug', array( $admin, 'ajax_generate_slug' ) );
			add_action( 'wp_ajax_shrikant_short_links_bulk_generate_links', array( $admin, 'ajax_bulk_generate_links' ) );
		}
	}

	/**
	 * Register REST API endpoint routes.
	 */
	public function register_rest_api_routes() {
		$api = new Shrikant_Short_Links_REST_API();
		$api->register_routes();
	}
}
