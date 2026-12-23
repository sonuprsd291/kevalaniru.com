<?php
/**
 * Plugin Name:       DBS Easy Forms
 * Description:       Lead forms with multi-step pages, conditional logic, file uploads, spam protection and full ad tracking, sent straight to DBS Easy CRM. Build forms here or load the ones saved in the CRM.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Marketing with DBS
 * License:           GPL-2.0-or-later
 * Text Domain:       dbs-easy-forms
 */

defined( 'ABSPATH' ) || exit;

define( 'DBSEF_VERSION', '1.0.0' );
define( 'DBSEF_FILE', __FILE__ );
define( 'DBSEF_DIR', plugin_dir_path( __FILE__ ) );
define( 'DBSEF_URL', plugin_dir_url( __FILE__ ) );

require_once DBSEF_DIR . 'includes/class-dbsef-fields.php';
require_once DBSEF_DIR . 'includes/class-dbsef-settings.php';
require_once DBSEF_DIR . 'includes/class-dbsef-crm.php';
require_once DBSEF_DIR . 'includes/class-dbsef-forms.php';
require_once DBSEF_DIR . 'includes/class-dbsef-entries.php';
require_once DBSEF_DIR . 'includes/class-dbsef-render.php';
require_once DBSEF_DIR . 'includes/class-dbsef-submit.php';
require_once DBSEF_DIR . 'includes/class-dbsef-admin.php';
require_once DBSEF_DIR . 'includes/class-dbsef-integrations.php';

register_activation_hook( __FILE__, array( 'DBSEF_Entries', 'install' ) );
register_activation_hook( __FILE__, array( 'DBSEF_Entries', 'schedule' ) );
register_deactivation_hook( __FILE__, array( 'DBSEF_Entries', 'unschedule' ) );

add_action( 'plugins_loaded', function () {
	DBSEF_Entries::maybe_upgrade();
	DBSEF_Forms::init();
	DBSEF_Settings::init();
	DBSEF_Render::init();
	DBSEF_Submit::init();
	DBSEF_Entries::init();
	DBSEF_Admin::init();
	DBSEF_Integrations::init();
} );
