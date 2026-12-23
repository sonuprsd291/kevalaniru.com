<?php
/** Sustainability: same layout and copy as the Elementor page. */
$u  = function ( $p ) {
	return esc_url( home_url( $p ) );
};
$up = '/wp-content/uploads/2026/07/';
$rows = function ( $items ) use ( $u ) {
	$out = '';
	foreach ( $items as $i => $r ) {
		$out .= sprintf(
			'<div class="ks-row%s"><img class="ks-row__img" src="%s" alt="%s" loading="lazy"><div class="ks-row__body">%s<p>%s</p></div></div>',
			$i % 2 ? ' ks-row--flip' : '',
			$u( $r[0] ),
			esc_attr( $r[1] ? $r[1] : '' ),
			$r[1] ? '<h3>' . esc_html( $r[1] ) . '</h3>' : '',
			esc_html( $r[2] )
		);
	}
	return $out;
};
ob_start();
?>
<section class="ks-hero">
	<div class="ks-hero__video" aria-hidden="true"><iframe src="https://www.youtube-nocookie.com/embed/nb2uTagx7_o?autoplay=1&amp;mute=1&amp;loop=1&amp;playlist=nb2uTagx7_o&amp;controls=0&amp;playsinline=1&amp;rel=0&amp;modestbranding=1" title="" tabindex="-1" allow="autoplay"></iframe></div>
	<div class="kn-wrap ks-hero__inner">
		<h1>Better Packaging. Smaller Footprint.</h1>
		<img src="<?php echo $u( $up . 'Logo.webp' ); ?>" alt="Kevala Niru x Grow Billion Trees" width="469">
	</div>
</section>

<section class="kn-sec ks-intro">
	<div class="kn-wrap kh-center">
		<h2 class="kn-title">Pure Water. Better Choices.</h2>
		<div class="kn-prose">
			<p>Every bottle of water has an impact.</p>
			<p>At Kevala Niru, we believe that delivering premium drinking water also means taking responsibility for what carries it.</p>
			<p>That’s why we package our water in thoughtfully selected alternatives—including <strong>Gable Top Pak cartons</strong> and <strong>PLA bottles</strong>—designed to reduce reliance on conventional PET packaging wherever possible.</p>
			<p>Our commitment goes beyond the water you drink. It extends to responsible sourcing, verified reforestation, and continuous efforts to reduce our environmental footprint.</p>
			<p>Because better hydration should leave a lighter footprint.</p>
		</div>
	</div>
</section>

<section class="kn-sec ks-tree">
	<div class="kn-wrap ks-tree__grid">
		<div class="ks-tree__card">
			<h3 class="ks-tree__title">Plant a Tree. Leave a Legacy.</h3>
			<h3 class="ks-tree__sub">Every Purchase Helps Grow Something Bigger.</h3>
			<p>Kevala Niru and our family of brands—<strong>Boxed Aqua, Alkind WTR, and Not a PET Bottle</strong>—have partnered with <strong>Grow Billion Trees</strong> to support verified reforestation projects across India.</p>
			<p>For every <strong>1,000 cartons and bottles sold</strong>, we fund the plantation of <strong>10 trees</strong> through verified reforestation initiatives.</p>
			<p>Every project is geo-tagged and independently verified, helping restore forests, improve biodiversity, and create measurable environmental impact.</p>
		</div>
		<img class="ks-tree__img" src="<?php echo $u( $up . '01.1.webp' ); ?>" alt="Tree planted through Grow Billion Trees" loading="lazy">
	</div>
</section>

<section class="kn-sec ks-rows-sec">
	<div class="kn-wrap ks-rows">
		<?php
		echo $rows( array( // phpcs:ignore
			array( $up . 'magnific_create-an-ultrarealistic-_gJjR3XjSXO.webp', '', 'Kevala Niru and its brands—Boxed Aqua, Alkind WTR, and Not a PET Bottle—are proud to partner with Grow Billion Trees in our commitment to a more sustainable future. Together, we are transforming every purchase into a positive environmental impact. For every 1,000 cartons/bottles purchased across our brands, we pledge to plant 10 trees in verified reforestation projects. This initiative complements our mission of providing premium drinking water in sustainable packaging while helping restore forests, reduce carbon emissions, and protect biodiversity. By choosing Kevala Niru and its family of brands, customers become part of a greener movement where every bottle contributes to a healthier planet, creating a lasting legacy for future generations.' ),
			array( $up . 'Cer.webp', 'Grow Billion Trees', 'Welcome to Grow Billion Trees Grow Billion Trees is a global initiative dedicated to planting and protecting billions of trees to combat climate change, restore forests, and improve communities. Through tree plantation and conservation efforts, we work towards creating a greener and more sustainable future. Join us in making a positive impact for our planet.' ),
			array( $up . 'KN.webp', 'Kevala Niru', 'At Kevala Niru, we are committed to protecting nature while delivering pure, refreshing hydration. Our sustainable paper-based cartons provide an eco-conscious alternative to traditional plastic bottles, helping reduce plastic waste and its impact on our planet. By choosing responsibly designed packaging, we aim to support cleaner oceans, healthier ecosystems, and a greener future. Every Kevala Niru carton represents a small step toward a more sustainable world—bringing together the goodness of pure water with care for the environment.' ),
		) );
		?>
	</div>
