<?php
/**
 * Native (Elementor-free) layout: header, footer, page templates and assets.
 *
 * Pages that use a "Kevala Native" template render without Elementor or
 * Elementor Pro: Elementor's CSS/JS is dequeued on those pages so the result
 * proves the page no longer depends on it.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Business details used by the header, footer and contact page.
 */
function kn_site( $key ) {
	$data = array(
		'phone'         => '+91-93308 93308',
		'phone_href'    => 'tel:+919330893308',
		'email'         => 'sales@kevalaniru.com',
		'address'       => 'Unit No.-582, Vegas Mall, Sector -14, Dwarka, New Delhi-110074',
		'about'         => 'Kevala Niru, Boxed Aqua and AlKind Wtr are three drinking waters packed in gable-top cartons made mainly from paperboard.',
		'logo'          => '/wp-content/uploads/2024/11/Logo-Png-01-scaled-e1746127084846.webp',
		'logo_white'    => '/wp-content/uploads/2024/11/Logo-Png-02-scaled-e1746127116656.webp',
		'hero_texture'  => '/wp-content/uploads/2024/11/water-drops-sprays-splashes-stream-flow-abst-2023-11-27-05-15-15-utc-3.jpg',
		'brand_logos'   => array(
			array( '/wp-content/uploads/2024/11/Logo-Png-01-scaled-e1746127084846.webp', 'Kevala Niru', '/kevala-niru/' ),
			array( '/wp-content/uploads/2024/11/all-logos-12-Medium-e1755780098792.jpeg', 'AlKind WTR', '/alkind-wtr/' ),
			array( '/wp-content/uploads/2024/11/BA.png', 'Boxed Aqua', '/boxed-aqua/' ),
			array( '/wp-content/uploads/2024/11/NTPB-copy.webp', 'Not a PET Bottle', '/not-a-pet-bottle/' ),
		),
		'contact_form'  => 1, // Gravity Forms form ID.
	);
	return isset( $data[ $key ] ) ? $data[ $key ] : '';
}

/**
 * Whether the current request renders a native template.
 */
function kn_is_native() {
	if ( kn_preview_template() || ( function_exists( 'kn_shop_template' ) && kn_shop_template() ) ) {
		return true;
	}
	if ( ! is_singular() ) {
		return false;
	}
	$template = get_page_template_slug( get_queried_object_id() );
	return is_string( $template ) && 0 === strpos( $template, 'page-templates/native-' );
}

add_action( 'after_setup_theme', function () {
	register_nav_menus( array(
		'kn-primary'        => __( 'Native header menu', 'kevala-niru-child' ),
		'kn-footer-product' => __( 'Native footer: Product', 'kevala-niru-child' ),
		'kn-footer-support' => __( 'Native footer: Support', 'kevala-niru-child' ),
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	if ( ! kn_is_native() && ! kn_chrome() ) {
		return;
	}
	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();
	wp_enqueue_style( 'kn-native', $uri . '/assets/css/native.css', array(), filemtime( $dir . '/assets/css/native.css' ) );
	wp_enqueue_script( 'kn-native', $uri . '/assets/js/native.js', array(), filemtime( $dir . '/assets/js/native.js' ), true );
}, 30 );

/**
 * Drop Elementor and Hello Elementor assets on native pages.
 */
add_action( 'wp_enqueue_scripts', function () {
	if ( ! kn_is_native() ) {
		return;
	}
	$prefixes = array( 'elementor', 'e-', 'hello-elementor', 'elementskit', 'ekit', 'premium-addons', 'pa-', 'uael', 'unlimited', 'uc_', 'shopengine', 'skyboot', 'swiper', 'kevala-niru-child-style' );
	foreach ( array( wp_styles(), wp_scripts() ) as $deps ) {
		foreach ( (array) $deps->queue as $handle ) {
			foreach ( $prefixes as $p ) {
				if ( 0 === strpos( $handle, $p ) ) {
					$deps->dequeue( $handle );
					break;
				}
			}
		}
	}
}, 9999 );

/**
 * Keep the header cart count live after AJAX add-to-cart.
 */
add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
	$fragments['span.kn-cart-count'] = '<span class="kn-cart-count">' . (int) WC()->cart->get_cart_contents_count() . '</span>';
	return $fragments;
} );

/**
 * Inline SVG icons.
 */
function kn_icon( $name ) {
	$icons = array(
		'phone' => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
		'mail'  => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'pin'   => '<path d="M12 21s-7-6.5-7-12a7 7 0 0 1 14 0c0 5.5-7 12-7 12z"/><circle cx="12" cy="9" r="2.5"/>',
		'bag'   => '<path d="M6 7h12l1 14H5L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/>',
		'menu'  => '<path d="M4 6h16M4 12h16M4 18h16"/>',
		'close' => '<path d="M6 6l12 12M18 6 6 18"/>',
		'down'  => '<path d="m6 9 6 6 6-6"/>',
	);
	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}
	return '<svg class="kn-icon" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $icons[ $name ] . '</svg>';
}

