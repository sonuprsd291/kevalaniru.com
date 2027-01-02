<?php
/** Home page. */
$u = function ( $p ) {
	return esc_url( home_url( $p ) );
};
$up = '/wp-content/uploads/2026/07/';
$check = '<svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M5 12.5l4.2 4.2L19 7" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';
$npb = 'https://www.notapetbottle.com/our-products/';
ob_start();
?>
<section class="kn-sec kh-hero">
	<img class="kh-hero__img" src="<?php echo $u( $up . 'Banner-Design-2026.webp' ); ?>" alt="" loading="eager" fetchpriority="high">
	<div class="kn-wrap">
		<div class="kh-hero__body">
			<p class="kn-eyebrow">- Think outside the bottle</p>
			<h1 class="kh-hero__title">Kevala Niru: drinking water in cartons, not plastic bottles</h1>
			<p class="kh-hero__text">Choose packaged drinking water, natural mineral water or alkaline water, each in a gable-top carton made mainly from paperboard. Order online across India, or stock it in your hotel, café, office or shop.</p>
			<div class="kn-actions"><a class="kn-btn kn-btn--dark" href="<?php echo $u( '/products/' ); ?>">Shop the Collection</a></div>
			<ul class="kn-checks kh-hero__checks">
				<li><svg viewBox="0 0 384 512" width="14" height="16" aria-hidden="true"><path fill="currentColor" d="M172.3 501.7C27 291 0 269.4 0 192 0 86 86 0 192 0s192 86 192 192c0 77.4-27 99-172.3 309.7a24 24 0 0 1-39.4 0zM192 272a80 80 0 1 0 0-160 80 80 0 0 0 0 160z"/></svg><span>GeoTagged &amp; satellite-verified</span></li>
				<li><svg viewBox="0 0 448 512" width="14" height="16" aria-hidden="true"><path fill="currentColor" d="M0 224h192V32H0v192zM64 96h64v64H64V96zm192-64v192h192V32H256zm128 128h-64V96h64v64zM0 480h192V288H0v192zm64-128h64v64H64v-64zm352-64h32v128h-96v-32h-32v96h-64V288h96v32h64v-32zm0 160h32v32h-32v-32zm-64 0h32v32h-32v-32z"/></svg><span>QR certificate on every pack</span></li>
			</ul>
		</div>
	</div>
</section>

<section class="kn-sec kn-tone-dark kh-moments">
	<div class="kn-wrap">
		<div class="kh-moments__head">
			<h2 class="kn-title">Wherever the day takes you.</h2>
			<p>Real moments with real product — night markets, courtside breaks, morning routines. This is water people actually reach for.</p>
		</div>
		<div class="kh-moments__imgs">
			<img src="<?php echo $u( $up . 'magnific_replace-the-plastic-water_3G9ME22REY.webp' ); ?>" alt="Kevala Niru carton at a night market" loading="lazy">
			<img src="<?php echo $u( $up . 'magnific_replace-the-water-bottle-_wPxGq5W7EI.webp' ); ?>" alt="Carton water during a courtside break" loading="lazy">
		</div>
	</div>
</section>

