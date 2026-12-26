<?php
/**
 * Small features that used to need a plugin each. Every module switches on
 * by itself only once its plugin is deactivated, so nothing runs twice.
 * Settings are copied from each plugin while it is still active (see
 * kn_handover_capture()), so the theme keeps the same number, ID, etc.
 *
 * Turn a module off with: define( 'KN_DISABLE_MODULES', 'whatsapp,gtm' );
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Plugin file of each module, used to decide when the theme takes over. */
function kn_modules() {
	return array(
		'whatsapp'       => array( 'creame-whatsapp-me/joinchat.php', 'Joinchat' ),
		'gtm'            => array( 'duracelltomi-google-tag-manager/duracelltomi-google-tag-manager-for-wordpress.php', 'GTM4WP' ),
		'snippets'       => array( 'insert-headers-and-footers/ihaf.php', 'WPCode Lite' ),
		'external_links' => array( 'wp-external-links/wp-external-links.php', 'WP External Links' ),
		'no_comments'    => array( 'disable-comments-rb/disable-comments-rb.php', 'Disable Comments RB' ),
		'direct_checkout' => array( 'woocommerce-direct-checkout/woocommerce-direct-checkout.php', 'WooCommerce Direct Checkout' ),
		'variation_price' => array( 'variation-price-display/variation-price-display.php', 'Variation Price Display' ),
		'pdf'            => array( 'pdf-embedder/pdf_embedder.php', 'PDF Embedder' ),
		'smtp'           => array( array( 'gosmtp/gosmtp.php', 'gosmtp-pro/gosmtp-pro.php' ), 'GoSMTP / GoSMTP Pro' ),
		'classic_editor' => array( 'classic-editor/classic-editor.php', 'Classic Editor' ),
	);
}

function kn_plugin_active( $files ) {
	static $active = null;
	if ( null === $active ) {
		$active = array_merge( (array) get_option( 'active_plugins', array() ), array_keys( (array) get_site_option( 'active_sitewide_plugins', array() ) ) );
	}
	foreach ( (array) $files as $f ) {
		if ( in_array( $f, $active, true ) ) {
			return true;
		}
	}
	return false;
}

/** Whether the theme runs this module now (its plugin is off). */
function kn_module_on( $key ) {
	$mods = kn_modules();
	if ( ! isset( $mods[ $key ] ) ) {
		return false;
	}
	if ( defined( 'KN_DISABLE_MODULES' ) && in_array( $key, array_map( 'trim', explode( ',', KN_DISABLE_MODULES ) ), true ) ) {
		return false;
	}
	return ! kn_plugin_active( $mods[ $key ][0] );
}

/** Settings copied from the plugins. */
function kn_handover( $key = null ) {
	$all = (array) get_option( 'kn_handover', array() );
	if ( null === $key ) {
		return $all;
	}
	return isset( $all[ $key ] ) ? $all[ $key ] : array();
}

/**
 * Copy each active plugin's settings into the kn_handover option. Runs at
 * most every 6 hours; a plugin's entry is only refreshed while it is active.
 */
