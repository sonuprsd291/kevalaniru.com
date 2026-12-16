<?php
/** Deleting the plugin: forms and entries are kept unless "Keep forms and entries" was switched off in Settings. */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

$dbsef_settings = (array) get_option( 'dbsef_settings', array() );
if ( ! isset( $dbsef_settings['keep_data'] ) || ! empty( $dbsef_settings['keep_data'] ) ) {
	return;
}

global $wpdb;
$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}dbsef_entries" ); // phpcs:ignore
foreach ( get_posts( array( 'post_type' => 'dbsef_form', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids' ) ) as $dbsef_id ) {
	wp_delete_post( $dbsef_id, true );
}
delete_option( 'dbsef_settings' );
delete_option( 'dbsef_db_version' );
delete_transient( 'dbsef_crm_meta' );
wp_clear_scheduled_hook( 'dbsef_retry' );
