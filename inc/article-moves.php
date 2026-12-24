<?php
/**
 * Retired articles: content/article-moves.php lists each old address and where
 * it goes. The posts stay in WordPress as drafts, so publishing one again undoes
 * its removal or forward.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kn_article_moves() {
	static $moves = null;
	if ( null === $moves ) {
		$file  = get_stylesheet_directory() . '/content/article-moves.php';
		$moves = is_readable( $file ) ? (array) include $file : array();
	}
	return $moves;
}

/** Address of a retired article in this request, or '' when there is none. */
function kn_article_retired_slug() {
	$uri  = $_SERVER['REQUEST_URI'] ?? ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$slug = trim( (string) wp_parse_url( $uri, PHP_URL_PATH ), '/' );
	if ( ! isset( kn_article_moves()[ $slug ] ) ) {
		return '';
	}
	$post = get_page_by_path( $slug, OBJECT, 'post' );
	return $post && 'publish' === $post->post_status ? '' : $slug;
}

/**
 * Save each listed post as a draft, once per address. A few at a time, so no
 * visitor waits long; the option remembers which ones are done.
 */
add_action( 'wp_loaded', function () {
	if ( wp_doing_ajax() ) {
		return;
	}
	$done = (array) get_option( 'kn_article_moves_done', array() );
	$todo = array_slice( array_diff( array_keys( kn_article_moves() ), $done ), 0, 6 );
	if ( ! $todo || get_transient( 'kn_article_moves_lock' ) ) {
		return;
	}
	set_transient( 'kn_article_moves_lock', 1, MINUTE_IN_SECONDS );
	kses_remove_filters(); // The visitor who triggers this must not have page text filtered.
	foreach ( $todo as $slug ) {
		$post = get_page_by_path( $slug, OBJECT, 'post' );
		if ( $post && 'publish' === $post->post_status ) {
			wp_update_post( array( 'ID' => $post->ID, 'post_status' => 'draft' ) );
		}
		$done[] = $slug;
	}
	kses_init();
	update_option( 'kn_article_moves_done', $done );
	delete_transient( 'kn_article_moves_lock' );
	do_action( 'litespeed_purge_all' ); // Lists and old addresses are cached.
} );

/** Forward before WordPress and Rank Math can send the visitor elsewhere. */
add_action( 'wp_loaded', function () {
	if ( ! in_array( $_SERVER['REQUEST_METHOD'] ?? 'GET', array( 'GET', 'HEAD' ), true ) ) {
		return;
	}
	$slug = kn_article_retired_slug();
	if ( '' === $slug || '' === kn_article_moves()[ $slug ] ) {
		return;
	}
	$query = (string) wp_parse_url( $_SERVER['REQUEST_URI'], PHP_URL_QUERY ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	wp_safe_redirect( home_url( kn_article_moves()[ $slug ] ) . ( $query ? '?' . $query : '' ), 301, 'Kevala Niru' );
	exit;
}, 20 );

/**
 * Removed articles answer 410 with the "page not found" page. Rank Math would
 * otherwise send every missing address to the home page.
 */
add_action( 'wp', function () {
	if ( is_admin() || is_preview() || '' === kn_article_retired_slug() ) {
		return;
	}
	global $wp_query;
	$wp_query->set_404();
	status_header( 410 );
	nocache_headers();
	do_action( 'litespeed_control_set_nocache', 'removed article' );
	remove_all_actions( 'get_header' );
	remove_all_actions( 'get_footer' );
	get_template_part( 'native/404' );
	exit;
}, 0 );

/** Remaining articles keep the words but lose links to removed articles. */
add_filter( 'the_content', function ( $html ) {
	if ( false === strpos( $html, '<a ' ) ) {
		return $html;
	}
	return preg_replace_callback( '#<a\s[^>]*href=["\']([^"\']+)["\'][^>]*>(.*?)</a>#is', function ( $m ) {
		$host = wp_parse_url( $m[1], PHP_URL_HOST );
		$slug = trim( (string) wp_parse_url( $m[1], PHP_URL_PATH ), '/' );
		$ours = ! $host || wp_parse_url( home_url(), PHP_URL_HOST ) === $host;
		return $ours && '' === ( kn_article_moves()[ $slug ] ?? null ) ? $m[2] : $m[0];
	}, $html ) ?? $html;
}, 20 );
