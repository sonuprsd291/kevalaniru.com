<?php
/** Talks to DBS Easy CRM: connection check, its fields, sending a lead, and form designs saved there. */

defined( 'ABSPATH' ) || exit;

class DBSEF_CRM {

	public static function configured() {
		$s = DBSEF_Settings::get();
		return '' !== $s['crm_url'] && '' !== $s['api_key'];
	}

	private static function request( $method, $path, $body = null, $timeout = 15 ) {
		$s = DBSEF_Settings::get();
		if ( ! self::configured() ) {
			return new WP_Error( 'dbsef_not_connected', __( 'Add the CRM address and API key in Forms → Settings.', 'dbs-easy-forms' ) );
		}
		$args = array(
			'method'  => $method,
			'timeout' => $timeout,
			'headers' => array(
				'X-CRM-Key'    => $s['api_key'],
				'Accept'       => 'application/json',
				'Content-Type' => 'application/json',
				'User-Agent'   => 'DBS-Easy-Forms/' . DBSEF_VERSION . '; ' . home_url(),
			),
		);
		if ( null !== $body ) {
			$args['body'] = wp_json_encode( $body );
		}
		$res = wp_remote_request( $s['crm_url'] . $path, $args );
		if ( is_wp_error( $res ) ) {
			return $res;
		}
		$code = wp_remote_retrieve_response_code( $res );
		$json = json_decode( wp_remote_retrieve_body( $res ), true );
		if ( $code < 200 || $code >= 300 ) {
			$msg = is_array( $json ) && ! empty( $json['error'] ) ? $json['error'] : sprintf( 'The CRM answered %d', $code );
			return new WP_Error( 'dbsef_crm_' . $code, $msg, array( 'status' => $code ) );
		}
		return is_array( $json ) ? $json : array();
	}

	/**
	 * The CRM's name, custom fields, stages and team (for mapping and routing). Cached for 12 hours;
	 * $refresh = true asks the CRM again, false never calls it (cache only).
	 */
	public static function meta( $refresh = null ) {
		$cached = get_transient( 'dbsef_crm_meta' );
		if ( false === $refresh || ( null === $refresh && is_array( $cached ) ) ) {
			return is_array( $cached ) ? $cached : null;
		}
		$r = self::request( 'GET', '/api/leads/inbound' );
		if ( is_wp_error( $r ) ) {
			return $r;
		}
		$meta = array(
			'brand'        => isset( $r['brand'] ) ? sanitize_text_field( $r['brand'] ) : 'CRM',
			'customFields' => array(),
			'stages'       => array(),
			'team'         => array(),
			'formsApi'     => ! empty( $r['formsApi'] ),
		);
		foreach ( ( isset( $r['customFields'] ) && is_array( $r['customFields'] ) ? $r['customFields'] : array() ) as $f ) {
			if ( ! empty( $f['key'] ) ) {
				$meta['customFields'][] = array(
					'key'     => sanitize_key( $f['key'] ),
					'label'   => sanitize_text_field( isset( $f['label'] ) ? $f['label'] : $f['key'] ),
					'type'    => sanitize_key( isset( $f['type'] ) ? $f['type'] : 'text' ),
					'options' => isset( $f['options'] ) && is_array( $f['options'] ) ? array_map( 'sanitize_text_field', $f['options'] ) : array(),
				);
			}
		}
		foreach ( array( 'stages', 'team' ) as $k ) {
			foreach ( ( isset( $r[ $k ] ) && is_array( $r[ $k ] ) ? $r[ $k ] : array() ) as $x ) {
				if ( ! empty( $x['id'] ) ) {
					$meta[ $k ][] = array( 'id' => sanitize_text_field( $x['id'] ), 'name' => sanitize_text_field( isset( $x['name'] ) ? $x['name'] : $x['id'] ) );
				}
			}
		}
		set_transient( 'dbsef_crm_meta', $meta, 12 * HOUR_IN_SECONDS );
		return $meta;
	}

	/** Send one lead. Returns the CRM's lead id, or WP_Error (the entry is then retried later). */
	public static function send_lead( array $payload ) {
		$r = self::request( 'POST', '/api/leads/inbound', $payload, 20 );
		if ( is_wp_error( $r ) ) {
			return $r;
		}
		return isset( $r['id'] ) ? (string) $r['id'] : 'ok';
	}

	// ── Form designs saved in the CRM (shared between sites and the CRM) ──

	public static function list_forms() {
		$r = self::request( 'GET', '/api/leads/inbound/forms' );
		return is_wp_error( $r ) ? $r : ( isset( $r['forms'] ) && is_array( $r['forms'] ) ? $r['forms'] : array() );
	}

	public static function get_form( $id ) {
		$r = self::request( 'GET', '/api/leads/inbound/forms?id=' . rawurlencode( $id ) );
		return is_wp_error( $r ) ? $r : ( isset( $r['form'] ) ? $r['form'] : new WP_Error( 'dbsef_missing', __( 'Form not found in the CRM', 'dbs-easy-forms' ) ) );
	}

	public static function put_form( $id, $name, $design, $version ) {
		$body = array( 'name' => $name, 'design' => $design, 'from' => wp_parse_url( home_url(), PHP_URL_HOST ) );
		if ( $id ) {
			$body['id'] = $id;
		}
		if ( $version ) {
			$body['version'] = (int) $version;
		}
		$r = self::request( 'PUT', '/api/leads/inbound/forms', $body );
		return is_wp_error( $r ) ? $r : $r['form'];
	}
}
