<?php
/**
 * Native cart page: brand band with checkout steps, cart table and totals.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_template_part( 'parts/native-header' );
?>
<section class="kn-woo-page kn-woo-page--cart">
	<div class="kn-wrap">
		<header class="kn-woo-page__head">
			<h1 class="kn-woo-page__title"><?php esc_html_e( 'Your cart', 'kevala-niru-child' ); ?></h1>
			<ol class="kn-steps" aria-label="<?php esc_attr_e( 'Checkout progress', 'kevala-niru-child' ); ?>">
				<li class="is-current"><?php esc_html_e( 'Cart', 'kevala-niru-child' ); ?></li>
				<li><?php esc_html_e( 'Details & payment', 'kevala-niru-child' ); ?></li>
				<li><?php esc_html_e( 'Confirmation', 'kevala-niru-child' ); ?></li>
			</ol>
		</header>
		<div class="kn-cart-sec">
			<?php echo do_shortcode( '[woocommerce_cart]' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
	</div>
</section>
<?php
get_template_part( 'parts/native-footer' );
