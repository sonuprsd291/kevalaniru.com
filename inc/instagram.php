<?php
/**
 * Instagram grid that replaces Smash Balloon Instagram Feed.
 *
 * While the plugin is active, kn_ig_capture() copies its connected account
 * (token decrypted with the plugin's own class) and a snapshot of the latest
 * posts with their locally saved images. Once the plugin is off, the theme
 * registers [instagram-feed]: it fetches the latest posts from the Instagram
 * API every 3 hours, refreshes the token monthly, and falls back to the last
 * good result or the snapshot.
 *
 * @package Kevala_Niru_Child
 */

defined( 'ABSPATH' ) || exit;

function kn_ig_plugin_active() {
	return function_exists( 'kn_plugin_active' ) && kn_plugin_active( 'instagram-feed/instagram-feed.php' );
}

function kn_ig_decrypt( $value ) {
	$value = (string) $value;
	if ( '' === $value ) {
		return '';
	}
	foreach ( array( '\InstagramFeed\SB_Instagram_Data_Encryption', 'SB_Instagram_Data_Encryption' ) as $cls ) {
		if ( class_exists( $cls ) ) {
			$out = ( new $cls() )->decrypt( $value );
			if ( is_string( $out ) && '' !== $out ) {
				return $out;
			}
		}
	}
	return $value;
}

/** Copy the plugin's account and newest posts. Only works while it is active. */
function kn_ig_capture() {
	global $wpdb;
	if ( ! kn_ig_plugin_active() ) {
		return false;
	}
	$sources = $wpdb->get_results( "SELECT account_id, account_type, connect_type, access_token, username FROM {$wpdb->prefix}sbi_sources ORDER BY id ASC", ARRAY_A ); // phpcs:ignore WordPress.DB
	$accounts = array();
	foreach ( (array) $sources as $s ) {
		$s['access_token'] = kn_ig_decrypt( $s['access_token'] );
		$accounts[]        = $s;
	}

	$up    = wp_get_upload_dir();
	$snap  = array();
	$rows  = $wpdb->get_results( "SELECT json_data, media_id FROM {$wpdb->prefix}sbi_instagram_posts ORDER BY time_stamp DESC LIMIT 24", ARRAY_A ); // phpcs:ignore WordPress.DB
	foreach ( (array) $rows as $r ) {
		$json = (string) $r['json_data'];
		if ( '' !== $json && '{' !== $json[0] ) {
			$json = kn_ig_decrypt( $json );
		}
		$d = json_decode( $json, true );
		if ( ! is_array( $d ) || empty( $d['permalink'] ) ) {
			continue;
		}
		$img = '';
		foreach ( array( 'full.webp', 'full.jpg', 'low.webp', 'low.jpg' ) as $suffix ) {
			if ( $r['media_id'] && file_exists( $up['basedir'] . '/sb-instagram-feed-images/' . $r['media_id'] . $suffix ) ) {
				$img = $up['baseurl'] . '/sb-instagram-feed-images/' . $r['media_id'] . $suffix;
				break;
			}
		}
		$snap[] = array(
			'link'    => $d['permalink'],
			'img'     => $img,
			'caption' => isset( $d['caption'] ) ? wp_trim_words( wp_strip_all_tags( $d['caption'] ), 20 ) : '',
			'video'   => isset( $d['media_type'] ) && 'VIDEO' === $d['media_type'],
		);
	}
	$snap = array_values( array_filter( $snap, function ( $p ) {
		return '' !== $p['img'];
	} ) );

	$old = (array) get_option( 'kn_instagram', array() );
	update_option( 'kn_instagram', array(
		'accounts'  => $accounts ? $accounts : ( $old['accounts'] ?? array() ),
		'snapshot'  => $snap ? $snap : ( $old['snapshot'] ?? array() ),
		'refreshed' => $old['refreshed'] ?? time(),
		'captured'  => time(),
	), false );
	return true;
}
add_action( 'admin_init', function () {
	if ( ! get_transient( 'kn_ig_captured' ) && kn_ig_plugin_active() ) {
		set_transient( 'kn_ig_captured', 1, 6 * HOUR_IN_SECONDS );
		kn_ig_capture();
	}
} );

