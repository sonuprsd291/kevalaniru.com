<?php
/**
 * Native footer (no Elementor).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<?php if ( ! isset( $args['main'] ) || $args['main'] ) : ?>
</main>
<?php endif; ?>
<footer class="kn-footer">
	<div class="kn-wrap kn-footer__grid">
		<div class="kn-footer__about">
			<img src="<?php echo esc_url( kn_small_image( kn_site( 'logo_white' ) ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="220" loading="lazy">
			<p><?php echo esc_html( kn_site( 'about' ) ); ?></p>
		</div>
		<div>
			<h2 class="kn-footer__title">Product</h2>
			<?php
			kn_footer_links( 'kn-footer-product', array(
				array( 'Shop', '/products/' ),
				array( 'Boxed Aqua', '/boxed-aqua/' ),
				array( 'AlKind WTR', '/alkind-wtr/' ),
				array( 'Kevala Niru', '/kevala-niru/' ),
				array( 'Not A Pet Bottle', '/not-a-pet-bottle/' ),
			) );
			?>
		</div>
		<div>
			<h2 class="kn-footer__title">Support</h2>
			<?php
			kn_footer_links( 'kn-footer-support', array(
				array( 'My account', '/my-account/' ),
				array( 'Become a distributor', '/water-distributorship/' ),
				array( 'Contact Us', '/contact-us/' ),
				array( 'Refund and Return Policy', '/refund-and-return-policy/' ),
				array( 'Terms and Condition', '/terms-and-condition/' ),
				array( 'Gallery', '/gallery/' ),
				array( 'Blogs', '/blogs/' ),
			) );
			?>
		</div>
		<div>
			<h2 class="kn-footer__title">Contact</h2>
			<ul class="kn-footer-links kn-footer-contact">
				<li><a href="<?php echo esc_attr( kn_site( 'phone_href' ) ); ?>"><?php echo esc_html( kn_site( 'phone' ) ); ?></a></li>
				<li><a href="mailto:<?php echo antispambot( kn_site( 'email' ) ); // phpcs:ignore ?>"><?php echo antispambot( kn_site( 'email' ) ); // phpcs:ignore ?></a></li>
				<li><?php echo esc_html( kn_site( 'address' ) ); ?></li>
			</ul>
		</div>
	</div>
	<div class="kn-wrap kn-footer__bottom">
		<p>Copyright © <?php echo esc_html( gmdate( 'Y' ) ); ?> Kevala Niru, All rights reserved. Developed by <a href="https://digitalbrandingstudio.com/" rel="noopener">Digital Branding Studio</a></p>
		<p class="kn-footer__pak"><a href="https://gabletoppak.com/" rel="noopener">Packaging powered by Gabletop Pak</a></p>
	</div>
</footer>
<?php if ( kn_chrome_preview() && ! KN_NATIVE_LIVE ) : ?>
<p class="kn-preview-pill">Preview: new header &amp; footer · <a href="<?php echo esc_url( add_query_arg( 'kn-native', '0' ) ); ?>">Exit preview</a></p>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
