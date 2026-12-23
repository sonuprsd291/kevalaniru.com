<?php
/**
 * Native checkout, order confirmation and My account pages: light brand band
 * with the page title and secure-checkout steps, then WooCommerce's content
 * (Checkout block or account shortcode) styled to the brand.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_template_part( 'parts/native-header' );

$kn_is_checkout = is_checkout();
$kn_received    = $kn_is_checkout && is_wc_endpoint_url( 'order-received' );
$kn_pay         = $kn_is_checkout && is_wc_endpoint_url( 'order-pay' );
$kn_title       = get_the_title();
if ( $kn_received ) {
	$kn_title = __( 'Thank you for your order', 'kevala-niru-child' );
} elseif ( $kn_pay ) {
	$kn_title = __( 'Complete your payment', 'kevala-niru-child' );
}
?>
<section class="kn-woo-page<?php echo $kn_is_checkout ? ' kn-woo-page--checkout' : ' kn-woo-page--account'; ?><?php echo $kn_pay ? ' kn-woo-page--pay' : ''; ?>">
	<div class="kn-wrap">
		<header class="kn-woo-page__head">
			<h1 class="kn-woo-page__title"><?php echo esc_html( $kn_title ); ?></h1>
			<?php if ( $kn_is_checkout ) : ?>
				<ol class="kn-steps" aria-label="<?php esc_attr_e( 'Checkout progress', 'kevala-niru-child' ); ?>">
					<li class="is-done"><a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'Cart', 'kevala-niru-child' ); ?></a></li>
					<li class="<?php echo $kn_received ? 'is-done' : 'is-current'; ?>"><?php esc_html_e( 'Payment', 'kevala-niru-child' ); ?></li>
					<li class="<?php echo $kn_received ? 'is-current' : ''; ?>"><?php esc_html_e( 'Confirmation', 'kevala-niru-child' ); ?></li>
				</ol>
				<?php if ( ! $kn_received ) : ?>
					<p class="kn-secure"><?php echo kn_shop_icon( 'lock' ); // phpcs:ignore ?> <?php esc_html_e( 'Secure checkout. Payments are processed by Razorpay; we never see your card details.', 'kevala-niru-child' ); ?></p>
				<?php endif; ?>
			<?php endif; ?>
		</header>
		<div class="kn-woo-page__body">
			<?php
			while ( have_posts() ) {
				the_post();
				the_content();
			}
			?>
		</div>
	</div>
</section>
<?php
get_template_part( 'parts/native-footer' );
