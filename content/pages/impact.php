<?php
/** Impact: the tree certificate on every pack. Editorial layout (Inter Tight + JetBrains Mono). */
$u = function ( $p ) {
	return esc_url( home_url( $p ) );
};

// Left empty until Kevala Niru supplies them; each one appears on the page once it is filled in.
$sample_certificate = ''; // Full address of one real certificate that anyone can open.
$plantation_photo   = ''; // A real photo of the plantation, such as '/wp-content/uploads/2027/01/plantation.webp'.
$photo_caption      = ''; // Place and date of that photo.

$head = function ( $label, $title ) {
	return sprintf( '<section class="ki-head"><div class="kn-wrap ki-head__grid"><p class="ki-label">%s</p><h2 class="ki-h2">%s</h2></div></section>', esc_html( $label ), esc_html( $title ) );
};
$steps = array(
	array( 'Scan', 'Scan the QR code on your carton. It opens your contribution with Grow Billion Trees.' ),
	array( 'Plant', 'Your scan is linked to a plantation that Grow Billion Trees runs.' ),
	array( 'Tag', 'The trees are geo-tagged, so their location is on record. Satellite images follow the plantation as it grows.' ),
	array( 'Prove', 'You receive a Certificate of Contribution with your name and its own verification record.' ),
);
$questions = array(
	array( 'Does one carton plant one tree?', 'No. We fund 10 trees for every 1,000 cartons and bottles sold across our brands.' ),
	array( 'Which packs carry the code?', 'Every pack we sell: Kevala Niru, Boxed Aqua, Boxed Aqua Kids, AlKind Wtr and Not a PET Bottle.' ),
	array( 'Where are the trees?', 'In India. Your certificate record shows the location of the plantation it is linked to.' ),
);
ob_start();
?>
<div class="ki">
	<section class="ki-top">
		<div class="kn-wrap ki-meta"><p>Impact</p><p>In partnership with Grow Billion Trees</p></div>
		<div class="kn-wrap"><h1 class="ki-mega">Don’t Trust Us? We Give You The Coordinates.</h1></div>
		<div class="kn-wrap ki-intro">
			<div>
				<p class="ki-lead">Every carton carries a QR code. Scan it for a tree certificate in your name.</p>
				<div class="kn-actions">
					<a class="ki-btn" href="<?php echo $u( '/products/' ); ?>">Shop the cartons</a>
					<a class="ki-btn ki-btn--line" href="#how-it-works">See how it works ↓</a>
				</div>
			</div>
			<p class="ki-body">Anyone can say they planted a tree. We would rather show you where. We fund tree planting in India through Grow Billion Trees: 10 trees for every 1,000 cartons and bottles sold across our brands. The code on your pack opens a Certificate of Contribution, with the location of the plantation it is linked to.</p>
		</div>
	</section>

	<div id="how-it-works" class="ki-pale">
		<?php echo $head( 'How it works', 'From your carton to the plantation, in four steps.' ); // phpcs:ignore ?>
		<section class="ki-steps">
			<ol class="kn-wrap ki-steps__grid">
				<?php foreach ( $steps as $i => $st ) : ?>
					<li><span class="ki-steps__num">0<?php echo (int) $i + 1; ?></span><h3><?php echo esc_html( $st[0] ); ?></h3><p><?php echo esc_html( $st[1] ); ?></p></li>
				<?php endforeach; ?>
			</ol>
		</section>
	</div>

	<?php echo $head( 'Your certificate', 'A tree certificate you can check.' ); // phpcs:ignore ?>
	<section class="ki-split">
		<div class="kn-wrap ki-split__grid">
			<div class="ki-split__text">
				<p>Your Certificate of Contribution carries your name and a unique QR code. The code opens a live record with the geo-tagged location of the plantation.</p>
				<p class="ki-quote"><b><i>If we can’t show you the tree, we haven’t planted one.</i></b></p>
				<?php if ( $sample_certificate ) : ?>
					<div class="kn-actions"><a class="ki-btn ki-btn--line" href="<?php echo esc_url( $sample_certificate ); ?>" target="_blank" rel="noopener">Open a real certificate</a></div>
				<?php endif; ?>
			</div>
			<img src="<?php echo $u( '/wp-content/uploads/2026/07/Cer.webp' ); ?>" alt="Certificate of Contribution from Grow Billion Trees" loading="lazy">
		</div>
	</section>

	<div class="ki-pale">
		<?php echo $head( 'Our partner', 'Grow Billion Trees plants and records the trees.' ); // phpcs:ignore ?>
		<section class="ki-split">
			<div class="kn-wrap ki-split__grid">
				<div class="ki-split__text">
					<p>Grow Billion Trees runs tree plantations in India with companies and individuals. We fund the planting, and they plant the trees and keep the records.</p>
					<p><a class="ki-link" href="https://growbilliontrees.com/" target="_blank" rel="noopener">Visit Grow Billion Trees</a></p>
					<?php if ( $plantation_photo ) : ?>
						<figure class="ki-photo"><img src="<?php echo $u( $plantation_photo ); ?>" alt="<?php echo esc_attr( $photo_caption ? $photo_caption : 'Plantation run by Grow Billion Trees' ); ?>" loading="lazy"><?php if ( $photo_caption ) : ?><figcaption><?php echo esc_html( $photo_caption ); ?></figcaption><?php endif; ?></figure>
					<?php endif; ?>
				</div>
				<div class="ki-card">
					<h3>What stands behind each certificate</h3>
					<ul><li>A QR code on the pack</li><li>Geo-tagged plantation coordinates</li><li>Satellite images of the plantation’s growth</li><li>A digital certificate in your name</li></ul>
				</div>
			</div>
		</section>
	</div>

	<?php echo $head( 'Questions', 'What the tree certificate means.' ); // phpcs:ignore ?>
	<section class="ki-steps">
		<div class="kn-wrap ki-steps__grid ki-steps__grid--3">
			<?php foreach ( $questions as $q ) : ?>
				<div class="ki-qa"><h3><?php echo esc_html( $q[0] ); ?></h3><p><?php echo esc_html( $q[1] ); ?></p></div>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="ki-note ki-pale">
		<div class="kn-wrap">
			<h2 class="ki-note__title">Drink the water. Scan the carton. See the place.</h2>
			<p class="ki-lead">Packaged drinking water, natural mineral water and alkaline water, in cases of 24.</p>
			<div class="kn-actions"><a class="ki-btn" href="<?php echo $u( '/products/' ); ?>">Shop the cartons</a><a class="ki-btn ki-btn--line" href="<?php echo $u( '/sustainability/' ); ?>">How our cartons are made</a></div>
		</div>
	</section>
</div>
<?php
return array(
	'fonts'    => 'https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;600;800&family=JetBrains+Mono:wght@400;500&display=swap',
	'sections' => array( array( 'type' => 'html', 'html' => ob_get_clean() ) ),
);
