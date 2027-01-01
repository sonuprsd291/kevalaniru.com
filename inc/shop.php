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
	define( 'KN_NATIVE_SHOP', true );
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

/** The four waters, in the order the shop page and the Shop menu show them. */
function kn_water_ids() {
	static $ids = null;
	if ( null === $ids ) {
		$ids = array();
		foreach ( array( 'kevala-niru-packaged-drinking-water', 'boxed-aqua', 'alkind-wtr', 'boxed-aqua-kids-natural-mountain-mineral-water' ) as $slug ) {
			$post = get_page_by_path( $slug, OBJECT, 'product' );
			if ( $post && 'publish' === $post->post_status ) {
				$ids[] = (int) $post->ID;
			}
		}
	}
	return $ids;
}

/**
 * /products/ is the shop page. WooCommerce's own /shop/ shows the same waters
 * under the Google title "Page Not Found", so it forwards there.
 */
add_action( 'template_redirect', function () {
	if ( ! function_exists( 'is_shop' ) || ! is_shop() || is_search() || is_feed() || is_preview() ) {
		return;
	}
	$page = get_page_by_path( 'products' );
	if ( ! $page || 'publish' !== $page->post_status || (int) wc_get_page_id( 'shop' ) === (int) $page->ID ) {
		return;
	}
	wp_safe_redirect( get_permalink( $page ), 301, 'Kevala Niru' );
	exit;
}, 5 );

/** "Return to shop" and similar links go straight to the shop page. */
add_filter( 'woocommerce_return_to_shop_redirect', function () {
	return home_url( '/products/' );
} );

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
	if ( is_checkout() || is_account_page() ) {
		return 'woocommerce-native/woo-page.php';
	}
	// Blog and other views Elementor Pro's theme builder used to draw.
	if ( is_singular( 'post' ) ) {
		return 'native/single-post.php';
	}
	if ( is_home() || is_search() || ( is_archive() && ! is_post_type_archive( 'product' ) ) ) {
		return 'native/blog.php';
	}
	if ( is_404() ) {
		return 'native/404.php';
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
		'<span class="kn-badge" data-default="%1$d" data-map="%2$s">Save <span class="kn-badge__num">%1$d</span>%%</span>',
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
	if ( is_product() || is_cart() ) {
		wp_enqueue_script( 'kn-qty', get_stylesheet_directory_uri() . '/assets/js/qty.js', array( 'jquery' ), filemtime( $dir . '/assets/js/qty.js' ), true );
	}
	if ( is_product() ) {
		wp_enqueue_script( 'kn-shop', get_stylesheet_directory_uri() . '/assets/js/shop.js', array( 'jquery' ), filemtime( $dir . '/assets/js/shop.js' ), true );
	}
}, 40 );

/** Missing rupee sign (the currency switcher leaves the symbol empty). */
add_filter( 'woocommerce_currency_symbol', function ( $symbol, $currency ) {
	if ( '' === trim( (string) $symbol ) && 'INR' === $currency && kn_shop_native() ) {
		return '₹';
	}
	return $symbol;
}, PHP_INT_MAX, 2 );

/**
 * Currency switch for the header and the phone menu. It replaces the tabs that
 * the currency plugin (WOOCS) fixes to the edge of the screen; its own script
 * handles clicks on .woocs_auto_switcher_link.
 */
function kn_currency_switch( $class = '' ) {
	global $WOOCS;
	$list = is_object( $WOOCS ) && method_exists( $WOOCS, 'get_currencies' ) ? (array) $WOOCS->get_currencies() : array();
	if ( count( $list ) < 2 ) {
		return '';
	}
	$html = '';
	foreach ( $list as $code => $currency ) {
		$symbol  = trim( (string) ( $currency['symbol'] ?? '' ) );
		$symbol  = '' === $symbol && 'INR' === $code ? '₹' : $symbol;
		$current = $code === $WOOCS->current_currency;
		$html   .= sprintf(
			'<button type="button" class="kn-currency__btn woocs_auto_switcher_link" data-currency="%1$s" aria-pressed="%2$s" aria-label="%3$s">%4$s</button>',
			esc_attr( $code ),
			$current ? 'true' : 'false',
			esc_attr( sprintf( __( 'Show prices in %s', 'kevala-niru-child' ), ! empty( $currency['description'] ) ? $currency['description'] : $code ) ),
			esc_html( trim( $symbol . ' ' . $code ) )
		);
	}
	return '<div class="kn-currency ' . esc_attr( $class ) . '" role="group" aria-label="' . esc_attr__( 'Currency', 'kevala-niru-child' ) . '">' . $html . '</div>';
}

