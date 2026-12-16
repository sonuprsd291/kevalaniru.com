<?php
/** Not a PET Bottle: editorial layout (Inter Tight + JetBrains Mono). */
$u = function ( $p ) {
	return esc_url( home_url( $p ) );
};
ob_start();
?>
<div class="npb">
	<section class="npb-hero kn-wrap">
		<div class="npb-hero__img"><img src="<?php echo $u( '/wp-content/uploads/2026/07/ChatGPT-Image-Jun-22-2026-at-06_05_46-PM-2-2-e1782131829639.webp' ); ?>" alt="Not a PET Bottle plant-based water bottles" loading="eager"></div>
		<div class="npb-hero__text">
			<div class="npb-meta"><p>[SHOP] / 02 PRODUCTS</p><p>EST. 2026 / EARTH</p></div>
			<h1 class="npb-mega">Not a PET Bottle</h1>
		</div>
	</section>
	<section class="npb-intro kn-wrap">
		<p>Because the Earth matters more. Pure water in plant-based, fully recyclable packaging — designed to leave nothing behind.</p>
		<div class="kn-actions">
			<a class="npb-btn npb-btn--dark" href="https://www.notapetbottle.com/our-products/" target="_blank" rel="noopener">Shop the bottle</a>
			<a class="npb-btn npb-btn--light" href="https://www.notapetbottle.com/impact/" target="_blank" rel="noopener">Our impact</a>
		</div>
	</section>
	<p class="npb-scroll">Scroll</p>
	<section class="npb-head kn-wrap">
		<p class="npb-label">[002] / MANIFESTO</p>
		<h2 class="npb-big">Bottle is the problem</h2>
	</section>
	<section class="npb-manifesto kn-wrap">
		<div>
			<p>Every minute, a million PET bottles are sold worldwide. Most outlive the people who drink from them. We started Not a PET Bottle to put pure water in packaging that returns to the Earth — not haunts it. No virgin plastic. No greenwashing.</p>
			<p class="npb-strong">Just water, the way it was always meant to arrive.</p>
		</div>
		<img src="<?php echo $u( '/wp-content/uploads/2026/07/e59d8a9eedc816f3506b3d62293942d8.jpg' ); ?>" alt="" loading="lazy">
	</section>
	<section class="npb-stats">
		<div class="kn-wrap npb-stats__grid">
			<div><p class="npb-stat"><span class="kn-count" data-to="100">100</span>%</p><p>Plant-based packaging</p></div>
			<div><p class="npb-stat"><span class="kn-count" data-to="0">0</span>%</p><p>Virgin PET plastic</p></div>
			<div><p class="npb-stat"><span class="kn-count" data-to="2.4">2.4</span>M</p><p>Bottles avoided</p></div>
			<div><p class="npb-stat"><span class="kn-count" data-to="38">38</span>tonnes</p><p>CO₂ sequestered</p></div>
		</div>
	</section>
	<section class="npb-head kn-wrap">
		<p class="npb-label">[002] / MANIFESTO</p>
		<h2 class="npb-big">Two waters. One promise.</h2>
	</section>
	<section class="npb-two kn-wrap">
		<img src="<?php echo $u( '/wp-content/uploads/2026/07/ChatGPT-Image-Jun-22-2026-at-06_00_53-PM-2.webp' ); ?>" alt="Not a PET Bottle water" loading="lazy">
		<img src="<?php echo $u( '/wp-content/uploads/2026/07/New-Project-9-e1782109069334.webp' ); ?>" alt="Not a PET Bottle water" loading="lazy">
	</section>
	<div class="npb-end"><a class="npb-btn npb-btn--dark" href="https://www.notapetbottle.com/our-products/" target="_blank" rel="noopener">Explore Product</a></div>
</div>
<?php
return array(
	'fonts'    => 'https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;600;800&family=JetBrains+Mono:wght@400;500&display=swap',
	'sections' => array( array( 'type' => 'html', 'html' => ob_get_clean() ) ),
);