/** Ask the Instagram API for the newest posts of one account. */
function kn_ig_fetch( $a, $limit ) {
	$fields = 'id,caption,media_type,media_url,thumbnail_url,permalink,timestamp';
	$token  = rawurlencode( $a['access_token'] );
	$urls   = array();
	if ( 'business' === $a['account_type'] && 'business_basic' !== $a['connect_type'] ) {
		$urls[] = 'https://graph.facebook.com/v21.0/' . rawurlencode( $a['account_id'] ) . '/media?fields=' . $fields . '&limit=' . $limit . '&access_token=' . $token;
	}
	$urls[] = 'https://graph.instagram.com/me/media?fields=' . $fields . '&limit=' . $limit . '&access_token=' . $token;
	$urls[] = 'https://graph.facebook.com/v21.0/' . rawurlencode( $a['account_id'] ) . '/media?fields=' . $fields . '&limit=' . $limit . '&access_token=' . $token;
	foreach ( array_unique( $urls ) as $url ) {
		$res  = wp_remote_get( $url, array( 'timeout' => 12 ) );
		$body = is_wp_error( $res ) ? null : json_decode( wp_remote_retrieve_body( $res ), true );
		if ( ! empty( $body['data'] ) && is_array( $body['data'] ) ) {
			$out = array();
			foreach ( $body['data'] as $m ) {
				$img = ( isset( $m['media_type'] ) && 'VIDEO' === $m['media_type'] ) ? ( $m['thumbnail_url'] ?? '' ) : ( $m['media_url'] ?? '' );
				if ( $img && ! empty( $m['permalink'] ) ) {
					$out[] = array(
						'link'    => $m['permalink'],
						'img'     => $img,
						'caption' => isset( $m['caption'] ) ? wp_trim_words( wp_strip_all_tags( $m['caption'] ), 20 ) : '',
						'video'   => isset( $m['media_type'] ) && 'VIDEO' === $m['media_type'],
					);
				}
			}
			return $out;
		}
	}
	return array();
}

/** Instagram-login tokens last 60 days; refresh them every 30. */
function kn_ig_maybe_refresh() {
	$ig = (array) get_option( 'kn_instagram', array() );
	if ( empty( $ig['accounts'] ) || ( time() - (int) ( $ig['refreshed'] ?? 0 ) ) < 30 * DAY_IN_SECONDS ) {
		return;
	}
	foreach ( $ig['accounts'] as $i => $a ) {
		$res  = wp_remote_get( 'https://graph.instagram.com/refresh_access_token?grant_type=ig_refresh_token&access_token=' . rawurlencode( $a['access_token'] ), array( 'timeout' => 12 ) );
		$body = is_wp_error( $res ) ? null : json_decode( wp_remote_retrieve_body( $res ), true );
		if ( ! empty( $body['access_token'] ) ) {
			$ig['accounts'][ $i ]['access_token'] = $body['access_token'];
		}
	}
	$ig['refreshed'] = time();
	update_option( 'kn_instagram', $ig, false );
}

/** Newest posts: cached API result, else the last good one, else the snapshot. */
function kn_ig_posts( $limit = 20 ) {
	$cached = get_transient( 'kn_ig_posts' );
	if ( is_array( $cached ) ) {
		return array_slice( $cached, 0, $limit );
	}
	kn_ig_maybe_refresh();
	$ig    = (array) get_option( 'kn_instagram', array() );
	$posts = array();
	foreach ( (array) ( $ig['accounts'] ?? array() ) as $a ) {
		$posts = kn_ig_fetch( $a, $limit );
		if ( $posts ) {
			break;
		}
	}
	if ( $posts ) {
		update_option( 'kn_ig_last', $posts, false );
	} else {
		$posts = (array) get_option( 'kn_ig_last', array() );
		$posts = $posts ? $posts : (array) ( $ig['snapshot'] ?? array() );
	}
	set_transient( 'kn_ig_posts', $posts, $posts ? 3 * HOUR_IN_SECONDS : 30 * MINUTE_IN_SECONDS );
	return array_slice( $posts, 0, $limit );
}

function kn_ig_username() {
	$ig = (array) get_option( 'kn_instagram', array() );
	$a  = (array) ( $ig['accounts'][0] ?? array() );
	return ! empty( $a['username'] ) ? $a['username'] : 'boxedaqua';
}

function kn_ig_grid( $limit = 20 ) {
	$posts = kn_ig_posts( $limit );
	if ( ! $posts ) {
		return '';
	}
	$out = '<div class="kn-ig"><ul class="kn-ig__grid">';
	foreach ( $posts as $p ) {
		$out .= sprintf(
			'<li class="kn-ig__item"><a href="%1$s" target="_blank" rel="noopener nofollow" aria-label="%3$s"><img src="%2$s" alt="%3$s" loading="lazy" decoding="async">%4$s</a></li>',
			esc_url( $p['link'] ),
			esc_url( $p['img'] ),
			esc_attr( $p['caption'] ? $p['caption'] : __( 'Instagram post', 'kevala-niru-child' ) ),
			$p['video'] ? '<span class="kn-ig__play" aria-hidden="true"></span>' : ''
		);
	}
	$user = kn_ig_username();
	$out .= sprintf(
		'</ul><p class="kn-ig__cta"><a class="kn-btn kn-btn--dark" href="https://www.instagram.com/%1$s/" target="_blank" rel="noopener">%2$s</a></p></div>',
		esc_attr( rawurlencode( $user ) ),
		esc_html__( 'Follow on Instagram', 'kevala-niru-child' )
	);
	return $out;
}

add_action( 'init', function () {
	if ( ! kn_ig_plugin_active() && ! shortcode_exists( 'instagram-feed' ) ) {
		add_shortcode( 'instagram-feed', function () {
			return kn_ig_grid( 20 );
		} );
	}
}, 20 );
