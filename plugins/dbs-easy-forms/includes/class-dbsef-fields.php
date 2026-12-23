<?php
/**
 * The form design: field types, cleaning a design that comes from the builder or the CRM, and the show/hide rules.
 *
 * A design is the same JSON everywhere (here, in the CRM, in the browser):
 * { v: 1, fields: [ { id, type, label, … } ], settings: { … } }
 */

defined( 'ABSPATH' ) || exit;

class DBSEF_Fields {

	/** Field types: label for the builder, and whether it holds a value someone types or picks. */
	public static function types() {
		return array(
			'text'     => array( 'label' => __( 'Short text', 'dbs-easy-forms' ), 'input' => true ),
			'name'     => array( 'label' => __( 'Full name', 'dbs-easy-forms' ), 'input' => true ),
			'email'    => array( 'label' => __( 'Email', 'dbs-easy-forms' ), 'input' => true ),
			'phone'    => array( 'label' => __( 'Phone / WhatsApp', 'dbs-easy-forms' ), 'input' => true ),
			'textarea' => array( 'label' => __( 'Paragraph', 'dbs-easy-forms' ), 'input' => true ),
			'number'   => array( 'label' => __( 'Number', 'dbs-easy-forms' ), 'input' => true ),
			'select'   => array( 'label' => __( 'Dropdown', 'dbs-easy-forms' ), 'input' => true, 'options' => true ),
			'radio'    => array( 'label' => __( 'Choice (one)', 'dbs-easy-forms' ), 'input' => true, 'options' => true ),
			'checkbox' => array( 'label' => __( 'Checkboxes (many)', 'dbs-easy-forms' ), 'input' => true, 'options' => true ),
			'date'     => array( 'label' => __( 'Date', 'dbs-easy-forms' ), 'input' => true ),
			'time'     => array( 'label' => __( 'Time', 'dbs-easy-forms' ), 'input' => true ),
			'url'      => array( 'label' => __( 'Website link', 'dbs-easy-forms' ), 'input' => true ),
			'rating'   => array( 'label' => __( 'Rating (stars)', 'dbs-easy-forms' ), 'input' => true ),
			'file'     => array( 'label' => __( 'File upload', 'dbs-easy-forms' ), 'input' => true ),
			'consent'  => array( 'label' => __( 'Consent tick', 'dbs-easy-forms' ), 'input' => true ),
			'hidden'   => array( 'label' => __( 'Hidden value', 'dbs-easy-forms' ), 'input' => true ),
			'heading'  => array( 'label' => __( 'Heading / text', 'dbs-easy-forms' ), 'input' => false ),
			'step'     => array( 'label' => __( 'New step (page)', 'dbs-easy-forms' ), 'input' => false ),
		);
	}

	/** Where a field's answer goes in the CRM. Custom CRM fields are "custom:<key>"; "extra" keeps it on the lead as an extra detail. */
	public static function crm_targets() {
		return array(
			''           => __( 'Extra detail on the lead', 'dbs-easy-forms' ),
			'name'       => __( 'Name', 'dbs-easy-forms' ),
			'first_name' => __( 'First name', 'dbs-easy-forms' ),
			'last_name'  => __( 'Last name', 'dbs-easy-forms' ),
			'email'      => __( 'Email', 'dbs-easy-forms' ),
			'phone'      => __( 'Phone', 'dbs-easy-forms' ),
			'company'    => __( 'Company', 'dbs-easy-forms' ),
			'message'    => __( 'Message / notes', 'dbs-easy-forms' ),
			'value'      => __( 'Deal value', 'dbs-easy-forms' ),
			'address'    => __( 'Address', 'dbs-easy-forms' ),
			'city'       => __( 'City', 'dbs-easy-forms' ),
			'state'      => __( 'State', 'dbs-easy-forms' ),
			'zip'        => __( 'PIN / ZIP code', 'dbs-easy-forms' ),
			'country'    => __( 'Country', 'dbs-easy-forms' ),
			'none'       => __( 'Don’t send to the CRM', 'dbs-easy-forms' ),
		);
	}

