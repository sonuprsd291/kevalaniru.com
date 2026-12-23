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
					<?php $kn_brand = kn_product_brand( $product ); ?>
					<?php if ( $kn_brand ) : ?>
						<p class="kn-pdp__brand"><?php echo esc_html( $kn_brand ); ?></p>
					<?php endif; ?>
					<h1 class="kn-pdp__title product_title"><?php the_title(); ?></h1>
					<div class="kn-pdp__pricebox">
						<div class="kn-pdp__price" data-default="<?php echo esc_attr( kn_price_html( $product ) ); ?>"><?php echo kn_price_html( $product ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
						<p class="kn-pdp__unit" data-symbol="<?php echo esc_attr( html_entity_decode( get_woocommerce_currency_symbol() ) ); ?>" hidden></p>
						<p class="kn-pdp__tax"><?php esc_html_e( 'Inclusive of all taxes', 'kevala-niru-child' ); ?></p>
					</div>
					<?php $kn_excerpt = kn_clean_excerpt( apply_filters( 'woocommerce_short_description', $product->get_short_description() ) ); ?>
					<?php if ( $kn_excerpt ) : ?>
						<div class="kn-pdp__excerpt woocommerce-product-details__short-description">
							<?php echo $kn_excerpt; // phpcs:ignore WordPress.Security.EscapeOutput ?>
						</div>
					<?php endif; ?>
					<div class="kn-pdp__cart"><?php woocommerce_template_single_add_to_cart(); ?></div>
					<ul class="kn-trust">
						<li><?php echo kn_shop_icon( 'leaf' ); // phpcs:ignore ?><span><?php esc_html_e( 'Sustainable GableTop Pak carton', 'kevala-niru-child' ); ?></span></li>
						<li><?php echo kn_shop_icon( 'lock' ); // phpcs:ignore ?><span><?php esc_html_e( 'Secure payment', 'kevala-niru-child' ); ?></span></li>
						<li><?php echo kn_shop_icon( 'phone' ); // phpcs:ignore ?><span><?php esc_html_e( 'Bulk & corporate orders', 'kevala-niru-child' ); ?> <a href="<?php echo esc_attr( kn_site( 'phone_href' ) ); ?>"><?php echo esc_html( kn_site( 'phone' ) ); ?></a></span></li>
					</ul>
				</div>
			</div>
		</div>
	</section>

	<?php
	$kn_desc    = trim( get_the_content() );
	$kn_content = function_exists( 'kn_product_content' ) ? kn_product_content( $product->get_slug() ) : array();
	$kn_prices  = $kn_content ? kn_price_table( $product ) : '';
	if ( $kn_content ) :
		if ( $kn_prices ) :
			?>
			<section class="kn-sec kn-prices-sec">
				<div class="kn-wrap kn-narrow">
					<h2 class="kn-title"><?php echo esc_html( $kn_content['price_title'] ); ?></h2>
					<?php echo $kn_prices; // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</div>
			</section>
			<?php
		endif;
		if ( ! empty( $kn_content['facts'] ) ) {
			kn_render_section( array( 'type' => 'facts', 'title' => 'Product facts', 'rows' => $kn_content['facts'], 'class' => 'kn-pdp-facts' ), 1 );
		}
		kn_render_section( array( 'type' => 'faq', 'tone' => 'cream', 'title' => $kn_content['faq_title'], 'items' => $kn_content['faqs'] ), 2 );
	elseif ( $product->has_attributes() || $kn_desc ) :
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

	<section class="kn-why">
		<div class="kn-wrap kn-why__inner">
			<div>
				<p class="kn-pdp__brand"><?php esc_html_e( 'Why cartons', 'kevala-niru-child' ); ?></p>
				<h2 class="kn-why__title"><?php esc_html_e( 'Pure water. Packed responsibly.', 'kevala-niru-child' ); ?></h2>
				<p class="kn-why__text"><?php echo esc_html( kn_site( 'about' ) ); ?></p>
			</div>
			<a class="kn-why__link" href="<?php echo esc_url( home_url( '/sustainability/' ) ); ?>"><?php esc_html_e( 'Our sustainability promise', 'kevala-niru-child' ); ?> &rarr;</a>
		</div>
	</section>

	<div class="kn-sticky" hidden>
		<div class="kn-sticky__info">
			<span class="kn-sticky__name"><?php the_title(); ?></span>
			<span class="kn-sticky__price"><?php echo kn_price_html( $product ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
		</div>
		<button type="button" class="kn-sticky__btn"><?php esc_html_e( 'Add to cart', 'kevala-niru-child' ); ?></button>
	</div>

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
