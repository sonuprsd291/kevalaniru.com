<?php
/** Plugin settings: CRM address and key, spam check keys, defaults. Stored in one option. */

defined( 'ABSPATH' ) || exit;

class DBSEF_Settings {

	const OPTION = 'dbsef_settings';

	public static function init() {
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'tracking_script' ) );
	}

	public static function defaults() {
		return array(
			'crm_url'          => '',
			'api_key'          => '',
			'turnstile_site'   => '',
			'turnstile_secret' => '',
			'recaptcha_site'   => '',
			'recaptcha_secret' => '',
			'notify_to'        => '',
			'load_tracking'    => false,
			'keep_data'        => true,
		);
	}

	public static function get( $key = null ) {
		$s = wp_parse_args( (array) get_option( self::OPTION, array() ), self::defaults() );
		return null === $key ? $s : ( isset( $s[ $key ] ) ? $s[ $key ] : null );
	}

	public static function register() {
		register_setting(
			'dbsef_settings',
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
			)
		);
	}

	public static function sanitize( $in ) {
		$in  = is_array( $in ) ? $in : array();
		$old = self::get();
		$out = array(
			'crm_url'        => untrailingslashit( esc_url_raw( trim( isset( $in['crm_url'] ) ? (string) $in['crm_url'] : '' ) ) ),
			'turnstile_site' => sanitize_text_field( isset( $in['turnstile_site'] ) ? $in['turnstile_site'] : '' ),
			'recaptcha_site' => sanitize_text_field( isset( $in['recaptcha_site'] ) ? $in['recaptcha_site'] : '' ),
			'notify_to'      => implode( ', ', array_filter( array_map( 'sanitize_email', array_map( 'trim', explode( ',', isset( $in['notify_to'] ) ? (string) $in['notify_to'] : '' ) ) ) ) ),
			'load_tracking'  => ! empty( $in['load_tracking'] ),
			'keep_data'      => ! empty( $in['keep_data'] ),
		);
		// Secrets: a blank box keeps the saved one (they're never shown again)
		foreach ( array( 'api_key', 'turnstile_secret', 'recaptcha_secret' ) as $k ) {
			$v         = isset( $in[ $k ] ) ? trim( sanitize_text_field( (string) $in[ $k ] ) ) : '';
			$out[ $k ] = '' !== $v ? $v : $old[ $k ];
		}
		if ( $out['crm_url'] !== $old['crm_url'] || $out['api_key'] !== $old['api_key'] ) {
			delete_transient( 'dbsef_crm_meta' );
		}
		return $out;
	}

	/** Optional: the CRM's own tracking script on every page, so visits are tied to the lead across pages. */
	public static function tracking_script() {
		$s = self::get();
		if ( $s['load_tracking'] && $s['crm_url'] ) {
			wp_enqueue_script( 'dbsef-crm-track', $s['crm_url'] . '/crm-track.js', array(), DBSEF_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
		}
	}

	public static function page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$s    = self::get();
		$meta = DBSEF_CRM::meta( false );
		?>
		<div class="wrap dbsef-admin">
			<h1><?php esc_html_e( 'DBS Easy Forms settings', 'dbs-easy-forms' ); ?></h1>
			<form method="post" action="options.php">
				<?php settings_fields( 'dbsef_settings' ); ?>
				<h2><?php esc_html_e( 'Connect to your CRM', 'dbs-easy-forms' ); ?></h2>
				<p class="description"><?php esc_html_e( 'In the CRM: Settings → Website & tracking. Copy the address of your CRM and the API key.', 'dbs-easy-forms' ); ?></p>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="dbsef-crm-url"><?php esc_html_e( 'CRM address', 'dbs-easy-forms' ); ?></label></th>
						<td><input id="dbsef-crm-url" type="url" class="regular-text" name="<?php echo esc_attr( self::OPTION ); ?>[crm_url]" value="<?php echo esc_attr( $s['crm_url'] ); ?>" placeholder="https://crm.yourcompany.com"></td>
					</tr>
					<tr>
						<th scope="row"><label for="dbsef-key"><?php esc_html_e( 'API key', 'dbs-easy-forms' ); ?></label></th>
						<td><input id="dbsef-key" type="password" class="regular-text" autocomplete="new-password" name="<?php echo esc_attr( self::OPTION ); ?>[api_key]" value="" placeholder="<?php echo $s['api_key'] ? esc_attr__( 'Saved (type to replace)', 'dbs-easy-forms' ) : 'crm_…'; ?>"></td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Connection', 'dbs-easy-forms' ); ?></th>
						<td>
							<button type="button" class="button" id="dbsef-test"><?php esc_html_e( 'Test and load CRM fields', 'dbs-easy-forms' ); ?></button>
							<span id="dbsef-test-result" class="dbsef-status">
								<?php
								if ( $meta ) {
									/* translators: 1: CRM name, 2: number of custom fields */
									printf( esc_html__( 'Connected to %1$s · %2$d custom fields', 'dbs-easy-forms' ), esc_html( $meta['brand'] ), count( $meta['customFields'] ) );
								}
								?>
							</span>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Visitor tracking', 'dbs-easy-forms' ); ?></th>
						<td><label><input type="checkbox" name="<?php echo esc_attr( self::OPTION ); ?>[load_tracking]" value="1" <?php checked( $s['load_tracking'] ); ?>> <?php esc_html_e( 'Also load the CRM tracking script on every page (ad clicks and visits are kept for 90 days). The forms capture ad tracking on their own either way.', 'dbs-easy-forms' ); ?></label></td>
					</tr>
				</table>

				<h2><?php esc_html_e( 'Spam protection', 'dbs-easy-forms' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Every form has a hidden trap field and a “filled in too fast” check. For more, add Cloudflare Turnstile (free, no puzzles) or Google reCAPTCHA v3 keys, then switch it on in a form’s settings.', 'dbs-easy-forms' ); ?></p>
				<table class="form-table" role="presentation">
					<?php
					$rows = array(
						'turnstile_site'   => array( __( 'Turnstile site key', 'dbs-easy-forms' ), false ),
						'turnstile_secret' => array( __( 'Turnstile secret key', 'dbs-easy-forms' ), true ),
						'recaptcha_site'   => array( __( 'reCAPTCHA v3 site key', 'dbs-easy-forms' ), false ),
						'recaptcha_secret' => array( __( 'reCAPTCHA v3 secret key', 'dbs-easy-forms' ), true ),
					);
					foreach ( $rows as $k => $r ) :
						?>
						<tr>
							<th scope="row"><label for="dbsef-<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $r[0] ); ?></label></th>
							<td><input id="dbsef-<?php echo esc_attr( $k ); ?>" type="<?php echo $r[1] ? 'password' : 'text'; ?>" class="regular-text" autocomplete="off" name="<?php echo esc_attr( self::OPTION . '[' . $k . ']' ); ?>" value="<?php echo $r[1] ? '' : esc_attr( $s[ $k ] ); ?>" placeholder="<?php echo $r[1] && $s[ $k ] ? esc_attr__( 'Saved (type to replace)', 'dbs-easy-forms' ) : ''; ?>"></td>
						</tr>
					<?php endforeach; ?>
				</table>

				<h2><?php esc_html_e( 'Defaults', 'dbs-easy-forms' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="dbsef-notify"><?php esc_html_e( 'Email new entries to', 'dbs-easy-forms' ); ?></label></th>
						<td><input id="dbsef-notify" type="text" class="regular-text" name="<?php echo esc_attr( self::OPTION ); ?>[notify_to]" value="<?php echo esc_attr( $s['notify_to'] ); ?>" placeholder="<?php echo esc_attr( get_option( 'admin_email' ) ); ?>">
							<p class="description"><?php esc_html_e( 'Used by forms that have email alerts on and no address of their own. Separate several with commas.', 'dbs-easy-forms' ); ?></p></td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Removing the plugin', 'dbs-easy-forms' ); ?></th>
						<td><label><input type="checkbox" name="<?php echo esc_attr( self::OPTION ); ?>[keep_data]" value="1" <?php checked( $s['keep_data'] ); ?>> <?php esc_html_e( 'Keep forms and entries if the plugin is deleted', 'dbs-easy-forms' ); ?></label></td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
}
