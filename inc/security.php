<?php
/**
 * Security hardening for kevalaniru.com.
 *
 * Safe-by-default tweaks that do not need wp-config.php or server access.
 * Server-level steps (passwords, wp-config salts, malware scan) are listed in SECURITY.md.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * 1. Turn off the theme/plugin file editor in wp-admin.
 *    A stolen admin login can no longer be turned into PHP code on the server.
 */
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}

/*
 * 2. Disable XML-RPC (brute-force and pingback abuse vector).
 */
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'xmlrpc_methods', '__return_empty_array', PHP_INT_MAX );
add_filter( 'pings_open', '__return_false', PHP_INT_MAX );
add_filter( 'wp_headers', function ( $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
} );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );

/*
 * 3. Hide the WordPress version.
 */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/*
 * 4. Stop username discovery by visitors.
 */
// ?author=N redirects that reveal login names.
add_action( 'template_redirect', function () {
	if ( is_user_logged_in() ) {
		return;
	}
	if ( isset( $_GET['author'] ) || is_author() ) { // phpcs:ignore WordPress.Security.NonceVerification
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
} );

// REST API user list for logged-out visitors.
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( is_user_logged_in() ) {
		return $endpoints;
	}
	foreach ( array_keys( $endpoints ) as $route ) {
		if ( 0 === strpos( $route, '/wp/v2/users' ) ) {
			unset( $endpoints[ $route ] );
		}
	}
	return $endpoints;
} );

// Users sitemap (wp-sitemap-users-1.xml).
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );

// Author name/URL in oEmbed responses.
add_filter( 'oembed_response_data', function ( $data ) {
	unset( $data['author_name'], $data['author_url'] );
	return $data;
} );

/*
 * 5. Generic login error, so attackers can't tell whether a username exists.
 */
add_filter( 'login_errors', function () {
	return __( 'Login failed. Check your details and try again.', 'kevala-niru-child' );
} );

/*
 * 6. Security headers.
 */
