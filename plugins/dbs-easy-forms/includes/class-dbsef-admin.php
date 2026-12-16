<?php
/** Admin screens: Forms (list, import from CRM), the builder, Entries and Settings. */

defined( 'ABSPATH' ) || exit;

class DBSEF_Admin {

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_action( 'admin_post_dbsef_new', array( __CLASS__, 'create' ) );
		add_action( 'admin_post_dbsef_form', array( __CLASS__, 'form_action' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( DBSEF_FILE ), function ( $links ) {
			array_unshift( $links, '<a href="' . esc_url( admin_url( 'admin.php?page=dbsef-settings' ) ) . '">' . esc_html__( 'Settings', 'dbs-easy-forms' ) . '</a>' );
			return $links;
		} );
	}

	public static function menu() {
		add_menu_page( __( 'Forms', 'dbs-easy-forms' ), __( 'Forms', 'dbs-easy-forms' ), 'manage_options', 'dbsef-forms', array( __CLASS__, 'forms_page' ), 'dashicons-feedback', 30 );
		add_submenu_page( 'dbsef-forms', __( 'All forms', 'dbs-easy-forms' ), __( 'All forms', 'dbs-easy-forms' ), 'manage_options', 'dbsef-forms', array( __CLASS__, 'forms_page' ) );
		add_submenu_page( 'dbsef-forms', __( 'Entries', 'dbs-easy-forms' ), __( 'Entries', 'dbs-easy-forms' ), 'manage_options', 'dbsef-entries', array( __CLASS__, 'entries_page' ) );
		add_submenu_page( 'dbsef-forms', __( 'Settings', 'dbs-easy-forms' ), __( 'Settings', 'dbs-easy-forms' ), 'manage_options', 'dbsef-settings', array( 'DBSEF_Settings', 'page' ) );
		add_submenu_page( '', __( 'Edit form', 'dbs-easy-forms' ), '', 'manage_options', 'dbsef-edit', array( __CLASS__, 'builder_page' ) );
		// The builder has no menu item; give its page a title (WordPress expects one)
		add_action( 'load-admin_page_dbsef-edit', function () {
			global $title;
			$title = __( 'Edit form', 'dbs-easy-forms' ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		} );
	}

	public static function assets( $hook ) {
		if ( false === strpos( $hook, 'dbsef' ) ) {
			return;
		}
		wp_enqueue_style( 'dbsef-admin', DBSEF_URL . 'assets/admin.css', array(), DBSEF_VERSION );
		wp_enqueue_script( 'dbsef-admin', DBSEF_URL . 'assets/admin.js', array(), DBSEF_VERSION, true );
		$data = array(
			'rest'  => esc_url_raw( rest_url( 'dbs-easy-forms/v1' ) ),
			'nonce' => wp_create_nonce( 'wp_rest' ),
			'edit'  => admin_url( 'admin.php?page=dbsef-edit&id=' ),
		);
		if ( isset( $_GET['page'] ) && 'dbsef-edit' === $_GET['page'] ) { // phpcs:ignore WordPress.Security.NonceVerification
			$form = DBSEF_Forms::get( isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0 ); // phpcs:ignore WordPress.Security.NonceVerification
			if ( $form ) {
				wp_enqueue_style( 'dbsef-form', DBSEF_URL . 'assets/form.css', array(), DBSEF_VERSION );
				wp_enqueue_script( 'dbsef-builder', DBSEF_URL . 'assets/builder.js', array( 'dbsef-admin' ), DBSEF_VERSION, true );
				$meta            = DBSEF_CRM::meta( false );
				$data['form']    = $form;
				$data['types']   = DBSEF_Fields::types();
				$data['targets'] = DBSEF_Fields::crm_targets();
				$data['meta']    = $meta ? $meta : null;
				$data['crmOn']   = DBSEF_CRM::configured();
				$data['captcha'] = array(
					'turnstile' => (bool) DBSEF_Settings::get( 'turnstile_site' ),
					'recaptcha' => (bool) DBSEF_Settings::get( 'recaptcha_site' ),
				);
				$data['countries'] = DBSEF_Render::country_codes();
				$data['preview']   = add_query_arg( array( 'dbsef_preview' => $form['id'], '_wpnonce' => wp_create_nonce( 'dbsef_preview' ) ), home_url( '/' ) );
			}
		}
		wp_localize_script( 'dbsef-admin', 'DBSEF', $data );
	}

	public static function create() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Not allowed' );
		}
		check_admin_referer( 'dbsef_new' );
		$id = DBSEF_Forms::save( 0, __( 'Contact form', 'dbs-easy-forms' ), DBSEF_Fields::starter() );
		wp_safe_redirect( admin_url( 'admin.php?page=dbsef-edit&id=' . (int) $id ) );
		exit;
	}

	/** Duplicate / delete a form. */
	public static function form_action() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Not allowed' );
		}
		$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
		check_admin_referer( 'dbsef_form_' . $id );
		$do = isset( $_GET['do'] ) ? sanitize_key( $_GET['do'] ) : '';
		$f  = DBSEF_Forms::get( $id );
		if ( $f && 'duplicate' === $do ) {
			/* translators: %s: form name */
			DBSEF_Forms::save( 0, sprintf( __( '%s (copy)', 'dbs-easy-forms' ), $f['title'] ), $f['design'] );
		} elseif ( $f && 'delete' === $do ) {
			wp_trash_post( $id );
		}
		wp_safe_redirect( admin_url( 'admin.php?page=dbsef-forms' ) );
		exit;
	}

	public static function forms_page() {
		$forms  = DBSEF_Forms::all();
		$counts = array();
		global $wpdb;
		foreach ( $wpdb->get_results( 'SELECT form_id, COUNT(*) n FROM ' . DBSEF_Entries::table() . ' GROUP BY form_id', ARRAY_A ) as $r ) { // phpcs:ignore
			$counts[ (int) $r['form_id'] ] = (int) $r['n'];
		}
		?>
		<div class="wrap dbsef-admin">
			<h1 class="wp-heading-inline"><?php esc_html_e( 'Forms', 'dbs-easy-forms' ); ?></h1>
			<a class="page-title-action" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=dbsef_new' ), 'dbsef_new' ) ); ?>"><?php esc_html_e( 'New form', 'dbs-easy-forms' ); ?></a>
			<?php if ( DBSEF_CRM::configured() ) : ?>
				<button type="button" class="page-title-action" id="dbsef-import-open"><?php esc_html_e( 'Load a form from the CRM', 'dbs-easy-forms' ); ?></button>
			<?php else : ?>
				<p class="notice notice-info inline" style="padding:8px 12px"><?php printf( wp_kses_post( __( 'Connect your CRM in <a href="%s">Forms → Settings</a> to send entries there and share forms with it.', 'dbs-easy-forms' ) ), esc_url( admin_url( 'admin.php?page=dbsef-settings' ) ) ); ?></p>
			<?php endif; ?>
			<hr class="wp-header-end">
			<div id="dbsef-import" class="dbsef-card" hidden>
				<h2><?php esc_html_e( 'Forms saved in the CRM', 'dbs-easy-forms' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Load one to use it on this site. Changes you make here can be saved back to the CRM.', 'dbs-easy-forms' ); ?></p>
				<div id="dbsef-import-list"><?php esc_html_e( 'Loading…', 'dbs-easy-forms' ); ?></div>
			</div>
			<table class="wp-list-table widefat fixed striped">
				<thead><tr>
					<th><?php esc_html_e( 'Form', 'dbs-easy-forms' ); ?></th>
					<th style="width:22%"><?php esc_html_e( 'Shortcode', 'dbs-easy-forms' ); ?></th>
					<th style="width:10%"><?php esc_html_e( 'Entries', 'dbs-easy-forms' ); ?></th>
					<th style="width:14%"><?php esc_html_e( 'CRM', 'dbs-easy-forms' ); ?></th>
				</tr></thead>
				<tbody>
				<?php if ( ! $forms ) : ?>
					<tr><td colspan="4"><?php esc_html_e( 'No forms yet. Click “New form” to make one.', 'dbs-easy-forms' ); ?></td></tr>
				<?php endif; ?>
				<?php foreach ( $forms as $f ) : $nonce = wp_create_nonce( 'dbsef_form_' . $f['id'] ); ?>
					<tr>
						<td><strong><a class="row-title" href="<?php echo esc_url( admin_url( 'admin.php?page=dbsef-edit&id=' . $f['id'] ) ); ?>"><?php echo esc_html( $f['title'] ); ?></a></strong>
							<div class="row-actions">
								<a href="<?php echo esc_url( admin_url( 'admin.php?page=dbsef-edit&id=' . $f['id'] ) ); ?>"><?php esc_html_e( 'Edit', 'dbs-easy-forms' ); ?></a> |
								<a href="<?php echo esc_url( admin_url( 'admin-post.php?action=dbsef_form&do=duplicate&id=' . $f['id'] . '&_wpnonce=' . $nonce ) ); ?>"><?php esc_html_e( 'Duplicate', 'dbs-easy-forms' ); ?></a> |
								<a href="<?php echo esc_url( admin_url( 'admin.php?page=dbsef-entries&form=' . $f['id'] ) ); ?>"><?php esc_html_e( 'Entries', 'dbs-easy-forms' ); ?></a> |
								<span class="trash"><a class="dbsef-confirm" data-confirm="<?php esc_attr_e( 'Delete this form? Its entries stay.', 'dbs-easy-forms' ); ?>" href="<?php echo esc_url( admin_url( 'admin-post.php?action=dbsef_form&do=delete&id=' . $f['id'] . '&_wpnonce=' . $nonce ) ); ?>"><?php esc_html_e( 'Delete', 'dbs-easy-forms' ); ?></a></span>
							</div></td>
						<td><code class="dbsef-copy" title="<?php esc_attr_e( 'Click to copy', 'dbs-easy-forms' ); ?>">[dbs_form id="<?php echo (int) $f['id']; ?>"]</code></td>
						<td><?php echo (int) ( isset( $counts[ $f['id'] ] ) ? $counts[ $f['id'] ] : 0 ); ?></td>
						<td><?php echo $f['crmId'] ? esc_html__( 'Saved in CRM', 'dbs-easy-forms' ) : '—'; ?></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<?php
	}

	public static function builder_page() {
		$form = DBSEF_Forms::get( isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0 ); // phpcs:ignore WordPress.Security.NonceVerification
		if ( ! $form ) {
			echo '<div class="wrap"><p>' . esc_html__( 'Form not found.', 'dbs-easy-forms' ) . '</p></div>';
			return;
		}
		echo '<div class="wrap dbsef-admin"><div id="dbsef-builder"><p>' . esc_html__( 'Loading the builder…', 'dbs-easy-forms' ) . '</p></div></div>';
	}

	public static function entries_page() {
		// phpcs:disable WordPress.Security.NonceVerification
		$form   = isset( $_GET['form'] ) ? absint( $_GET['form'] ) : 0;
		$status = isset( $_GET['status'] ) ? sanitize_key( $_GET['status'] ) : '';
		$q      = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
		$paged  = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;
		$msg    = isset( $_GET['msg'] ) ? sanitize_key( $_GET['msg'] ) : '';
		// phpcs:enable
		$res    = DBSEF_Entries::query( array( 'form' => $form, 'status' => $status, 'q' => $q, 'page' => $paged ) );
		$counts = DBSEF_Entries::counts();
		$forms  = DBSEF_Forms::all();
		$labels = array( 'sent' => __( 'In CRM', 'dbs-easy-forms' ), 'pending' => __( 'Waiting to send', 'dbs-easy-forms' ), 'failed' => __( 'Not sent', 'dbs-easy-forms' ), 'off' => __( 'Not sent to CRM', 'dbs-easy-forms' ) );
		?>
		<div class="wrap dbsef-admin">
			<h1 class="wp-heading-inline"><?php esc_html_e( 'Entries', 'dbs-easy-forms' ); ?></h1>
			<a class="page-title-action" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=dbsef_export&form=' . $form ), 'dbsef_export' ) ); ?>"><?php esc_html_e( 'Download CSV', 'dbs-easy-forms' ); ?></a>
			<hr class="wp-header-end">
			<?php if ( $msg ) : ?>
				<div class="notice notice-<?php echo 'failed' === $msg ? 'error' : 'success'; ?> is-dismissible"><p><?php echo esc_html( array( 'sent' => __( 'Sent to the CRM.', 'dbs-easy-forms' ), 'failed' => __( 'Still couldn’t reach the CRM. The reason is shown on the entry.', 'dbs-easy-forms' ), 'deleted' => __( 'Entry deleted.', 'dbs-easy-forms' ) )[ $msg ] ?? '' ); ?></p></div>
			<?php endif; ?>
			<ul class="subsubsub">
				<li><a href="<?php echo esc_url( remove_query_arg( array( 'status', 'paged', 'msg' ) ) ); ?>" class="<?php echo '' === $status ? 'current' : ''; ?>"><?php esc_html_e( 'All', 'dbs-easy-forms' ); ?> <span class="count">(<?php echo (int) array_sum( $counts ); ?>)</span></a></li>
				<?php foreach ( $labels as $k => $l ) : if ( empty( $counts[ $k ] ) ) { continue; } ?>
					<li>| <a href="<?php echo esc_url( add_query_arg( array( 'status' => $k, 'paged' => 1 ), remove_query_arg( 'msg' ) ) ); ?>" class="<?php echo $status === $k ? 'current' : ''; ?>"><?php echo esc_html( $l ); ?> <span class="count">(<?php echo (int) $counts[ $k ]; ?>)</span></a></li>
				<?php endforeach; ?>
			</ul>
			<form method="get" class="dbsef-filter">
				<input type="hidden" name="page" value="dbsef-entries">
				<select name="form"><option value="0"><?php esc_html_e( 'All forms', 'dbs-easy-forms' ); ?></option>
					<?php foreach ( $forms as $f ) : ?><option value="<?php echo (int) $f['id']; ?>" <?php selected( $form, $f['id'] ); ?>><?php echo esc_html( $f['title'] ); ?></option><?php endforeach; ?>
				</select>
				<input type="search" name="s" value="<?php echo esc_attr( $q ); ?>" placeholder="<?php esc_attr_e( 'Search name, phone, email…', 'dbs-easy-forms' ); ?>">
				<button class="button"><?php esc_html_e( 'Filter', 'dbs-easy-forms' ); ?></button>
			</form>
			<table class="wp-list-table widefat fixed striped dbsef-entries">
				<thead><tr><th style="width:16%"><?php esc_html_e( 'Date', 'dbs-easy-forms' ); ?></th><th style="width:16%"><?php esc_html_e( 'Form', 'dbs-easy-forms' ); ?></th><th><?php esc_html_e( 'Answers', 'dbs-easy-forms' ); ?></th><th style="width:18%"><?php esc_html_e( 'CRM', 'dbs-easy-forms' ); ?></th></tr></thead>
				<tbody>
				<?php if ( ! $res['rows'] ) : ?><tr><td colspan="4"><?php esc_html_e( 'No entries yet.', 'dbs-easy-forms' ); ?></td></tr><?php endif; ?>
				<?php foreach ( $res['rows'] as $r ) : $pairs = (array) json_decode( $r['data'], true ); $nonce = wp_create_nonce( 'dbsef_entry_' . $r['id'] ); ?>
					<tr>
						<td><?php echo esc_html( get_date_from_gmt( $r['created_at'], get_option( 'date_format' ) . ' ' . get_option( 'time_format' ) ) ); ?></td>
						<td><?php echo esc_html( get_the_title( $r['form_id'] ) ); ?></td>
						<td><details><summary><?php echo esc_html( implode( ' · ', array_slice( array_map( function ( $p ) { return is_array( $p ) ? mb_substr( (string) $p[1], 0, 40 ) : ''; }, $pairs ), 0, 3 ) ) ); ?></summary>
							<dl class="dbsef-dl"><?php foreach ( $pairs as $p ) : if ( ! is_array( $p ) ) { continue; } ?><dt><?php echo esc_html( $p[0] ); ?></dt><dd><?php echo make_clickable( nl2br( esc_html( $p[1] ) ) ); // phpcs:ignore ?></dd><?php endforeach; ?>
							<?php if ( $r['page'] ) : ?><dt><?php esc_html_e( 'Page', 'dbs-easy-forms' ); ?></dt><dd><?php echo esc_html( $r['page'] ); ?></dd><?php endif; ?></dl>
							<p class="row-actions visible"><span class="trash"><a class="dbsef-confirm" data-confirm="<?php esc_attr_e( 'Delete this entry?', 'dbs-easy-forms' ); ?>" href="<?php echo esc_url( admin_url( 'admin-post.php?action=dbsef_entry&do=delete&id=' . $r['id'] . '&_wpnonce=' . $nonce ) ); ?>"><?php esc_html_e( 'Delete', 'dbs-easy-forms' ); ?></a></span></p>
						</details></td>
						<td><span class="dbsef-badge dbsef-badge-<?php echo esc_attr( $r['status'] ); ?>"><?php echo esc_html( isset( $labels[ $r['status'] ] ) ? $labels[ $r['status'] ] : $r['status'] ); ?></span>
							<?php if ( $r['error'] && 'sent' !== $r['status'] ) : ?><br><small><?php echo esc_html( $r['error'] ); ?></small><?php endif; ?>
							<?php if ( in_array( $r['status'], array( 'pending', 'failed' ), true ) ) : ?><br><a href="<?php echo esc_url( admin_url( 'admin-post.php?action=dbsef_entry&do=resend&id=' . $r['id'] . '&_wpnonce=' . $nonce ) ); ?>"><?php esc_html_e( 'Send to CRM now', 'dbs-easy-forms' ); ?></a><?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
			<?php
			$pages = (int) ceil( $res['total'] / 20 );
			if ( $pages > 1 ) {
				echo '<div class="tablenav"><div class="tablenav-pages">' . paginate_links( array( 'base' => add_query_arg( 'paged', '%#%' ), 'format' => '', 'current' => $paged, 'total' => $pages ) ) . '</div></div>'; // phpcs:ignore
			}
			?>
		</div>
		<?php
	}
}
