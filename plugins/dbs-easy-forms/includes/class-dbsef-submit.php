<?php
/**
 * Receiving a form: spam checks, the same show/hide rules and checks as the browser, file uploads, then the entry is
 * kept and sent to the CRM (retried later if the CRM can't be reached; the visitor still sees "Thank you").
 */

defined( 'ABSPATH' ) || exit;

class DBSEF_Submit {

	/** Ad and visit details the browser may send (captured from the landing page URL and cookies). */
	const TRACK_KEYS = array( 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'utm_id', 'utm_adgroup', 'utm_ad', 'adgroup_id', 'ad_id', 'placement', 'network', 'device', 'matchtype',
		'gclid', 'gbraid', 'wbraid', 'fbclid', 'fbc', 'fbp', 'ttclid', 'msclkid', 'landing_page', 'referrer', 'first_touch' );

	public static function init() {
		add_action( 'rest_api_init', function () {
			register_rest_route( 'dbs-easy-forms/v1', '/submit/(?P<id>\d+)', array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'handle' ),
				'permission_callback' => '__return_true',
			) );
		} );
	}

	private static function ip() {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		return apply_filters( 'dbsef_client_ip', $ip );
	}

	private static function fail( $msg, $code = 400, $errors = null ) {
		return new WP_REST_Response( array_filter( array( 'ok' => false, 'message' => $msg, 'errors' => $errors ) ), $code );
	}

	public static function handle( WP_REST_Request $req ) {
		$form = DBSEF_Forms::get( (int) $req['id'] );
		if ( ! $form ) {
			return self::fail( __( 'This form is no longer available.', 'dbs-easy-forms' ), 404 );
		}
		$d      = $form['design'];
		$s      = $d['settings'];
		$params = $req->get_body_params();
		if ( ! $params ) {
			$params = (array) $req->get_json_params();
		}
		// (REST already removed WordPress's added slashes from the body: unslashing again would break quotes and backslashes)
		$ok     = array( 'ok' => true, 'message' => wp_kses_post( wpautop( $s['successMessage'] ) ), 'redirect' => $s['redirectUrl'] );
		$ip     = self::ip();

		// ── Spam: the trap field, "filled in too fast", too many from one address, then the captcha ──
		if ( $s['spam']['honeypot'] && ! empty( $params['_dbsef_hp'] ) ) {
			return rest_ensure_response( $ok ); // bots think it worked
		}
		$secs = isset( $params['_dbsef_t'] ) ? (float) $params['_dbsef_t'] : 0;
		if ( $s['spam']['minSeconds'] && $secs < $s['spam']['minSeconds'] ) {
			return rest_ensure_response( $ok );
		}
		$rk   = 'dbsef_rl_' . md5( $ip . '|' . $form['id'] );
		$hits = (int) get_transient( $rk );
		if ( $hits >= (int) apply_filters( 'dbsef_rate_limit', 8 ) ) {
			return self::fail( __( 'Too many submissions from your connection. Please try again in a few minutes.', 'dbs-easy-forms' ), 429 );
		}
		set_transient( $rk, $hits + 1, 10 * MINUTE_IN_SECONDS );
		$cap = self::captcha( $s['spam']['captcha'], isset( $params['_dbsef_captcha'] ) ? (string) $params['_dbsef_captcha'] : '', $ip );
		if ( true !== $cap ) {
			return self::fail( $cap, 400 );
		}

		// ── Values, the show/hide rules, checks ──
		$fields = array_values( array_filter( $d['fields'], function ( $f ) { return ! in_array( $f['type'], array( 'step', 'heading' ), true ); } ) );
		$by_id  = array();
		foreach ( $fields as $f ) {
			$by_id[ $f['id'] ] = $f;
		}
		$values = array();
		foreach ( $fields as $f ) {
			$n = DBSEF_Fields::input_name( $f );
			$v = isset( $params[ $n ] ) ? $params[ $n ] : '';
			if ( 'phone' === $f['type'] && '' !== trim( (string) $v ) ) {
				$cc = isset( $params[ $n . '__cc' ] ) ? preg_replace( '/\D/', '', (string) $params[ $n . '__cc' ] ) : $f['country'];
				$v  = '+' . ( $cc ? $cc : $f['country'] ) . ' ' . preg_replace( '/[^\d]/', '', ltrim( (string) $v, '0' ) );
			}
			$values[ $n ] = is_array( $v ) ? array_map( 'sanitize_text_field', $v ) : ( 'textarea' === $f['type'] ? sanitize_textarea_field( (string) $v ) : sanitize_text_field( (string) $v ) );
		}
		$files  = $req->get_file_params();
		$errors = array();
		$shown  = array();
		foreach ( $fields as $f ) {
			if ( ! DBSEF_Fields::visible( $f, $by_id, $values ) ) {
				continue;
			}
			$shown[] = $f;
			$n       = DBSEF_Fields::input_name( $f );
			if ( 'file' === $f['type'] ) {
				$has = ! empty( $files[ $n ]['name'] ) && ( is_array( $files[ $n ]['name'] ) ? array_filter( $files[ $n ]['name'] ) : true );
				if ( $f['required'] && ! $has ) {
					$errors[ $f['id'] ] = __( 'Please add a file', 'dbs-easy-forms' );
				}
				continue;
			}
			$e = self::check( $f, $values[ $n ] );
			if ( $e ) {
				$errors[ $f['id'] ] = $e;
			}
		}
		if ( $errors ) {
			return self::fail( __( 'Please check the highlighted fields.', 'dbs-easy-forms' ), 422, $errors );
		}

		// ── Files ──
		$uploads = array();
		foreach ( $shown as $f ) {
			$n = DBSEF_Fields::input_name( $f );
			if ( 'file' !== $f['type'] || empty( $files[ $n ] ) ) {
				continue;
			}
			// An empty file box is still posted by browsers (no name, "no file" error): nothing to save
			$names = (array) $files[ $n ]['name'];
			if ( ! array_filter( $names, 'strlen' ) ) {
				continue;
			}
			$r = self::upload( $f, $files[ $n ] );
			if ( is_wp_error( $r ) ) {
				return self::fail( $r->get_error_message(), 422, array( $f['id'] => $r->get_error_message() ) );
			}
			$uploads[ $n ]  = $r;
			$values[ $n ]   = implode( ', ', $r );
		}

		// ── What people see (entry) and what the CRM gets ──
		$pairs   = array();
		$payload = array( 'custom' => array() );
		foreach ( $shown as $f ) {
			$n   = DBSEF_Fields::input_name( $f );
			$val = DBSEF_Fields::value_of( $f, $values );
			if ( '' === $val ) {
				continue;
			}
			$label   = $f['label'] ? $f['label'] : $n;
			$pairs[] = array( $label, $val );
			$to      = $f['crm'];
			if ( 'none' === $to ) {
				continue;
			}
			if ( 0 === strpos( $to, 'custom:' ) ) {
				$payload['custom'][ substr( $to, 7 ) ] = $val;
			} elseif ( '' !== $to ) {
				$payload[ $to ] = isset( $payload[ $to ] ) && 'message' === $to ? $payload[ $to ] . "\n" . $label . ': ' . $val : $val;
			} else {
				$payload[ self::extra_key( $label, $payload ) ] = $val;
			}
		}
		if ( ! $payload['custom'] ) {
			unset( $payload['custom'] );
		}
		$track = isset( $params['_dbsef_track'] ) ? json_decode( (string) $params['_dbsef_track'], true ) : array();
		foreach ( self::TRACK_KEYS as $k ) {
			if ( ! empty( $track[ $k ] ) && is_scalar( $track[ $k ] ) && ! isset( $payload[ $k ] ) ) {
				$payload[ $k ] = mb_substr( sanitize_text_field( (string) $track[ $k ] ), 0, 2000 );
			}
		}
		$payload['form_name']  = $s['crm']['formName'] ? $s['crm']['formName'] : $form['title'];
		$payload['client_ip']  = $ip;
		$payload['user_agent'] = isset( $_SERVER['HTTP_USER_AGENT'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ), 0, 400 ) : '';
		foreach ( array( 'tags' => 'tags', 'stage' => 'stage', 'assignTo' => 'assign_to' ) as $from => $to ) {
			if ( '' !== $s['crm'][ $from ] ) {
				$payload[ $to ] = $s['crm'][ $from ];
			}
		}
		$payload = apply_filters( 'dbsef_crm_payload', $payload, $form, $values );
		$page    = isset( $track['page_url'] ) ? esc_url_raw( (string) $track['page_url'] ) : ( isset( $track['landing_page'] ) ? esc_url_raw( (string) $track['landing_page'] ) : '' );

		$to_crm   = $s['crm']['enabled'] && DBSEF_CRM::configured();
		$entry_id = DBSEF_Entries::add( $form['id'], $pairs, $to_crm ? $payload : null, $to_crm ? 'pending' : 'off', $ip, $page );
		$sent     = $to_crm ? DBSEF_Entries::send( $entry_id ) : false;
		if ( ! $s['saveEntries'] && ( $sent || ! $to_crm ) ) {
			global $wpdb;
			$wpdb->delete( DBSEF_Entries::table(), array( 'id' => $entry_id ) );
		}
		self::notify( $form, $pairs, $page, $sent, $to_crm );
		do_action( 'dbsef_submitted', $form, $pairs, $payload, $entry_id );
		return rest_ensure_response( $ok );
	}

	/** The key an unmapped answer is sent under (its label, made safe), kept as an extra detail on the lead. */
	private static function extra_key( $label, $payload ) {
		$k = sanitize_title( $label );
		$k = '' !== $k ? str_replace( '-', '_', $k ) : 'field';
		$base = $k;
		for ( $i = 2; isset( $payload[ $k ] ); $i++ ) {
			$k = $base . '_' . $i;
		}
		return $k;
	}

	private static function check( $f, $v ) {
		$empty = is_array( $v ) ? ! array_filter( $v, 'strlen' ) : '' === trim( (string) $v );
		if ( $empty ) {
			return $f['required'] ? __( 'Please fill this in', 'dbs-easy-forms' ) : '';
		}
		switch ( $f['type'] ) {
			case 'email':
				return is_email( $v ) ? '' : __( 'Enter a valid email address', 'dbs-easy-forms' );
			case 'phone':
				$digits = preg_replace( '/\D/', '', $v );
				$ok     = 0 === strpos( $v, '+91 ' ) ? (bool) preg_match( '/^91[6-9]\d{9}$/', $digits ) : strlen( $digits ) >= 8 && strlen( $digits ) <= 15;
				return $ok ? '' : __( 'Enter a valid phone number', 'dbs-easy-forms' );
			case 'url':
				return wp_http_validate_url( preg_match( '#^https?://#i', $v ) ? $v : 'https://' . $v ) ? '' : __( 'Enter a valid web address', 'dbs-easy-forms' );
			case 'number':
				if ( ! is_numeric( $v ) || ( '' !== $f['min'] && $v < $f['min'] ) || ( '' !== $f['max'] && $v > $f['max'] ) ) {
					return __( 'Enter a number in range', 'dbs-easy-forms' );
				}
				return '';
			case 'date':
				return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v ) ? '' : __( 'Enter a valid date', 'dbs-easy-forms' );
			case 'select':
			case 'radio':
			case 'checkbox':
				$allowed = wp_list_pluck( $f['options'], 'value' );
				foreach ( (array) $v as $one ) {
					if ( '' !== $one && ! in_array( $one, $allowed, true ) ) {
						return __( 'Pick one of the choices', 'dbs-easy-forms' );
					}
				}
				return '';
			case 'rating':
				return ( (int) $v >= 1 && (int) $v <= (int) $f['max'] ) ? '' : __( 'Pick a rating', 'dbs-easy-forms' );
		}
		return '';
	}

	/** Saves uploads under uploads/dbs-easy-forms with unguessable names; returns their links. */
	private static function upload( $f, $file ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		$list = array();
		if ( is_array( $file['name'] ) ) {
			foreach ( $file['name'] as $i => $nm ) {
				if ( '' !== $nm ) {
					$list[] = array( 'name' => $nm, 'type' => $file['type'][ $i ], 'tmp_name' => $file['tmp_name'][ $i ], 'error' => $file['error'][ $i ], 'size' => $file['size'][ $i ] );
				}
			}
		} elseif ( '' !== $file['name'] ) {
			$list[] = $file;
		}
		$allowed = array_filter( array_map( function ( $x ) { return strtolower( ltrim( trim( $x ), '.' ) ); }, explode( ',', $f['accept'] ) ) );
		$urls    = array();
		$dir     = function ( $d ) {
			$d['subdir'] = '/dbs-easy-forms' . $d['subdir'];
			$d['path']   = $d['basedir'] . $d['subdir'];
			$d['url']    = $d['baseurl'] . $d['subdir'];
			return $d;
		};
		foreach ( array_slice( $list, 0, 10 ) as $one ) {
			if ( UPLOAD_ERR_OK !== (int) $one['error'] ) {
				return new WP_Error( 'dbsef_upload', __( 'The file didn’t upload. Please try again.', 'dbs-easy-forms' ) );
			}
			if ( $one['size'] > $f['maxsize'] * MB_IN_BYTES ) {
				/* translators: %d: megabytes */
				return new WP_Error( 'dbsef_big', sprintf( __( 'Files can be up to %d MB', 'dbs-easy-forms' ), $f['maxsize'] ) );
			}
			$ext = strtolower( pathinfo( $one['name'], PATHINFO_EXTENSION ) );
			if ( $allowed && ! in_array( $ext, $allowed, true ) ) {
				return new WP_Error( 'dbsef_type', __( 'That type of file isn’t allowed here', 'dbs-easy-forms' ) );
			}
			$one['name'] = wp_generate_password( 12, false ) . '-' . sanitize_file_name( $one['name'] );
			add_filter( 'upload_dir', $dir );
			$r = wp_handle_upload( $one, array( 'test_form' => false ) );
			remove_filter( 'upload_dir', $dir );
			if ( isset( $r['error'] ) ) {
				return new WP_Error( 'dbsef_upload', $r['error'] );
			}
			$urls[] = $r['url'];
		}
		return $urls;
	}

	private static function captcha( $kind, $token, $ip ) {
		$o = DBSEF_Settings::get();
		if ( 'turnstile' === $kind && $o['turnstile_secret'] && $o['turnstile_site'] ) {
			$r = wp_remote_post( 'https://challenges.cloudflare.com/turnstile/v0/siteverify', array( 'timeout' => 10, 'body' => array( 'secret' => $o['turnstile_secret'], 'response' => $token, 'remoteip' => $ip ) ) );
			$j = is_wp_error( $r ) ? null : json_decode( wp_remote_retrieve_body( $r ), true );
			return ! empty( $j['success'] ) ? true : __( 'Please complete the check that you’re not a robot.', 'dbs-easy-forms' );
		}
		if ( 'recaptcha' === $kind && $o['recaptcha_secret'] && $o['recaptcha_site'] ) {
			$r = wp_remote_post( 'https://www.google.com/recaptcha/api/siteverify', array( 'timeout' => 10, 'body' => array( 'secret' => $o['recaptcha_secret'], 'response' => $token, 'remoteip' => $ip ) ) );
			$j = is_wp_error( $r ) ? null : json_decode( wp_remote_retrieve_body( $r ), true );
			return ! empty( $j['success'] ) && ( ! isset( $j['score'] ) || $j['score'] >= (float) apply_filters( 'dbsef_recaptcha_score', 0.5 ) ) ? true : __( 'We couldn’t confirm you’re not a robot. Please try again.', 'dbs-easy-forms' );
		}
		return true;
	}

	private static function notify( $form, $pairs, $page, $sent, $to_crm ) {
		$n = $form['design']['settings']['notify'];
		if ( ! $n['enabled'] ) {
			return;
		}
		$to = $n['to'] ? $n['to'] : ( DBSEF_Settings::get( 'notify_to' ) ? DBSEF_Settings::get( 'notify_to' ) : get_option( 'admin_email' ) );
		/* translators: %s: form name */
		$subject = $n['subject'] ? $n['subject'] : sprintf( __( 'New entry: %s', 'dbs-easy-forms' ), $form['title'] );
		$rows    = '';
		$reply   = '';
		foreach ( $pairs as $p ) {
			$rows .= '<tr><th style="text-align:left;padding:6px 12px 6px 0;vertical-align:top;color:#555">' . esc_html( $p[0] ) . '</th><td style="padding:6px 0">' . nl2br( esc_html( $p[1] ) ) . '</td></tr>';
			if ( ! $reply && is_email( $p[1] ) ) {
				$reply = $p[1];
			}
		}
		$crm  = $to_crm ? ( $sent ? __( 'Added to the CRM.', 'dbs-easy-forms' ) : __( 'Not in the CRM yet: it will be sent again automatically.', 'dbs-easy-forms' ) ) : '';
		$body = '<table style="font:14px/1.5 sans-serif">' . $rows . '</table>' . ( $page ? '<p style="color:#777;font:12px sans-serif">' . esc_html( $page ) . '</p>' : '' ) . ( $crm ? '<p style="color:#777;font:12px sans-serif">' . esc_html( $crm ) . '</p>' : '' );
		$h    = array( 'Content-Type: text/html; charset=UTF-8' );
		if ( $reply ) {
			$h[] = 'Reply-To: ' . $reply;
		}
		wp_mail( $to, $subject, $body, $h );
	}
}
