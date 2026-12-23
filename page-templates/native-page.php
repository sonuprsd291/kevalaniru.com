<?php
/**
 * Template Name: Kevala Native – Basic page
 *
 * Title hero plus the page content from the editor, without Elementor.
 * Use for text pages (policies, terms) and pages rebuilt in the block editor.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
// Not get_header(): Elementor Pro's theme builder hooks it to swap in its own header.
get_template_part( 'parts/native-header' );

while ( have_posts() ) :
	the_post();
	?>
	<section class="kn-hero" style="--kn-texture:url('<?php echo esc_url( home_url( kn_site( 'hero_texture' ) ) ); ?>')">
		<div class="kn-wrap kn-hero__inner">
			<h1 class="kn-hero__title"><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="kn-hero__text"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</div>
	</section>
	<article class="kn-wrap kn-content kn-section">
		<?php the_content(); ?>
	</article>
	<?php
endwhile;

get_template_part( 'parts/native-footer' );