function kn_handover_capture( $force = false ) {
	if ( ! $force && get_transient( 'kn_handover_fresh' ) ) {
		return;
	}
	set_transient( 'kn_handover_fresh', 1, 6 * HOUR_IN_SECONDS );
	global $wpdb;
	$mods = kn_modules();
	$data = kn_handover();
	$set  = function ( $key, $value ) use ( &$data, $mods ) {
		if ( kn_plugin_active( $mods[ $key ][0] ) ) {
			$data[ $key ] = array( 'captured' => time(), 'settings' => $value );
		}
	};

	$set( 'whatsapp', get_option( 'joinchat', array() ) );

	$set( 'gtm', get_option( 'gtm4wp-options', array() ) );

	if ( kn_plugin_active( $mods['snippets'][0] ) ) {
		$snips = array();
		foreach ( get_posts( array( 'post_type' => 'wpcode', 'post_status' => 'publish', 'numberposts' => 100 ) ) as $p ) {
			$type  = wp_get_post_terms( $p->ID, 'wpcode_type', array( 'fields' => 'slugs' ) );
			$loc   = wp_get_post_terms( $p->ID, 'wpcode_location', array( 'fields' => 'slugs' ) );
			$snips[] = array(
				'id'          => $p->ID,
				'title'       => $p->post_title,
				'type'        => is_array( $type ) && $type ? $type[0] : '',
				'location'    => is_array( $loc ) && $loc ? $loc[0] : '',
				'priority'    => (int) get_post_meta( $p->ID, '_wpcode_priority', true ),
				'conditional' => (bool) get_post_meta( $p->ID, '_wpcode_conditional_logic_enabled', true ),
				'code'        => $p->post_content,
			);
		}
		// WPCode's own global Header & Footer boxes.
		foreach ( array( 'header' => 'site_wide_header', 'body' => 'site_wide_body', 'footer' => 'site_wide_footer' ) as $box => $loc ) {
			$code = (string) get_option( 'ihaf_insert_' . $box, '' );
			if ( '' !== trim( $code ) ) {
				$snips[] = array( 'id' => 'ihaf_' . $box, 'title' => 'Global ' . $box, 'type' => 'html', 'location' => $loc, 'priority' => 10, 'conditional' => false, 'code' => $code );
			}
		}
		$set( 'snippets', $snips );
	}

	$set( 'external_links', get_option( 'wpel-external-link-settings', array() ) );

	$set( 'no_comments', get_option( 'disable_comments_rb_options', get_option( 'disable_comments_rb', array() ) ) );

	if ( kn_plugin_active( $mods['direct_checkout'][0] ) ) {
		$rows = $wpdb->get_results( "SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE 'qlwcdc\\_%'" ); // phpcs:ignore WordPress.DB
		$opts = array();
		foreach ( $rows as $r ) {
			$opts[ $r->option_name ] = maybe_unserialize( $r->option_value );
		}
		$set( 'direct_checkout', $opts );
	}

	if ( kn_plugin_active( $mods['variation_price'][0] ) ) {
		$rows = $wpdb->get_results( "SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE 'variation\\_price\\_display%'" ); // phpcs:ignore WordPress.DB
		$opts = array();
		foreach ( $rows as $r ) {
			$opts[ $r->option_name ] = maybe_unserialize( $r->option_value );
		}
		$set( 'variation_price', $opts );
	}

	if ( kn_plugin_active( $mods['smtp'][0] ) ) {
		$set( 'smtp', kn_find_smtp( get_option( 'gosmtp_options', array() ) ) );
	}

	$set( 'classic_editor', array( 'replace' => get_option( 'classic-editor-replace', 'classic' ) ) );

	update_option( 'kn_handover', $data, false );
}
add_action( 'admin_init', 'kn_handover_capture' );

/** Pull SMTP connection details out of GoSMTP's settings, if it uses SMTP. */
function kn_find_smtp( $opts ) {
	$out = array( 'mailer' => '' );
	if ( ! is_array( $opts ) ) {
		return $out;
	}
	if ( ! empty( $opts['from_email'] ) ) {
		$out['from_email'] = $opts['from_email'];
	}
	if ( ! empty( $opts['from_name'] ) ) {
		$out['from_name'] = $opts['from_name'];
	}
	$walk = function ( $a ) use ( &$walk, &$out ) {
		if ( ! is_array( $a ) ) {
			return;
		}
		if ( isset( $a['mail_type'] ) && ! $out['mailer'] ) {
			$out['mailer'] = $a['mail_type'];
		}
		if ( isset( $a['smtp_host'] ) && empty( $out['host'] ) ) {
			$out['host']       = $a['smtp_host'];
			$out['port']       = isset( $a['smtp_port'] ) ? (int) $a['smtp_port'] : 587;
			$out['encryption'] = isset( $a['encryption'] ) ? $a['encryption'] : 'tls';
			$out['auth']       = ! isset( $a['smtp_auth'] ) || ! empty( $a['smtp_auth'] );
			$out['user']       = isset( $a['smtp_username'] ) ? $a['smtp_username'] : '';
			$out['pass']       = isset( $a['smtp_password'] ) ? $a['smtp_password'] : '';
		}
		foreach ( $a as $v ) {
			$walk( $v );
		}
	};
	$walk( $opts );
	return $out;
}

