<?php
/** Sustainability. */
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
		<h1>Sustainable bottled water, packed in cartons</h1>
		<img src="<?php echo $u( $up . 'Logo.webp' ); ?>" alt="Kevala Niru x Grow Billion Trees" width="469">
	</div>
</section>

<section class="kn-sec ks-intro">
	<div class="kn-wrap kh-center">
		<h2 class="kn-title">What our water is packed in</h2>
		<div class="kn-prose">
			<p>We sell water, and water needs a pack. We use gable-top cartons made mainly from paperboard, and PLA bottles, to rely less on PET. This page says what is in our packs and what we do beyond them.</p>
		</div>
	</div>
</section>

<section class="kn-sec kn-tone-cream">
	<div class="kn-wrap kn-narrow">
		<h2 class="kn-title">What is in the carton</h2>
		<table class="kd-facts"><tbody>
			<tr><th scope="row">Paperboard</th><td>74%</td></tr>
			<tr><th scope="row">Polyethylene</th><td>21%</td></tr>
			<tr><th scope="row">Aluminium</th><td>5%</td></tr>
		</tbody></table>
		<div class="kn-prose kd-after"><p>It is not plastic-free, and we don’t say that it is. The thin inner layers hold the water and protect it.</p></div>
	</div>
</section>

<section class="kn-sec ks-tree ks-tree--after">
	<div class="kn-wrap ks-tree__grid">
		<div class="ks-tree__card">
			<h3 class="ks-tree__title">Plant a Tree. Leave a Legacy.</h3>
			<h3 class="ks-tree__sub">Every Purchase Helps Grow Something Bigger.</h3>
			<p>Kevala Niru and our family of brands—<strong>Boxed Aqua, AlKind Wtr and Not a PET Bottle</strong>—have partnered with <strong>Grow Billion Trees</strong> to support verified reforestation projects across India.</p>
			<p>For every <strong>1,000 cartons and bottles sold</strong>, we fund the plantation of <strong>10 trees</strong> through verified reforestation initiatives.</p>
			<p>Every project is geo-tagged and independently verified, helping restore forests, improve biodiversity, and create measurable environmental impact.</p>
		</div>
		<img class="ks-tree__img" src="<?php echo $u( '/wp-content/uploads/2026/07/01.1-1024x707.webp' ); ?>" srcset="<?php echo $u( '/wp-content/uploads/2026/07/01.1-600x414.webp' ); ?> 600w, <?php echo $u( '/wp-content/uploads/2026/07/01.1-768x530.webp' ); ?> 768w, <?php echo $u( '/wp-content/uploads/2026/07/01.1-1024x707.webp' ); ?> 1024w" sizes="(max-width: 960px) 100vw, 640px" width="1024" height="707" alt="Tree planted through Grow Billion Trees" loading="lazy">
	</div>
</section>

<section class="kn-sec ks-rows-sec">
	<div class="kn-wrap ks-rows">
		<?php
		echo $rows( array( // phpcs:ignore
			array( $up . 'Cer.webp', 'Grow Billion Trees', 'Welcome to Grow Billion Trees Grow Billion Trees is a global initiative dedicated to planting and protecting billions of trees to combat climate change, restore forests, and improve communities. Through tree plantation and conservation efforts, we work towards creating a greener and more sustainable future. Join us in making a positive impact for our planet.' ),
			array( $up . 'KN.webp', 'Kevala Niru', 'At Kevala Niru, we are committed to protecting nature while delivering pure, refreshing hydration. Our sustainable paper-based cartons provide an eco-conscious alternative to traditional plastic bottles, helping reduce plastic waste and its impact on our planet. By choosing responsibly designed packaging, we aim to support cleaner oceans, healthier ecosystems, and a greener future. Every Kevala Niru carton represents a small step toward a more sustainable world—bringing together the goodness of pure water with care for the environment.' ),
		) );
		?>
	</div>
</section>

<section class="kn-sec kn-tone-cream">
	<div class="kn-wrap kn-narrow">
		<h2 class="kn-title">How to choose an eco-friendly bottled water</h2>
		<div class="kn-prose"><ul>
			<li>Ask what the pack is made of, and look for percentages.</li>
			<li>Ask where the paper comes from.</li>
			<li>Ask what collection exists in your city for used cartons, because it differs from place to place.</li>
			<li>Be careful with words like “100% green” that come with no figures.</li>
		</ul></div>
	</div>
</section>

<section class="kn-sec ks-fsc">
	<div class="kn-wrap kh-center">
		<img class="ks-fsc__logo" src="<?php echo $u( '/wp-content/uploads/2024/11/WhatsApp-Image-2024-11-15-at-15.12.14.webp' ); ?>" alt="FSC certified" width="110" loading="lazy">
		<h2 class="ks-fsc__title">FSC-certified paperboard</h2>
		<div class="kn-prose"><p>We make our Gabletop cartons using paperboard sourced from forests managed certified by the Forest Stewardship Council (FSC). This certification guarantees that the forests are looked after in a manner that helps protect wildlife diversity and supports communities while maintaining stability. By selecting FSC certified paperboard, for our cartons we endorse methods that reduce harm and encourage forest upkeep reflecting our dedication to sustainability. By making this decision we’re not just cutting back on renewable resources; we’re also giving our customers a packaging choice that puts the planet’s health first and shows respect for the very resources we depend on.</p></div>
	</div>
</section>

<?php
$before = ob_get_clean();
ob_start();
?>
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
	'sections' => array(
		array( 'type' => 'html', 'html' => $before ),
		array(
			'type'  => 'faq',
			'title' => 'Questions about sustainable bottled water',
			'items' => array(
				array( 'Which of your waters is the most sustainable?', 'All three use the same kind of carton, so choose by the water you want.' ),
				array( 'Can I recycle the carton?', 'It depends on your city. Cartons have several layers and need a collector that accepts them. Ask your local waste collector.' ),
				array( 'Is a carton better than a plastic bottle?', 'Most of a carton is paperboard, while a PET bottle is all plastic. The full impact also depends on transport and on what happens to the empty pack.' ),
				array( 'Do you supply hotels that want to use fewer plastic bottles?', 'Yes. <a href="/carton-water-for-events-and-hotels-sustainable-hydration-solution/">See carton water for hotels and events</a>.' ),
			),
		),
		array( 'type' => 'html', 'html' => ob_get_clean() ),
	),
);
