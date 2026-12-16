<?php
/**
 * Every submission is kept here first, then sent to the CRM. If the CRM can't be reached, the entry waits and is
 * sent again automatically (every 15 minutes, a few times over the next day), so no lead is lost.
 */

defined( 'ABSPATH' ) || exit;

class DBSEF_Entries {

	const DB_VERSION = 1;
	const MAX_TRIES  = 8;

	public static function table() {
		global $wpdb;
		return $wpdb->prefix . 'dbsef_entries';
	}

	public static function init() {
		add_filter( 'cron_schedules', array( __CLASS__, 'schedules' ) );
		add_action( 'dbsef_retry', array( __CLASS__, 'retry_due' ) );
		add_action( 'admin_post_dbsef_export', array( __CLASS__, 'export' ) );
		add_action( 'admin_post_dbsef_entry', array( __CLASS__, 'entry_action' ) );
		if ( ! wp_next_scheduled( 'dbsef_retry' ) ) {
			self::schedule();
		}
	}

	public static function schedules( $s ) {
		$s['dbsef_15min'] = array( 'interval' => 15 * MINUTE_IN_SECONDS, 'display' => 'Every 15 minutes' );
		return $s;
	}

	public static function schedule() {
		add_filter( 'cron_schedules', array( __CLASS__, 'schedules' ) );
		if ( ! wp_next_scheduled( 'dbsef_retry' ) ) {
			wp_schedule_event( time() + 300, 'dbsef_15min', 'dbsef_retry' );
		}
	}

	public static function unschedule() {
		wp_clear_scheduled_hook( 'dbsef_retry' );
	}

	public static function install() {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$t = self::table();
		dbDelta( "CREATE TABLE {$t} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			form_id bigint(20) unsigned NOT NULL,
			created_at datetime NOT NULL,
			status varchar(20) NOT NULL DEFAULT 'pending',
			data longtext NOT NULL,
			payload longtext NULL,
			crm_id varchar(64) NULL,
			error text NULL,
			attempts smallint(5) unsigned NOT NULL DEFAULT 0,
			next_try datetime NULL,
			ip varchar(64) NULL,
			page varchar(500) NULL,
			PRIMARY KEY  (id),
			KEY form_id (form_id),
			KEY status (status)
		) {$wpdb->get_charset_collate()};" );
		update_option( 'dbsef_db_version', self::DB_VERSION );
	}

	public static function maybe_upgrade() {
		if ( (int) get_option( 'dbsef_db_version' ) < self::DB_VERSION ) {
			self::install();
		}
	}

	/** @param array $data list of [label, value] pairs shown to people; $payload what goes to the CRM (null = not sent) */
	public static function add( $form_id, array $data, $payload, $status, $ip, $page ) {
		global $wpdb;
		$wpdb->insert( self::table(), array(
			'form_id'    => (int) $form_id,
			'created_at' => current_time( 'mysql', true ),
			'status'     => $status,
			'data'       => wp_json_encode( $data ),
			'payload'    => null === $payload ? null : wp_json_encode( $payload ),
			'ip'         => $ip,
			'page'       => mb_substr( (string) $page, 0, 500 ),
		) );
		return (int) $wpdb->insert_id;
	}

