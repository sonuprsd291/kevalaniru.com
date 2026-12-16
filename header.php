<?php
/**
 * Site header. Uses the native (Elementor-free) header when it is switched
 * on, otherwise the parent theme's header (Elementor Pro theme builder).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( function_exists( 'kn_chrome' ) && kn_chrome() ) {
	get_template_part( 'parts/native-header', null, array( 'main' => false, 'body_class' => 'kn-chrome' ) );
	return;
}
require get_template_directory() . '/header.php';
