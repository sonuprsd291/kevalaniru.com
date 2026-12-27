<?php
/**
 * Articles: approved rewrites from content/posts/{slug}.php are copied into
 * WordPress once, and [kn_price] keeps the prices inside them up to date.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Shop product behind each water name used in [kn_price]. */
function kn_article_waters() {
	return array(
		'kevala-niru'     => 'kevala-niru-packaged-drinking-water',
		'boxed-aqua'      => 'boxed-aqua',
		'boxed-aqua-kids' => 'boxed-aqua-kids-natural-mountain-mineral-water',
		'alkind-wtr'      => 'alkind-wtr',
	);
}

/**
 * Today's shop price in rupees for one size:
 *   [kn_price water="kevala-niru" ml="330"]₹35[/kn_price]
 * per="carton" (default), "case" or "litre". The text between the tags shows
 * if the size can't be found. Always rupees, because these pages are cached and
 * the currency switcher would otherwise leave one visitor's pounds for everyone.
 */
add_shortcode( 'kn_price', function ( $atts, $fallback = '' ) {
	$atts     = shortcode_atts( array( 'water' => '', 'ml' => '', 'per' => 'carton' ), $atts, 'kn_price' );
	$fallback = esc_html( (string) $fallback );
	$slug     = kn_article_waters()[ $atts['water'] ] ?? '';
	if ( ! $slug || ! function_exists( 'wc_get_product' ) ) {
		return $fallback;
	}
	static $sizes = array();
	if ( ! isset( $sizes[ $slug ] ) ) {
		$sizes[ $slug ] = array();
		$post           = get_page_by_path( $slug, OBJECT, 'product' );
		$product        = $post ? wc_get_product( $post->ID ) : null;
		foreach ( $product ? $product->get_children() : array() as $id ) {
			$v     = wc_get_product( $id );
			$ml    = 0;
			$packs = 0;
			foreach ( $v ? $v->get_attributes() : array() as $name => $value ) {
				if ( false !== stripos( $name, 'size' ) && preg_match( '/(\d+)\s*-?ml/i', $value, $m ) ) {
					$ml = (int) $m[1];
				} elseif ( false !== stripos( $name, 'pack' ) && preg_match( '/\d+/', $value, $m ) ) {
					$packs = (int) $m[0];
				}
			}
			// "edit" reads the stored rupee price, not the currency switcher's.
			$price = $v ? (float) $v->get_price( 'edit' ) : 0;
			if ( $ml && $packs && $price > 0 ) {
				$sizes[ $slug ][ $ml ] = array( $price, $packs );
			}
		}
	}
	$ml = (int) $atts['ml'];
	if ( ! isset( $sizes[ $slug ][ $ml ] ) ) {
		return $fallback;
	}
	list( $price, $packs ) = $sizes[ $slug ][ $ml ];
	if ( 'litre' === $atts['per'] ) {
		$price /= $ml * $packs / 1000;
	} elseif ( 'case' !== $atts['per'] ) {
		$price /= $packs;
	}
	return '<span class="kn-price">₹' . number_format( $price ) . '</span>';
} );

/** A price change in the shop must reach the cached articles too. */
function kn_articles_purge() {
	foreach ( kn_article_slugs() as $slug ) {
		$post = get_page_by_path( $slug, OBJECT, 'post' );
		if ( $post ) {
			do_action( 'litespeed_purge_post', $post->ID );
		}
	}
}
add_action( 'woocommerce_update_product', 'kn_articles_purge' );
add_action( 'woocommerce_update_product_variation', 'kn_articles_purge' );

