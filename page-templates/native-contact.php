<?php
/**
 * Template Name: Kevala Native – Contact
 *
 * Contact page without Elementor. The hero intro is the page excerpt (or the
 * page content when there is no excerpt); contact details come from kn_site().
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
// Not get_header(): Elementor Pro's theme builder hooks it to swap in its own header.
get_template_part( 'parts/native-header' );

while ( have_posts() ) :
	the_post();
	$intro = has_excerpt() ? get_the_excerpt() : '';
	?>
	<section class="kn-hero" style="--kn-texture:url('<?php echo esc_url( home_url( kn_site( 'hero_texture' ) ) ); ?>')">
		<div class="kn-wrap kn-hero__inner">
			<h1 class="kn-hero__title"><?php the_title(); ?></h1>
			<?php if ( $intro ) : ?>
				<p class="kn-hero__text"><?php echo esc_html( $intro ); ?></p>
			<?php else : ?>
				<p class="kn-hero__text">Kevala Niru is not just water—it’s a conscious choice. Our premium water is packaged responsibly, ensuring that every drop you drink is not only pristine but also contributes to a healthier planet. With our luxury gable top cartons, you elevate your hydration experience while reducing your carbon footprint.</p>
			<?php endif; ?>
		</div>
	</section>

	<section class="kn-wrap kn-contact">
		<div class="kn-card kn-contact__info">
			<h2 class="kn-contact__heading">Get in touch</h2>
			<ul class="kn-contact__list">
				<li>
					<span class="kn-contact__icon"><?php echo kn_icon( 'phone' ); // phpcs:ignore ?></span>
					<span><strong>Call us</strong><a href="<?php echo esc_attr( kn_site( 'phone_href' ) ); ?>"><?php echo esc_html( kn_site( 'phone' ) ); ?></a></span>
				</li>
				<li>
					<span class="kn-contact__icon"><?php echo kn_icon( 'mail' ); // phpcs:ignore ?></span>
					<span><strong>Email us</strong><a href="mailto:<?php echo antispambot( kn_site( 'email' ) ); // phpcs:ignore ?>"><?php echo antispambot( kn_site( 'email' ) ); // phpcs:ignore ?></a></span>
				</li>
				<li>
					<span class="kn-contact__icon"><?php echo kn_icon( 'pin' ); // phpcs:ignore ?></span>
					<span><strong>Registered Address</strong><?php echo esc_html( kn_site( 'address' ) ); ?></span>
				</li>
			</ul>
		</div>

		<div class="kn-contact__form">
			<h2 class="kn-contact__heading">Enquire Form</h2>
			<?php
			if ( function_exists( 'gravity_form' ) ) {
				gravity_form( kn_site( 'contact_form' ), false, false, false, null, true );
			} else {
				printf( '<p>Email us at <a href="mailto:%1$s">%1$s</a>.</p>', antispambot( kn_site( 'email' ) ) ); // phpcs:ignore
			}
			$extra = trim( get_the_content() );
			if ( $extra && false === strpos( $extra, 'elementor' ) ) {
				echo '<div class="kn-content">' . apply_filters( 'the_content', $extra ) . '</div>'; // phpcs:ignore
			}
			?>
		</div>
	</section>
	<?php
endwhile;

get_template_part( 'parts/native-footer' );