<section class="kn-sec kh-diff">
	<div class="kn-wrap kn-split">
		<div class="kn-split__body">
			<p class="kh-kicker">Because the earth matters more</p>
			<p class="kn-eyebrow">- The differentiator</p>
			<h2 class="kn-title">If we can't show you the tree, we haven't planted one.</h2>
			<div class="kn-prose"><p>Most water brands ask you to trust a sustainability claim printed on a label. We built a system so you don’t have to. Through our partnership with Grow Billion Trees, we fund 10 trees for every 1,000 cartons and bottles sold across our brands, at real, GPS-tagged locations tracked over time by satellite. Scan the code on your pack for the certificate, the coordinates, and the growth record.</p></div>
			<div class="kn-actions"><a class="kn-btn kn-btn--ghost kh-btn--outline" href="<?php echo $u( '/sustainability/' ); ?>">How verification works</a></div>
		</div>
		<div class="kh-diff__media">
			<img class="kh-diff__img" src="<?php echo $u( '/wp-content/uploads/2026/07/01.1-1024x707.webp' ); ?>" srcset="<?php echo $u( '/wp-content/uploads/2026/07/01.1-600x414.webp' ); ?> 600w, <?php echo $u( '/wp-content/uploads/2026/07/01.1-768x530.webp' ); ?> 768w, <?php echo $u( '/wp-content/uploads/2026/07/01.1-1024x707.webp' ); ?> 1024w" sizes="(max-width: 960px) 100vw, 860px" width="1024" height="707" alt="Tree planted with a GeoTag" loading="lazy">
			<ul class="kh-steps">
				<li><span class="kh-steps__icon"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><span><strong>GeoTag captured at planting</strong>28.6139° N, 77.0439° E</span></li>
				<li><span class="kh-steps__icon"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10l6-6 4 4-6 6z"/><path d="M10 14l4 4 6-6-4-4"/><path d="M3 21l4-4"/></svg></span><span><strong>Satellite pass confirms growth</strong>Updated quarterly</span></li>
				<li><span class="kh-steps__icon"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM20 14v.01M14 20h.01M17 20h4v-3"/></svg></span><span><strong>You scan. You see it. Done.</strong>Public certificate, no login</span></li>
			</ul>
		</div>
	</div>
</section>

<section class="kn-sec kn-tone-cream kh-formats">
	<div class="kn-wrap">
		<div class="kn-sec__head kh-center">
			<p class="kn-eyebrow">- Two formats, one goal</p>
			<h2 class="kn-title">No more PET bottles, in packaging built for the job.</h2>
		</div>
		<div class="kh-formats__grid">
			<article class="kh-format">
				<div class="kh-format__body">
					<h3>The Carton Collection</h3>
					<p>Water cartons made mainly from FSC-certified paperboard, with a spout that closes again.</p>
				</div>
				<img src="<?php echo $u( $up . 'New-Project-from-Photopea.webp' ); ?>" alt="Kevala Niru, Boxed Aqua and AlKind Wtr cartons" loading="lazy">
				<div class="kh-pills">
					<a href="<?php echo $u( '/kevala-niru/' ); ?>">Kevala Niru</a>
					<a href="<?php echo $u( '/boxed-aqua/' ); ?>">Boxed Aqua</a>
					<a href="<?php echo $u( '/alkind-wtr/' ); ?>">AlKind Wtr</a>
				</div>
				<a class="kh-more" href="<?php echo $u( '/products/' ); ?>">View the collection →</a>
			</article>
			<article class="kh-format">
				<div class="kh-format__body">
					<h3>Not A Pet Bottle</h3>
					<p>Our PLA bottle line, made from a plant-based material in place of petroleum plastic.</p>
				</div>
				<img src="<?php echo $u( $up . 'New-Project-from-Photopea-2.webp' ); ?>" alt="Not a PET Bottle plant-based bottles" loading="lazy">
				<div class="kh-pills">
					<a href="<?php echo esc_url( $npb ); ?>" target="_blank" rel="noopener">Packaged Drinking Water</a>
					<a href="<?php echo esc_url( $npb ); ?>" target="_blank" rel="noopener">Natural Mineral Water</a>
				</div>
				<a class="kh-more" href="<?php echo esc_url( $npb ); ?>" target="_blank" rel="noopener">View the collection →</a>
			</article>
		</div>
	</div>
</section>