</section>

<section class="kn-sec ks-rows-sec">
	<div class="kn-wrap ks-rows ks-rows--compare">
		<?php
		echo $rows( array( // phpcs:ignore
			array( $up . '1.webp', 'Not a PET bottle Vs. Pet bottle', 'Not a PET Bottle and PET Bottle represent two different approaches to packaging solutions. Not a PET Bottle is designed as an alternative to conventional PET packaging, focusing on reducing dependence on traditional petroleum-based plastics and supporting more sustainable packaging practices. Depending on the material used, Not a PET Bottle can offer benefits such as the use of renewable resources, improved environmental performance, or enhanced recyclability. PET bottles, made from Polyethylene Terephthalate, are widely used due to their lightweight design, strength, transparency, durability, and established recycling infrastructure. While PET bottles remain a popular choice for many applications, Not a PET Bottle aims to provide an innovative alternative that addresses environmental concerns while meeting the needs of modern packaging.' ),
			array( $up . '2.webp', 'Kevala Niru Vs. Aluminium Can', "28 % of aluminium cans are still created from virgin aluminium, which is not a sustainable resource, even though aluminium is promoted as being infinitely renewable. Your carbon impact doubles when you choose canned water over Kevala Niru's water box. Compared to aluminium cans, Paper based water cartons have a tremendously lower overall environmental impact." ),
			array( $up . '3-copy.webp', 'Alkind WTR Vs. Glass bottle', 'Alkind WTR cartons excel over glass bottles in sustainability. They are lighter, reducing transportation emissions, and require less energy for production. Additionally, they are recyclable and decompose faster. Unlike glass, they pose no safety hazards if broken. Embracing paper-based cartons promotes environmental responsibility and a greener future.' ),
		) );
		?>
	</div>
</section>

<section class="kn-sec ks-fsc">
	<div class="kn-wrap kh-center">
		<img class="ks-fsc__logo" src="<?php echo $u( '/wp-content/uploads/2024/11/WhatsApp-Image-2024-11-15-at-15.12.14.webp' ); ?>" alt="FSC certified" width="110" loading="lazy">
		<h2 class="ks-fsc__title">Fsc certified Paper</h2>
		<div class="kn-prose"><p>We make our Gabletop cartons using paperboard sourced from forests managed certified by the Forest Stewardship Council (FSC). This certification guarantees that the forests are looked after in a manner that helps protect wildlife diversity and supports communities while maintaining stability. By selecting FSC certified paperboard, for our cartons we endorse methods that reduce harm and encourage forest upkeep reflecting our dedication to sustainability. By making this decision we’re not just cutting back on renewable resources; we’re also giving our customers a packaging choice that puts the planet’s health first and shows respect for the very resources we depend on.</p></div>
	</div>
</section>

<section class="ks-future">
	<div class="kn-wrap kh-center ks-future__inner">
		<h2>Building a Better Future Together</h2>
		<p>Every package you choose helps support a larger commitment to sustainability.</p>
		<ol class="ks-future__list">
			<li><strong>1</strong>Lower dependence on conventional plastics</li>
			<li><strong>2</strong>Responsible sourcing</li>
			<li><strong>3</strong>Verified tree plantation</li>
			<li><strong>4</strong>Smarter packaging innovation</li>
			<li><strong>5</strong>A cleaner future for generations to come</li>
		</ol>
		<img src="<?php echo $u( $up . 'image-from-rawpixel-id-6117625-png.webp' ); ?>" alt="" width="800" loading="lazy">
	</div>
</section>
<?php
return array(
	'sections' => array( array( 'type' => 'html', 'html' => ob_get_clean() ) ),
);
