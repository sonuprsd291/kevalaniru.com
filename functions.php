<?php
/**
 * Kevala Niru Child theme functions.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KEVALA_NIRU_CHILD_VERSION', '1.0.0' );

/**
 * Load child styles after Hello Elementor's own styles.
 */
add_action( 'wp_enqueue_scripts', function () {
	$deps = array_values( array_filter(
		array( 'hello-elementor', 'hello-elementor-theme-style', 'hello-elementor-header-footer' ),
		function ( $handle ) {
			return wp_style_is( $handle, 'registered' ) || wp_style_is( $handle, 'enqueued' );
		}
	) );

	wp_enqueue_style(
		'kevala-niru-child-style',
		get_stylesheet_uri(),
		$deps,
		KEVALA_NIRU_CHILD_VERSION
	);
}, 20 );
require_once __DIR__ . '/inc/sections.php';
require_once __DIR__ . '/inc/native.php';
require_once __DIR__ . '/inc/shop.php';
// The theme is uploaded file by file, so these may arrive after functions.php.
if ( is_readable( __DIR__ . '/inc/performance.php' ) ) {
	require_once __DIR__ . '/inc/performance.php';
}
if ( is_readable( __DIR__ . '/inc/page-cache.php' ) ) {
	require_once __DIR__ . '/inc/page-cache.php';
}
require_once __DIR__ . '/inc/replacements.php';
require_once __DIR__ . '/inc/retire.php';
require_once __DIR__ . '/inc/instagram.php';
require_once __DIR__ . '/inc/seo.php';
// The theme is uploaded file by file, so this one may arrive after functions.php.
if ( is_readable( __DIR__ . '/inc/distributors.php' ) ) {
	require_once __DIR__ . '/inc/distributors.php';
}
if ( is_readable( __DIR__ . '/inc/service-pages.php' ) ) {
	require_once __DIR__ . '/inc/service-pages.php';
}
if ( is_readable( __DIR__ . '/inc/articles.php' ) ) {
	require_once __DIR__ . '/inc/articles.php';
}
if ( is_readable( __DIR__ . '/inc/article-moves.php' ) ) {
	require_once __DIR__ . '/inc/article-moves.php';
}