	/** A new form: name, phone, email, message. */
	public static function starter() {
		return array(
			'v'        => 1,
			'fields'   => array(
				array( 'id' => 'f1', 'type' => 'name', 'label' => 'Your name', 'required' => true, 'crm' => 'name', 'width' => 'half' ),
				array( 'id' => 'f2', 'type' => 'phone', 'label' => 'Phone / WhatsApp', 'required' => true, 'crm' => 'phone', 'width' => 'half', 'country' => '91' ),
				array( 'id' => 'f3', 'type' => 'email', 'label' => 'Email', 'crm' => 'email' ),
				array( 'id' => 'f4', 'type' => 'textarea', 'label' => 'How can we help?', 'crm' => 'message' ),
			),
			'settings' => self::default_settings(),
		);
	}

	public static function default_settings() {
		return array(
			'submitText'     => 'Send',
			'nextText'       => 'Next',
			'backText'       => 'Back',
			'successMessage' => 'Thank you! We’ll get back to you shortly.',
			'redirectUrl'    => '',
			'accent'         => '',
			'style'          => 'modern',
			'notify'         => array( 'enabled' => false, 'to' => '', 'subject' => '' ),
			'crm'            => array( 'enabled' => true, 'formName' => '', 'tags' => '', 'stage' => '', 'assignTo' => '' ),
			'spam'           => array( 'honeypot' => true, 'minSeconds' => 3, 'captcha' => 'none' ),
			'saveEntries'    => true,
			'progress'       => true,
		);
	}

