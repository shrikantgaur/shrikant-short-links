<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @link       https://profiles.wordpress.org/shrikantgaur/
 * @since      1.0.0
 *
 * @package    Shrikant_Short_Links
 */

// If uninstall not called from WordPress, exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Clean up DB tables
global $wpdb;
// phpcs:disable WordPress.DB.DirectDatabaseQuery.SchemaChange, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter
$shrikant_short_links_table_name = $wpdb->prefix . 'shrikant_short_links';
$wpdb->query( "DROP TABLE IF EXISTS {$shrikant_short_links_table_name}" );

$shrikant_short_links_logs_table = $wpdb->prefix . 'shrikant_redirect_logs';
$wpdb->query( "DROP TABLE IF EXISTS {$shrikant_short_links_logs_table}" );
// phpcs:enable

// Delete any options/settings
delete_option( 'shrikant_short_links_default_redirect_type' );
delete_option( 'shrikant_short_links_anonymize_ips' );
delete_option( 'shrikant_short_links_log_pruning_days' );
delete_option( 'shrikant_short_links_db_version' );