/** Price: "From ₹840" for variable products, sale price with the old one struck. */
function kn_price_html( $product ) {
	if ( $product->is_type( 'variable' ) ) {
		$min = (float) $product->get_variation_price( 'min', true );
		$max = (float) $product->get_variation_price( 'max', true );
		if ( ! $min && ! $max ) {
			return '';
		}
		$reg  = (float) $product->get_variation_regular_price( 'min', true );
		$from = $min !== $max ? '<span class="kn-from">' . esc_html__( 'From', 'kevala-niru-child' ) . '</span> ' : '';
		$old  = $reg > $min ? ' <del>' . wc_price( $reg ) . '</del>' : '';
		return '<span class="price">' . $from . '<ins>' . wc_price( $min ) . '</ins>' . $old . '</span>';
	}
	return '<span class="price">' . $product->get_price_html() . '</span>';
}

/** Values of a product attribute (e.g. sizes) as text. */
function kn_attr_values( $product, $names ) {
	foreach ( $product->get_attributes() as $attr ) {
		$label = wc_attribute_label( $attr->get_name() );
		if ( in_array( strtolower( $label ), $names, true ) ) {
			return $attr->is_taxonomy() ? wc_get_product_terms( $product->get_id(), $attr->get_name(), array( 'fields' => 'names' ) ) : $attr->get_options();
		}
	}
	return array();
}

/** Largest sale saving across a product's options, in percent (0 when none). */
function kn_max_saving( $product ) {
	if ( $product->is_type( 'variable' ) ) {
		$prices  = $product->get_variation_prices();
		$regular = $prices['regular_price'];
		$current = $prices['price'];
	} else {
		$regular = array( $product->get_regular_price() );
		$current = array( $product->get_price() );
	}
	$max = 0;
	foreach ( $regular as $id => $r ) {
		if ( (float) $r > 0 && isset( $current[ $id ] ) ) {
			$max = max( $max, (int) round( ( (float) $r - (float) $current[ $id ] ) / (float) $r * 100 ) );
		}
	}
	return $max;
}

/** Product card used on category pages and "More from our brands". */
function kn_product_card( $product ) {
	if ( ! $product ) {
		return '';
	}
	$url    = get_permalink( $product->get_id() );
	$sizes  = kn_attr_values( $product, array( 'size', 'sizes' ) );
	$badge  = '';
	if ( $product->is_on_sale() ) {
		$max   = kn_max_saving( $product );
		$badge = $max ? '<span class="kn-pcard__badge">' . esc_html( sprintf( __( 'Save up to %d%%', 'kevala-niru-child' ), $max ) ) . '</span>' : '';
	}
	$label = $product->is_type( 'variable' ) ? __( 'Choose options', 'kevala-niru-child' ) : $product->add_to_cart_text();
	return sprintf(
		'<article class="kn-pcard">
			<a class="kn-pcard__media" href="%1$s">%2$s%3$s</a>
			<div class="kn-pcard__body">
				<h3 class="kn-pcard__title"><a href="%1$s">%4$s</a></h3>
				%5$s
				<div class="kn-pcard__price">%6$s</div>
				<a class="kn-pcard__btn" href="%1$s">%7$s</a>
			</div>
		</article>',
		esc_url( $url ),
		$badge,
		$product->get_image( 'woocommerce_thumbnail', array( 'class' => 'kn-pcard__img', 'loading' => 'lazy' ) ),
		esc_html( $product->get_name() ),
		$sizes ? '<p class="kn-pcard__sizes">' . esc_html( implode( ' · ', $sizes ) ) . '</p>' : '',
		kn_price_html( $product ),
		esc_html( $label )
	);
}

