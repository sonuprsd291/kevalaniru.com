<?php
/** Putting a form on a page: the block editor, Elementor, and the builder's live preview. */

defined( 'ABSPATH' ) || exit;

class DBSEF_Integrations {

	public static function init() {
		add_action( 'init', array( __CLASS__, 'block' ) );
		add_action( 'elementor/widgets/register', array( __CLASS__, 'elementor' ) );
		add_action( 'template_redirect', array( __CLASS__, 'preview' ) );
	}

	/** Block "DBS Easy Form" (no build step: plain script using the editor's own libraries). */
	public static function block() {
		if ( ! function_exists( 'register_block_type' ) ) {
			return;
		}
		wp_register_script( 'dbsef-block', DBSEF_URL . 'assets/block.js', array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-server-side-render', 'wp-i18n' ), DBSEF_VERSION, true );
		wp_localize_script( 'dbsef-block', 'DBSEF_BLOCK', array(
			'forms' => array_map( function ( $f ) { return array( 'value' => $f['id'], 'label' => $f['title'] ); }, is_admin() ? DBSEF_Forms::all() : array() ),
			'new'   => admin_url( 'admin.php?page=dbsef-forms' ),
		) );
		register_block_type( 'dbs-easy-forms/form', array(
			'api_version'     => 2,
			'editor_script'   => 'dbsef-block',
			'attributes'      => array( 'formId' => array( 'type' => 'number', 'default' => 0 ) ),
			'render_callback' => function ( $atts ) {
				return DBSEF_Render::render( isset( $atts['formId'] ) ? (int) $atts['formId'] : 0 );
			},
		) );
	}

	public static function elementor( $widgets ) {
		require_once DBSEF_DIR . 'includes/class-dbsef-elementor.php';
		$widgets->register( new DBSEF_Elementor_Widget() );
	}

	/** Builder's "Preview": the form on a plain page with the site's own styles (admins only). */
	public static function preview() {
		if ( empty( $_GET['dbsef_preview'] ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		check_admin_referer( 'dbsef_preview' );
		$id = absint( $_GET['dbsef_preview'] );
		show_admin_bar( false );
		?>
		<!doctype html>
		<html <?php language_attributes(); ?>>
		<head><meta charset="<?php bloginfo( 'charset' ); ?>"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><?php wp_head(); ?>
		<style>body{background:#f6f7f9;margin:0}.dbsef-preview{max-width:720px;margin:32px auto;padding:24px;background:#fff;border-radius:16px;box-shadow:0 1px 3px rgba(0,0,0,.08)}</style></head>
		<body <?php body_class(); ?>><div class="dbsef-preview"><?php echo DBSEF_Render::render( $id ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div><?php wp_footer(); ?></body>
		</html>
		<?php
		exit;
	}
}
