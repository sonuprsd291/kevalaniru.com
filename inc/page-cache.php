<?php
/**
 * Page caching: Hostinger's CDN keeps a ready copy of the content pages.
 *
 * The CDN stores a page only when the page says "Cache-Control: public", and it
 * always skips visitors who are logged in or have a WooCommerce session. To
 * turn caching off, return false from the kn_cdn_cache_slugs filter (or empty
 * the list below) and flush the CDN in Hostinger > Performance > CDN.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Page slugs the CDN may keep, or true for every plain content page. */
function kn_cdn_cache_slugs() {
	return apply_filters( 'kn_cdn_cache_slugs', array( 'gallery' ) );
}

/** The currency this visitor sees, when it is not the shop's own. */
function kn_other_currency() {
	global $WOOCS;
	if ( ! is_object( $WOOCS ) || empty( $WOOCS->current_currency ) || $WOOCS->current_currency === $WOOCS->default_currency ) {
		return '';
	}
	return (string) $WOOCS->current_currency;
}

/** Why this response may not be stored, or '' when it is the same for every new visitor. */
function kn_cache_skip_reason() {
	$slugs = kn_cdn_cache_slugs();
	if ( ! $slugs ) {
		return 'off';
	}
	if ( ! kn_is_plain_page() || ( true !== $slugs && ! in_array( get_post_field( 'post_name', get_queried_object_id() ), (array) $slugs, true ) ) ) {
		return 'page';
	}
	if ( 'GET' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || post_password_required() ) {
		return 'request';
	}
	if ( ! empty( $_GET ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return 'query';
	}
	if ( is_user_logged_in() ) {
		return 'login';
	}
	foreach ( array_keys( $_COOKIE ) as $name ) {
		if ( preg_match( '/^(wp_woocommerce_session_|woocommerce_|wordpress_|wp-postpass_|comment_author_|kn_)/', (string) $name ) ) {
			return 'cookie';
		}
	}
	if ( kn_other_currency() ) {
		return 'currency';
	}
	// A saved copy shows one currency, so not while prices depend on the visitor's country.
	if ( array_filter( (array) get_option( 'woocs_geo_rules', array() ) ) ) {
		return 'country-currency';
	}
	return '';
}

/**
 * A visitor who picks another currency gets a WooCommerce session, so the CDN
 * skips them and they keep seeing their own prices.
 */
add_action( 'wp', function () {
	$currency = kn_other_currency();
	if ( ! $currency || is_admin() || headers_sent() || ! function_exists( 'WC' ) || ! WC()->session || WC()->session->has_session() ) {
		return;
	}
	WC()->session->set( 'kn_currency', $currency );
	WC()->session->set_customer_session_cookie( true );
} );

add_action( 'template_redirect', function () {
	if ( headers_sent() ) {
		return;
	}
	$skip = kn_cache_skip_reason();
	header( 'X-KN-Cache: ' . ( $skip ? 'skip ' . $skip : 'store' ) );
	if ( $skip ) {
		return;
	}
	// Browsers check back every time; only the CDN keeps the page, for an hour.
	header( 'Cache-Control: public, max-age=0, s-maxage=3600' );
	// Last look before anything is sent: never store an error or someone's cookie.
	header_register_callback( function () {
		$cookie = array_filter( headers_list(), function ( $h ) {
			return 0 === stripos( $h, 'Set-Cookie:' );
		} );
		if ( $cookie || 200 !== http_response_code() ) {
			header( 'Cache-Control: private, no-store' );
		}
	} );
}, 99 );
