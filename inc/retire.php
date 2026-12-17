<?php
/**
 * One-time plugin retirement, batch 1 (owner asked 2026-12-17).
 *
 * Captures each plugin's settings into kn_handover first, then deactivates
 * only the plugins whose job the theme now does (inc/replacements.php) and
 * whose settings were captured, plus three unused plugins. Writes a report
 * (no secrets) to wp-content/uploads/kn-private/retire-report.json that the
 * plugin-retire workflow reads over FTP before deleting the folders.
 *
 * @package Kevala_Niru_Child
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_loaded', function () {
	if ( get_option( 'kn_retire_batch1' ) || wp_doing_ajax() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
		return;
	}
	update_option( 'kn_retire_batch1', time(), false );
	require_once ABSPATH . 'wp-admin/includes/plugin.php';

	kn_handover_capture( true );
	$mods   = kn_modules();
	$report = array( 'time' => gmdate( 'c' ), 'deactivated' => array(), 'kept' => array(), 'not_active' => array() );

	$snips    = (array) ( kn_handover( 'snippets' )['settings'] ?? array() );
	$portable = true;
	foreach ( $snips as $s ) {
		if ( ! in_array( $s['location'], array( 'site_wide_header', 'site_wide_body', 'site_wide_footer' ), true ) || ! in_array( $s['type'], array( 'html', 'js', 'css', 'text' ), true ) || ! empty( $s['conditional'] ) ) {
			$portable = false;
		}
	}
	$report['snippets'] = array_map( function ( $s ) {
		return array( 'title' => $s['title'], 'type' => $s['type'], 'location' => $s['location'], 'conditional' => (bool) $s['conditional'] );
	}, $snips );
	$report['gtm_id']        = kn_gtm_id();
	$wa                      = (array) ( kn_handover( 'whatsapp' )['settings'] ?? array() );
	$report['whatsapp_set']  = ! empty( $wa['telephone'] );

	// Plugin => reason it is safe to switch off (false = keep it this time).
	$plan = array(
		$mods['whatsapp'][0]        => kn_handover( 'whatsapp' ) ? true : 'settings not captured',
		$mods['gtm'][0]             => $report['gtm_id'] ? true : 'no GTM id captured',
		$mods['snippets'][0]        => kn_handover( 'snippets' ) ? ( $portable ? true : 'has PHP or conditional snippets' ) : 'snippets not captured',
		$mods['external_links'][0]  => true,
		$mods['no_comments'][0]     => true,
		$mods['direct_checkout'][0] => kn_handover( 'direct_checkout' ) ? true : 'settings not captured',
		$mods['variation_price'][0] => true,
		$mods['pdf'][0]             => true,
		$mods['classic_editor'][0]  => true,
		'duplicate-menu/duplicate-menu.php'            => true,
		'maintenance/maintenance.php'                  => true,
		'template-kit-import/template-kit-import.php'  => true,
	);

	$off = array();
	foreach ( $plan as $file => $ok ) {
		if ( ! is_plugin_active( $file ) ) {
			$report['not_active'][] = $file;
		} elseif ( true === $ok ) {
			$off[] = $file;
		} else {
			$report['kept'][ $file ] = $ok;
		}
	}
	if ( $off ) {
		deactivate_plugins( $off );
		$report['deactivated'] = $off;
	}

	$dir = WP_CONTENT_DIR . '/uploads/kn-private';
	wp_mkdir_p( $dir );
	file_put_contents( $dir . '/.htaccess', "<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nDeny from all\n</IfModule>\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	file_put_contents( $dir . '/index.php', "<?php // Silence.\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	file_put_contents( $dir . '/retire-report.json', wp_json_encode( $report, JSON_PRETTY_PRINT ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
}, 99 );

/**
 * One-time batch 2 (owner asked 2026-12-17: make the shop live and remove
 * ShopEngine, Elementor and the unused social feed plugins; replace the
 * Instagram feed with a theme grid). Instagram Feed is switched off only if
 * the theme grid has posts to show.
 */
add_action( 'wp_loaded', function () {
	// Runs only once the shop pages are live (KN_NATIVE_SHOP).
	if ( ! kn_shop_live() || get_option( 'kn_retire_batch2' ) || wp_doing_ajax() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
		return;
	}
	update_option( 'kn_retire_batch2', time(), false );
	require_once ABSPATH . 'wp-admin/includes/plugin.php';

	$report = array( 'time' => gmdate( 'c' ), 'batch' => 2, 'deactivated' => array(), 'kept' => array(), 'not_active' => array() );

	kn_ig_capture();
	delete_transient( 'kn_ig_posts' );
	$ig    = (array) get_option( 'kn_instagram', array() );
	$posts = kn_ig_posts( 20 );
	$report['instagram'] = array(
		'accounts' => count( (array) ( $ig['accounts'] ?? array() ) ),
		'snapshot' => count( (array) ( $ig['snapshot'] ?? array() ) ),
		'from_api' => (bool) get_option( 'kn_ig_last' ),
		'posts'    => count( $posts ),
	);

	$plan = array(
		'elementor/elementor.php'                                    => true,
		'elementor-pro/elementor-pro.php'                            => true,
		'elementskit-lite/elementskit-lite.php'                      => true,
		'premium-addons-for-elementor/premium-addons-for-elementor.php' => true,
		'unlimited-elements-for-elementor-premium/unlimited-elements-pro.php' => true,
		'skyboot-custom-icons-for-elementor/skyboot-custom-icons-for-elementor.php' => true,
		'shopengine/shopengine.php'                                  => true,
		'custom-facebook-feed/custom-facebook-feed.php'              => true,
		'custom-twitter-feeds/custom-twitter-feed.php'               => true,
		'feeds-for-tiktok/feeds-for-tiktok.php'                      => true,
		'feeds-for-youtube/youtube-feed.php'                         => true,
		'reviews-feed/sb-reviews.php'                                => true,
		'instagram-feed/instagram-feed.php'                          => $posts ? true : 'theme grid has no posts yet',
	);
	$off = array();
	foreach ( $plan as $file => $ok ) {
		if ( ! is_plugin_active( $file ) ) {
			$report['not_active'][] = $file;
		} elseif ( true === $ok ) {
			$off[] = $file;
		} else {
			$report['kept'][ $file ] = $ok;
		}
	}
	if ( $off ) {
		deactivate_plugins( $off );
		$report['deactivated'] = $off;
	}
	file_put_contents( WP_CONTENT_DIR . '/uploads/kn-private/retire-report.json', wp_json_encode( $report, JSON_PRETTY_PRINT ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
}, 100 );

// Diagnostics (no secrets): GTM4WP settings the theme copied, for checking the container switch.
add_action( 'wp_loaded', function () {
	if ( get_option( 'kn_gtm_diag' ) || ! is_dir( WP_CONTENT_DIR . '/uploads/kn-private' ) ) {
		return;
	}
	update_option( 'kn_gtm_diag', time(), false );
	$s = (array) ( kn_handover( 'gtm' )['settings'] ?? array() );
	file_put_contents( WP_CONTENT_DIR . '/uploads/kn-private/gtm-settings.json', wp_json_encode( array_intersect_key( $s, array_flip( array( 'gtm-code', 'container-on', 'gtm-code-placement', 'gtm-datalayer-variable-name', 'gtm-env-gtm-auth', 'integrate-woocommerce-track-enhanced-ecomm' ) ) ), JSON_PRETTY_PRINT ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
} );