/* ---------- WhatsApp button (Joinchat) ---------- */
add_action( 'wp_footer', function () {
	if ( is_admin() || ! kn_module_on( 'whatsapp' ) ) {
		return;
	}
	$s     = (array) ( kn_handover( 'whatsapp' )['settings'] ?? array() );
	$phone = defined( 'KN_WHATSAPP' ) ? KN_WHATSAPP : ( $s['telephone'] ?? '' );
	$phone = preg_replace( '/\D+/', '', (string) $phone );
	if ( ! $phone ) {
		$phone = preg_replace( '/\D+/', '', kn_site( 'phone' ) );
	}
	$msg = (string) ( $s['message_send'] ?? '' );
	$msg = strtr( $msg, array(
		'{SITE}'  => get_bloginfo( 'name' ),
		'{URL}'   => home_url( add_query_arg( array() ) ),
		'{TITLE}' => wp_get_document_title(),
		'{HREF}'  => home_url( add_query_arg( array() ) ),
	) );
	$url  = 'https://wa.me/' . $phone . ( $msg ? '?text=' . rawurlencode( html_entity_decode( wp_strip_all_tags( $msg ), ENT_QUOTES, 'UTF-8' ) ) : '' );
	$left = isset( $s['position'] ) && 'left' === $s['position'];
	printf(
		'<a class="kn-wa%s" href="%s" target="_blank" rel="noopener" aria-label="%s"><svg viewBox="0 0 32 32" width="30" height="30" aria-hidden="true"><path fill="currentColor" d="M16 3a13 13 0 0 0-11.2 19.6L3 29l6.6-1.7A13 13 0 1 0 16 3zm0 23.7a10.7 10.7 0 0 1-5.5-1.5l-.4-.2-3.9 1 1-3.8-.2-.4A10.7 10.7 0 1 1 16 26.7zm5.9-8c-.3-.2-1.9-1-2.2-1s-.5-.2-.7.2-.8 1-1 1.2-.4.2-.7.1a8.8 8.8 0 0 1-4.4-3.8c-.3-.6.3-.5.9-1.7.1-.2 0-.4 0-.5l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6a1.2 1.2 0 0 0-.9.4 3.7 3.7 0 0 0-1.1 2.7 6.4 6.4 0 0 0 1.3 3.4 14.6 14.6 0 0 0 5.6 5c2.1.9 2.9 1 4 .8a3.3 3.3 0 0 0 2.1-1.5 2.7 2.7 0 0 0 .2-1.5c-.1-.2-.3-.3-.6-.4z"/></svg></a>',
		$left ? ' kn-wa--left' : '',
		esc_url( $url ),
		esc_attr__( 'Chat on WhatsApp', 'kevala-niru-child' )
	);
	echo '<style>.kn-wa{position:fixed;right:20px;bottom:20px;z-index:9990;display:flex;align-items:center;justify-content:center;width:56px;height:56px;border-radius:50%;background:#25d366;color:#fff;box-shadow:0 4px 16px rgba(0,0,0,.25);transition:transform .2s}.kn-wa:hover{transform:scale(1.08);color:#fff}.kn-wa--left{right:auto;left:20px}@media print{.kn-wa{display:none}}</style>';
}, 50 );

/* ---------- Google Tag Manager (GTM4WP) ---------- */
function kn_gtm_id() {
	if ( defined( 'KN_GTM_ID' ) ) {
		return KN_GTM_ID;
	}
	$s = (array) ( kn_handover( 'gtm' )['settings'] ?? array() );
	// GTM4WP placement 3 = "Off" (it printed only the dataLayer, no container); keep it that way.
	if ( ( array_key_exists( 'container-on', $s ) && empty( $s['container-on'] ) ) || ( isset( $s['gtm-code-placement'] ) && 3 === (int) $s['gtm-code-placement'] ) ) {
		return '';
	}
	$id = isset( $s['gtm-code'] ) ? trim( explode( ',', $s['gtm-code'] )[0] ) : '';
	return preg_match( '/^GTM-[A-Z0-9]+$/', $id ) ? $id : '';
}

