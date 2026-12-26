<?php
/**
 * Speed: pages load only the files they use, pictures come in the size the
 * screen needs, and the font is served from this site.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Files each page does not use ---------- */

/** Whether this is a designed content page with no shop features on it. */
function kn_is_plain_page() {
	static $plain = null;
	if ( null !== $plain ) {
		return $plain;
	}
	$plain = false;
	if ( ! kn_is_native() || ! is_page() ) {
		return $plain;
	}
	if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
		return $plain;
	}
	$slug = get_post_field( 'post_name', get_queried_object_id() );
	if ( 'contact-us' === $slug ) {
		$plain = true;
		return $plain;
	}
	$page = kn_page_sections( $slug );
	if ( ! $page ) {
		return $plain;
	}
	foreach ( $page['sections'] as $section ) {
		// 'content' prints whatever the editor holds, so it may need any file.
		if ( in_array( $section['type'], array( 'products', 'content' ), true ) ) {
			return $plain;
		}
	}
	$plain = true;
	return $plain;
}

/**
 * Shop files that plain pages do not need. WordPress still loads any of them
 * that a file which stays depends on.
 */
function kn_drop_unused_assets() {
	if ( ! kn_is_plain_page() ) {
		return;
	}
	$styles = array(
		'wp-block-library', 'global-styles', 'classic-theme-styles', 'wc-blocks-style',
		'woocommerce-layout', 'woocommerce-smallscreen', 'woocommerce-general', 'woocommerce-inline', 'brands-styles',
		'advanced-flat-rate-shipping-for-woocommerce', 'font-awesome-min',
		'wt-smart-coupon-for-woo', 'woo-variation-swatches', 'woocs-auto-switcher',
	);
	$scripts = array(
		'advanced-flat-rate-shipping-for-woocommerce', 'wt-smart-coupon-for-woo', 'woo-variation-swatches',
		'wc-add-to-cart', 'woocommerce', 'wc-jquery-blockui', 'wc-js-cookie',
		'jquery-ui-slider', 'wc-jquery-ui-touchpunch', 'wc-price-slider_33', 'woocs-real-active-filters', 'woocs-price-filter-frontend',
	);
	// The Contact page draws the DBS form; the old Gravity form is still in the page's editor content.
	if ( shortcode_exists( 'dbs_form' ) ) {
		$styles  = array_merge( $styles, array( 'gform_basic', 'gform_theme_components', 'gform_theme' ) );
		$scripts = array_merge( $scripts, array( 'gform_json', 'gform_gravityforms', 'gform_gravityforms_utils', 'gform_gravityforms_theme_vendors', 'gform_gravityforms_theme' ) );
	}
	foreach ( $styles as $handle ) {
		wp_dequeue_style( $handle );
	}
	foreach ( $scripts as $handle ) {
		wp_dequeue_script( $handle );
	}
	// Nothing left in the head needs jQuery, so it can load after the page is drawn.
	foreach ( array( 'jquery', 'jquery-core', 'jquery-migrate' ) as $handle ) {
		wp_script_add_data( $handle, 'group', 1 );
	}
}
add_action( 'wp_enqueue_scripts', 'kn_drop_unused_assets', 10000 );
// Some plugins add their files while the footer is printed.
add_action( 'wp_print_footer_scripts', 'kn_drop_unused_assets', 1 );

/** Emoji pictures: every current phone and browser draws them itself. */
add_action( 'init', function () {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	add_filter( 'emoji_svg_url', '__return_false' );
} );

/* ---------- Font ---------- */

add_action( 'wp_head', function () {
	if ( kn_is_native() || kn_chrome() ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( get_stylesheet_directory_uri() . '/assets/fonts/montserrat-latin.woff2' ) );
	}
}, 1 );

/* ---------- Pictures ---------- */

/**
 * With sizes="auto" the browser picks a picture before our CSS has set its
 * width, and downloads the full-size file for a 150 px product card.
 */
add_filter( 'wp_img_tag_add_auto_sizes', '__return_false' );

/**
 * Width, height and srcset of an uploaded picture, or an empty array. Looked up once per picture, then kept in the option kn_img_meta.
 */
function kn_image_meta( $url ) {
	static $all = null, $changed = false;
	if ( null === $all ) {
		$all = (array) get_option( 'kn_img_meta', array() );
	}
	$path = (string) wp_parse_url( $url, PHP_URL_PATH );
	if ( false === strpos( $path, '/wp-content/uploads/' ) || false !== strpos( $path, '/uploads/elementor/' ) ) {
		return array();
	}
	if ( isset( $all[ $path ] ) ) {
		return $all[ $path ];
	}
	$out  = array();
	$id   = attachment_url_to_postid( home_url( $path ) );
	$full = $id ? wp_get_attachment_image_src( $id, 'full' ) : false;
	if ( $full && wp_parse_url( $full[0], PHP_URL_PATH ) === $path && $full[1] && $full[2] ) {
		$out   = array(
			'width'  => (int) $full[1],
			'height' => (int) $full[2],
			'srcset' => (string) wp_get_attachment_image_srcset( $id, 'full' ),
		);
	}
	$all[ $path ] = $out;
	if ( ! $changed ) {
		$changed = true;
		add_action( 'shutdown', function () use ( &$all ) {
			update_option( 'kn_img_meta', $all, false );
		} );
	}
	return $out;
}

