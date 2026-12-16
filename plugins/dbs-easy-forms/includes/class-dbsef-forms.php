<?php
/**
 * Forms are stored as a private post type holding the design JSON. Forms linked to the CRM remember the CRM's id and
 * version, so "Save to CRM" updates the same form and never overwrites someone else's newer change by accident.
 * Also: the REST routes the builder uses (admins only).
 */

defined( 'ABSPATH' ) || exit;

class DBSEF_Forms {

	const CPT = 'dbsef_form';

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_type' ) );
		add_action( 'rest_api_init', array( __CLASS__, 'routes' ) );
	}

	public static function register_type() {
		register_post_type(
			self::CPT,
			array(
				'label'           => __( 'Forms', 'dbs-easy-forms' ),
				'public'          => false,
				'show_ui'         => false,
				'show_in_rest'    => false,
				'supports'        => array( 'title' ),
				'capability_type' => 'page',
				'map_meta_cap'    => true,
			)
		);
	}

	/** @return array|null { id, title, design, crmId, crmVersion, updated } */
	public static function get( $id ) {
		$p = get_post( (int) $id );
		if ( ! $p || self::CPT !== $p->post_type || 'trash' === $p->post_status ) {
			return null;
		}
		$design = json_decode( (string) get_post_meta( $p->ID, '_dbsef_design', true ), true );
		return array(
			'id'         => $p->ID,
			'title'      => $p->post_title,
			'design'     => DBSEF_Fields::clean_design( is_array( $design ) ? $design : DBSEF_Fields::starter() ),
			'crmId'      => (string) get_post_meta( $p->ID, '_dbsef_crm_id', true ),
			'crmVersion' => (int) get_post_meta( $p->ID, '_dbsef_crm_version', true ),
			'updated'    => $p->post_modified_gmt,
		);
	}

	public static function all() {
		$ids = get_posts( array( 'post_type' => self::CPT, 'post_status' => 'publish', 'numberposts' => 500, 'fields' => 'ids', 'orderby' => 'title', 'order' => 'ASC' ) );
		return array_values( array_filter( array_map( array( __CLASS__, 'get' ), $ids ) ) );
	}

	/** Create (id 0) or update a form. Returns the id. */
	public static function save( $id, $title, $design, $crm = null ) {
		$title  = sanitize_text_field( $title );
		$title  = '' !== $title ? $title : __( 'Untitled form', 'dbs-easy-forms' );
		$design = DBSEF_Fields::clean_design( $design );
		$args   = array( 'post_type' => self::CPT, 'post_title' => $title, 'post_status' => 'publish' );
		if ( $id ) {
			$args['ID'] = (int) $id;
			$id         = wp_update_post( $args, true );
		} else {
			$id = wp_insert_post( $args, true );
		}
		if ( is_wp_error( $id ) ) {
			return $id;
		}
		update_post_meta( $id, '_dbsef_design', wp_slash( wp_json_encode( $design ) ) );
		if ( is_array( $crm ) ) {
			update_post_meta( $id, '_dbsef_crm_id', sanitize_text_field( $crm['id'] ) );
			update_post_meta( $id, '_dbsef_crm_version', (int) $crm['version'] );
		}
		return (int) $id;
	}

	// ── Builder routes ──────────────────────────────────────────────────────

	public static function can_manage() {
		return current_user_can( 'manage_options' );
	}

	public static function routes() {
		$ns = 'dbs-easy-forms/v1';
		register_rest_route( $ns, '/forms/(?P<id>\d+)', array(
			array( 'methods' => 'GET', 'callback' => array( __CLASS__, 'rest_get' ), 'permission_callback' => array( __CLASS__, 'can_manage' ) ),
			array( 'methods' => 'POST', 'callback' => array( __CLASS__, 'rest_save' ), 'permission_callback' => array( __CLASS__, 'can_manage' ) ),
		) );
		register_rest_route( $ns, '/forms/(?P<id>\d+)/crm', array(
			array( 'methods' => 'POST', 'callback' => array( __CLASS__, 'rest_push' ), 'permission_callback' => array( __CLASS__, 'can_manage' ) ),
		) );
		register_rest_route( $ns, '/forms/(?P<id>\d+)/crm-pull', array(
			array( 'methods' => 'POST', 'callback' => array( __CLASS__, 'rest_pull' ), 'permission_callback' => array( __CLASS__, 'can_manage' ) ),
		) );
		register_rest_route( $ns, '/crm/meta', array(
			array( 'methods' => 'GET', 'callback' => array( __CLASS__, 'rest_meta' ), 'permission_callback' => array( __CLASS__, 'can_manage' ) ),
		) );
		register_rest_route( $ns, '/crm/forms', array(
			array( 'methods' => 'GET', 'callback' => array( __CLASS__, 'rest_crm_forms' ), 'permission_callback' => array( __CLASS__, 'can_manage' ) ),
			array( 'methods' => 'POST', 'callback' => array( __CLASS__, 'rest_import' ), 'permission_callback' => array( __CLASS__, 'can_manage' ) ),
		) );
	}

	private static function err( $e ) {
		$data = $e->get_error_data();
		return new WP_REST_Response( array( 'error' => $e->get_error_message() ), is_array( $data ) && ! empty( $data['status'] ) ? (int) $data['status'] : 400 );
	}

	public static function rest_get( WP_REST_Request $r ) {
		$f = self::get( $r['id'] );
		return $f ? rest_ensure_response( $f ) : new WP_REST_Response( array( 'error' => 'Form not found' ), 404 );
	}

	public static function rest_save( WP_REST_Request $r ) {
		$id = (int) $r['id'];
		if ( $id && ! self::get( $id ) ) {
			return new WP_REST_Response( array( 'error' => 'Form not found' ), 404 );
		}
		$saved = self::save( $id, (string) $r->get_param( 'title' ), $r->get_param( 'design' ) );
		return is_wp_error( $saved ) ? self::err( $saved ) : rest_ensure_response( self::get( $saved ) );
	}

	/** Save this form's design to the CRM (creates it there the first time). */
	public static function rest_push( WP_REST_Request $r ) {
		$f = self::get( $r['id'] );
		if ( ! $f ) {
			return new WP_REST_Response( array( 'error' => 'Form not found' ), 404 );
		}
		$res = DBSEF_CRM::put_form( $f['crmId'], $f['title'], $f['design'], $f['crmVersion'] );
		if ( is_wp_error( $res ) ) {
			return self::err( $res );
		}
		update_post_meta( $f['id'], '_dbsef_crm_id', sanitize_text_field( $res['id'] ) );
		update_post_meta( $f['id'], '_dbsef_crm_version', (int) $res['version'] );
		return rest_ensure_response( self::get( $f['id'] ) );
	}

	/** Replace this form with the CRM's latest version of it. */
	public static function rest_pull( WP_REST_Request $r ) {
		$f = self::get( $r['id'] );
		if ( ! $f || ! $f['crmId'] ) {
			return new WP_REST_Response( array( 'error' => 'This form isn’t linked to the CRM yet' ), 400 );
		}
		$c = DBSEF_CRM::get_form( $f['crmId'] );
		if ( is_wp_error( $c ) ) {
			return self::err( $c );
		}
		self::save( $f['id'], $c['name'], $c['design'], array( 'id' => $c['id'], 'version' => $c['version'] ) );
		return rest_ensure_response( self::get( $f['id'] ) );
	}

	public static function rest_meta( WP_REST_Request $r ) {
		$m = DBSEF_CRM::meta( (bool) $r->get_param( 'refresh' ) ? true : null );
		if ( is_wp_error( $m ) ) {
			return self::err( $m );
		}
		return rest_ensure_response( $m ? $m : array( 'brand' => '', 'customFields' => array(), 'stages' => array(), 'team' => array() ) );
	}

	/** The forms saved in the CRM, marked with the local form each is already linked to. */
	public static function rest_crm_forms() {
		$list = DBSEF_CRM::list_forms();
		if ( is_wp_error( $list ) ) {
			return self::err( $list );
		}
		$linked = array();
		foreach ( self::all() as $f ) {
			if ( $f['crmId'] ) {
				$linked[ $f['crmId'] ] = $f['id'];
			}
		}
		foreach ( $list as &$c ) {
			$c['localId'] = isset( $linked[ $c['id'] ] ) ? $linked[ $c['id'] ] : 0;
		}
		return rest_ensure_response( $list );
	}

	/** { crmId } → a local copy linked to the CRM form (or the existing linked copy, updated). */
	public static function rest_import( WP_REST_Request $r ) {
		$c = DBSEF_CRM::get_form( sanitize_text_field( (string) $r->get_param( 'crmId' ) ) );
		if ( is_wp_error( $c ) ) {
			return self::err( $c );
		}
		$local = 0;
		foreach ( self::all() as $f ) {
			if ( $f['crmId'] === $c['id'] ) {
				$local = $f['id'];
			}
		}
		$id = self::save( $local, $c['name'], $c['design'], array( 'id' => $c['id'], 'version' => $c['version'] ) );
		return is_wp_error( $id ) ? self::err( $id ) : rest_ensure_response( self::get( $id ) );
	}
}
