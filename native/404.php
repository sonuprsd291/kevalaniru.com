<?php
/**
 * Native "page not found".
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_template_part( 'parts/native-header' );
?>
<section class="kn-cat-hero" style="--kn-texture:url('<?php echo esc_url( home_url( kn_site( 'hero_texture' ) ) ); ?>')">
	<div class="kn-wrap">
		<h1 class="kn-cat-hero__title"><?php esc_html_e( 'Page not found', 'kevala-niru-child' ); ?></h1>
		<p class="kn-cat-hero__text"><?php esc_html_e( 'The page you are looking for has moved or no longer exists.', 'kevala-niru-child' ); ?></p>
	</div>
</section>
<section class="kn-archive">
	<div class="kn-wrap kn-empty">
		<p>
			<a class="kn-btn kn-btn--primary" href="<?php echo esc_url( home_url( "/" ) ); ?>"><?php esc_html_e( 'Go to the home page', 'kevala-niru-child' ); ?></a>
			<a class="kn-btn kn-btn--ghost" href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'Shop water', 'kevala-niru-child' ); ?></a>
		</p>
		<?php get_search_form(); ?>
	</div>
</section>
<?php
get_template_part( 'parts/native-footer' );