// Look the pictures up again after one is replaced, edited or removed.
foreach ( array( 'add_attachment', 'delete_attachment', 'wp_update_attachment_metadata' ) as $kn_hook ) {
	add_filter( $kn_hook, function ( $value ) {
		delete_option( 'kn_img_meta' );
		return $value;
	} );
}
unset( $kn_hook );

/**
 * A smaller copy of a picture, 300 px wide unless told otherwise. The header
 * logos are up to 2,200 px wide and are not in the Media Library, so WordPress
 * has no small versions of them. The copy is made once in the background
 * (uploads/kn-small); until it exists the original is used.
 */
function kn_small_image( $path, $width = 300, $quality = 90 ) {
	$size = 300 === $width ? '' : '-' . $width . '-' . $quality;
	$file = '/kn-small/' . md5( $path ) . '-' . sanitize_title( pathinfo( $path, PATHINFO_FILENAME ) ) . $size . '.webp';
	$dir  = wp_get_upload_dir();
	if ( file_exists( $dir['basedir'] . $file ) ) {
		return $dir['baseurl'] . $file;
	}
	if ( ! get_transient( 'kn_small_' . md5( $path . $size ) ) ) {
		set_transient( 'kn_small_' . md5( $path . $size ), 1, DAY_IN_SECONDS );
		wp_schedule_single_event( time(), 'kn_make_small_image', array( $path, $file, $width, $quality ) );
	}
	return home_url( $path );
}

add_action( 'kn_make_small_image', function ( $path, $file, $width = 300, $quality = 90 ) {
	$dir    = wp_get_upload_dir();
	$source = $dir['basedir'] . str_replace( '/wp-content/uploads', '', $path );
	if ( ! is_readable( $source ) || ! wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
		return;
	}
	$editor = wp_get_image_editor( $source );
	if ( is_wp_error( $editor ) || is_wp_error( $editor->resize( $width, null ) ) ) {
		return;
	}
	wp_mkdir_p( $dir['basedir'] . '/kn-small' );
	$editor->set_quality( $quality );
	$editor->save( $dir['basedir'] . $file, 'image/webp' );
}, 10, 4 );

/** How wide a picture is drawn, by its class. */
function kn_image_sizes( $class ) {
	$sizes = array(
		'kh-hero__img'    => '(max-width: 760px) 185vw, 100vw',
		'kh-carton__logo' => '156px',
		'kh-npb__logo'    => '164px',
		'ks-fsc__logo'    => '110px',
		'kh-diff__img'    => '(max-width: 960px) 145vw, 860px',
		'kh-carton__img'  => '(max-width: 600px) 440px, 560px',
		'kh-mini__img'    => '186px',
		'kn-card-img__bg' => '(max-width: 600px) calc(100vw - 40px), 430px',
		'kn-card__img'    => '(max-width: 600px) calc(100vw - 40px), 400px',
		'kn-gallery__img' => '(max-width: 600px) calc(100vw - 40px), 330px',
	);
	foreach ( preg_split( '/\s+/', (string) $class ) as $c ) {
		if ( isset( $sizes[ $c ] ) ) {
			return $sizes[ $c ];
		}
	}
	return '(max-width: 960px) calc(100vw - 40px), 640px';
}

/**
 * Give every uploaded picture in a page its real width and height, so the page
 * does not jump while loading, and the smaller versions for phones.
 */
function kn_responsive_images( $html ) {
	if ( false === strpos( $html, '<img' ) || ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return $html;
	}
	$p = new WP_HTML_Tag_Processor( $html );
	while ( $p->next_tag( 'img' ) ) {
		$src = (string) $p->get_attribute( 'src' );
		if ( null !== $p->get_attribute( 'srcset' ) || ! $src ) {
			continue;
		}
		$meta = kn_image_meta( $src );
		if ( ! $meta ) {
			continue;
		}
		$width = (int) $p->get_attribute( 'width' );
		if ( ! $p->get_attribute( 'height' ) ) {
			$p->set_attribute( 'width', (string) ( $width ? $width : $meta['width'] ) );
			$p->set_attribute( 'height', (string) ( $width ? (int) round( $width * $meta['height'] / $meta['width'] ) : $meta['height'] ) );
		}
		if ( $meta['srcset'] ) {
			$p->set_attribute( 'srcset', $meta['srcset'] );
			$p->set_attribute( 'sizes', kn_image_sizes( $p->get_attribute( 'class' ) ) );
		}
	}
	return $p->get_updated_html();
}
