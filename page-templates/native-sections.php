<?php
/**
 * Template Name: Kevala Native – Designed page
 *
 * Renders the page from content/pages/{slug}.php (sections), without
 * Elementor. Falls back to the basic layout when there is no content file.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$kn_page = kn_page_sections( get_post_field( 'post_name', get_queried_object_id() ) );

if ( $kn_page && ! empty( $kn_page['fonts'] ) ) {
	wp_enqueue_style( 'kn-page-fonts', $kn_page['fonts'], array(), null );
}

// Not get_header(): Elementor Pro's theme builder hooks it to swap in its own header.
get_template_part( 'parts/native-header' );

if ( $kn_page ) {
	$style = empty( $kn_page['accent'] ) ? '' : ' style="--kn-accent:' . esc_attr( $kn_page['accent'] ) . ';' . ( empty( $kn_page['accent_ink'] ) ? '' : '--kn-accent-ink:' . esc_attr( $kn_page['accent_ink'] ) . ';' ) . '"';
	printf( '<div class="kn-page kn-page--%s"%s>', esc_attr( get_post_field( 'post_name', get_queried_object_id() ) ), $style ); // phpcs:ignore
	ob_start();
	foreach ( $kn_page['sections'] as $i => $section ) {
		kn_render_section( $section, $i );
	}
	echo kn_responsive_images( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput -- built by kn_render_section().
	echo '</div>';
} else {
	while ( have_posts() ) :
		the_post();
		kn_render_section( array( 'type' => 'page_hero' ), 0 );
		kn_render_section( array( 'type' => 'content' ), 1 );
	endwhile;
}

get_template_part( 'parts/native-footer' );