	/** Clean a design from anywhere (builder, CRM, import): only known keys, sane sizes. */
	public static function clean_design( $raw ) {
		$raw    = is_array( $raw ) ? $raw : array();
		$types  = self::types();
		$fields = array();
		$ids    = array();
		$src    = isset( $raw['fields'] ) && is_array( $raw['fields'] ) ? array_slice( $raw['fields'], 0, 150 ) : array();
		foreach ( $src as $f ) {
			if ( ! is_array( $f ) || empty( $f['type'] ) || ! isset( $types[ $f['type'] ] ) ) {
				continue;
			}
			$id = isset( $f['id'] ) ? preg_replace( '/[^a-z0-9_]/i', '', (string) $f['id'] ) : '';
			if ( '' === $id || isset( $ids[ $id ] ) ) {
				$id = 'f' . substr( md5( wp_json_encode( $f ) . count( $fields ) ), 0, 8 );
			}
			$ids[ $id ] = true;
			$out        = array(
				'id'          => $id,
				'type'        => $f['type'],
				'label'       => self::text( $f, 'label', 300 ),
				'key'         => sanitize_key( isset( $f['key'] ) ? $f['key'] : '' ),
				'placeholder' => self::text( $f, 'placeholder', 200 ),
				'help'        => self::text( $f, 'help', 500 ),
				'required'    => ! empty( $f['required'] ),
				'width'       => in_array( isset( $f['width'] ) ? $f['width'] : '', array( 'half', 'third' ), true ) ? $f['width'] : 'full',
				'default'     => self::text( $f, 'default', 500 ),
				'crm'         => self::crm_key( isset( $f['crm'] ) ? $f['crm'] : '' ),
			);
			if ( ! empty( $types[ $f['type'] ]['options'] ) ) {
				$opts = array();
				foreach ( ( isset( $f['options'] ) && is_array( $f['options'] ) ? array_slice( $f['options'], 0, 100 ) : array() ) as $o ) {
					$label = is_array( $o ) ? ( isset( $o['label'] ) ? $o['label'] : '' ) : $o;
					$value = is_array( $o ) && isset( $o['value'] ) && '' !== $o['value'] ? $o['value'] : $label;
					$label = sanitize_text_field( (string) $label );
					if ( '' !== $label ) {
						$opts[] = array( 'label' => $label, 'value' => sanitize_text_field( (string) $value ) );
					}
				}
				$out['options'] = $opts;
			}
			switch ( $f['type'] ) {
				case 'phone':
					$out['country'] = preg_replace( '/\D/', '', isset( $f['country'] ) ? (string) $f['country'] : '91' );
					$out['country'] = '' === $out['country'] ? '91' : substr( $out['country'], 0, 4 );
					break;
				case 'number':
					$out['min']  = isset( $f['min'] ) && '' !== $f['min'] ? (float) $f['min'] : '';
					$out['max']  = isset( $f['max'] ) && '' !== $f['max'] ? (float) $f['max'] : '';
					$out['step'] = isset( $f['step'] ) && '' !== $f['step'] ? (float) $f['step'] : '';
					break;
				case 'text':
				case 'textarea':
					$out['maxlength'] = isset( $f['maxlength'] ) ? min( 10000, absint( $f['maxlength'] ) ) : 0;
					break;
				case 'file':
					$out['accept']   = sanitize_text_field( isset( $f['accept'] ) ? (string) $f['accept'] : '.pdf,.jpg,.jpeg,.png,.doc,.docx' );
					$out['maxsize']  = isset( $f['maxsize'] ) ? max( 1, min( 50, absint( $f['maxsize'] ) ) ) : 5;
					$out['multiple'] = ! empty( $f['multiple'] );
					break;
				case 'rating':
					$out['max'] = isset( $f['max'] ) ? max( 3, min( 10, absint( $f['max'] ) ) ) : 5;
					break;
				case 'consent':
					$out['text'] = wp_kses_post( isset( $f['text'] ) ? (string) $f['text'] : '' );
					break;
				case 'heading':
					$out['html'] = wp_kses_post( isset( $f['html'] ) ? (string) $f['html'] : '' );
					break;
				case 'hidden':
					// Fixed text, or {page_url}, {page_title}, {referrer}, {query:name}, {user_email}, {date}
					$out['default'] = self::text( $f, 'default', 500 );
					break;
			}
			$out['conditions'] = self::clean_conditions( isset( $f['conditions'] ) ? $f['conditions'] : null );
			$fields[]          = $out;
		}
		$s   = isset( $raw['settings'] ) && is_array( $raw['settings'] ) ? $raw['settings'] : array();
		$def = self::default_settings();
		$set = array(
			'submitText'     => self::text( $s, 'submitText', 60, $def['submitText'] ),
			'nextText'       => self::text( $s, 'nextText', 40, $def['nextText'] ),
			'backText'       => self::text( $s, 'backText', 40, $def['backText'] ),
			'successMessage' => wp_kses_post( isset( $s['successMessage'] ) ? (string) $s['successMessage'] : $def['successMessage'] ),
			'redirectUrl'    => esc_url_raw( isset( $s['redirectUrl'] ) ? (string) $s['redirectUrl'] : '' ),
			'accent'         => sanitize_hex_color( isset( $s['accent'] ) ? (string) $s['accent'] : '' ) ?: '',
			'style'          => in_array( isset( $s['style'] ) ? $s['style'] : '', array( 'modern', 'theme' ), true ) ? $s['style'] : 'modern',
			'saveEntries'    => ! isset( $s['saveEntries'] ) || ! empty( $s['saveEntries'] ),
			'progress'       => ! isset( $s['progress'] ) || ! empty( $s['progress'] ),
		);
		$n             = isset( $s['notify'] ) && is_array( $s['notify'] ) ? $s['notify'] : array();
		$set['notify'] = array(
			'enabled' => ! empty( $n['enabled'] ),
			'to'      => implode( ', ', array_filter( array_map( 'sanitize_email', array_map( 'trim', explode( ',', isset( $n['to'] ) ? (string) $n['to'] : '' ) ) ) ) ),
			'subject' => self::text( $n, 'subject', 200 ),
		);
		$c          = isset( $s['crm'] ) && is_array( $s['crm'] ) ? $s['crm'] : array();
		$set['crm'] = array(
			'enabled'  => ! isset( $c['enabled'] ) || ! empty( $c['enabled'] ),
			'formName' => self::text( $c, 'formName', 120 ),
			'tags'     => self::text( $c, 'tags', 300 ),
			'stage'    => self::text( $c, 'stage', 120 ),
			'assignTo' => self::text( $c, 'assignTo', 120 ),
		);
		$p           = isset( $s['spam'] ) && is_array( $s['spam'] ) ? $s['spam'] : array();
		$set['spam'] = array(
			'honeypot'   => ! isset( $p['honeypot'] ) || ! empty( $p['honeypot'] ),
			'minSeconds' => isset( $p['minSeconds'] ) ? min( 60, absint( $p['minSeconds'] ) ) : 3,
			'captcha'    => in_array( isset( $p['captcha'] ) ? $p['captcha'] : '', array( 'turnstile', 'recaptcha' ), true ) ? $p['captcha'] : 'none',
		);
		return array( 'v' => 1, 'fields' => $fields, 'settings' => $set );
	}

