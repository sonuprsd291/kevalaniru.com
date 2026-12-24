<?php
/**
 * Native blog post: navy title band, readable article column, share links,
 * then three more articles.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_template_part( 'parts/native-header' );

while ( have_posts() ) :
	the_post();
	$kn_url   = rawurlencode( get_permalink() );
	$kn_title = rawurlencode( html_entity_decode( get_the_title(), ENT_QUOTES, 'UTF-8' ) );
	$kn_mins  = max( 1, (int) round( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 220 ) );
	?>
	<section class="kn-cat-hero kn-post-hero" style="--kn-texture:url('<?php echo esc_url( home_url( kn_site( 'hero_texture' ) ) ); ?>')">
		<div class="kn-wrap">
			<?php kn_breadcrumb( true ); ?>
			<h1 class="kn-cat-hero__title"><?php the_title(); ?></h1>
			<p class="kn-cat-hero__count">
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				<?php /* translators: %d: minutes */ ?>
				<span aria-hidden="true">·</span> <?php echo esc_html( sprintf( _n( '%d min read', '%d min read', $kn_mins, 'kevala-niru-child' ), $kn_mins ) ); ?>
			</p>
		</div>
	</section>

	<article <?php post_class( 'kn-article' ); ?>>
		<div class="kn-wrap kn-article__wrap">
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="kn-article__media"><?php the_post_thumbnail( 'large' ); ?></figure>
			<?php endif; ?>
			<div class="kn-prose">
				<?php the_content(); ?>
				<?php wp_link_pages(); ?>
			</div>
			<div class="kn-share">
				<span class="kn-share__label"><?php esc_html_e( 'Share this article', 'kevala-niru-child' ); ?></span>
				<a href="https://wa.me/?text=<?php echo $kn_title . '%20' . $kn_url; // phpcs:ignore ?>" target="_blank" rel="noopener">WhatsApp</a>
				<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $kn_url; // phpcs:ignore ?>" target="_blank" rel="noopener">Facebook</a>
				<a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $kn_url; // phpcs:ignore ?>" target="_blank" rel="noopener">LinkedIn</a>
				<a href="https://twitter.com/intent/tweet?url=<?php echo $kn_url; // phpcs:ignore ?>&amp;text=<?php echo $kn_title; // phpcs:ignore ?>" target="_blank" rel="noopener">X</a>
			</div>
		</div>
	</article>
	<?php
endwhile;

// Custom labels are not offered, so that article is not promoted here.
$kn_skip = get_page_by_path( 'corporate-hydration-changer-gabletop-cartons-with-customized-labels', OBJECT, 'post' );
$kn_more = new WP_Query( array(
	'post_type'           => 'post',
	'posts_per_page'      => 3,
	'post__not_in'        => array_filter( array( get_queried_object_id(), $kn_skip ? $kn_skip->ID : 0 ) ),
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
) );
if ( $kn_more->have_posts() ) :
	?>
	<section class="kn-archive kn-blog kn-blog--more">
		<div class="kn-wrap">
			<h2 class="kn-more__title"><?php esc_html_e( 'More articles', 'kevala-niru-child' ); ?></h2>
			<div class="kn-posts">
				<?php
				while ( $kn_more->have_posts() ) :
					$kn_more->the_post();
					get_template_part( 'native/post-card' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
	<?php
endif;

get_template_part( 'parts/native-footer' );
