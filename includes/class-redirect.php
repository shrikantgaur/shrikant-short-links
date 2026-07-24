<?php
/**
 * Interception and Redirection handler.
 *
 * @package    Shrikant_Short_Links
 * @subpackage Shrikant_Short_Links/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Shrikant_Short_Links_Redirect {

	/**
	 * Intercept incoming requests and redirect if they match a short link.
	 *
	 * @param WP $wp Current WordPress environment object.
	 */
	public function handle_redirection( $wp ) {
		// Get request path slug
		$slug = isset( $wp->request ) ? trim( $wp->request, '/' ) : '';

		if ( empty( $slug ) ) {
			return;
		}

		// Sanitize query to match saved format
		$slug = shrikant_short_links_sanitize_slug( $slug );

		// Retrieve matching short link from DB
		$shortlink = Shrikant_Short_Links_Shortlink::get_by_slug( $slug );

		if ( $shortlink ) {
			// 1. Expiry date check
			if ( ! empty( $shortlink->expiry_date ) ) {
				$expiry_timestamp = strtotime( $shortlink->expiry_date );
				if ( $expiry_timestamp && time() > $expiry_timestamp ) {
					$this->show_error_page( __( 'Link Expired', 'shrikant-short-links' ), __( 'This short link has expired and is no longer active.', 'shrikant-short-links' ) );
					exit;
				}
			}

			// 2. Max clicks check
			if ( ! empty( $shortlink->max_clicks ) ) {
				if ( $shortlink->clicks >= $shortlink->max_clicks ) {
					$this->show_error_page( __( 'Link Expired', 'shrikant-short-links' ), __( 'This short link has reached its maximum click limit.', 'shrikant-short-links' ) );
					exit;
				}
			}

			// 3. Password Protection check
			if ( ! empty( $shortlink->password ) ) {
				if ( ! session_id() ) {
					session_start();
				}

				$cookie_key = 'shrikant_short_links_pass_' . $shortlink->id;
				$is_unlocked = false;

				if ( isset( $_SESSION[ $cookie_key ] ) && $_SESSION[ $cookie_key ] === md5( $shortlink->password ) ) {
					$is_unlocked = true;
				} elseif ( isset( $_COOKIE[ $cookie_key ] ) && $_COOKIE[ $cookie_key ] === md5( $shortlink->password ) ) {
					$is_unlocked = true;
				}

				if ( isset( $_POST['shrikant_short_links_password_submit'] ) && isset( $_POST['shrikant_short_links_password'] ) ) {
					if ( ! isset( $_POST['shrikant_short_links_unlock_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['shrikant_short_links_unlock_nonce'] ) ), 'shrikant_short_links_unlock_action_' . $shortlink->slug ) ) {
						$password_error = __( 'Security check failed. Please refresh and try again.', 'shrikant-short-links' );
					} else {
						$shrikant_short_links_password = sanitize_text_field( wp_unslash( $_POST['shrikant_short_links_password'] ) );
						if ( wp_check_password( $shrikant_short_links_password, $shortlink->password ) || $shrikant_short_links_password === $shortlink->password ) {
							$_SESSION[ $cookie_key ] = md5( $shortlink->password );
							setcookie( $cookie_key, md5( $shortlink->password ), time() + DAY_IN_SECONDS, '/' );
							$is_unlocked = true;
						} else {
							$password_error = __( 'Incorrect password. Please try again.', 'shrikant-short-links' );
						}
					}
				}

				if ( ! $is_unlocked ) {
					include SHRIKANT_SHORT_LINKS_PATH . 'templates/password-prompt.php';
					exit;
				}
			}

			// Log redirect event
			$this->log_redirect_event( $shortlink->id );

			// Increment click count
			Shrikant_Short_Links_Shortlink::increment_clicks( $shortlink->id );

			// Prune old logs
			$this->prune_old_logs();

			// Resolve redirection URL (A/B testing split target)
			$redirect_url = $shortlink->target_url;
			if ( ! empty( $shortlink->ab_target_url ) ) {
				$split_percent = isset( $shortlink->ab_split_percent ) ? intval( $shortlink->ab_split_percent ) : 50;
				if ( wp_rand( 1, 100 ) <= $split_percent ) {
					$redirect_url = $shortlink->ab_target_url;
				}
			}

			// Inject UTM builder queries
			$utm_params = array();
			if ( ! empty( $shortlink->utm_source ) ) {
				$utm_params['utm_source'] = $shortlink->utm_source;
			}
			if ( ! empty( $shortlink->utm_medium ) ) {
				$utm_params['utm_medium'] = $shortlink->utm_medium;
			}
			if ( ! empty( $shortlink->utm_campaign ) ) {
				$utm_params['utm_campaign'] = $shortlink->utm_campaign;
			}
			if ( ! empty( $shortlink->utm_term ) ) {
				$utm_params['utm_term'] = $shortlink->utm_term;
			}
			if ( ! empty( $shortlink->utm_content ) ) {
				$utm_params['utm_content'] = $shortlink->utm_content;
			}

			if ( ! empty( $utm_params ) ) {
				$redirect_url = add_query_arg( $utm_params, $redirect_url );
			}

			// Redirect type: 301 or 302 (forced 302 if A/B testing or password/expiry check is used)
			$is_dynamic = ! empty( $shortlink->password ) || ! empty( $shortlink->expiry_date ) || ! empty( $shortlink->max_clicks ) || ! empty( $shortlink->ab_target_url );
			$status_code = ( $shortlink->redirect_type === '302' || $is_dynamic ) ? 302 : 301;

			// Add caching/nocache headers for accurate redirection behavior
			if ( 302 === $status_code ) {
				nocache_headers();
			} else {
				header( 'Cache-Control: max-age=3600, must-revalidate' );
			}

			// Perform redirection
			// phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect
			wp_redirect( $redirect_url, $status_code, 'Shrikant Short Links' );
			exit;
		}
	}

	/**
	 * Log the redirect details to custom DB table.
	 */
	private function log_redirect_event( $link_id ) {
		global $wpdb;
		$table_name = $wpdb->prefix . 'shrikant_redirect_logs';

		$original_ip = $this->get_client_ip();
		$country_code = null;
		$country_name = null;

		// Resolve Country details (ip-api.com lookup)
		if ( '127.0.0.1' !== $original_ip && '::1' !== $original_ip && '0.0.0.0' !== $original_ip ) {
			$transient_key = 'shrikant_short_links_geo_' . md5( $original_ip );
			$geo_data      = get_transient( $transient_key );

			if ( false === $geo_data ) {
				$response = wp_remote_get( 'http://ip-api.com/json/' . $original_ip, array( 'timeout' => 5 ) );
				if ( ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response ) ) {
					$body = json_decode( wp_remote_retrieve_body( $response ), true );
					if ( isset( $body['status'] ) && 'success' === $body['status'] ) {
						$geo_data = array(
							'code' => sanitize_text_field( $body['countryCode'] ),
							'name' => sanitize_text_field( $body['country'] ),
						);
						set_transient( $transient_key, $geo_data, DAY_IN_SECONDS );
					}
				}
			}

			if ( is_array( $geo_data ) ) {
				$country_code = $geo_data['code'];
				$country_name = $geo_data['name'];
			}
		}

		// User agent details
		$user_agent = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
		$parsed_ua  = shrikant_short_links_parse_user_agent( $user_agent );

		// IP masking check
		$ip = $original_ip;
		$anonymize = get_option( 'shrikant_short_links_anonymize_ips', '1' );
		if ( '1' === $anonymize ) {
			$ip = $this->anonymize_ip( $ip );
		}

		$referrer = isset( $_SERVER['HTTP_REFERER'] ) ? esc_url_raw( wp_unslash( $_SERVER['HTTP_REFERER'] ) ) : '';

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
		$wpdb->insert(
			$table_name,
			array(
				'link_id'      => $link_id,
				'referrer'     => $referrer ? $referrer : null,
				'ip_address'   => $ip,
				'user_agent'   => $user_agent ? $user_agent : null,
				'country_code' => $country_code,
				'country_name' => $country_name,
				'device_type'  => $parsed_ua['device'],
				'browser_name' => $parsed_ua['browser'],
				'os_name'      => $parsed_ua['os'],
				'created_at'   => current_time( 'mysql' ),
			),
			array( '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
		);
	}

	/**
	 * Get the client IP address.
	 */
	private function get_client_ip() {
		$ip_keys = array( 'HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR' );
		foreach ( $ip_keys as $key ) {
			if ( array_key_exists( $key, $_SERVER ) ) {
				foreach ( explode( ',', sanitize_text_field( wp_unslash( $_SERVER[ $key ] ) ) ) as $ip ) {
					$ip = trim( $ip );
					if ( filter_var( $ip, FILTER_VALIDATE_IP ) !== false ) {
						return $ip;
					}
				}
			}
		}
		return '127.0.0.1';
	}

	/**
	 * Anonymize IP address for GDPR compliance.
	 */
	private function anonymize_ip( $ip ) {
		if ( empty( $ip ) ) {
			return '0.0.0.0';
		}

		if ( filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 ) ) {
			return preg_replace( '/\.\d+$/', '.0', $ip );
		} elseif ( filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6 ) ) {
			$ip_parts = explode( ':', $ip );
			if ( count( $ip_parts ) > 3 ) {
				return implode( ':', array_slice( $ip_parts, 0, 3 ) ) . ':0:0:0:0:0';
			}
			return '::';
		}
		return $ip;
	}

	/**
	 * Delete logs older than the retention setting.
	 */
	private function prune_old_logs() {
		$prune_days = intval( get_option( 'shrikant_short_links_log_pruning_days', '30' ) );

		if ( $prune_days > 0 ) {
			global $wpdb;
			$table_name = $wpdb->prefix . 'shrikant_redirect_logs';
			// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter
			$wpdb->query(
				$wpdb->prepare(
					"DELETE FROM $table_name WHERE created_at < DATE_SUB(%s, INTERVAL %d DAY)",
					current_time( 'mysql' ),
					$prune_days
				)
			);
			// phpcs:enable
		}
	}

	/**
	 * Show error page for expired links.
	 */
	private function show_error_page( $title, $message ) {
		status_header( 410 );
		?>
		<!DOCTYPE html>
		<html <?php language_attributes(); ?>>
		<head>
			<meta charset="utf-8">
			<meta name="viewport" content="width=device-width, initial-scale=1">
			<title><?php echo esc_html( $title ); ?></title>
		</head>
		<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background: radial-gradient(circle at top right, #f8fafc, #f1f5f9); color: #1e293b; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; padding: 20px;">
			<div style="background: #ffffff; border-radius: 20px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05), 0 8px 10px -6px rgba(0,0,0,0.05); padding: 40px; text-align: center; max-width: 450px; width: 100%; border: 1px solid #e2e8f0; box-sizing: border-box;">
				<span style="font-size: 48px; margin-bottom: 20px; display: inline-block;">⏳</span>
				<h1 style="font-size: 24px; font-weight: 700; margin: 0 0 10px 0; color: #0f172a;"><?php echo esc_html( $title ); ?></h1>
				<p style="font-size: 15px; line-height: 1.6; color: #64748b; margin: 0 0 25px 0;"><?php echo esc_html( $message ); ?></p>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: inline-block; background: #4f46e5; color: #ffffff; text-decoration: none; padding: 12px 24px; border-radius: 10px; font-weight: 600; font-size: 14px; transition: background 0.2s;" onmouseover="this.style.background='#4338ca'" onmouseout="this.style.background='#4f46e5'"><?php esc_html_e( 'Go to Homepage', 'shrikant-short-links' ); ?></a>
			</div>
		</body>
		</html>
		<?php
		exit;
	}
}