	private static function text( $arr, $key, $max, $fallback = '' ) {
		$v = isset( $arr[ $key ] ) ? sanitize_text_field( (string) $arr[ $key ] ) : $fallback;
		return mb_substr( $v, 0, $max );
	}

	private static function crm_key( $v ) {
		$v = (string) $v;
		if ( 0 === strpos( $v, 'custom:' ) ) {
			$k = sanitize_key( substr( $v, 7 ) );
			return '' === $k ? '' : 'custom:' . $k;
		}
		return array_key_exists( $v, self::crm_targets() ) ? $v : '';
	}

	private static function clean_conditions( $c ) {
		if ( ! is_array( $c ) || empty( $c['rules'] ) || ! is_array( $c['rules'] ) ) {
			return null;
		}
		$ops   = array( 'is', 'is_not', 'contains', 'not_contains', 'empty', 'not_empty', 'gt', 'lt' );
		$rules = array();
		foreach ( array_slice( $c['rules'], 0, 10 ) as $r ) {
			if ( ! is_array( $r ) || empty( $r['field'] ) || ! in_array( isset( $r['op'] ) ? $r['op'] : '', $ops, true ) ) {
				continue;
			}
			$rules[] = array(
				'field' => preg_replace( '/[^a-z0-9_]/i', '', (string) $r['field'] ),
				'op'    => $r['op'],
				'value' => sanitize_text_field( isset( $r['value'] ) ? (string) $r['value'] : '' ),
			);
		}
		if ( ! $rules ) {
			return null;
		}
		return array(
			'action' => isset( $c['action'] ) && 'hide' === $c['action'] ? 'hide' : 'show',
			'match'  => isset( $c['match'] ) && 'any' === $c['match'] ? 'any' : 'all',
			'rules'  => $rules,
		);
	}

	/** The name a field's value is posted under (its own key, else its id). */
	public static function input_name( $f ) {
		return '' !== $f['key'] ? $f['key'] : $f['id'];
	}

	/**
	 * Is the field shown, given the answers? Same rules as the browser (assets/form.js), checked again on the server
	 * so hidden fields are never required and never sent.
	 */
	public static function visible( $field, $fields_by_id, $values, $depth = 0 ) {
		$c = isset( $field['conditions'] ) ? $field['conditions'] : null;
		if ( ! $c || $depth > 10 ) {
			return true;
		}
		$hits = array();
		foreach ( $c['rules'] as $r ) {
			$other = isset( $fields_by_id[ $r['field'] ] ) ? $fields_by_id[ $r['field'] ] : null;
			if ( ! $other ) {
				$hits[] = false;
				continue;
			}
			// A rule on a hidden field counts as empty
			$val    = self::visible( $other, $fields_by_id, $values, $depth + 1 ) ? self::value_of( $other, $values ) : '';
			$hits[] = self::test( $val, $r['op'], $r['value'] );
		}
		$ok = 'any' === $c['match'] ? in_array( true, $hits, true ) : ! in_array( false, $hits, true );
		return 'show' === $c['action'] ? $ok : ! $ok;
	}

	public static function value_of( $f, $values ) {
		$v = isset( $values[ self::input_name( $f ) ] ) ? $values[ self::input_name( $f ) ] : '';
		return is_array( $v ) ? implode( ', ', array_map( 'strval', $v ) ) : (string) $v;
	}

	private static function test( $val, $op, $want ) {
		$v = strtolower( trim( $val ) );
		$w = strtolower( trim( $want ) );
		switch ( $op ) {
			case 'is':
				return in_array( $w, array_map( 'trim', explode( ',', $v ) ), true ) || $v === $w;
			case 'is_not':
				return ! ( in_array( $w, array_map( 'trim', explode( ',', $v ) ), true ) || $v === $w );
			case 'contains':
				return '' !== $w && false !== strpos( $v, $w );
			case 'not_contains':
				return '' === $w || false === strpos( $v, $w );
			case 'empty':
				return '' === $v;
			case 'not_empty':
				return '' !== $v;
			case 'gt':
				return '' !== $v && (float) $v > (float) $w;
			case 'lt':
				return '' !== $v && (float) $v < (float) $w;
		}
		return false;
	}
}
