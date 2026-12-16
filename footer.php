<?php
/**
 * Site footer. Native footer when switched on, else the parent theme's.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( function_exists( 'kn_chrome' ) && kn_chrome() ) {
	get_template_part( 'parts/native-footer', null, array( 'main' => false ) );
	return;
}
require get_template_directory() . '/footer.php';