/** Breadcrumb: Home / Shop / Category / Product. */
function kn_breadcrumb( $light = false ) {
	woocommerce_breadcrumb( array(
		'delimiter'   => '<span class="kn-crumbs__sep" aria-hidden="true">/</span>',
		'wrap_before' => '<nav class="kn-crumbs' . ( $light ? ' kn-crumbs--light' : '' ) . '" aria-label="' . esc_attr__( 'Breadcrumb', 'kevala-niru-child' ) . '">',
		'wrap_after'  => '</nav>',
		'home'        => __( 'Home', 'kevala-niru-child' ),
		'before'      => '<span class="kn-crumbs__item">',
		'after'       => '</span>',
	) );
}

/** Uncategorized is the only category, so link the breadcrumb to the Products page instead. */
add_filter( 'woocommerce_get_breadcrumb', function ( $crumbs ) {
	if ( ! kn_shop_template() || ! is_woocommerce() ) {
		return $crumbs;
	}
	$out = array();
	foreach ( $crumbs as $c ) {
		if ( isset( $c[0] ) && 'Uncategorized' === wp_strip_all_tags( $c[0] ) ) {
			$out[] = array( __( 'Shop', 'kevala-niru-child' ), is_product() ? home_url( '/products/' ) : '' );
			continue;
		}
		$out[] = $c;
	}
	return $out;
} );

function kn_shop_icon( $name ) {
	$icons = array(
		'leaf'  => '<path d="M5 19c8 0 14-6 14-14-8 0-14 4-14 12v2z"/><path d="M5 19c3-4 6-7 10-10"/>',
		'lock'  => '<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
		'phone' => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
	);
	return '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ( $icons[ $name ] ?? '' ) . '</svg>';
}

/** Brand shown above the product title: the part of the name before the dash. */
function kn_product_brand( $product ) {
	$parts = preg_split( '/\s+[–—-]\s+/u', $product->get_name(), 2 );
	return count( $parts ) > 1 ? trim( $parts[0] ) : '';
}

/**
 * Short description without the hand-typed "Price of 330 ml: ₹35/pak" lines
 * (the page now shows the live per-pack price) and empty paragraphs.
 */
function kn_clean_excerpt( $html ) {
	$html = preg_replace( '#<p[^>]*>(?:(?!</p>).)*?Price of(?:(?!</p>).)*</p>#isu', '', (string) $html );
	$html = preg_replace( '#<p>(\s|&nbsp;|\x{00a0})*</p>#u', '', $html );
	return trim( $html );
}

/** Pre-select the first in-stock option so the price shows and Add to cart works straight away. */
add_filter( 'woocommerce_product_get_default_attributes', function ( $defaults, $product ) {
	if ( ! kn_shop_template() || ! is_product() || ! $product->is_type( 'variable' ) || get_queried_object_id() !== $product->get_id() ) {
		return $defaults;
	}
	$defaults = (array) $defaults;
	foreach ( $product->get_available_variations( 'objects' ) as $v ) {
		if ( ! $v->is_in_stock() || ! $v->is_purchasable() ) {
			continue;
		}
		$attrs = $v->get_variation_attributes( false );
		$fits  = true;
		foreach ( $defaults as $name => $value ) {
			if ( isset( $attrs[ $name ] ) && '' !== $attrs[ $name ] && $attrs[ $name ] !== $value ) {
				$fits = false;
				break;
			}
		}
		if ( ! $fits ) {
			continue;
		}
		foreach ( $attrs as $name => $value ) {
			if ( '' !== $value && empty( $defaults[ $name ] ) ) {
				$defaults[ $name ] = $value;
			}
		}
		return $defaults;
	}
	return $defaults;
}, 10, 2 );