add_action( 'wp_head', function () {
	if ( is_admin() || ! kn_module_on( 'gtm' ) || ! kn_gtm_id() ) {
		return;
	}
	$events = kn_gtm_events();
	echo "<script>window.dataLayer=window.dataLayer||[];";
	foreach ( $events as $e ) {
		echo 'dataLayer.push({ecommerce:null});dataLayer.push(' . wp_json_encode( $e ) . ');';
	}
	echo "</script>\n";
	printf(
		"<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','%s');</script>\n",
		esc_js( kn_gtm_id() )
	);
}, 2 );

add_action( 'wp_body_open', function () {
	if ( ! kn_module_on( 'gtm' ) || ! kn_gtm_id() ) {
		return;
	}
	printf( '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=%s" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>', esc_attr( kn_gtm_id() ) );
} );

function kn_gtm_item( $product, $qty = 1, $price = null ) {
	$parent = $product->get_parent_id() ? wc_get_product( $product->get_parent_id() ) : $product;
	$item   = array(
		'item_id'   => $product->get_sku() ? $product->get_sku() : (string) $product->get_id(),
		'item_name' => $parent ? $parent->get_name() : $product->get_name(),
		'price'     => (float) ( null === $price ? wc_get_price_to_display( $product ) : $price ),
		'quantity'  => (int) $qty,
	);
	if ( $product->is_type( 'variation' ) ) {
		$item['item_variant'] = wc_get_formatted_variation( $product, true, false );
	}
	return $item;
}

/** The Kevala Niru property's GA4 measurement ID. */
if ( ! defined( 'KN_GA4_ID' ) ) {
	define( 'KN_GA4_ID', 'G-62VP3V4DL4' );
}

/**
 * Without a Tag Manager container nothing reads the dataLayer events above, so
 * send them straight to GA4. Runs after the GA4 tag (wp_head, 20).
 */
add_action( 'wp_head', function () {
	if ( is_admin() || kn_gtm_id() || ! kn_module_on( 'snippets' ) ) {
		return;
	}
	$js = '';
	foreach ( kn_module_on( 'gtm' ) ? kn_gtm_events() : array() as $e ) {
		$js .= 'gtag("event",' . wp_json_encode( $e['event'] ) . ',' . wp_json_encode( $e['ecommerce'], JSON_HEX_TAG ) . ');';
		if ( 'add_to_cart' === $e['event'] ) {
			// One visitor's cart must not end up in the page cache.
			do_action( 'litespeed_control_set_nocache', 'GA4 add_to_cart event' );
		}
	}
	// DBS Easy Forms fires this only after the server has accepted the enquiry.
	$js .= 'document.addEventListener("dbsef:submitted",function(e){gtag("event","generate_lead",{form_id:String((e.detail||{}).formId||"")});});';
	echo '<script>if(typeof gtag==="function"){' . $js . "}</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- JSON-encoded above.
}, 21 );

