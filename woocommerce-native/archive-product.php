<?php
/**
 * Native shop and product category pages: title banner plus the same product
 * cards as the native Products page.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_template_part( 'parts/native-header' );

$kn_desc = is_product_taxonomy() ? term_description() : '';
kn_render_section(
	array(
		'type'  => 'page_hero',
		'title' => esc_html( woocommerce_page_title( false ) ),
		'text'  => $kn_desc ? wp_strip_all_tags( $kn_desc ) : '',
	),
	0
);
?>
<section class="kn-products-sec kn-archive">
	<div class="kn-wrap">
		<?php woocommerce_output_all_notices(); ?>
		<?php if ( woocommerce_product_loop() ) : ?>
			<?php if ( (int) $GLOBALS['wp_query']->found_posts > 8 ) : ?>
				<div class="kn-archive__bar"><?php woocommerce_result_count(); ?><?php woocommerce_catalog_ordering(); ?></div>
			<?php endif; ?>
			<div class="kn-products">
				<?php
				woocommerce_product_loop_start();
				while ( have_posts() ) {
					the_post();
					wc_get_template_part( 'content', 'product' );
				}
				woocommerce_product_loop_end();
				?>
			</div>
			<?php woocommerce_pagination(); ?>
		<?php else : ?>
			<p class="kn-archive__empty"><?php esc_html_e( 'No products were found matching your selection.', 'woocommerce' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_template_part( 'parts/native-footer' );
