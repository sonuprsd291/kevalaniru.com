<?php
/**
 * Security hardening for kevalaniru.com.
 *
 * Safe-by-default tweaks that do not need wp-config.php or server access.
 * Server-level steps (passwords, wp-config salts, malware scan) are listed in SECURITY.md.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * 1. Turn off the theme/plugin file editor in wp-admin.
 *    A stolen admin login can no longer be turned into PHP code on the server.
 */
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}

/*
 * 2. Disable XML-RPC (brute-force and pingback abuse vector).
 */
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'xmlrpc_methods', '__return_empty_array', PHP_INT_MAX );
add_filter( 'pings_open', '__return_false', PHP_INT_MAX );
add_filter( 'wp_headers', function ( $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
} );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );

/*
 * 3. Hide the WordPress version.
 */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/*
 * 4. Stop username discovery by visitors.
 */
// ?author=N redirects that reveal login names.
add_action( 'template_redirect', function () {
	if ( is_user_logged_in() ) {
		return;
	}
	if ( isset( $_GET['author'] ) || is_author() ) { // phpcs:ignore WordPress.Security.NonceVerification
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
} );

// REST API user list for logged-out visitors.
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( is_user_logged_in() ) {
		return $endpoints;
	}
	foreach ( array_keys( $endpoints ) as $route ) {
		if ( 0 === strpos( $route, '/wp/v2/users' ) ) {
			unset( $endpoints[ $route ] );
		}
	}
	return $endpoints;
} );

// Users sitemap (wp-sitemap-users-1.xml).
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );

// Author name/URL in oEmbed responses.
add_filter( 'oembed_response_data', function ( $data ) {
	unset( $data['author_name'], $data['author_url'] );
	return $data;
} );

/*
 * 5. Generic login error, so attackers can't tell whether a username exists.
 */
add_filter( 'login_errors', function () {
	return __( 'Login failed. Check your details and try again.', 'kevala-niru-child' );
} );

/*
 * 6. Security headers.
 */
add_action( 'send_headers', function () {
	if ( headers_sent() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()' );
	if ( is_ssl() ) {
		header( 'Strict-Transport-Security: max-age=31536000' );
	}
} );