/** GA4 ecommerce events for this page. */
function kn_gtm_events() {
	if ( ! function_exists( 'WC' ) ) {
		return array();
	}
	$events   = array();
	$currency = get_woocommerce_currency();
	if ( WC()->session ) {
		$added = WC()->session->get( 'kn_gtm_added' );
		if ( $added ) {
			$events[] = array( 'event' => 'add_to_cart', 'ecommerce' => array( 'currency' => $currency, 'value' => array_sum( array_map( function ( $i ) { return $i['price'] * $i['quantity']; }, $added ) ), 'items' => $added ) );
			WC()->session->set( 'kn_gtm_added', null );
		}
	}
	if ( is_product() ) {
		$p = wc_get_product( get_queried_object_id() );
		if ( $p ) {
			$item     = kn_gtm_item( $p );
			$events[] = array( 'event' => 'view_item', 'ecommerce' => array( 'currency' => $currency, 'value' => $item['price'], 'items' => array( $item ) ) );
		}
	} elseif ( is_cart() && WC()->cart ) {
		$items = array();
		foreach ( WC()->cart->get_cart() as $ci ) {
			$items[] = kn_gtm_item( $ci['data'], $ci['quantity'] );
		}
		$events[] = array( 'event' => 'view_cart', 'ecommerce' => array( 'currency' => $currency, 'value' => (float) WC()->cart->get_total( 'edit' ), 'items' => $items ) );
	} elseif ( is_checkout() && ! is_wc_endpoint_url( 'order-received' ) && WC()->cart ) {
		$items = array();
		foreach ( WC()->cart->get_cart() as $ci ) {
			$items[] = kn_gtm_item( $ci['data'], $ci['quantity'] );
		}
		$events[] = array( 'event' => 'begin_checkout', 'ecommerce' => array( 'currency' => $currency, 'value' => (float) WC()->cart->get_total( 'edit' ), 'items' => $items ) );
	} elseif ( is_wc_endpoint_url( 'order-received' ) ) {
		$order_id = absint( get_query_var( 'order-received' ) );
		$order    = $order_id ? wc_get_order( $order_id ) : false;
		$key      = isset( $_GET['key'] ) ? wc_clean( wp_unslash( $_GET['key'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		if ( $order && hash_equals( $order->get_order_key(), $key ) && ! $order->get_meta( '_kn_gtm_tracked' ) && ! $order->has_status( array( 'failed', 'pending', 'cancelled' ) ) ) {
			$items = array();
			foreach ( $order->get_items() as $oi ) {
				$prod = $oi->get_product();
				if ( $prod ) {
					$items[] = kn_gtm_item( $prod, $oi->get_quantity(), $order->get_item_total( $oi, true ) );
				}
			}
			$events[] = array(
				'event'     => 'purchase',
				'ecommerce' => array(
					'transaction_id' => $order->get_order_number(),
					'currency'       => $order->get_currency(),
					'value'          => (float) $order->get_total(),
					'tax'            => (float) $order->get_total_tax(),
					'shipping'       => (float) $order->get_shipping_total(),
					'coupon'         => implode( ',', $order->get_coupon_codes() ),
					'items'          => $items,
				),
			);
			$order->update_meta_data( '_kn_gtm_tracked', 1 );
			$order->save_meta_data();
		}
	}
	return $events;
}

add_action( 'woocommerce_add_to_cart', function ( $key, $product_id, $qty, $variation_id ) {
	if ( ! kn_module_on( 'gtm' ) || ! WC()->session ) {
		return;
	}
	$p = wc_get_product( $variation_id ? $variation_id : $product_id );
	if ( $p ) {
		$added   = (array) WC()->session->get( 'kn_gtm_added' );
		$added[] = kn_gtm_item( $p, $qty );
		WC()->session->set( 'kn_gtm_added', array_values( array_filter( $added ) ) );
	}
}, 10, 4 );

/* ---------- Header/footer snippets (WPCode Lite) ---------- */
/**
 * Code of one snippet, ready to print. WPCode stored its global header, body
 * and footer boxes with escaped quotes and unescaped them on output; without
 * that, the GA4 tag and the structured data in them are broken.
 */
function kn_snippet_code( $snip ) {
	$code = (string) $snip['code'];
	if ( 0 === strpos( (string) $snip['id'], 'ihaf_' ) ) {
		$code = wp_unslash( $code );
	}
	// The copied box holds a measurement ID that is not the Kevala Niru property's.
	$code = str_replace( 'G-K7WK0M2NB2', KN_GA4_ID, $code );
	// The header box also claims a 4.9 rating from 9,074 reviews on every page.
	// No reviews on the site back it, so it is dropped, not repaired.
	return preg_replace_callback( '#<script[^>]*application/ld\+json[^>]*>.*?</script>\s*#is', function ( $m ) {
		return false !== stripos( $m[0], 'aggregateRating' ) ? '' : $m[0];
	}, $code );
}

function kn_snippets_for( $locations ) {
	$snips = (array) ( kn_handover( 'snippets' )['settings'] ?? array() );
	$snips = array_filter( $snips, function ( $s ) use ( $locations ) {
		return in_array( $s['location'], $locations, true ) && in_array( $s['type'], array( 'html', 'js', 'css', 'text' ), true ) && empty( $s['conditional'] );
	} );
	usort( $snips, function ( $a, $b ) {
		return $a['priority'] <=> $b['priority'];
	} );
	foreach ( $snips as $s ) {
		$s['code'] = kn_snippet_code( $s );
		if ( 'js' === $s['type'] ) {
			echo "<script>\n" . $s['code'] . "\n</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- admin-authored snippet.
		} elseif ( 'css' === $s['type'] ) {
			echo "<style>\n" . $s['code'] . "\n</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput
		} else {
			echo $s['code'] . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}
}
add_action( 'wp_head', function () {
	if ( kn_module_on( 'snippets' ) ) {
		kn_snippets_for( array( 'site_wide_header' ) );
	}
}, 20 );
add_action( 'wp_body_open', function () {
	if ( kn_module_on( 'snippets' ) ) {
		kn_snippets_for( array( 'site_wide_body' ) );
	}
}, 20 );
add_action( 'wp_footer', function () {
	if ( kn_module_on( 'snippets' ) ) {
		kn_snippets_for( array( 'site_wide_footer' ) );
	}
}, 20 );

/* ---------- External links open in a new tab (WP External Links) ---------- */
function kn_external_links( $html ) {
	if ( ! kn_module_on( 'external_links' ) || false === strpos( $html, '<a' ) || ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return $html;
	}
	$s     = (array) ( kn_handover( 'external_links' )['settings'] ?? array() );
	$host  = wp_parse_url( home_url(), PHP_URL_HOST );
	$rels  = array( 'noopener', 'noreferrer' );
	if ( ! empty( $s['rel_follow'] ) && 'nofollow' === $s['rel_follow'] ) {
		$rels[] = 'nofollow';
	}
	$target = isset( $s['target'] ) && '' !== $s['target'] ? $s['target'] : '_blank';
	$p      = new WP_HTML_Tag_Processor( $html );
	while ( $p->next_tag( 'a' ) ) {
		$href = (string) $p->get_attribute( 'href' );
		if ( ! preg_match( '#^https?://#i', $href ) ) {
			continue;
		}
		$h = wp_parse_url( $href, PHP_URL_HOST );
		if ( ! $h || $h === $host || 'www.' . $h === $host || $h === 'www.' . $host ) {
			continue;
		}
		if ( '_none' !== $target && null === $p->get_attribute( 'target' ) ) {
			$p->set_attribute( 'target', $target );
		}
		$rel = array_filter( preg_split( '/\s+/', (string) $p->get_attribute( 'rel' ) ) );
		$p->set_attribute( 'rel', implode( ' ', array_unique( array_merge( $rel, $rels ) ) ) );
	}
	return $p->get_updated_html();
}
add_filter( 'the_content', 'kn_external_links', 999 );
add_filter( 'widget_text_content', 'kn_external_links', 999 );
add_filter( 'woocommerce_short_description', 'kn_external_links', 999 );

/* ---------- Comments off everywhere (Disable Comments RB) ---------- */
add_action( 'init', function () {
	if ( ! kn_module_on( 'no_comments' ) ) {
		return;
	}
	foreach ( get_post_types() as $type ) {
		if ( 'product' !== $type && post_type_supports( $type, 'comments' ) ) {
			remove_post_type_support( $type, 'comments' );
			remove_post_type_support( $type, 'trackbacks' );
		}
	}
	add_filter( 'comments_open', function ( $open, $post_id ) {
		return 'product' === get_post_type( $post_id ) ? $open : false;
	}, 20, 2 );
	add_filter( 'pings_open', '__return_false', 20 );
	add_filter( 'comments_array', function ( $comments, $post_id ) {
		return 'product' === get_post_type( $post_id ) ? $comments : array();
	}, 10, 2 );
	add_filter( 'xmlrpc_methods', function ( $m ) {
		unset( $m['pingback.ping'], $m['pingback.extensions.getPingbacks'] );
		return $m;
	} );
	add_filter( 'wp_headers', function ( $h ) {
		unset( $h['X-Pingback'] );
		return $h;
	} );
	add_filter( 'rest_endpoints', function ( $e ) {
		unset( $e['/wp/v2/comments'], $e['/wp/v2/comments/(?P<id>[\d]+)'] );
		return $e;
	} );
	add_action( 'admin_menu', function () {
		remove_menu_page( 'edit-comments.php' );
	} );
	add_action( 'wp_before_admin_bar_render', function () {
		global $wp_admin_bar;
		$wp_admin_bar->remove_menu( 'comments' );
	} );
} );

/* ---------- Direct checkout (WooCommerce Direct Checkout) ---------- */
function kn_dc_opt( $name, $default = '' ) {
	$s = (array) ( kn_handover( 'direct_checkout' )['settings'] ?? array() );
	return isset( $s[ $name ] ) ? $s[ $name ] : $default;
}

function kn_dc_redirect_url() {
	if ( 'yes' !== kn_dc_opt( 'qlwcdc_add_to_cart_redirect', 'no' ) ) {
		return '';
	}
	$page = kn_dc_opt( 'qlwcdc_add_to_cart_redirect_page', 'checkout' );
	if ( 'url' === $page ) {
		return esc_url_raw( kn_dc_opt( 'qlwcdc_add_to_cart_redirect_url' ) );
	}
	return 'cart' === $page ? wc_get_cart_url() : wc_get_checkout_url();
}

add_action( 'init', function () {
	if ( ! function_exists( 'WC' ) || ! kn_module_on( 'direct_checkout' ) ) {
		return;
	}
	if ( kn_dc_redirect_url() ) {
		add_filter( 'woocommerce_add_to_cart_redirect', 'kn_dc_redirect_url', 99 );
		add_filter( 'option_woocommerce_cart_redirect_after_add', function () {
			return 'yes';
		} );
		add_filter( 'woocommerce_get_script_data', function ( $params, $handle ) {
			if ( 'wc-add-to-cart' === $handle && is_array( $params ) ) {
				$params['cart_url']                = kn_dc_redirect_url();
				$params['cart_redirect_after_add'] = 'yes';
			}
			return $params;
		}, 10, 2 );
	}
	$text = kn_dc_opt( 'qlwcdc_add_product_text_content', '' );
	if ( $text && 'yes' === kn_dc_opt( 'qlwcdc_add_product_text', 'no' ) ) {
		add_filter( 'woocommerce_product_single_add_to_cart_text', function () use ( $text ) {
			return $text;
		} );
	}
	$remove = (array) kn_dc_opt( 'qlwcdc_remove_checkout_fields', array() );
	if ( $remove ) {
		add_filter( 'woocommerce_checkout_fields', function ( $fields ) use ( $remove ) {
			foreach ( $fields as $group => $list ) {
				foreach ( $remove as $f ) {
					unset( $fields[ $group ][ $f ], $fields[ $group ][ 'billing_' . $f ] );
				}
			}
			return $fields;
		} );
	}
	if ( 'yes' === kn_dc_opt( 'qlwcdc_remove_checkout_order_comments', 'no' ) ) {
		add_filter( 'woocommerce_enable_order_notes_field', '__return_false' );
	}
}, 20 );

/* ---------- "From ₹X" price on variable products (Variation Price Display) ---------- */
add_filter( 'woocommerce_variable_price_html', function ( $html, $product ) {
	if ( ! kn_module_on( 'variation_price' ) ) {
		return $html;
	}
	$min     = $product->get_variation_price( 'min', true );
	$max     = $product->get_variation_price( 'max', true );
	$reg_min = $product->get_variation_regular_price( 'min', true );
	if ( $min === $max ) {
		return $html;
	}
	$price = $product->is_on_sale() && $reg_min > $min ? wc_format_sale_price( $reg_min, $min ) : wc_price( $min );
	return '<span class="kn-from">' . esc_html__( 'From:', 'kevala-niru-child' ) . '</span> ' . $price;
}, 20, 2 );

/* ---------- [pdf-embedder url="..."] (PDF Embedder) ---------- */
add_action( 'init', function () {
	if ( ! kn_module_on( 'pdf' ) || shortcode_exists( 'pdf-embedder' ) ) {
		return;
	}
	add_shortcode( 'pdf-embedder', function ( $atts ) {
		$a = shortcode_atts( array( 'url' => '', 'width' => '100%', 'height' => '' ), $atts, 'pdf-embedder' );
		if ( ! $a['url'] ) {
			return '';
		}
		$w = is_numeric( $a['width'] ) ? $a['width'] . 'px' : ( 'max' === $a['width'] ? '100%' : $a['width'] );
		$h = is_numeric( $a['height'] ) ? $a['height'] . 'px' : '80vh';
		return sprintf(
			'<div class="kn-pdf"><iframe src="%1$s#view=FitH" style="width:%2$s;height:%3$s;border:0" title="%4$s" loading="lazy"></iframe><p><a href="%1$s" target="_blank" rel="noopener">%5$s</a></p></div>',
			esc_url( $a['url'] ),
			esc_attr( $w ),
			esc_attr( $h ),
			esc_attr( wp_basename( $a['url'] ) ),
			esc_html__( 'Open the PDF', 'kevala-niru-child' )
		);
	} );
} );

/* ---------- SMTP (GoSMTP) ---------- */
function kn_smtp_config() {
	if ( defined( 'KN_SMTP_HOST' ) ) {
		return array(
			'host'       => KN_SMTP_HOST,
			'port'       => defined( 'KN_SMTP_PORT' ) ? (int) KN_SMTP_PORT : 587,
			'encryption' => defined( 'KN_SMTP_SECURE' ) ? KN_SMTP_SECURE : 'tls',
			'auth'       => defined( 'KN_SMTP_USER' ),
			'user'       => defined( 'KN_SMTP_USER' ) ? KN_SMTP_USER : '',
			'pass'       => defined( 'KN_SMTP_PASS' ) ? KN_SMTP_PASS : '',
			'from_email' => defined( 'KN_SMTP_FROM' ) ? KN_SMTP_FROM : '',
			'from_name'  => defined( 'KN_SMTP_FROM_NAME' ) ? KN_SMTP_FROM_NAME : '',
		);
	}
	$s = (array) ( kn_handover( 'smtp' )['settings'] ?? array() );
	return ( ! empty( $s['host'] ) && ( empty( $s['mailer'] ) || 'smtp' === $s['mailer'] ) ) ? $s : array();
}

add_action( 'phpmailer_init', function ( $mail ) {
	if ( ! kn_module_on( 'smtp' ) ) {
		return;
	}
	$c = kn_smtp_config();
	if ( ! $c ) {
		return;
	}
	$mail->isSMTP();
	$mail->Host       = $c['host'];
	$mail->Port       = (int) $c['port'];
	$mail->SMTPSecure = in_array( $c['encryption'], array( 'ssl', 'tls' ), true ) ? $c['encryption'] : '';
	$mail->SMTPAuth   = ! empty( $c['auth'] ) && '' !== $c['user'];
	if ( $mail->SMTPAuth ) {
		$mail->Username = $c['user'];
		$mail->Password = $c['pass'];
	}
	if ( ! empty( $c['from_email'] ) ) {
		$mail->setFrom( $c['from_email'], ! empty( $c['from_name'] ) ? $c['from_name'] : get_bloginfo( 'name' ), false );
	}
} );

/* ---------- Classic editor ---------- */
add_action( 'init', function () {
	if ( ! kn_module_on( 'classic_editor' ) ) {
		return;
	}
	$s = (array) ( kn_handover( 'classic_editor' )['settings'] ?? array() );
	if ( isset( $s['replace'] ) && 'block' === $s['replace'] ) {
		return;
	}
	add_filter( 'use_block_editor_for_post', '__return_false', 100 );
	add_filter( 'use_widgets_block_editor', '__return_false' );
} );

/**
 * One-time: switch Razorpay for WooCommerce back on after its clean copy is
 * uploaded by razorpay-reinstall.yml (its main file was removed in the
 * 8 Dec malware cleanup, which silently deactivated it).
 */
add_action( 'init', function () {
	$plugin = 'woo-razorpay/woo-razorpay.php';
	if ( get_option( 'kn_razorpay_reactivated' ) || ! file_exists( WP_PLUGIN_DIR . '/' . $plugin ) ) {
		return;
	}
	update_option( 'kn_razorpay_reactivated', time(), false );
	require_once ABSPATH . 'wp-admin/includes/plugin.php';
	if ( ! is_plugin_active( $plugin ) ) {
		activate_plugin( $plugin );
	}
}, 1 );
