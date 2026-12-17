<?php
/**
 * Native WooCommerce pages (no ShopEngine, no Elementor): single product,
 * shop/category archives and cart. Checkout already uses the WooCommerce
 * Checkout block and needs no template.
 *
 * Preview: any URL with ?kn-shop=1 sets a session cookie so shop pages use
 * these templates while browsing (noindex, not cached); ?kn-shop=0 ends it.
 * Going live: define KN_NATIVE_SHOP true, or set the option kn_native_shop=1.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'KN_NATIVE_SHOP' ) ) {
	define( 'KN_NATIVE_SHOP', false );
}

function kn_shop_preview() {
	static $on = null;
	if ( null === $on ) {
		// phpcs:disable WordPress.Security.NonceVerification
		if ( isset( $_GET['kn-shop'] ) ) {
			$on = '1' === (string) $_GET['kn-shop'];
		} else {
			$on = isset( $_COOKIE['kn_shop'] ) && '1' === $_COOKIE['kn_shop'];
		}
		// phpcs:enable
	}
	return $on;
}

function kn_shop_live() {
	return KN_NATIVE_SHOP || (bool) get_option( 'kn_native_shop' );
}

/** Whether shop pages use the native templates on this request. */
function kn_shop_native() {
	if ( isset( $_GET['kn-shop'] ) && '0' === (string) $_GET['kn-shop'] ) { // phpcs:ignore WordPress.Security.NonceVerification
		return false;
	}
	return function_exists( 'WC' ) && ( kn_shop_live() || kn_shop_preview() );
}

/** The native template for this request, or ''. */
function kn_shop_template() {
	if ( ! kn_shop_native() ) {
		return '';
	}
	if ( is_product() ) {
		return 'woocommerce-native/single-product.php';
	}
	if ( is_shop() || is_product_taxonomy() ) {
		return 'woocommerce-native/archive-product.php';
	}
	if ( is_cart() ) {
		return 'woocommerce-native/cart.php';
	}
	return '';
}

add_action( 'init', function () {
	if ( ! isset( $_GET['kn-shop'] ) || headers_sent() ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$on = kn_shop_preview();
	setcookie( 'kn_shop', $on ? '1' : '', $on ? 0 : time() - 3600, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
} );

add_filter( 'litespeed_vary_cookies', function ( $cookies ) {
	$cookies[] = 'kn_shop';
	return $cookies;
} );

// Runs after ShopEngine and Elementor Pro, which also filter template_include.
add_filter( 'template_include', function ( $template ) {
	$native = kn_shop_template();
	if ( $native ) {
		$file = locate_template( $native );
		if ( $file ) {
			return $file;
		}
	}
	return $template;
}, PHP_INT_MAX );

add_action( 'template_redirect', function () {
	if ( kn_shop_preview() && ! kn_shop_live() ) {
		nocache_headers();
		do_action( 'litespeed_control_set_nocache', 'kevala native shop preview' );
	}
}, 1 );

add_action( 'wp_head', function () {
	if ( kn_shop_preview() && ! kn_shop_live() && kn_shop_template() ) {
		echo '<meta name="robots" content="noindex, nofollow">' . "\n";
	}
}, 1 );

/**
 * Sale badge ("16% OFF"). For variable products the percentage follows the
 * chosen variation, as on the ShopEngine page.
 */
function kn_sale_badge( $product ) {
	if ( ! $product || ! $product->is_on_sale() ) {
		return '';
	}
	$pct = function ( $regular, $sale ) {
		$regular = (float) $regular;
		$sale    = (float) $sale;
		return ( $regular > 0 && $sale < $regular ) ? (int) round( ( $regular - $sale ) / $regular * 100 ) : 0;
	};
	$map   = array();
	$first = 0;
	if ( $product->is_type( 'variable' ) ) {
		foreach ( $product->get_available_variations( 'objects' ) as $v ) {
			$p                       = $pct( $v->get_regular_price(), $v->get_price() );
			$map[ $v->get_id() ]     = $p;
			$first                   = $first ? $first : $p;
		}
	} else {
		$first = $pct( $product->get_regular_price(), $product->get_price() );
	}
	if ( ! $first ) {
		return '';
	}
	return sprintf(
		'<span class="kn-badge" data-default="%1$d" data-map="%2$s"><span class="kn-badge__num">%1$d</span>%% OFF</span>',
		$first,
		esc_attr( wp_json_encode( $map ) )
	);
}

add_action( 'wp_enqueue_scripts', function () {
	if ( ! kn_shop_template() ) {
		return;
	}
	$dir = get_stylesheet_directory();
	wp_enqueue_style( 'kn-shop', get_stylesheet_directory_uri() . '/assets/css/shop.css', array( 'kn-native' ), filemtime( $dir . '/assets/css/shop.css' ) );
	if ( is_product() ) {
		wp_enqueue_script( 'kn-shop', get_stylesheet_directory_uri() . '/assets/js/shop.js', array( 'jquery' ), filemtime( $dir . '/assets/js/shop.js' ), true );
	}
}, 40 );