/**
 * Fallback header menu, matching the live site, used until a menu is
 * assigned to the "Native header menu" location.
 */
function kn_fallback_primary_menu() {
	$items = array(
		array( 'Our Brands', '#', array(
			array( 'Boxed Aqua', '/boxed-aqua/' ),
			array( 'Kevala Niru', '/kevala-niru/' ),
			array( 'Not A Pet Bottle', '/not-a-pet-bottle/' ),
			array( 'AlKind WTR', '/alkind-wtr/' ),
		) ),
		array( 'Shop', '/products/', 'kn_shop_mega' ),
		array( 'Sustainability', '/sustainability/', array(
			array( 'Sustainability', '/sustainability/' ),
			array( 'Impact', '/impact/' ),
		) ),
		array( 'Become a distributor', '/water-distributorship/', array() ),
		array( 'My account', '/my-account/', array() ),
	);
	echo '<ul class="kn-menu">';
	foreach ( $items as $item ) {
		$has = ! empty( $item[2] );
		printf( '<li class="menu-item%s%s"><a href="%s">%s</a>', $has ? ' menu-item-has-children' : '', is_string( $item[2] ) ? ' kn-has-mega' : '', esc_url( '#' === $item[1] ? '#' : home_url( $item[1] ) ), esc_html( $item[0] ) );
		if ( is_string( $item[2] ) ) {
			call_user_func( $item[2] );
		} elseif ( $has ) {
			echo '<ul class="sub-menu">';
			foreach ( $item[2] as $sub ) {
				printf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( home_url( $sub[1] ) ), esc_html( $sub[0] ) );
			}
			echo '</ul>';
		}
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * Shop dropdown: product cards, like the old mega menu.
 */
function kn_shop_mega() {
	$ids = apply_filters( 'kn_shop_mega_products', function_exists( 'kn_water_ids' ) ? kn_water_ids() : array( 12, 22 ) );
	echo '<div class="sub-menu kn-mega"><div class="kn-mega__grid">';
	foreach ( $ids as $id ) {
		$product = function_exists( 'wc_get_product' ) ? wc_get_product( $id ) : null;
		if ( ! $product || ! $product->is_visible() ) {
			continue;
		}
		$url    = get_permalink( $id );
		$saving = $product->is_on_sale() ? kn_max_saving( $product ) : 0;
		printf(
			'<div class="kn-mega__item"><a class="kn-mega__img" href="%1$s">%2$s%3$s</a><a class="kn-mega__title" href="%1$s">%4$s</a><span class="kn-mega__price">%5$s</span><a class="kn-mega__btn" href="%1$s">%6$s</a></div>',
			esc_url( $url ),
			$saving ? '<span class="kn-mega__sale">' . esc_html( sprintf( __( 'Save up to %d%%', 'kevala-niru-child' ), $saving ) ) . '</span>' : '',
			$product->get_image( 'woocommerce_thumbnail' ),
			esc_html( $product->get_name() ),
			wp_kses_post( kn_price_html( $product ) ),
			esc_html( $product->is_type( 'variable' ) ? __( 'Choose options', 'kevala-niru-child' ) : __( 'View product', 'kevala-niru-child' ) )
		);
	}
	printf( '</div><a class="kn-mega__all" href="%s">View all products →</a></div>', esc_url( home_url( '/products/' ) ) );
}

/**
 * Print a footer link list from a menu location, or the fallback links.
 */
function kn_footer_links( $location, $fallback ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu( array( 'theme_location' => $location, 'container' => false, 'menu_class' => 'kn-footer-links', 'depth' => 1 ) );
		return;
	}
	echo '<ul class="kn-footer-links">';
	foreach ( $fallback as $link ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( home_url( $link[1] ) ), esc_html( $link[0] ) );
	}
	echo '</ul>';
}

/**
 * Test preview: /contact-us/?kn-native=1 renders the native Contact template
 * without changing the page itself. Not indexed.
 */
function kn_preview_template() {
	if ( ! kn_chrome() || ! is_page() ) {
		return '';
	}
	$slug = get_post_field( 'post_name', get_queried_object_id() );
	if ( 'contact-us' === $slug ) {
		return 'page-templates/native-contact.php';
	}
	return kn_page_sections( $slug ) ? 'page-templates/native-sections.php' : '';
}

