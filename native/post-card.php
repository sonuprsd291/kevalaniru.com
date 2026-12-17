<?php
/**
 * One post card (used in the blog list and "More articles").
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'kn-post' ); ?>>
	<a class="kn-post__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'medium_large', array( 'class' => 'kn-post__img', 'loading' => 'lazy' ) );
		} else {
			echo '<span class="kn-post__img kn-post__img--blank"></span>';
		}
		?>
	</a>
	<div class="kn-post__body">
		<p class="kn-post__meta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
		<h2 class="kn-post__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p class="kn-post__excerpt"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 22 ) ); ?></p>
		<a class="kn-post__more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'kevala-niru-child' ); ?> <span aria-hidden="true">→</span></a>
	</div>
</article>
