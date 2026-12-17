<?php
/**
 * Native cart page: WooCommerce's cart in the same bordered panels as the
 * Elementor cart widget it replaces.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_template_part( 'parts/native-header' );
kn_render_section( array( 'type' => 'page_hero', 'title' => esc_html( get_the_title() ) ), 0 );
?>
<section class="kn-cart-sec">
	<div class="kn-wrap">
		<?php echo do_shortcode( '[woocommerce_cart]' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	</div>
</section>
<?php
get_template_part( 'parts/native-footer' );