<section class="kn-sec kh-cartons">
	<div class="kn-wrap">
		<div class="kn-sec__head kh-center">
			<p class="kn-eyebrow">- The carton collection</p>
			<h2 class="kn-title">Gable Top paper cartons. Three brands, one standard packaging.</h2>
		</div>
		<div class="kh-cartons__grid">
			<?php
			$cartons = array(
				array( 'magnific_create-an-ultrarealistic-_gJjR3XjSXO.webp', 'New-Project-from-Photopea-4.webp', 'Kevala Niru', 'Packaged drinking water, purified in several stages, with added minerals.', '/kevala-niru/', 'Discover Kevala Niru' ),
				array( 'magnific_create-a-premium-advertis_brQ97XZ5Y2.webp', 'New-Project-from-Photopea-5.webp', 'Boxed Aqua', 'Natural mineral water, bottled at source, with naturally occurring calcium, magnesium and potassium.', '/boxed-aqua/', 'Discover Boxed Aqua' ),
				array( 'magnific_replace-both-orange-juice_Uys2eVXwny.webp', 'New-Project-from-Photopea-3.webp', 'AlKind Wtr', 'Naturally alkaline water from the Himalayan foothills.', '/alkind-wtr/', 'Discover AlKind Wtr' ),
			);
			foreach ( $cartons as $c ) :
				?>
				<article class="kh-carton">
					<img class="kn-cover kh-carton__img" src="<?php echo $u( $up . $c[0] ); ?>" alt="" loading="lazy">
					<div class="kh-carton__body">
						<img class="kh-carton__logo" src="<?php echo $u( $up . $c[1] ); ?>" alt="<?php echo esc_attr( $c[2] ); ?>" loading="lazy">
						<p><?php echo esc_html( $c[3] ); ?></p>
						<a class="kn-btn kh-btn--pale" href="<?php echo $u( $c[4] ); ?>"><?php echo esc_html( $c[5] ); ?></a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="kn-sec kn-tone-dark kh-npb">
	<div class="kn-wrap kn-split kn-split--flip">
		<div class="kn-split__body">
			<p class="kn-eyebrow">- Not a PET Bottle™</p>
			<img class="kh-npb__logo" src="<?php echo $u( '/wp-content/uploads/2026/08/Not-Logo.png' ); ?>" alt="Not a PET Bottle" loading="lazy">
			<h2 class="kn-title">Plant-based, from cap to base.</h2>
			<h3 class="kh-npb__quote">"Because the earth matters more."</h3>
			<div class="kn-prose"><p>Not a PET Bottle uses PLA, a plant-based material, in place of petroleum plastic.</p></div>
			<div class="kn-actions"><a class="kn-btn kh-btn--pale" href="https://www.notapetbottle.com/material/" target="_blank" rel="noopener">Discover more</a></div>
			<div class="kh-minis">
				<?php
				foreach ( array( 'On Ice' => 'magnific_replace-all-the-green-can_3GOvpuZREY.webp', 'At Coast' => 'magnific_ultrarealistic-commercial_jSHYVOiLD0.webp', 'Passed Along' => 'magnific_ultrarealistic-commercial_mCpwmikhJQ.webp' ) as $label => $img ) :
					?>
					<div class="kh-mini"><img class="kn-cover kh-mini__img" src="<?php echo $u( $up . $img ); ?>" alt="" loading="lazy"><span><?php echo esc_html( $label ); ?></span></div>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="kn-split__media"><img class="kh-npb__img" src="<?php echo $u( '/wp-content/uploads/elementor/thumbs/magnific_replace-the-sunscreen-tub_xgFrxSTjfW-rqs0ybfcv6ud1z11bitp2a3nruuw79i1d9g43dz3x0.webp' ); ?>" alt="Not a PET Bottle on the beach" loading="lazy"></div>
	</div>
</section>