add_filter( 'template_include', function ( $template ) {
	$preview = kn_preview_template();
	if ( $preview ) {
		$file = locate_template( $preview );
		if ( $file ) {
			// Elementor/Elementor Pro filter template_include too; run last.
			return $file;
		}
	}
	return $template;
}, PHP_INT_MAX );

function kn_is_comparison_view() {
	// Preview before launch, or the old-site comparison view (?kn-native=0).
	return ( kn_chrome_preview() && ! KN_NATIVE_LIVE ) || ( KN_NATIVE_LIVE && ! kn_live() );
}

add_action( 'wp_head', function () {
	if ( kn_is_comparison_view() ) {
		echo '<meta name="robots" content="noindex, nofollow">' . "\n";
	}
}, 1 );

/**
 * The contact form markup. Uses DBS Easy Forms when the plugin is active
 * (form ID from KN_CONTACT_FORM_ID, else the newest published form whose
 * title contains "contact", else the newest form), and falls back to
 * Gravity Forms, then to an email link.
 */
function kn_contact_form() {
	if ( shortcode_exists( 'dbs_form' ) ) {
		$id = defined( 'KN_CONTACT_FORM_ID' ) ? (int) KN_CONTACT_FORM_ID : 0;
		if ( ! $id ) {
			$forms = get_posts( array( 'post_type' => 'dbsef_form', 'post_status' => 'publish', 'numberposts' => 20, 'orderby' => 'date', 'order' => 'DESC', 'fields' => 'ids' ) );
			foreach ( $forms as $fid ) {
				if ( false !== stripos( get_the_title( $fid ), 'contact' ) ) {
					$id = $fid;
					break;
				}
			}
			if ( ! $id && $forms ) {
				$id = $forms[0];
			}
		}
		if ( $id ) {
			return do_shortcode( '[dbs_form id="' . $id . '"]' );
		}
	}
	if ( function_exists( 'gravity_form' ) ) {
		return gravity_form( kn_site( 'contact_form' ), false, false, false, null, true, 0, false );
	}
	return sprintf( '<p>Email us at <a href="mailto:%1$s">%1$s</a>.</p>', antispambot( kn_site( 'email' ) ) );
}

/**
 * One-time activation of DBS Easy Forms after it is uploaded by
 * deploy-plugins.yml. Tries once; after that, manage it in Plugins.
 */
add_action( 'init', function () {
	$plugin = 'dbs-easy-forms/dbs-easy-forms.php';
	if ( get_option( 'kn_dbsef_auto_activated' ) || ! file_exists( WP_PLUGIN_DIR . '/' . $plugin ) ) {
		return;
	}
	update_option( 'kn_dbsef_auto_activated', time(), false );
	require_once ABSPATH . 'wp-admin/includes/plugin.php';
	if ( ! is_plugin_active( $plugin ) ) {
		activate_plugin( $plugin );
	}
}, 1 );

/**
 * One-time: create the "Contact" form in DBS Easy Forms, mirroring the
 * enquiry form on the live Contact page. Entries are saved in WordPress and
 * emailed to the sales address; CRM sending starts once a CRM key is added.
 */
add_action( 'init', function () {
	if ( get_option( 'kn_dbsef_contact_seeded' ) || ! class_exists( 'DBSEF_Forms' ) || ! post_type_exists( 'dbsef_form' ) ) {
		return;
	}
	update_option( 'kn_dbsef_contact_seeded', time(), false );
	foreach ( get_posts( array( 'post_type' => 'dbsef_form', 'post_status' => 'any', 'numberposts' => 50, 'fields' => 'ids' ) ) as $fid ) {
		if ( false !== stripos( get_the_title( $fid ), 'contact' ) ) {
			return; // A contact form already exists.
		}
	}
	$design = array(
		'v'        => 1,
		'fields'   => array(
			array( 'id' => 'first', 'type' => 'text', 'label' => 'First name', 'required' => true, 'crm' => 'first_name', 'width' => 'half' ),
			array( 'id' => 'last', 'type' => 'text', 'label' => 'Last name', 'crm' => 'last_name', 'width' => 'half' ),
			array( 'id' => 'phone', 'type' => 'phone', 'label' => 'Phone', 'required' => true, 'crm' => 'phone', 'width' => 'half', 'country' => '91' ),
			array( 'id' => 'email', 'type' => 'email', 'label' => 'Email', 'required' => true, 'crm' => 'email', 'width' => 'half' ),
			array(
				'id'      => 'enquiry',
				'type'    => 'select',
				'label'   => 'Type of enquiry',
				'crm'     => '',
				'options' => array( 'Order / product', 'Bulk or corporate supply', 'Distributorship', 'Other' ),
			),
			array( 'id' => 'message', 'type' => 'textarea', 'label' => 'Message', 'required' => true, 'crm' => 'message' ),
		),
		'settings' => array(
			'submitText'     => 'Submit',
			'successMessage' => 'Thank you! Our team will get back to you shortly.',
			'style'          => 'modern',
			'accent'         => '#0a1b3a',
			'notify'         => array( 'enabled' => true, 'to' => kn_site( 'email' ), 'subject' => 'New website enquiry' ),
			'crm'            => array( 'enabled' => true, 'formName' => 'Kevala Niru website – Contact' ),
			'spam'           => array( 'honeypot' => true, 'minSeconds' => 3, 'captcha' => 'none' ),
			'saveEntries'    => true,
		),
	);
	DBSEF_Forms::save( 0, 'Contact', $design );
}, 20 );