	public static function get( $id ) {
		global $wpdb;
		$row = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . self::table() . ' WHERE id = %d', $id ), ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		return $row ? $row : null;
	}

	/** Send one entry to the CRM now; records the result and schedules a retry if it failed. */
	public static function send( $id ) {
		global $wpdb;
		$e = self::get( $id );
		if ( ! $e || ! $e['payload'] || 'sent' === $e['status'] ) {
			return $e ? 'sent' === $e['status'] : false;
		}
		$payload = json_decode( $e['payload'], true );
		$res     = DBSEF_CRM::send_lead( is_array( $payload ) ? $payload : array() );
		$tries   = (int) $e['attempts'] + 1;
		if ( is_wp_error( $res ) ) {
			$data  = $res->get_error_data();
			$code  = is_array( $data ) && isset( $data['status'] ) ? (int) $data['status'] : 0;
			// Bad data (400) won't get better by trying again; everything else (offline, 5xx, rate limit) is retried
			$final = 400 === $code || $tries >= self::MAX_TRIES;
			$wpdb->update( self::table(), array(
				'status'   => $final ? 'failed' : 'pending',
				'error'    => mb_substr( $res->get_error_message(), 0, 500 ),
				'attempts' => $tries,
				'next_try' => $final ? null : gmdate( 'Y-m-d H:i:s', time() + min( 6 * HOUR_IN_SECONDS, 15 * MINUTE_IN_SECONDS * pow( 2, $tries - 1 ) ) ),
			), array( 'id' => $id ) );
			return false;
		}
		$wpdb->update( self::table(), array( 'status' => 'sent', 'crm_id' => mb_substr( (string) $res, 0, 64 ), 'error' => null, 'attempts' => $tries, 'next_try' => null ), array( 'id' => $id ) );
		return true;
	}

	public static function retry_due() {
		global $wpdb;
		$ids = $wpdb->get_col( $wpdb->prepare( 'SELECT id FROM ' . self::table() . " WHERE status = 'pending' AND payload IS NOT NULL AND (next_try IS NULL OR next_try <= %s) ORDER BY id LIMIT 20", current_time( 'mysql', true ) ) ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		foreach ( $ids as $id ) {
			self::send( (int) $id );
		}
	}

	public static function query( $args ) {
		global $wpdb;
		$where = array( '1=1' );
		$vals  = array();
		if ( ! empty( $args['form'] ) ) {
			$where[] = 'form_id = %d';
			$vals[]  = (int) $args['form'];
		}
		if ( ! empty( $args['status'] ) ) {
			$where[] = 'status = %s';
			$vals[]  = $args['status'];
		}
		if ( ! empty( $args['q'] ) ) {
			$where[] = 'data LIKE %s';
			$vals[]  = '%' . $wpdb->esc_like( $args['q'] ) . '%';
		}
		$sql   = 'FROM ' . self::table() . ' WHERE ' . implode( ' AND ', $where );
		$total = (int) $wpdb->get_var( $vals ? $wpdb->prepare( "SELECT COUNT(*) {$sql}", $vals ) : "SELECT COUNT(*) {$sql}" ); // phpcs:ignore
		$limit = isset( $args['per'] ) ? (int) $args['per'] : 20;
		$off   = max( 0, ( (int) ( isset( $args['page'] ) ? $args['page'] : 1 ) - 1 ) * $limit );
		$rows  = $wpdb->get_results( $wpdb->prepare( "SELECT * {$sql} ORDER BY id DESC LIMIT %d OFFSET %d", array_merge( $vals, array( $limit, $off ) ) ), ARRAY_A ); // phpcs:ignore
		return array( 'total' => $total, 'rows' => $rows );
	}

	public static function counts() {
		global $wpdb;
		$out = array();
		foreach ( $wpdb->get_results( 'SELECT status, COUNT(*) n FROM ' . self::table() . ' GROUP BY status', ARRAY_A ) as $r ) { // phpcs:ignore
			$out[ $r['status'] ] = (int) $r['n'];
		}
		return $out;
	}

	/** Send again / delete (admins, from the entries screen). */
	public static function entry_action() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Not allowed' );
		}
		$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
		$do = isset( $_GET['do'] ) ? sanitize_key( $_GET['do'] ) : '';
		check_admin_referer( 'dbsef_entry_' . $id );
		global $wpdb;
		$msg = '';
		if ( 'resend' === $do ) {
			$wpdb->update( self::table(), array( 'status' => 'pending', 'attempts' => 0 ), array( 'id' => $id ) );
			$msg = self::send( $id ) ? 'sent' : 'failed';
		} elseif ( 'delete' === $do ) {
			$wpdb->delete( self::table(), array( 'id' => $id ) );
			$msg = 'deleted';
		}
		wp_safe_redirect( add_query_arg( array( 'page' => 'dbsef-entries', 'msg' => $msg ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/** CSV of a form's entries (or all), one column per field label. */
	public static function export() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Not allowed' );
		}
		check_admin_referer( 'dbsef_export' );
		$form = isset( $_GET['form'] ) ? absint( $_GET['form'] ) : 0;
		$all  = self::query( array( 'form' => $form, 'per' => 50000 ) );
		$cols = array();
		$rows = array();
		foreach ( $all['rows'] as $r ) {
			$row = array( 'Date' => get_date_from_gmt( $r['created_at'], 'Y-m-d H:i' ), 'Form' => get_the_title( $r['form_id'] ), 'CRM' => $r['status'] );
			foreach ( (array) json_decode( $r['data'], true ) as $pair ) {
				if ( is_array( $pair ) && 2 === count( $pair ) ) {
					$row[ $pair[0] ] = $pair[1];
				}
			}
			$cols = array_unique( array_merge( $cols, array_keys( $row ) ) );
			$rows[] = $row;
		}
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=form-entries-' . gmdate( 'Y-m-d' ) . '.csv' );
		$out = fopen( 'php://output', 'w' );
		fwrite( $out, "\xEF\xBB\xBF" ); // Excel reads UTF-8 (₹, Hindi) correctly
		fputcsv( $out, $cols );
		foreach ( $rows as $row ) {
			$line = array();
			foreach ( $cols as $c ) {
				$v      = isset( $row[ $c ] ) ? (string) $row[ $c ] : '';
				$line[] = preg_match( '/^[=+\-@]/', $v ) ? "'" . $v : $v; // no formulas from form input
			}
			fputcsv( $out, $line );
		}
		fclose( $out );
		exit;
	}
}