add_action( 'send_headers', function () {
	if ( headers_sent() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()' );
	if ( is_ssl() ) {
		header( 'Strict-Transport-Security: max-age=31536000' );
	}
} );

/* =====================================================================
 * Replacement for Wordfence's login protection (owner asked 2026-12-23).
 *
 * Emergency switch: add  define( 'KN_SECURITY_LOGIN_OFF', true );  to
 * wp-config.php (hPanel > File Manager) to turn off the login limit and the
 * email login code below if you are ever locked out.
 * ===================================================================== */

if ( ! defined( 'KN_SECURITY_LOGIN_OFF' ) || ! KN_SECURITY_LOGIN_OFF ) {

	/*
	 * 7. Limit failed logins: 5 wrong passwords for the same username from the
	 *    same address locks that pair for 15 minutes; 20 failures from one
	 *    address in an hour locks the address for an hour.
	 */
	function kn_sec_ip() {
		return isset( $_SERVER['REMOTE_ADDR'] ) ? preg_replace( '/[^0-9a-fA-F:.]/', '', wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	}

	function kn_sec_keys( $username ) {
		$ip = kn_sec_ip();
		return array(
			'pair' => 'kn_lf_' . md5( strtolower( (string) $username ) . '|' . $ip ),
			'ip'   => 'kn_lfip_' . md5( $ip ),
		);
	}

	add_filter( 'authenticate', function ( $user, $username ) {
		if ( empty( $username ) ) {
			return $user;
		}
		$k = kn_sec_keys( $username );
		if ( (int) get_transient( $k['pair'] ) >= 5 || (int) get_transient( $k['ip'] ) >= 20 ) {
			return new WP_Error( 'kn_locked', __( 'Too many failed logins. Please wait 15 minutes and try again.', 'kevala-niru-child' ) );
		}
		return $user;
	}, 98, 2 ); // After WordPress checks the password, so a locked pair is refused even with the right one.

	add_action( 'wp_login_failed', function ( $username ) {
		$k = kn_sec_keys( $username );
		set_transient( $k['pair'], (int) get_transient( $k['pair'] ) + 1, 15 * MINUTE_IN_SECONDS );
		set_transient( $k['ip'], (int) get_transient( $k['ip'] ) + 1, HOUR_IN_SECONDS );
	} );

	add_action( 'wp_login', function ( $username ) {
		$k = kn_sec_keys( $username );
		delete_transient( $k['pair'] );
	} );

	/*
	 * 8. Email login code for administrators (two-step login).
	 *    After the right password, an admin gets a 6-digit code by email and
	 *    types it into the "Email code" box on wp-login.php. Codes last 10
	 *    minutes. Application passwords (used by our deploy tools) are not
	 *    affected: WordPress checks those separately.
	 */
	add_action( 'login_form', function () {
		echo '<p><label for="kn_code">' . esc_html__( 'Email code (admins only)', 'kevala-niru-child' ) . '</label>';
		echo '<input type="text" name="kn_code" id="kn_code" class="input" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]*" maxlength="6" value=""></p>';
	} );

	add_filter( 'authenticate', function ( $user ) {
		if ( ! ( $user instanceof WP_User ) || ! user_can( $user, 'manage_options' ) ) {
			return $user;
		}
		if ( ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST ) || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
			return $user;
		}
		$code   = isset( $_POST['kn_code'] ) ? preg_replace( '/\D/', '', wp_unslash( $_POST['kn_code'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$stored = get_user_meta( $user->ID, '_kn_login_code', true );

		if ( $code && is_array( $stored ) && $stored['exp'] > time() && wp_check_password( $code, $stored['hash'] ) ) {
			delete_user_meta( $user->ID, '_kn_login_code' );
			return $user;
		}
		if ( $code ) {
			return new WP_Error( 'kn_bad_code', __( 'That email code is wrong or has expired. Enter your password again to get a new code.', 'kevala-niru-child' ) );
		}

		$new = (string) wp_rand( 100000, 999999 );
		update_user_meta( $user->ID, '_kn_login_code', array( 'hash' => wp_hash_password( $new ), 'exp' => time() + 10 * MINUTE_IN_SECONDS ) );
		$sent = wp_mail(
			$user->user_email,
			sprintf( '[%s] Your login code', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ),
			sprintf( "Your login code is: %s\n\nIt works for 10 minutes. Requested from IP %s.\nIf this wasn't you, change your password now.", $new, kn_sec_ip() )
		);
		if ( ! $sent ) {
			return new WP_Error( 'kn_mail_failed', __( 'We could not send your login code by email. Check the site email settings, or use the emergency switch described in SECURITY.md.', 'kevala-niru-child' ) );
		}
		return new WP_Error( 'kn_code_sent', __( 'We emailed you a 6-digit code. Enter your password again together with the code in the "Email code" box. Admins must log in at /wp-login.php.', 'kevala-niru-child' ) );
	}, 99 );
}

/*
 * 9. Admin accounts: alert and guard.
 *    - Anyone given the administrator role outside a logged-in admin's own
 *      action (for example by a hacked plugin, or with no one logged in) is
 *      turned back into a subscriber at once.
 *    - Every new administrator, and any change to the admin list found by the
 *      hourly check (which also catches accounts added straight into the
 *      database), is emailed to the site admin address.
 */
function kn_sec_alert( $subject, $body ) {
	wp_mail( get_option( 'admin_email' ), '[' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) . '] ' . $subject, $body . "\n\nTime: " . gmdate( 'Y-m-d H:i' ) . " UTC\nIP: " . ( function_exists( 'kn_sec_ip' ) ? kn_sec_ip() : '' ) );
}

function kn_sec_admin_guard( $user_id, $role ) {
	if ( 'administrator' !== $role ) {
		return;
	}
	$u       = get_userdata( $user_id );
	$allowed = is_user_logged_in() && current_user_can( 'promote_users' ) && get_current_user_id() !== (int) $user_id;
	if ( ! $allowed && ! ( defined( 'WP_CLI' ) && WP_CLI ) && ! wp_installing() ) {
		remove_action( 'set_user_role', 'kn_sec_set_role', 10 );
		remove_action( 'add_user_role', 'kn_sec_admin_guard', 10 );
		$u->set_role( 'subscriber' );
		kn_sec_alert( 'Blocked a new administrator', sprintf( 'Something tried to make "%s" (user %d, %s) an administrator without a logged-in admin. It was changed to subscriber. Check Users and change your passwords.', $u->user_login, $user_id, $u->user_email ) );
		return;
	}
	kn_sec_alert( 'New administrator added', sprintf( 'User "%s" (user %d, %s) is now an administrator, added by user %d. If you did not do this, remove it and change your passwords.', $u->user_login, $user_id, $u->user_email, get_current_user_id() ) );
}
function kn_sec_set_role( $user_id, $role ) {
	kn_sec_admin_guard( $user_id, $role );
}
add_action( 'set_user_role', 'kn_sec_set_role', 10, 2 );
add_action( 'add_user_role', 'kn_sec_admin_guard', 10, 2 );

add_action( 'kn_sec_hourly', function () {
	$now  = get_users( array( 'role' => 'administrator', 'fields' => 'ID' ) );
	$now  = array_map( 'intval', $now );
	sort( $now );
	$was  = get_option( 'kn_known_admins' );
	update_option( 'kn_known_admins', $now, false );
	if ( ! is_array( $was ) ) {
		return;
	}
	$added = array_diff( $now, $was );
	if ( $added ) {
		$lines = array();
		foreach ( $added as $id ) {
			$u       = get_userdata( $id );
			$lines[] = sprintf( '- %s (user %d, %s, registered %s)', $u->user_login, $id, $u->user_email, $u->user_registered );
		}
		kn_sec_alert( 'Admin list changed', "New administrator account(s) found by the hourly check:\n" . implode( "\n", $lines ) . "\n\nIf you did not add them, delete them and change all passwords." );
	}
} );
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'kn_sec_hourly' ) ) {
		wp_schedule_event( time() + 60, 'hourly', 'kn_sec_hourly' );
	}
} );

/*
 * 10. Application passwords only for administrators (customers and other
 *     roles can't create them).
 */
add_filter( 'wp_is_application_passwords_available_for_user', function ( $available, $user ) {
	return $available && user_can( $user, 'manage_options' );
}, 10, 2 );

/*
 * 11. Stop PHP files from running inside the uploads folder (where hackers
 *     usually hide backdoors). Writes wp-content/uploads/.htaccess once.
 */
add_action( 'admin_init', function () {
	if ( get_option( 'kn_uploads_locked' ) ) {
		return;
	}
	$dir  = wp_get_upload_dir();
	$file = trailingslashit( $dir['basedir'] ) . '.htaccess';
	$rule = "# BEGIN Kevala Niru security\n<FilesMatch \"\\.(php|php[0-9]|phtml|phar|pht)$\">\nRequire all denied\n</FilesMatch>\n# END Kevala Niru security\n";
	$old  = file_exists( $file ) ? (string) file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( false === strpos( $old, 'BEGIN Kevala Niru security' ) ) {
		file_put_contents( $file, $rule . $old ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
	update_option( 'kn_uploads_locked', time(), false );
} );
