<?php
/**
 * Model class for Short Links DB operations.
 *
 * @package    Shrikant_Short_Links
 * @subpackage Shrikant_Short_Links/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Shrikant_Short_Links_Shortlink {

	/**
	 * Get the database table name.
	 *
	 * @return string Table name.
	 */
	public static function get_table_name() {
		global $wpdb;
		return $wpdb->prefix . 'shrikant_short_links';
	}

	/**
	 * Retrieve short links from the database.
	 *
	 * @param int    $limit  Number of items to retrieve.
	 * @param int    $offset Offset for query.
	 * @param string $search Search keyword.
	 * @return array Array of short links.
	 */
	public static function get_all( $limit = 20, $offset = 0, $search = '' ) {
		global $wpdb;
		$table = self::get_table_name();

		$query = "SELECT * FROM $table";
		$params = array();

		if ( ! empty( $search ) ) {
			$query .= " WHERE slug LIKE %s OR target_url LIKE %s";
			$like = '%' . $wpdb->esc_like( $search ) . '%';
			$params[] = $like;
			$params[] = $like;
		}

		$query .= " ORDER BY created_at DESC";

		if ( $limit > 0 ) {
			$query .= " LIMIT %d OFFSET %d";
			$params[] = $limit;
			$params[] = $offset;
		}

		// phpcs:disable WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, PluginCheck.Security.DirectDB.UnescapedDBParameter
		if ( ! empty( $params ) ) {
			$results = $wpdb->get_results( $wpdb->prepare( $query, $params ) );
			// phpcs:enable
			return $results;
		}

		// phpcs:disable WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, PluginCheck.Security.DirectDB.UnescapedDBParameter
		$results = $wpdb->get_results( $query );
		// phpcs:enable
		return $results;
	}

	/**
	 * Fetch links by date range.
	 *
	 * @param string $start_date Y-m-d format.
	 * @param string $end_date Y-m-d format.
	 * @return array
	 */
	public static function get_by_date_range( $start_date, $end_date ) {
		global $wpdb;
		$table = self::get_table_name();

		$query = "SELECT * FROM $table";
		$params = array();
		$where = array();

		if ( ! empty( $start_date ) ) {
			$where[] = "created_at >= %s";
			$params[] = $start_date . ' 00:00:00';
		}

		if ( ! empty( $end_date ) ) {
			$where[] = "created_at <= %s";
			$params[] = $end_date . ' 23:59:59';
		}

		if ( ! empty( $where ) ) {
			$query .= " WHERE " . implode( " AND ", $where );
		}

		$query .= " ORDER BY created_at DESC";

		// phpcs:disable WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, PluginCheck.Security.DirectDB.UnescapedDBParameter
		if ( ! empty( $params ) ) {
			$results = $wpdb->get_results( $wpdb->prepare( $query, $params ) );
			// phpcs:enable
			return $results;
		}

		// phpcs:disable WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, PluginCheck.Security.DirectDB.UnescapedDBParameter
		$results = $wpdb->get_results( $query );
		// phpcs:enable
		return $results;
	}

	/**
	 * Get total count of short links.
	 *
	 * @param string $search Search keyword.
	 * @return int Total count.
	 */
	public static function get_count( $search = '' ) {
		global $wpdb;
		$table = self::get_table_name();

		$query = "SELECT COUNT(*) FROM $table";
		$params = array();

		if ( ! empty( $search ) ) {
			$query .= " WHERE slug LIKE %s OR target_url LIKE %s";
			$like = '%' . $wpdb->esc_like( $search ) . '%';
			$params[] = $like;
			$params[] = $like;
		}

		// phpcs:disable WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, PluginCheck.Security.DirectDB.UnescapedDBParameter
		if ( ! empty( $params ) ) {
			$count = (int) $wpdb->get_var( $wpdb->prepare( $query, $params ) );
			// phpcs:enable
			return $count;
		}

		// phpcs:disable WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, PluginCheck.Security.DirectDB.UnescapedDBParameter
		$count = (int) $wpdb->get_var( $query );
		// phpcs:enable
		return $count;
	}

	/**
	 * Get short link by ID.
	 *
	 * @param int $id Primary key ID.
	 * @return object|null Short link object or null.
	 */
	public static function get_by_id( $id ) {
		global $wpdb;
		$table = self::get_table_name();
		// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, PluginCheck.Security.DirectDB.UnescapedDBParameter
		$row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE id = %d", $id ) );
		// phpcs:enable
		return $row;
	}

	/**
	 * Get short link by slug.
	 *
	 * @param string $slug Slug.
	 * @return object|null Short link object or null.
	 */
	public static function get_by_slug( $slug ) {
		global $wpdb;
		$table = self::get_table_name();
		// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, PluginCheck.Security.DirectDB.UnescapedDBParameter
		$row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE slug = %s", $slug ) );
		// phpcs:enable
		return $row;
	}

	/**
	 * Get short link by Post ID.
	 *
	 * @param int $post_id WordPress post ID.
	 * @return object|null Short link object or null.
	 */
	public static function get_by_post_id( $post_id ) {
		global $wpdb;
		$table = self::get_table_name();
		// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, PluginCheck.Security.DirectDB.UnescapedDBParameter
		$row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE post_id = %d", $post_id ) );
		// phpcs:enable
		return $row;
	}

	/**
	 * Create a new short link.
	 *
	 * @param array $data Data fields.
	 * @return int|false Inserted ID or false on failure.
	 */
	public static function create( $data ) {
		global $wpdb;
		$table = self::get_table_name();

		$slug = shrikant_short_links_sanitize_slug( $data['slug'] );
		$target_url = shrikant_short_links_validate_url( $data['target_url'] );

		if ( ! $slug || ! $target_url ) {
			return false;
		}

		if ( ! self::is_slug_available( $slug ) ) {
			return false;
		}

		$redirect_type = isset( $data['redirect_type'] ) && in_array( $data['redirect_type'], array( '301', '302' ) ) ? $data['redirect_type'] : '301';
		$post_id = isset( $data['post_id'] ) ? intval( $data['post_id'] ) : null;

		// Pro fields
		$password = ! empty( $data['password'] ) ? wp_hash_password( $data['password'] ) : null;
		$expiry_date = ! empty( $data['expiry_date'] ) ? sanitize_text_field( $data['expiry_date'] ) : null;
		$max_clicks = ! empty( $data['max_clicks'] ) ? intval( $data['max_clicks'] ) : null;
		$ab_target_url = ! empty( $data['ab_target_url'] ) ? shrikant_short_links_validate_url( $data['ab_target_url'] ) : null;
		$ab_split_percent = isset( $data['ab_split_percent'] ) ? intval( $data['ab_split_percent'] ) : 50;

		$utm_source = ! empty( $data['utm_source'] ) ? sanitize_text_field( $data['utm_source'] ) : null;
		$utm_medium = ! empty( $data['utm_medium'] ) ? sanitize_text_field( $data['utm_medium'] ) : null;
		$utm_campaign = ! empty( $data['utm_campaign'] ) ? sanitize_text_field( $data['utm_campaign'] ) : null;
		$utm_term = ! empty( $data['utm_term'] ) ? sanitize_text_field( $data['utm_term'] ) : null;
		$utm_content = ! empty( $data['utm_content'] ) ? sanitize_text_field( $data['utm_content'] ) : null;

		// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery
		$inserted = $wpdb->insert(
			$table,
			array(
				'post_id'          => $post_id ? $post_id : null,
				'slug'             => $slug,
				'target_url'       => $target_url,
				'redirect_type'    => $redirect_type,
				'clicks'           => 0,
				'password'         => $password,
				'expiry_date'      => $expiry_date,
				'max_clicks'       => $max_clicks,
				'ab_target_url'    => $ab_target_url,
				'ab_split_percent' => $ab_split_percent,
				'utm_source'       => $utm_source,
				'utm_medium'       => $utm_medium,
				'utm_campaign'     => $utm_campaign,
				'utm_term'         => $utm_term,
				'utm_content'      => $utm_content,
				'created_at'       => current_time( 'mysql' ),
				'updated_at'       => current_time( 'mysql' ),
			),
			array( '%d', '%s', '%s', '%s', '%d', '%s', '%s', '%d', '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
		);
		// phpcs:enable

		return $inserted ? $wpdb->insert_id : false;
	}

	/**
	 * Update an existing short link.
	 *
	 * @param int   $id   Short link ID.
	 * @param array $data Update data fields.
	 * @return bool True on success, false on failure.
	 */
	public static function update( $id, $data ) {
		global $wpdb;
		$table = self::get_table_name();

		$existing = self::get_by_id( $id );
		if ( ! $existing ) {
			return false;
		}

		$update_fields = array();
		$format = array();

		if ( isset( $data['slug'] ) ) {
			$slug = shrikant_short_links_sanitize_slug( $data['slug'] );
			if ( ! $slug ) {
				return false;
			}
			if ( ! self::is_slug_available( $slug, $id ) ) {
				return false;
			}
			$update_fields['slug'] = $slug;
			$format[] = '%s';
		}

		if ( isset( $data['target_url'] ) ) {
			$target_url = shrikant_short_links_validate_url( $data['target_url'] );
			if ( ! $target_url ) {
				return false;
			}
			$update_fields['target_url'] = $target_url;
			$format[] = '%s';
		}

		if ( isset( $data['redirect_type'] ) ) {
			$redirect_type = in_array( $data['redirect_type'], array( '301', '302' ) ) ? $data['redirect_type'] : '301';
			$update_fields['redirect_type'] = $redirect_type;
			$format[] = '%s';
		}

		if ( isset( $data['post_id'] ) ) {
			$update_fields['post_id'] = $data['post_id'] ? intval( $data['post_id'] ) : null;
			$format[] = '%d';
		}

		// Pro parameters
		if ( isset( $data['password'] ) ) {
			if ( $data['password'] === 'CLEAR_PASSWORD' ) {
				$update_fields['password'] = null;
			} else {
				$update_fields['password'] = ! empty( $data['password'] ) ? wp_hash_password( $data['password'] ) : null;
			}
			$format[] = '%s';
		}

		if ( isset( $data['expiry_date'] ) ) {
			$update_fields['expiry_date'] = ! empty( $data['expiry_date'] ) ? sanitize_text_field( $data['expiry_date'] ) : null;
			$format[] = '%s';
		}

		if ( isset( $data['max_clicks'] ) ) {
			$update_fields['max_clicks'] = ! empty( $data['max_clicks'] ) ? intval( $data['max_clicks'] ) : null;
			$format[] = '%d';
		}

		if ( isset( $data['ab_target_url'] ) ) {
			$update_fields['ab_target_url'] = ! empty( $data['ab_target_url'] ) ? shrikant_short_links_validate_url( $data['ab_target_url'] ) : null;
			$format[] = '%s';
		}

		if ( isset( $data['ab_split_percent'] ) ) {
			$update_fields['ab_split_percent'] = intval( $data['ab_split_percent'] );
			$format[] = '%d';
		}

		if ( isset( $data['utm_source'] ) ) {
			$update_fields['utm_source'] = ! empty( $data['utm_source'] ) ? sanitize_text_field( $data['utm_source'] ) : null;
			$format[] = '%s';
		}

		if ( isset( $data['utm_medium'] ) ) {
			$update_fields['utm_medium'] = ! empty( $data['utm_medium'] ) ? sanitize_text_field( $data['utm_medium'] ) : null;
			$format[] = '%s';
		}

		if ( isset( $data['utm_campaign'] ) ) {
			$update_fields['utm_campaign'] = ! empty( $data['utm_campaign'] ) ? sanitize_text_field( $data['utm_campaign'] ) : null;
			$format[] = '%s';
		}

		if ( isset( $data['utm_term'] ) ) {
			$update_fields['utm_term'] = ! empty( $data['utm_term'] ) ? sanitize_text_field( $data['utm_term'] ) : null;
			$format[] = '%s';
		}

		if ( isset( $data['utm_content'] ) ) {
			$update_fields['utm_content'] = ! empty( $data['utm_content'] ) ? sanitize_text_field( $data['utm_content'] ) : null;
			$format[] = '%s';
		}

		if ( empty( $update_fields ) ) {
			return false;
		}

		$update_fields['updated_at'] = current_time( 'mysql' );
		$format[] = '%s';

		// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$updated = $wpdb->update(
			$table,
			$update_fields,
			array( 'id' => $id ),
			$format,
			array( '%d' )
		);
		// phpcs:enable

		return $updated !== false;
	}

	/**
	 * Delete a short link.
	 *
	 * @param int $id ID.
	 * @return bool True on success, false on failure.
	 */
	public static function delete( $id ) {
		global $wpdb;
		$table = self::get_table_name();

		// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$deleted = $wpdb->delete(
			$table,
			array( 'id' => $id ),
			array( '%d' )
		);
		// phpcs:enable

		return $deleted !== false;
	}

	/**
	 * Increment clicks count.
	 *
	 * @param int $id ID.
	 * @return bool True on success.
	 */
	public static function increment_clicks( $id ) {
		global $wpdb;
		$table = self::get_table_name();

		// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter
		$updated = $wpdb->query(
			$wpdb->prepare(
				"UPDATE $table SET clicks = clicks + 1, updated_at = %s WHERE id = %d",
				current_time( 'mysql' ),
				$id
			)
		);
		// phpcs:enable

		return $updated !== false;
	}

	/**
	 * Check if a slug is available for a new or edited short link.
	 *
	 * @param string $slug       Sanitized slug.
	 * @param int    $exclude_id Optional ID to exclude from search (for updates).
	 * @return bool True if available, false if collision exists.
	 */
	public static function is_slug_available( $slug, $exclude_id = 0 ) {
		$slug = shrikant_short_links_sanitize_slug( $slug );
		if ( empty( $slug ) ) {
			return false;
		}

		// 1. Check blacklisted slugs
		if ( in_array( $slug, shrikant_short_links_get_blacklisted_slugs(), true ) ) {
			return false;
		}

		// 2. Check if slug exists in short links table
		global $wpdb;
		$table = self::get_table_name();

		// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter
		if ( $exclude_id > 0 ) {
			$slug_exists = $wpdb->get_var(
				$wpdb->prepare(
					"SELECT COUNT(*) FROM $table WHERE slug = %s AND id != %d",
					$slug,
					$exclude_id
				)
			);
		} else {
			$slug_exists = $wpdb->get_var(
				$wpdb->prepare(
					"SELECT COUNT(*) FROM $table WHERE slug = %s",
					$slug
				)
			);
		}
		// phpcs:enable

		if ( (int) $slug_exists > 0 ) {
			return false;
		}

		// 3. Check if slug matches active WordPress posts or pages
		// This protects against overriding core pages or post paths
		$post_exists = get_posts(
			array(
				'name'        => $slug,
				'post_type'   => 'any',
				'post_status' => 'any',
				'fields'      => 'ids',
			)
		);

		if ( ! empty( $post_exists ) ) {
			return false;
		}

		return true;
	}
}
