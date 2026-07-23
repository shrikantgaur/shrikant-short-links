<?php
/**
 * Helper functions for the plugin.
 *
 * @package    Shrikant_Short_Links
 * @subpackage Shrikant_Short_Links/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize a short link slug.
 * Removes spaces, special characters, and forces lowercase.
 *
 * @param string $slug Raw slug.
 * @return string Sanitized slug.
 */
function shrikant_short_links_sanitize_slug( $slug ) {
	$slug = sanitize_title( $slug ); // WordPress default post slug sanitizer
	$slug = strtolower( $slug );
	return trim( $slug, '/' );
}

/**
 * Get the full short URL for a given slug.
 *
 * @param string $slug The short link slug.
 * @return string Full URL.
 */
function shrikant_short_links_get_short_url( $slug ) {
	return esc_url( home_url( '/' . $slug ) );
}

/**
 * Get supported redirect types.
 *
 * @return array Supported redirect types.
 */
function shrikant_short_links_get_redirect_types() {
	return array(
		'301' => __( '301 Permanent Redirect', 'shrikant-short-links' ),
		'302' => __( '302 Temporary Redirect', 'shrikant-short-links' ),
	);
}

/**
 * Get list of blacklisted slugs to avoid conflict with standard paths.
 *
 * @return array List of blacklisted slugs.
 */
function shrikant_short_links_get_blacklisted_slugs() {
	return array(
		'wp-admin',
		'wp-content',
		'wp-includes',
		'wp-login.php',
		'xmlrpc.php',
		'robots.txt',
		'sitemap.xml',
		'index.php',
		'short-links', // plugin page name
	);
}

/**
 * Validate a target URL.
 *
 * @param string $url Target URL.
 * @return string|false Sanitized URL or false on failure.
 */
function shrikant_short_links_validate_url( $url ) {
	$url = trim( $url );
	if ( empty( $url ) ) {
		return false;
	}

	// Validate scheme or prepend http if missing
	if ( ! preg_match( '~^(?:f|ht)tps?://~i', $url ) ) {
		$url = 'http://' . $url;
	}

	$sanitized_url = esc_url_raw( $url );
	
	if ( filter_var( $sanitized_url, FILTER_VALIDATE_URL ) ) {
		return $sanitized_url;
	}

	return false;
}

/**
 * Parse browser, OS, and device type from User Agent string.
 *
 * @param string $user_agent User Agent string.
 * @return array Array containing browser, os, and device.
 */
function shrikant_short_links_parse_user_agent( $user_agent ) {
	$browser = 'Unknown';
	$os      = 'Unknown';
	$device  = 'Desktop';

	if ( empty( $user_agent ) ) {
		return array(
			'browser' => $browser,
			'os'      => $os,
			'device'  => $device,
		);
	}

	// 1. Device Type detection
	if ( preg_match( '/(tablet|ipad|playbook|silk)|(android(?!.*mobi))/i', $user_agent ) ) {
		$device = 'Tablet';
	} elseif ( preg_match( '/(mobi|ipod|phone|blackberry|opera mini|fennec|minimo|symbian|psp|android)/i', $user_agent ) ) {
		$device = 'Mobile';
	}

	// 2. OS detection
	$os_array = array(
		'/windows nt 10/i'      => 'Windows 10/11',
		'/windows nt 6.3/i'     => 'Windows 8.1',
		'/windows nt 6.2/i'     => 'Windows 8',
		'/windows nt 6.1/i'     => 'Windows 7',
		'/windows nt 6.0/i'     => 'Windows Vista',
		'/windows nt 5.1/i'     => 'Windows XP',
		'/windows nt 5.0/i'     => 'Windows 2000',
		'/macintosh|mac os x/i' => 'macOS',
		'/mac_powerpc/i'        => 'Mac OS 9',
		'/linux/i'              => 'Linux',
		'/ubuntu/i'             => 'Ubuntu',
		'/iphone/i'             => 'iOS',
		'/ipod/i'               => 'iOS',
		'/ipad/i'               => 'iOS',
		'/android/i'            => 'Android',
		'/blackberry/i'         => 'BlackBerry',
		'/webos/i'              => 'Mobile',
	);

	foreach ( $os_array as $regex => $value ) {
		if ( preg_match( $regex, $user_agent ) ) {
			$os = $value;
			break;
		}
	}

	// 3. Browser detection
	$browser_array = array(
		'/msie/i'      => 'Internet Explorer',
		'/firefox/i'   => 'Firefox',
		'/safari/i'    => 'Safari',
		'/chrome/i'    => 'Chrome',
		'/edge/i'      => 'Edge',
		'/opera/i'     => 'Opera',
		'/netscape/i'  => 'Netscape',
		'/maxthon/i'   => 'Maxthon',
		'/konqueror/i' => 'Konqueror',
		'/mobile/i'    => 'Handheld Browser',
	);

	// Special browser cases
	if ( preg_match( '/edg/i', $user_agent ) ) {
		$browser = 'Edge';
	} elseif ( preg_match( '/chrome/i', $user_agent ) ) {
		$browser = 'Chrome';
	} elseif ( preg_match( '/safari/i', $user_agent ) ) {
		$browser = 'Safari';
	} else {
		foreach ( $browser_array as $regex => $value ) {
			if ( preg_match( $regex, $user_agent ) ) {
				$browser = $value;
				break;
			}
		}
	}

	return array(
		'browser' => $browser,
		'os'      => $os,
		'device'  => $device,
	);
}
