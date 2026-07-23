<?php
/**
 * CSV Exporter logic class.
 *
 * @package    Shrikant_Short_Links
 * @subpackage Shrikant_Short_Links/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Shrikant_Short_Links_Export {

	/**
	 * Perform CSV Export of all short links.
	 */
	public static function export_csv() {
		// Capability check
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Permission denied.', 'shrikant-short-links' ) );
		}

		// Clean output buffer to prevent corrupted CSV download
		if ( ob_get_length() ) {
			ob_end_clean();
		}

		// Set response headers for file download
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=shrikant-short-links-' . gmdate( 'Y-m-d' ) . '.csv' );
		header( 'Pragma: no-cache' );
		header( 'Expires: 0' );

		// Open output stream
		$output = fopen( 'php://output', 'w' );

		// Print column headers
		fputcsv( $output, array(
			__( 'ID', 'shrikant-short-links' ),
			__( 'Slug', 'shrikant-short-links' ),
			__( 'Short URL', 'shrikant-short-links' ),
			__( 'Target URL', 'shrikant-short-links' ),
			__( 'Redirect Type', 'shrikant-short-links' ),
			__( 'Clicks', 'shrikant-short-links' ),
			__( 'Created At', 'shrikant-short-links' ),
		) );

		// Fetch all records
		$shortlinks = Shrikant_Short_Links_Shortlink::get_all( 0 ); // 0 means retrieve all

		if ( ! empty( $shortlinks ) ) {
			foreach ( $shortlinks as $link ) {
				fputcsv( $output, array(
					$link->id,
					$link->slug,
					shrikant_short_links_get_short_url( $link->slug ),
					$link->target_url,
					$link->redirect_type,
					$link->clicks,
					$link->created_at,
				) );
			}
		}

		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
		fclose( $output );
		exit;
	}

	/**
	 * Perform CSV Export of short links filtered by date range.
	 *
	 * @param string $start_date Y-m-d format.
	 * @param string $end_date Y-m-d format.
	 */
	public static function export_csv_by_date( $start_date, $end_date ) {
		// Capability check
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Permission denied.', 'shrikant-short-links' ) );
		}

		// Clean output buffer to prevent corrupted CSV download
		if ( ob_get_length() ) {
			ob_end_clean();
		}

		// Filename suffix
		$suffix = '';
		if ( ! empty( $start_date ) ) {
			$suffix .= '-from-' . $start_date;
		}
		if ( ! empty( $end_date ) ) {
			$suffix .= '-to-' . $end_date;
		}
		if ( empty( $suffix ) ) {
			$suffix = '-' . gmdate( 'Y-m-d' );
		}

		// Set response headers for file download
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=shrikant-short-links-export' . $suffix . '.csv' );
		header( 'Pragma: no-cache' );
		header( 'Expires: 0' );

		// Open output stream
		$output = fopen( 'php://output', 'w' );

		// Print column headers
		fputcsv( $output, array(
			__( 'ID', 'shrikant-short-links' ),
			__( 'Slug', 'shrikant-short-links' ),
			__( 'Short URL', 'shrikant-short-links' ),
			__( 'Target URL', 'shrikant-short-links' ),
			__( 'Redirect Type', 'shrikant-short-links' ),
			__( 'Clicks', 'shrikant-short-links' ),
			__( 'Created At', 'shrikant-short-links' ),
		) );

		// Fetch filtered records
		$shortlinks = Shrikant_Short_Links_Shortlink::get_by_date_range( $start_date, $end_date );

		if ( ! empty( $shortlinks ) ) {
			foreach ( $shortlinks as $link ) {
				fputcsv( $output, array(
					$link->id,
					$link->slug,
					shrikant_short_links_get_short_url( $link->slug ),
					$link->target_url,
					$link->redirect_type,
					$link->clicks,
					$link->created_at,
				) );
			}
		}

		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
		fclose( $output );
		exit;
	}
}
