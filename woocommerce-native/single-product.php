<?php
/**
 * Native single product page (redesigned): gallery card and buy box on a
 * light band, then specifications and more products.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_template_part( 'parts/native-header' );

while ( have_posts() ) :
	the_post();
	global $product;
	if ( ! $product instanceof WC_Product ) {
		$product = wc_get_product( get_the_ID() );
	}
	if ( post_password_required() ) {
		echo '<section class="kn-pdp-hero"><div class="kn-wrap">' . get_the_password_form() . '</div></section>'; // phpcs:ignore WordPress.Security.EscapeOutput
		continue;
	}
	$kn_save = kn_sale_badge( $product );
	?>
	<section class="kn-pdp-hero">
		<div class="kn-wrap">
			<?php kn_breadcrumb(); ?>
			<?php woocommerce_output_all_notices(); ?>
			<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'kn-pdp', $product ); ?>>
				<div class="kn-pdp__media">
					<?php echo $kn_save; // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php woocommerce_show_product_images(); ?>
				</div>
				<div class="kn-pdp__summary summary entry-summary">
					<h1 class="kn-pdp__title product_title"><?php the_title(); ?></h1>
					<div class="kn-pdp__price" data-default="<?php echo esc_attr( kn_price_html( $product ) ); ?>"><?php echo kn_price_html( $product ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
					<?php if ( $product->get_short_description() ) : ?>
						<div class="kn-pdp__excerpt woocommerce-product-details__short-description">
							<?php echo apply_filters( 'woocommerce_short_description', $product->get_short_description() ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						</div>
					<?php endif; ?>
					<div class="kn-pdp__cart"><?php woocommerce_template_single_add_to_cart(); ?></div>
					<ul class="kn-trust">
						<li><?php echo kn_shop_icon( 'leaf' ); // phpcs:ignore ?><span><?php esc_html_e( 'Eco-friendly carton packaging', 'kevala-niru-child' ); ?></span></li>
						<li><?php echo kn_shop_icon( 'lock' ); // phpcs:ignore ?><span><?php esc_html_e( 'Secure checkout', 'kevala-niru-child' ); ?></span></li>
						<li><?php echo kn_shop_icon( 'phone' ); // phpcs:ignore ?><span><?php esc_html_e( 'Bulk orders:', 'kevala-niru-child' ); ?> <a href="<?php echo esc_attr( kn_site( 'phone_href' ) ); ?>"><?php echo esc_html( kn_site( 'phone' ) ); ?></a></span></li>
					</ul>
				</div>
			</div>
		</div>
	</section>

	<?php
	$kn_desc = trim( get_the_content() );
	if ( $product->has_attributes() || $kn_desc ) :
		?>
		<section class="kn-pdp-details">
			<div class="kn-wrap kn-pdp-details__grid<?php echo $kn_desc && $product->has_attributes() ? '' : ' is-single'; ?>">
				<?php if ( $kn_desc ) : ?>
					<div class="kn-pdp-card">
						<h2 class="kn-pdp-card__title"><?php esc_html_e( 'About this product', 'kevala-niru-child' ); ?></h2>
						<div class="kn-prose"><?php the_content(); ?></div>
					</div>
				<?php endif; ?>
				<?php if ( $product->has_attributes() ) : ?>
					<div class="kn-pdp-card">
						<h2 class="kn-pdp-card__title"><?php esc_html_e( 'Available options', 'kevala-niru-child' ); ?></h2>
						<?php wc_display_product_attributes( $product ); ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php
	$kn_more = wc_get_products( array( 'status' => 'publish', 'limit' => 4, 'exclude' => array( $product->get_id() ), 'orderby' => 'menu_order', 'order' => 'ASC', 'visibility' => 'catalog' ) );
	if ( $kn_more ) :
		?>
		<section class="kn-more">
			<div class="kn-wrap">
				<h2 class="kn-more__title"><?php esc_html_e( 'More from our brands', 'kevala-niru-child' ); ?></h2>
				<div class="kn-grid">
					<?php
					foreach ( $kn_more as $kn_p ) {
						echo kn_product_card( $kn_p ); // phpcs:ignore WordPress.Security.EscapeOutput
					}
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>
	<?php
	if ( ! class_exists( 'RankMath' ) && isset( WC()->structured_data ) ) {
		WC()->structured_data->generate_product_data( $product );
	}
endwhile;

get_template_part( 'parts/native-footer' );
