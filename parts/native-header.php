<?php
/**
 * Native header (no Elementor).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( isset( $args['body_class'] ) ? $args['body_class'] : 'kn-native' ); ?>>
<?php wp_body_open(); ?>
<a class="kn-skip" href="#kn-main"><?php esc_html_e( 'Skip to content', 'kevala-niru-child' ); ?></a>
<header class="kn-header">
	<div class="kn-header__bar">
		<a class="kn-brands" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> home">
			<?php // Lazy, so the logo set that this screen hides is not downloaded. ?>
			<?php foreach ( kn_site( 'brand_logos' ) as $i => $logo ) : ?>
				<img class="kn-brands__logo kn-brands__logo--<?php echo (int) $i; ?>" src="<?php echo esc_url( kn_small_image( $logo[0] ) ); ?>" alt="<?php echo esc_attr( $logo[1] ); ?>" height="40" loading="lazy">
			<?php endforeach; ?>
			<?php foreach ( array( array( 'Kevala-niru-02-e1733213766626.png', 'Kevala Niru' ), array( 'Alkind-Logo-02-e1733213839252.png', 'AlKind WTR' ), array( 'BOXED-AQUA-Logo-02-e1733213784802.png', 'Boxed Aqua' ) ) as $logo ) : ?>
				<img class="kn-brands__mobile" src="<?php echo esc_url( kn_small_image( '/wp-content/uploads/2024/11/' . $logo[0] ) ); ?>" alt="<?php echo esc_attr( $logo[1] ); ?>" height="26" loading="lazy">
			<?php endforeach; ?>
		</a>

		<nav class="kn-nav" id="kn-nav" aria-label="<?php esc_attr_e( 'Main', 'kevala-niru-child' ); ?>">
			<?php
			if ( has_nav_menu( 'kn-primary' ) ) {
				wp_nav_menu( array( 'theme_location' => 'kn-primary', 'container' => false, 'menu_class' => 'kn-menu', 'depth' => 2 ) );
			} else {
				kn_fallback_primary_menu();
			}
			echo kn_currency_switch( 'kn-currency--menu' ); // phpcs:ignore WordPress.Security.EscapeOutput
			?>
		</nav>

		<div class="kn-header__actions">
			<?php echo kn_currency_switch( 'kn-currency--bar' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php if ( function_exists( 'wc_get_cart_url' ) ) : ?>
				<a class="kn-cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="<?php esc_attr_e( 'Cart', 'kevala-niru-child' ); ?>">
					<?php echo kn_icon( 'bag' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<span class="kn-cart-count"><?php echo WC()->cart ? (int) WC()->cart->get_cart_contents_count() : 0; ?></span>
				</a>
			<?php endif; ?>
			<button class="kn-burger" type="button" aria-controls="kn-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Menu', 'kevala-niru-child' ); ?>">
				<?php echo kn_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</button>
		</div>
	</div>
</header>
<?php if ( ! isset( $args['main'] ) || $args['main'] ) : ?>
<main id="kn-main" class="kn-main">
<?php endif; ?>
