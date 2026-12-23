<?php
/** Impact: editorial layout (Inter Tight + JetBrains Mono), same copy as the Elementor page. */
$u = function ( $p ) {
	return esc_url( home_url( $p ) );
};
$head = function ( $label, $title, $tone = '' ) {
	return sprintf( '<section class="ki-head%s"><div class="kn-wrap ki-head__grid"><p class="ki-label">%s</p><h2 class="ki-h2">%s</h2></div></section>', $tone, esc_html( $label ), esc_html( $title ) );
};
$steps = array(
	array( 'Scan', 'Scan the QR code on your carton to access your contribution through Grow Billion Trees.' ),
	array( 'Plant', 'Your scan is linked to a verified tree plantation initiative carried out through Grow Billion Trees.' ),
	array( 'Tag', 'Every tree is geo-tagged with real coordinates and monitored through satellite imagery as it grows.' ),
	array( 'Prove', 'Receive a personalized Certificate of Contribution with your name, your contribution, and a unique verification record linked to the plantation.' ),
);
ob_start();
?>
<div class="ki">
	<section class="ki-top">
		<div class="kn-wrap ki-meta"><p>[Forest] — Verified</p><p>Earth · In partnership with Grow Billion Trees</p></div>
		<div class="kn-wrap"><h1 class="ki-mega">Don't Trust Us? We Give You The Coordinates.</h1></div>
		<div class="kn-wrap ki-intro">
			<div>
				<p class="ki-lead">Most brands say they planted a tree. We'd rather show you where it is.</p>
				<div class="kn-actions">
					<a class="ki-btn" href="#how-it-works">Scan. Plant. Verify</a>
					<a class="ki-btn" href="#how-it-works">See how verification works ↓</a>
				</div>
			</div>
			<p class="ki-body">Every Not A Pet Bottle carries a QR code. Scan it to contribute to a verified tree plantation through Grow Billion Trees—geo-tagged, satellite-tracked—and receive a Certificate of Contribution in your name. Not a vague promise. Not an invisible carbon offset. A real tree. In a real location. With proof you can verify. No greenwashing. Just a forest with receipts.</p>
		</div>
	</section>

	<div id="how-it-works" class="ki-pale">
		<?php echo $head( '[Certificate] / Yours', 'Four steps. One contribution. Complete transparency.' ); // phpcs:ignore ?>
		<section class="ki-steps">
			<ol class="kn-wrap ki-steps__grid">
				<?php foreach ( $steps as $i => $st ) : ?>
					<li><span class="ki-steps__num">0<?php echo (int) $i + 1; ?></span><h3><?php echo esc_html( $st[0] ); ?></h3><p><?php echo esc_html( $st[1] ); ?></p></li>
				<?php endforeach; ?>
			</ol>
		</section>
	</div>

	<?php echo $head( '[Certificate] / Yours', 'Every scan comes with a Certificate of Contribution.' ); // phpcs:ignore ?>
	<section class="ki-split">
		<div class="kn-wrap ki-split__grid">
			<div class="ki-split__text">
				<p>You're not handed a generic thank-you message. Your scan generates a personalized Certificate of Contribution carrying your name, a unique QR, and access to a live verification record showing the plantation location through GeoTag and ongoing satellite monitoring.</p>
				<p class="ki-quote"><b><i>If we can’t show you the tree, we haven’t planted one.</i></b></p>
			</div>
			<img src="<?php echo $u( '/wp-content/uploads/2026/07/Cer.webp' ); ?>" alt="Certificate of Contribution" loading="lazy">
		</div>
	</section>

	<div class="ki-pale">
		<?php echo $head( '[Partner] / Grow Billion Trees', 'We chose a partner that could prove it.' ); // phpcs:ignore ?>
		<section class="ki-split">
			<div class="kn-wrap ki-split__grid">
				<div class="ki-split__text">
					<p>Grow Billion Trees is one of India's leading reforestation initiatives, working with organizations to create measurable environmental impact through verified tree plantations.</p>
					<p>Every contribution is supported by:</p>
					<ul><li>QR-based verification</li><li>Geo-tagged plantation coordinates</li><li>Satellite-based growth monitoring</li><li>Digital Certificate of Contribution</li></ul>
					<p>Because sustainability should be visible—not just claimed.</p>
				</div>
				<img src="<?php echo $u( '/wp-content/uploads/2026/07/ChatGPT-Image-Jul-14-2026-11_55_38-AM.webp' ); ?>" alt="Grow Billion Trees plantation" loading="lazy">
			</div>
		</section>
	</div>

	<section class="ki-note">
		<div class="kn-wrap">
			<p class="ki-label">[Note]</p>
			<h2 class="ki-note__title">A bottle should leave nothing behind. A scan should leave a forest.</h2>
			<p class="ki-lead">Drink the water. Scan the bottle. Watch your contribution grow on the map.</p>
			<div class="kn-actions"><a class="ki-btn" href="https://www.notapetbottle.com/our-products/" target="_blank" rel="noopener">Shop the bottle</a></div>
		</div>
	</section>
</div>
<?php
return array(
	'fonts'    => 'https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;600;800&family=JetBrains+Mono:wght@400;500&display=swap',
	'sections' => array( array( 'type' => 'html', 'html' => ob_get_clean() ) ),
);