/** Rewritten articles, grouped by the option that keeps their old text. */
function kn_article_batches() {
	return array(
		'kn_articles_2026_12'   => array(
			'paper-water-bottle-manufacturer-in-delhi-with-fast-delivery',
			'the-rise-of-paper-bottle-manufacturers-in-india-in-sustainable-packaging',
			'best-paper-water-bottle-manufacturer-in-kerala-for-eco-friendly-packaging',
			'the-best-alternative-to-plastic-water-bottles-is-now-in-india',
		),
		'kn_articles_2026_12_b' => array(
			'how-long-does-boxed-water-last',
			'is-water-in-paper-carton-safe-to-drink-for-daily-use',
			'the-rise-of-water-box-solutions-in-modern-indian-lifestyles',
		),
		'kn_articles_2026_12_c' => array(
			'best-paper-water-bottle-manufacturers-pune',
			'here-are-10-reasons-why-cartons-tetra-pak-and-gable-top-pak-are-better-than-pet-plastic',
			'boxed-aqua-natural-mineral-water-in-gabletop-cartons-vs-plastic-glass-and-aluminium-reducing-your-carbon-footprint',
		),
		'kn_articles_2026_12_d' => array(
			'top-sustainable-water-packaging-alternatives-to-plastic-bottles-in-india',
			'carton-water-for-events-and-hotels-sustainable-hydration-solution',
			'best-mineral-water-for-kids-why-it-matters-more-than-you-think',
			'is-premium-alkaline-water-really-better-for-your-health',
		),
		'kn_articles_2026_12_e' => array(
			'best-natural-mountain-mineral-water-brands-in-india',
			'the-rise-of-packaged-drinking-water-trends-benefits-and-consumer-insights',
			'paper-water-bottle-a-sustainable-choice-for-clean-drinking',
			'beyond-biodegradable-why-gable-top-cartons-are-the-smart-choice-for-water-packaging',
		),
		'kn_articles_2026_12_f' => array(
			'why-paper-water-bottles-are-better-for-keralas-environment',
			'rising-demand-for-paper-water-bottle-manufacturers-in-sikkim',
		),
		'kn_articles_2026_12_g' => array(
			'microplastics-in-water-bottles-warning-label',
		),
	);
}

function kn_article_slugs() {
	return array_merge( ...array_values( kn_article_batches() ) );
}

/**
 * One-time per batch: put the approved articles into WordPress, where they stay
 * editable. The old titles, texts and Google fields are kept in the batch's
 * option, written before anything is changed. To publish more articles, add a
 * new batch; one that has run never runs again.
 *
 * A slug with no post yet is created if its file names a 'like' post, whose
 * author and categories it takes.
 */
add_action( 'wp_loaded', function () {
	if ( wp_doing_ajax() || ! defined( 'RANK_MATH_VERSION' ) || ! function_exists( 'kn_seo_set' ) ) {
		return;
	}
	foreach ( kn_article_batches() as $option => $slugs ) {
		if ( ! get_option( $option ) ) {
			kn_articles_publish( $option, $slugs );
		}
	}
} );

function kn_articles_publish( $option, $slugs ) {
	$jobs = array();
	$new  = array();
	foreach ( $slugs as $slug ) {
		$file = get_stylesheet_directory() . '/content/posts/' . $slug . '.php';
		$post = get_page_by_path( $slug, OBJECT, 'post' );
		if ( ! is_readable( $file ) ) {
			return; // Upload still running.
		}
		$job = include $file;
		if ( $post ) {
			$jobs[ $post->ID ] = $job;
			continue;
		}
		$like = empty( $job['like'] ) ? null : get_page_by_path( $job['like'], OBJECT, 'post' );
		if ( ! $like ) {
			return;
		}
		$new[ $slug ] = array( $job, $like );
	}

	$backup = array( 'time' => gmdate( 'c' ) );
	foreach ( array_keys( $jobs ) as $id ) {
		$backup[ $id ] = array(
			'post_title'            => get_post_field( 'post_title', $id, 'raw' ),
			'post_excerpt'          => get_post_field( 'post_excerpt', $id, 'raw' ),
			'post_content'          => get_post_field( 'post_content', $id, 'raw' ),
			'rank_math_title'       => get_post_meta( $id, 'rank_math_title', true ),
			'rank_math_description' => get_post_meta( $id, 'rank_math_description', true ),
		);
	}
	// add_option() fails if another request got here first.
	if ( ! add_option( $option, $backup, '', false ) ) {
		return;
	}
	kses_remove_filters(); // The visitor who triggers this must not have page text filtered.
	foreach ( $jobs as $id => $job ) {
		wp_update_post( wp_slash( array(
			'ID'           => $id,
			'post_title'   => $job['title'],
			'post_excerpt' => $job['seo_description'],
			'post_content' => $job['content'],
		) ) );
		$backup[ $id ]['social'] = array_merge( kn_seo_set( $id, 'title', $job['seo_title'] ), kn_seo_set( $id, 'description', $job['seo_description'] ) );
	}
	foreach ( $new as $slug => list( $job, $like ) ) {
		$id = wp_insert_post( wp_slash( array(
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_name'     => $slug,
			'post_author'   => $like->post_author,
			'post_category' => wp_get_post_categories( $like->ID ),
			'post_title'    => $job['title'],
			'post_excerpt'  => $job['seo_description'],
			'post_content'  => $job['content'],
		) ) );
		if ( $id ) {
			$backup['created'][ $slug ] = $id;
			kn_seo_set( $id, 'title', $job['seo_title'] );
			kn_seo_set( $id, 'description', $job['seo_description'] );
		}
	}
	kses_init();
	update_option( $option, $backup, false );
	do_action( 'litespeed_purge_all' );
}
