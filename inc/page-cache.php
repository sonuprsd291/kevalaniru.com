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
		$names = array();
		foreach ( headers_list() as $h ) {
			if ( preg_match( '/^set-cookie:\s*([^=;]+)/i', $h, $m ) ) {
				$names[ trim( $m[1] ) ] = true; // The name only, never the value.
			}
		}
		// Facebook's visitor ID: its script in the browser sets the same cookie.
		if ( array( '_fbp' ) === array_keys( $names ) ) {
			header_remove( 'Set-Cookie' );
			$names = array();
		}
		if ( $names || 200 !== http_response_code() ) {
			header( 'Cache-Control: private, no-store' );
			header( 'X-KN-Cache: skip sets ' . ( $names ? implode( ' ', array_keys( $names ) ) : http_response_code() ) );
		}
	} );
}, 99 );

/**
 * The currency plugin picks a currency by country on the first visit, but a
 * saved copy always shows the shop's own. So on a saved page, a browser whose
 * clock is not on Indian time asks once per visit which currency applies, and
 * loads the page again if it is another one. The answer also starts the
 * session above, so from then on the CDN skips this visitor.
 */
add_action( 'template_redirect', function () {
	if ( ! isset( $_GET['kn_currency'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	nocache_headers();
	wp_send_json( array( 'other' => '' !== kn_other_currency() ) );
}, 1 );

add_action( 'wp_footer', function () {
	if ( kn_cache_skip_reason() ) {
		return;
	}
	?>
<script>(function(){try{
var z=Intl.DateTimeFormat().resolvedOptions().timeZone;
if(z==="Asia/Kolkata"||z==="Asia/Calcutta"||sessionStorage.getItem("knCurrency")){return;}
sessionStorage.setItem("knCurrency","1");
fetch("/?kn_currency=1",{credentials:"same-origin",cache:"no-store"}).then(function(r){return r.json();}).then(function(d){if(d.other){location.reload();}}).catch(function(){});
}catch(e){}})();</script>
	<?php
}, 99 );

/**
 * Facebook for WooCommerce prints one event ID into the page and drops it on
 * copies older than 30 minutes. Everyone who gets the same saved copy would
 * share that ID and be counted once, so mark a saved page as old from the start.
 */
add_action( 'wp_footer', function () {
	if ( ! kn_cache_skip_reason() ) {
		echo "<script>if(window.__wc_fb_page_generated){window.__wc_fb_page_generated=1;}</script>\n";
	}
}, 0 );
