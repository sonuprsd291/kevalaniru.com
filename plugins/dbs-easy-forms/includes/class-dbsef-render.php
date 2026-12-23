<?php
/** Shows a form: shortcode [dbs_form id="12"], the block and the Elementor widget all use render(). */

defined( 'ABSPATH' ) || exit;

class DBSEF_Render {

	private static $count = 0;

	public static function init() {
		add_shortcode( 'dbs_form', array( __CLASS__, 'shortcode' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'register_assets' ) );
	}

	public static function register_assets() {
		wp_register_style( 'dbsef-form', DBSEF_URL . 'assets/form.css', array(), DBSEF_VERSION );
		wp_register_script( 'dbsef-form', DBSEF_URL . 'assets/form.js', array(), DBSEF_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	}

	public static function shortcode( $atts ) {
		$atts = shortcode_atts( array( 'id' => 0 ), $atts, 'dbs_form' );
		return self::render( (int) $atts['id'] );
	}

	/** Country codes offered next to phone fields (most used first). */
	public static function country_codes() {
		return apply_filters( 'dbsef_country_codes', array(
			'91' => 'IN +91', '971' => 'AE +971', '1' => 'US/CA +1', '44' => 'UK +44', '61' => 'AU +61', '65' => 'SG +65',
			'966' => 'SA +966', '974' => 'QA +974', '968' => 'OM +968', '965' => 'KW +965', '973' => 'BH +973', '977' => 'NP +977',
			'880' => 'BD +880', '94' => 'LK +94', '60' => 'MY +60', '49' => 'DE +49', '33' => 'FR +33', '64' => 'NZ +64', '27' => 'ZA +27',
		) );
	}

	public static function render( $id ) {
		$form = DBSEF_Forms::get( $id );
		if ( ! $form ) {
			return current_user_can( 'manage_options' ) ? '<p class="dbsef-missing">' . esc_html__( 'Form not found. Pick a form in Forms → All forms.', 'dbs-easy-forms' ) . '</p>' : '';
		}
		if ( ! wp_style_is( 'dbsef-form', 'registered' ) ) {
			self::register_assets();
		}
		wp_enqueue_style( 'dbsef-form' );
		wp_enqueue_script( 'dbsef-form' );
		self::$count++;
		$d     = $form['design'];
		$s     = $d['settings'];
		$uid   = 'dbsef-' . $form['id'] . '-' . self::$count;
		$opts  = DBSEF_Settings::get();
		$steps = array( array() );
		$title = array( '' );
		foreach ( $d['fields'] as $f ) {
			if ( 'step' === $f['type'] ) {
				if ( $steps[ count( $steps ) - 1 ] ) {
					$steps[] = array();
					$title[] = $f['label'];
				} else {
					$title[ count( $title ) - 1 ] = $f['label'];
				}
				continue;
			}
			$steps[ count( $steps ) - 1 ][] = $f;
		}
		$captcha = $s['spam']['captcha'];
		$sitekey = 'turnstile' === $captcha ? $opts['turnstile_site'] : ( 'recaptcha' === $captcha ? $opts['recaptcha_site'] : '' );
		if ( ! $sitekey ) {
			$captcha = 'none';
		}
		$config = array(
			'id'       => $form['id'],
			'endpoint' => esc_url_raw( rest_url( 'dbs-easy-forms/v1/submit/' . $form['id'] ) ),
			'fields'   => array_map( function ( $f ) {
				return array( 'id' => $f['id'], 'name' => DBSEF_Fields::input_name( $f ), 'type' => $f['type'], 'required' => $f['required'], 'conditions' => $f['conditions'], 'country' => isset( $f['country'] ) ? $f['country'] : '', 'maxsize' => isset( $f['maxsize'] ) ? $f['maxsize'] : 0, 'default' => 'hidden' === $f['type'] ? $f['default'] : '' );
			}, array_values( array_filter( $d['fields'], function ( $f ) { return 'step' !== $f['type'] && 'heading' !== $f['type']; } ) ) ),
			'redirect' => $s['redirectUrl'],
			'captcha'  => $captcha,
			'sitekey'  => $sitekey,
			'text'     => array(
				'required' => __( 'Please fill this in', 'dbs-easy-forms' ),
				'email'    => __( 'Enter a valid email address', 'dbs-easy-forms' ),
				'phone'    => __( 'Enter a valid phone number', 'dbs-easy-forms' ),
				'url'      => __( 'Enter a valid web address', 'dbs-easy-forms' ),
				'number'   => __( 'Enter a number in range', 'dbs-easy-forms' ),
				'file'     => __( 'That file is too large', 'dbs-easy-forms' ),
				'sending'  => __( 'Sending…', 'dbs-easy-forms' ),
				'failed'   => __( 'Something went wrong. Please try again.', 'dbs-easy-forms' ),
				'fix'      => __( 'Please check the highlighted fields.', 'dbs-easy-forms' ),
			),
		);
		$style = $s['accent'] ? '--dbsef-accent:' . $s['accent'] . ';' : '';
		ob_start();
		?>
		<div class="dbsef dbsef-style-<?php echo esc_attr( $s['style'] ); ?>" id="<?php echo esc_attr( $uid ); ?>" style="<?php echo esc_attr( $style ); ?>">
			<form class="dbsef-form" novalidate data-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>" aria-label="<?php echo esc_attr( $form['title'] ); ?>">
				<?php if ( count( $steps ) > 1 && $s['progress'] ) : ?>
					<div class="dbsef-progress" aria-hidden="true">
						<div class="dbsef-progress-bar"><span style="width:<?php echo esc_attr( round( 100 / count( $steps ) ) ); ?>%"></span></div>
						<div class="dbsef-progress-text"><?php /* translators: 1: step, 2: steps */ printf( esc_html__( 'Step %1$s of %2$s', 'dbs-easy-forms' ), '<b>1</b>', (int) count( $steps ) ); ?></div>
					</div>
				<?php endif; ?>
				<?php foreach ( $steps as $i => $fields ) : ?>
					<div class="dbsef-step" data-step="<?php echo (int) $i; ?>" <?php echo $i ? 'hidden' : ''; ?>>
						<?php if ( $title[ $i ] ) : ?><h3 class="dbsef-step-title"><?php echo esc_html( $title[ $i ] ); ?></h3><?php endif; ?>
						<div class="dbsef-grid">
							<?php
							foreach ( $fields as $f ) {
								self::field( $f, $uid );
							}
							?>
						</div>
					</div>
				<?php endforeach; ?>
				<?php if ( $s['spam']['honeypot'] ) : ?>
					<div class="dbsef-hp" aria-hidden="true"><label>Leave this empty <input type="text" name="_dbsef_hp" tabindex="-1" autocomplete="off"></label></div>
				<?php endif; ?>
				<?php if ( 'none' !== $captcha ) : ?><div class="dbsef-captcha"></div><?php endif; ?>
				<div class="dbsef-message" role="alert" aria-live="polite" hidden></div>
				<div class="dbsef-nav">
					<button type="button" class="dbsef-btn dbsef-back" hidden><?php echo esc_html( $s['backText'] ); ?></button>
					<button type="button" class="dbsef-btn dbsef-next dbsef-primary" <?php echo count( $steps ) > 1 ? '' : 'hidden'; ?>><?php echo esc_html( $s['nextText'] ); ?></button>
					<button type="submit" class="dbsef-btn dbsef-submit dbsef-primary" <?php echo count( $steps ) > 1 ? 'hidden' : ''; ?>><?php echo esc_html( $s['submitText'] ); ?></button>
				</div>
			</form>
			<div class="dbsef-success" tabindex="-1" hidden><?php echo wp_kses_post( wpautop( $s['successMessage'] ) ); ?></div>
		</div>
		<?php
		return ob_get_clean();
	}

	private static function field( $f, $uid ) {
		$type  = $f['type'];
		$name  = DBSEF_Fields::input_name( $f );
		$id    = $uid . '-' . $f['id'];
		$req   = $f['required'] ? ' required aria-required="true"' : '';
		$ph    = $f['placeholder'] ? ' placeholder="' . esc_attr( $f['placeholder'] ) . '"' : '';
		$cls   = 'dbsef-field dbsef-w-' . $f['width'] . ' dbsef-t-' . $type;
		$star  = $f['required'] ? ' <span class="dbsef-req" aria-hidden="true">*</span>' : '';
		$help  = $f['help'] ? '<p class="dbsef-help" id="' . esc_attr( $id ) . '-help">' . esc_html( $f['help'] ) . '</p>' : '';
		$desc  = ' aria-describedby="' . esc_attr( $id ) . '-err' . ( $f['help'] ? ' ' . $id . '-help' : '' ) . '"';
		$value = 'hidden' === $type ? self::dynamic( $f['default'] ) : $f['default'];
		if ( 'hidden' === $type ) {
			echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '" data-field="' . esc_attr( $f['id'] ) . '" data-dynamic="' . esc_attr( $f['default'] ) . '">';
			return;
		}
		echo '<div class="' . esc_attr( $cls ) . '" data-field="' . esc_attr( $f['id'] ) . '">';
		if ( 'heading' === $type ) {
			echo '<div class="dbsef-heading">' . ( $f['label'] ? '<h3>' . esc_html( $f['label'] ) . '</h3>' : '' ) . wp_kses_post( wpautop( isset( $f['html'] ) ? $f['html'] : '' ) ) . '</div></div>';
			return;
		}
		$group = in_array( $type, array( 'radio', 'checkbox', 'rating' ), true );
		if ( $group ) {
			echo '<fieldset class="dbsef-group"' . $desc . '><legend class="dbsef-label">' . esc_html( $f['label'] ) . $star . '</legend>'; // phpcs:ignore WordPress.Security.EscapeOutput
		} elseif ( 'consent' !== $type ) {
			echo '<label class="dbsef-label" for="' . esc_attr( $id ) . '">' . esc_html( $f['label'] ) . $star . '</label>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		switch ( $type ) {
			case 'textarea':
				echo '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" rows="4"' . $req . $ph . $desc . ( $f['maxlength'] ? ' maxlength="' . (int) $f['maxlength'] . '"' : '' ) . '>' . esc_textarea( $value ) . '</textarea>'; // phpcs:ignore
				break;
			case 'select':
				echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '"' . $req . $desc . '><option value="">' . esc_html( $f['placeholder'] ? $f['placeholder'] : __( 'Choose…', 'dbs-easy-forms' ) ) . '</option>'; // phpcs:ignore
				foreach ( $f['options'] as $o ) {
					echo '<option value="' . esc_attr( $o['value'] ) . '"' . selected( $value, $o['value'], false ) . '>' . esc_html( $o['label'] ) . '</option>';
				}
				echo '</select>';
				break;
			case 'radio':
			case 'checkbox':
				echo '<div class="dbsef-options">';
				foreach ( $f['options'] as $k => $o ) {
					$oid = $id . '-' . $k;
					echo '<label class="dbsef-option" for="' . esc_attr( $oid ) . '"><input type="' . esc_attr( $type ) . '" id="' . esc_attr( $oid ) . '" name="' . esc_attr( $name . ( 'checkbox' === $type ? '[]' : '' ) ) . '" value="' . esc_attr( $o['value'] ) . '"' . checked( $value, $o['value'], false ) . ( 'radio' === $type && $f['required'] ? ' required' : '' ) . '> <span>' . esc_html( $o['label'] ) . '</span></label>';
				}
				echo '</div>';
				break;
			case 'rating':
				echo '<div class="dbsef-rating">';
				for ( $i = (int) $f['max']; $i >= 1; $i-- ) {
					$oid = $id . '-' . $i;
					echo '<input type="radio" id="' . esc_attr( $oid ) . '" name="' . esc_attr( $name ) . '" value="' . (int) $i . '"' . ( $f['required'] ? ' required' : '' ) . '><label for="' . esc_attr( $oid ) . '" title="' . (int) $i . '"><span class="screen-reader-text">' . (int) $i . '</span>★</label>';
				}
				echo '</div>';
				break;
			case 'consent':
				$text = isset( $f['text'] ) && $f['text'] ? $f['text'] : esc_html( $f['label'] );
				echo '<label class="dbsef-option dbsef-consent" for="' . esc_attr( $id ) . '"><input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="yes"' . $req . $desc . '> <span>' . wp_kses_post( $text ) . $star . '</span></label>'; // phpcs:ignore
				break;
			case 'phone':
				echo '<div class="dbsef-phone"><select name="' . esc_attr( $name ) . '__cc" aria-label="' . esc_attr__( 'Country code', 'dbs-easy-forms' ) . '">';
				foreach ( self::country_codes() as $code => $label ) {
					echo '<option value="' . esc_attr( $code ) . '"' . selected( $f['country'], (string) $code, false ) . '>' . esc_html( $label ) . '</option>';
				}
				echo '</select><input type="tel" inputmode="tel" autocomplete="tel-national" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '"' . $req . $ph . $desc . '></div>'; // phpcs:ignore
				break;
			case 'file':
				echo '<input type="file" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name . ( $f['multiple'] ? '[]' : '' ) ) . '" accept="' . esc_attr( $f['accept'] ) . '"' . ( $f['multiple'] ? ' multiple' : '' ) . $req . $desc . '>'; // phpcs:ignore
				/* translators: %d: megabytes */
				echo '<p class="dbsef-help">' . esc_html( sprintf( __( 'Up to %d MB', 'dbs-easy-forms' ), $f['maxsize'] ) ) . '</p>';
				break;
			default:
				$map  = array( 'name' => 'text', 'email' => 'email', 'number' => 'number', 'date' => 'date', 'time' => 'time', 'url' => 'url', 'text' => 'text' );
				$auto = array( 'name' => 'name', 'email' => 'email', 'url' => 'url' );
				$t    = isset( $map[ $type ] ) ? $map[ $type ] : 'text';
				$x    = '';
				if ( 'number' === $type ) {
					foreach ( array( 'min', 'max', 'step' ) as $a ) {
						if ( '' !== $f[ $a ] ) {
							$x .= ' ' . $a . '="' . esc_attr( $f[ $a ] ) . '"';
						}
					}
				}
				if ( 'text' === $type && ! empty( $f['maxlength'] ) ) {
					$x .= ' maxlength="' . (int) $f['maxlength'] . '"';
				}
				if ( isset( $auto[ $type ] ) ) {
					$x .= ' autocomplete="' . $auto[ $type ] . '"';
				}
				echo '<input type="' . esc_attr( $t ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '"' . $req . $ph . $desc . $x . '>'; // phpcs:ignore
		}
		if ( $group ) {
			echo '</fieldset>';
		}
		echo $help; // phpcs:ignore WordPress.Security.EscapeOutput -- built above with esc_*
		echo '<p class="dbsef-error" id="' . esc_attr( $id ) . '-err" hidden></p></div>';
	}

	/** Hidden field values known on the server: {user_email}, {user_name}, {date}. The browser fills the page ones. */
	public static function dynamic( $v ) {
		$u = wp_get_current_user();
		return strtr( (string) $v, array(
			'{user_email}' => $u && $u->ID ? $u->user_email : '',
			'{user_name}'  => $u && $u->ID ? $u->display_name : '',
			'{date}'       => wp_date( 'Y-m-d' ),
		) );
	}
}
