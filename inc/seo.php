<?php
/**
 * SEO fixes from the December 2026 audit: hand-written llms.txt, sitemap
 * exclusions and one-time corrections to Rank Math titles/descriptions.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- /llms.txt from content/llms.txt (replaces Rank Math's list) ---------- */
add_action( 'init', function () {
	$path = (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$file = get_stylesheet_directory() . '/content/llms.txt';
	if ( wp_parse_url( home_url( '/llms.txt' ), PHP_URL_PATH ) !== $path || ! is_readable( $file ) ) {
		return;
	}
	status_header( 200 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'X-Robots-Tag: noindex' );
	readfile( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	exit;
}, 0 );

/* ---------- Cart, checkout and account stay out of the sitemap ---------- */
add_filter( 'rank_math/sitemap/entry', function ( $url, $type, $object ) {
	if ( ! is_array( $url ) || empty( $url['loc'] ) || ! function_exists( 'wc_get_page_id' ) ) {
		return $url;
	}
	foreach ( array( 'cart', 'checkout', 'myaccount' ) as $page ) {
		$id = wc_get_page_id( $page );
		if ( $id > 0 && untrailingslashit( get_permalink( $id ) ) === untrailingslashit( $url['loc'] ) ) {
			return false;
		}
	}
	return $url;
}, 10, 3 );

// Rank Math's cached sitemap would keep the old entries until someone re-saves its settings.
add_filter( 'rank_math/sitemap/enable_caching', '__return_false' );

/* ---------- One-time title and description corrections ---------- */

/**
 * Set a Rank Math field, plus its social copies where they repeat the old text.
 * Returns the previous values so they can be restored.
 */
function kn_seo_set( $post_id, $field, $new ) {
	$old  = (string) get_post_meta( $post_id, 'rank_math_' . $field, true );
	$prev = array( 'rank_math_' . $field => $old );
	update_post_meta( $post_id, 'rank_math_' . $field, $new );
	foreach ( array( 'facebook', 'twitter' ) as $network ) {
		$key = 'rank_math_' . $network . '_' . $field;
		if ( '' !== $old && get_post_meta( $post_id, $key, true ) === $old ) {
			$prev[ $key ] = $old;
			update_post_meta( $post_id, $key, $new );
		}
	}
	return $prev;
}

/**
 * Runs once. Values are saved in Rank Math's own fields, so they stay editable
 * in WordPress. A field someone has already changed is left alone. Previous
 * values are kept in the option kn_seo_audit_2026_12.
 */
add_action( 'wp_loaded', function () {
	if ( get_option( 'kn_seo_audit_2026_12' ) || wp_doing_ajax() || ! defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}
	$log = array( 'time' => gmdate( 'c' ) );
	update_option( 'kn_seo_audit_2026_12', $log, false );

	$delhi = get_page_by_path( 'paper-water-bottle-manufacturer-in-delhi-with-fast-delivery', OBJECT, 'post' );
	if ( $delhi && false !== stripos( (string) get_post_meta( $delhi->ID, 'rank_math_description', true ), '100% recyclable' ) ) {
		$log[ $delhi->ID ] = kn_seo_set( $delhi->ID, 'description', 'Get pure water from top paper water bottle manufacturer in Delhi with fast delivery. Eco-friendly, sustainable packaging.' );
	}

	// Media was a copy of Sustainability, so both carry the same old text.
	$shared = array(
		'title'       => 'Sustainability at Kevala Niru - Water in Sustainable Pak',
		'description' => "Explore Kevala Niru's sustainable water packaging options.",
	);
	$new    = array(
		'media'          => array(
			'title'       => 'Media | Kevala Niru Water in Gable-Top Cartons',
			'description' => 'Watch Kevala Niru on film and see the brands that bring drinking water to India in gable-top cartons.',
		),
		'sustainability' => array(
			'title'       => 'Sustainability | Packaging and Tree Planting | Kevala Niru',
			'description' => 'How Kevala Niru packages drinking water in gable-top cartons made with FSC-certified paperboard, and supports tree planting with Grow Billion Trees.',
		),
	);
	foreach ( $new as $slug => $fields ) {
		$page = get_page_by_path( $slug );
		if ( ! $page ) {
			continue;
		}
		foreach ( $fields as $field => $value ) {
			$current = html_entity_decode( (string) get_post_meta( $page->ID, 'rank_math_' . $field, true ), ENT_QUOTES, 'UTF-8' );
			if ( 0 === strpos( str_replace( '’', "'", $current ), $shared[ $field ] ) ) {
				$log[ $page->ID ] = array_merge( $log[ $page->ID ] ?? array(), kn_seo_set( $page->ID, $field, $value ) );
			}
		}
	}
	update_option( 'kn_seo_audit_2026_12', $log, false );
} );

/**
 * Runs once: the shop page's approved Google title and description. The old
 * ones are kept in the option kn_products_seo_2026_12.
 */
add_action( 'wp_loaded', function () {
	if ( get_option( 'kn_products_seo_2026_12' ) || wp_doing_ajax() || ! defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}
	$page = get_page_by_path( 'products' );
	if ( ! $page ) {
		return;
	}
	// add_option() fails if another request got here first.
	$old = array(
		'title'       => get_post_meta( $page->ID, 'rank_math_title', true ),
		'description' => get_post_meta( $page->ID, 'rank_math_description', true ),
	);
	if ( ! add_option( 'kn_products_seo_2026_12', array( 'time' => gmdate( 'c' ), $page->ID => $old ), '', false ) ) {
		return;
	}
	kn_seo_set( $page->ID, 'title', 'Shop Kevala Niru, Boxed Aqua and AlKind Wtr Cartons' );
	kn_seo_set( $page->ID, 'description', 'Kevala Niru water prices: packaged drinking water, Boxed Aqua natural mineral water and AlKind Wtr alkaline water in cartons. Cases of 24, across India.' );
	do_action( 'litespeed_purge_all' );
} );

/**
 * Runs once: the Impact page's Google title and description. The old ones are
 * kept in the option kn_impact_seo_2027_01.
 */
add_action( 'wp_loaded', function () {
	if ( get_option( 'kn_impact_seo_2027_01' ) || wp_doing_ajax() || ! defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}
	$page = get_page_by_path( 'impact' );
	if ( ! $page ) {
		return;
	}
	$old = array(
		'title'       => get_post_meta( $page->ID, 'rank_math_title', true ),
		'description' => get_post_meta( $page->ID, 'rank_math_description', true ),
	);
	// add_option() fails if another request got here first.
	if ( ! add_option( 'kn_impact_seo_2027_01', array( 'time' => gmdate( 'c' ), $page->ID => $old ), '', false ) ) {
		return;
	}
	kn_seo_set( $page->ID, 'title', 'Scan a Carton, Get a Tree Certificate | Kevala Niru' );
	kn_seo_set( $page->ID, 'description', 'Every Kevala Niru carton has a QR code. Scan it for a tree certificate in your name, and see where Grow Billion Trees plants the trees we help fund.' );
	do_action( 'litespeed_purge_all' );
} );
