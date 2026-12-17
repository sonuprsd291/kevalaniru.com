<?php
/**
 * Native single product page: same layout as the ShopEngine template
 * (title banner; gallery left; title, short description, options, add to
 * cart and attributes right).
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
		echo '<section class="kn-wrap kn-pdp-sec">' . get_the_password_form() . '</section>'; // phpcs:ignore WordPress.Security.EscapeOutput
		continue;
	}
	kn_render_section( array( 'type' => 'page_hero', 'title' => esc_html( get_the_title() ) ), 0 );
	?>
	<section class="kn-pdp-sec">
		<div class="kn-wrap">
			<?php woocommerce_output_all_notices(); ?>
			<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'kn-pdp', $product ); ?>>
				<div class="kn-pdp__media">
					<?php echo kn_sale_badge( $product ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php woocommerce_show_product_images(); ?>
				</div>
				<div class="kn-pdp__summary summary entry-summary">
					<h2 class="kn-pdp__title product_title"><?php the_title(); ?></h2>
					<?php if ( $product->get_short_description() ) : ?>
						<div class="kn-pdp__excerpt woocommerce-product-details__short-description">
							<?php echo apply_filters( 'woocommerce_short_description', $product->get_short_description() ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						</div>
					<?php endif; ?>
					<?php if ( ! $product->is_type( 'variable' ) ) : ?>
						<div class="kn-pdp__price"><?php woocommerce_template_single_price(); ?></div>
					<?php endif; ?>
					<div class="kn-pdp__cart"><?php woocommerce_template_single_add_to_cart(); ?></div>
					<?php if ( $product->has_attributes() ) : ?>
						<div class="kn-pdp__attrs"><?php wc_display_product_attributes( $product ); ?></div>
					<?php endif; ?>
				</div>
			</div>
			<?php
			if ( ! class_exists( 'RankMath' ) && isset( WC()->structured_data ) ) {
				WC()->structured_data->generate_product_data( $product );
			}
			?>
		</div>
	</section>
	<?php
endwhile;

get_template_part( 'parts/native-footer' );