/**
 * Runs once: take "Custom branded water", which is not offered, off the saved
 * contact form. The old design is kept in the option kn_contact_enquiry_2027_01.
 */
add_action( 'wp_loaded', function () {
	if ( get_option( 'kn_contact_enquiry_2027_01' ) || wp_doing_ajax() || ! class_exists( 'DBSEF_Forms' ) ) {
		return;
	}
	// add_option() fails if another request got here first.
	if ( ! add_option( 'kn_contact_enquiry_2027_01', array( 'time' => gmdate( 'c' ) ), '', false ) ) {
		return;
	}
	$log = array( 'time' => gmdate( 'c' ) );
	foreach ( DBSEF_Forms::all() as $form ) {
		$design  = $form['design'];
		$changed = false;
		foreach ( $design['fields'] as $i => $field ) {
			if ( empty( $field['options'] ) || ! is_array( $field['options'] ) ) {
				continue;
			}
			$keep = array_values( array_filter( $field['options'], function ( $option ) {
				$label = is_array( $option ) ? ( $option['label'] ?? '' ) : $option;
				return 0 !== strcasecmp( trim( (string) $label ), 'Custom branded water' );
			} ) );
			if ( count( $keep ) < count( $field['options'] ) ) {
				$design['fields'][ $i ]['options'] = $keep;
				$changed                           = true;
			}
		}
		if ( $changed ) {
			$log[ $form['id'] ] = $form['design'];
			DBSEF_Forms::save( $form['id'], $form['title'], $design );
		}
	}
	update_option( 'kn_contact_enquiry_2027_01', $log, false );
	do_action( 'litespeed_purge_all' );
}, 30 );

/**
 * Site-wide native header and footer ("chrome").
 *
 * Preview: any URL with ?kn-native=1 sets a session cookie so the whole site
 * shows the native header/footer (and native page designs where they exist)
 * while browsing; ?kn-native=0 ends the preview. Going live later means
 * setting the option kn_native_chrome to 1.
 */
function kn_chrome_preview() {
	static $on = null;
	if ( null === $on ) {
		// phpcs:disable WordPress.Security.NonceVerification
		if ( isset( $_GET['kn-native'] ) ) {
			$on = '1' === (string) $_GET['kn-native'];
		} else {
			$on = isset( $_COOKIE['kn_native'] ) && '1' === $_COOKIE['kn_native'];
		}
		// phpcs:enable
	}
	return $on;
}

/**
 * Live switch: the native header, footer and page designs are the live site.
 * ?kn-native=0 shows the old Elementor version for that one request
 * (for comparison); set KN_NATIVE_LIVE to false to roll back.
 */
if ( ! defined( 'KN_NATIVE_LIVE' ) ) {
	define( 'KN_NATIVE_LIVE', true );
}

function kn_live() {
	if ( isset( $_GET['kn-native'] ) && '0' === (string) $_GET['kn-native'] ) { // phpcs:ignore WordPress.Security.NonceVerification
		return false;
	}
	return KN_NATIVE_LIVE || (bool) get_option( 'kn_native_chrome' );
}

function kn_chrome() {
	return kn_chrome_preview() || kn_live();
}

add_action( 'init', function () {
	if ( ! isset( $_GET['kn-native'] ) || headers_sent() ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$on = kn_chrome_preview();
	setcookie( 'kn_native', $on ? '1' : '', $on ? 0 : time() - 3600, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
} );

// Previews must never be cached or served to other visitors.
add_filter( 'litespeed_vary_cookies', function ( $cookies ) {
	$cookies[] = 'kn_native';
	return $cookies;
} );

add_action( 'template_redirect', function () {
	if ( kn_is_comparison_view() ) {
		nocache_headers();
		do_action( 'litespeed_control_set_nocache', 'kevala native preview' );
	}
	if ( kn_chrome() ) {
		// Elementor Pro's theme builder hooks these to print its own header/footer.
		remove_all_actions( 'get_header' );
		remove_all_actions( 'get_footer' );
	}
}, 1 );
