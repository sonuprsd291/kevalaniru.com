<?php
/**
 * Native blog list: posts page, categories, tags, author/date archives and search.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_template_part( 'parts/native-header' );

global $wp_query;
if ( is_search() ) {
	/* translators: %s: search terms */
	$kn_title = sprintf( __( 'Search results for "%s"', 'kevala-niru-child' ), get_search_query() );
	$kn_text  = '';
} elseif ( is_home() ) {
	$kn_title = get_the_title( (int) get_option( 'page_for_posts' ) );
	$kn_title = $kn_title ? $kn_title : __( 'Blogs', 'kevala-niru-child' );
	$kn_text  = __( 'Stories, ideas and updates on sustainable packaging and better water.', 'kevala-niru-child' );
} else {
	$kn_title = wp_strip_all_tags( get_the_archive_title() );
	$kn_text  = wp_strip_all_tags( get_the_archive_description() );
}
?>
<section class="kn-cat-hero" style="--kn-texture:url('<?php echo esc_url( home_url( kn_site( 'hero_texture' ) ) ); ?>')">
	<div class="kn-wrap">
		<?php kn_breadcrumb( true ); ?>
		<h1 class="kn-cat-hero__title"><?php echo esc_html( $kn_title ); ?></h1>
		<?php if ( $kn_text ) : ?>
			<p class="kn-cat-hero__text"><?php echo esc_html( $kn_text ); ?></p>
		<?php endif; ?>
	</div>
</section>

<section class="kn-archive kn-blog">
	<div class="kn-wrap">
		<?php if ( have_posts() ) : ?>
			<div class="kn-posts">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'native/post-card' );
				endwhile;
				?>
			</div>
			<?php
			the_posts_pagination( array(
				'mid_size'  => 1,
				'prev_text' => __( 'Previous', 'kevala-niru-child' ),
				'next_text' => __( 'Next', 'kevala-niru-child' ),
				'class'     => 'kn-pager',
			) );
			?>
		<?php else : ?>
			<div class="kn-empty">
				<p><?php esc_html_e( 'Nothing found. Try another search.', 'kevala-niru-child' ); ?></p>
				<?php get_search_form(); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_template_part( 'parts/native-footer' );
