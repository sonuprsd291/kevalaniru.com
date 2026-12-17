<?php
/**
 * Native shop and product category pages (redesigned): compact banner with
 * breadcrumb and count, then product cards with prices and sizes.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_template_part( 'parts/native-header' );

global $wp_query;
$kn_desc  = is_product_taxonomy() ? wp_strip_all_tags( term_description() ) : '';
$kn_total = (int) $wp_query->found_posts;
?>
<section class="kn-cat-hero" style="--kn-texture:url('<?php echo esc_url( home_url( kn_site( 'hero_texture' ) ) ); ?>')">
	<div class="kn-wrap">
		<?php kn_breadcrumb( true ); ?>
		<h1 class="kn-cat-hero__title"><?php echo esc_html( is_product_category( 'uncategorized' ) ? __( 'Shop all water', 'kevala-niru-child' ) : woocommerce_page_title( false ) ); ?></h1>
		<p class="kn-cat-hero__text">
			<?php
			echo esc_html( $kn_desc ? $kn_desc : __( 'Premium packaged drinking water in eco-friendly GableTop Pak cartons.', 'kevala-niru-child' ) );
			?>
		</p>
		<p class="kn-cat-hero__count">
			<?php
			/* translators: %d: number of products */
			echo esc_html( sprintf( _n( '%d product', '%d products', $kn_total, 'kevala-niru-child' ), $kn_total ) );
			?>
		</p>
	</div>
</section>

<section class="kn-archive">
	<div class="kn-wrap">
		<?php woocommerce_output_all_notices(); ?>
		<?php if ( have_posts() ) : ?>
			<?php if ( $kn_total > 8 ) : ?>
				<div class="kn-archive__bar"><?php woocommerce_result_count(); ?><?php woocommerce_catalog_ordering(); ?></div>
			<?php endif; ?>
			<div class="kn-grid">
				<?php
				while ( have_posts() ) {
					the_post();
					echo kn_product_card( wc_get_product( get_the_ID() ) ); // phpcs:ignore WordPress.Security.EscapeOutput
				}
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