<section class="kn-sec kh-materials">
	<div class="kn-wrap kn-split">
		<div class="kn-split__body">
			<p class="kn-eyebrow">- What's Actually in the Box</p>
			<h2 class="kn-title">The materials, plainly stated.</h2>
			<table class="kh-table">
				<tbody>
					<tr><th scope="row">Paper Board</th><td>74%</td></tr>
					<tr><th scope="row">Polyethylene layers</th><td>21%</td></tr>
					<tr><th scope="row">Aluminium Barrier Layer</th><td>5%</td></tr>
					<tr><th scope="row">Forest Sourcing</th><td>FSC-certified</td></tr>
					<tr><th scope="row">Bisphenol-A</th><td>None (BPA Free)</td></tr>
				</tbody>
			</table>
		</div>
		<div class="kh-counters">
			<div class="kn-stat"><p class="kn-stat__num"><span class="kn-count" data-to="3">3</span></p><p class="kn-stat__label">waters: packaged, natural mineral and alkaline</p></div>
			<div class="kn-stat"><p class="kn-stat__num"><span class="kn-count" data-to="24">24</span></p><p class="kn-stat__label">cartons in every case</p></div>
			<div class="kn-stat"><p class="kn-stat__num"><span class="kn-count" data-to="9">9</span></p><p class="kn-stat__label">months shelf life</p></div>
		</div>
	</div>
</section>

<section class="kn-sec kn-tone-cream kh-factory">
	<div class="kn-wrap kn-split kn-split--flip">
		<div class="kn-split__body">
			<p class="kn-eyebrow">- Manufacturing Plant</p>
			<h2 class="kn-title">From Our Factory To Your Hand</h2>
			<div class="kn-prose"><p>Our water is filled and sealed in cartons in India, then sent out in cases of 24.</p></div>
		</div>
		<div class="kn-split__media"><div class="kh-vimeo"><iframe src="https://player.vimeo.com/video/1211989502?background=1&amp;muted=1&amp;loop=1&amp;autoplay=1&amp;dnt=1" title="Kevala Niru manufacturing plant" allow="autoplay; fullscreen; picture-in-picture" loading="lazy"></iframe></div></div>
	</div>
</section>

<?php
$before = ob_get_clean();
ob_start();
?>
<section class="kn-sec kn-tone-dark kn-cta-sec">
	<div class="kn-wrap kn-cta">
		<div class="kn-cta__body">
			<p class="kn-eyebrow">- For Business</p>
			<h2 class="kn-title">Stock Our Sustainable Brand in your market.</h2>
			<div class="kn-prose"><p>Competitive dealer margins, marketing support, and a product story that sells itself on the shelf.</p></div>
		</div>
		<div class="kn-cta__side"><div class="kn-actions"><a class="kn-btn kn-btn--primary" href="<?php echo $u( '/water-distributorship/' ); ?>">Apply For Dealership</a></div></div>
	</div>
</section>
<?php
return array(
	'sections' => array(
		array( 'type' => 'html', 'html' => $before ),
		array(
			'type'  => 'faq',
			'title' => 'Questions about Kevala Niru',
			'items' => array(
				array( 'Who makes water in paper cartons in India?', 'Kevala Niru does. We sell three waters in gable-top cartons: Kevala Niru, Boxed Aqua and AlKind Wtr.' ),
				array( 'Which one should I buy?', '<a href="/product/kevala-niru-packaged-drinking-water/">Kevala Niru</a> for everyday drinking water at the lowest price, <a href="/product/boxed-aqua/">Boxed Aqua</a> for natural mineral water, and <a href="/product/alkind-wtr/">AlKind Wtr</a> for alkaline water.' ),
				array( 'Do you supply hotels?', 'Yes. See <a href="/carton-water-for-events-and-hotels-sustainable-hydration-solution/">carton water for hotels and events</a>, or call us.' ),
				array( 'Are the cartons plastic-free?', 'No. They are about 74% paperboard, with thin layers of polyethylene and aluminium.' ),
				array( 'Do you sell empty cartons?', 'No. We sell filled water only.' ),
				array( 'Where can I buy it?', 'In <a href="/products/">our online shop</a> and on Amazon.' ),
			),
		),
		array( 'type' => 'html', 'html' => ob_get_clean() ),
	),
);
