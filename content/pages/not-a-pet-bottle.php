<?php
/** Not a PET Bottle: editorial layout (Inter Tight + JetBrains Mono). */
$u = function ( $p ) {
	return esc_url( home_url( $p ) );
};
$b    = 'https://www.notapetbottle.com';
$head = function ( $n, $label, $title ) {
	return sprintf( '<section class="npb-head kn-wrap"><p class="npb-label">[%s] / %s</p><h2 class="npb-big">%s</h2></section>', $n, esc_html( $label ), esc_html( $title ) );
};
$faq  = array(
	'Is PLA plastic?'                         => 'Yes. PLA is a plastic made from plant sugars. The bottle contains no PET, but it is not plastic-free.',
	'Is a PLA water bottle biodegradable?'    => 'Only in the right conditions. PLA needs the steady heat of an industrial composting facility. If it is thrown on open ground it can stay there for years.',
	'Can I compost the bottle at home?'       => 'No. A home compost bin does not get hot enough.',
	'What size is the bottle?'                => '1 litre, in packs of 12.',
	'What does a PLA water bottle cost?'      => 'The price depends on the water, the quantity and your city. <a href="' . $b . '/contact/" target="_blank" rel="noopener">Ask for a quote</a> on the Not a PET Bottle website.',
	'Do you sell empty PLA bottles?'          => 'No. Every bottle is sold filled and sealed with water.',
	'Where do you deliver?'                   => 'Across India. Share your city and the team confirms the schedule.',
	'How is it different from Kevala Niru?'   => '<a href="' . $u( '/kevala-niru/' ) . '">Kevala Niru</a> is packaged drinking water in a paper carton. Not a PET Bottle is for the times when a bottle suits better. Read more in <a href="' . $u( '/meet-notapetbottle-the-same-standards-in-a-different-format/' ) . '">our article on the two formats</a>.',
);
ob_start();
?>
<div class="npb">
	<section class="npb-hero kn-wrap">
		<div class="npb-hero__pair">
			<img src="<?php echo $u( '/wp-content/uploads/2026/07/ChatGPT-Image-Jun-22-2026-at-06_00_53-PM-2.webp' ); ?>" alt="Not a PET Bottle packaged drinking water in a ribbed clear PLA bottle" width="1254" height="1254" loading="eager">
			<img src="<?php echo $u( '/wp-content/uploads/2026/07/New-Project-9-e1782109069334.webp' ); ?>" alt="Not a PET Bottle natural mineral water in a clear PLA bottle with a pointed label" width="745" height="745" loading="eager">
		</div>
		<div class="npb-hero__text">
			<h1 class="npb-mega">Not a PET Bottle<span class="npb-mega__sr">:</span> <span class="npb-mega__sub">water in PLA bottles</span></h1>
			<p class="npb-lead">Drinking water, filled and sealed in a bottle made from plant-based PLA. There is no PET in the bottle.</p>
			<div class="kn-actions">
				<a class="npb-btn npb-btn--dark" href="<?php echo $b; ?>/our-products/" target="_blank" rel="noopener">See the bottles</a>
				<a class="npb-btn npb-btn--light" href="<?php echo $b; ?>/contact/" target="_blank" rel="noopener">Ask for a quote</a>
			</div>
		</div>
	</section>

	<section class="npb-stats">
		<div class="kn-wrap npb-stats__grid">
			<div><p class="npb-stat">0%</p><p>PET in the bottle</p></div>
			<div><p class="npb-stat">1 litre</p><p>Bottle size</p></div>
			<div><p class="npb-stat">12</p><p>Bottles a pack</p></div>
			<div><p class="npb-stat">2</p><p>Waters to choose from</p></div>
		</div>
	</section>

	<?php echo $head( '001', 'Material', 'What the bottle is made of' ); ?>
	<section class="npb-manifesto kn-wrap">
		<div>
			<p>PLA is short for polylactic acid. It is made from the sugars in plants such as corn and sugarcane. PET, the material of most water bottles, is usually made from petroleum.</p>
			<p>PLA looks clear, like PET, and the bottle is used in the same way. PLA is still a plastic. It starts from a plant, and that is the difference.</p>
		</div>
		<img src="<?php echo $u( '/wp-content/uploads/2026/07/e59d8a9eedc816f3506b3d62293942d8.jpg' ); ?>" alt="A person on top of a large heap of waste, under the words: It’s just one plastic bottle" width="1080" height="1350" loading="lazy">
	</section>

	<?php echo $head( '002', 'Range', 'Two waters, one kind of bottle' ); ?>
	<section class="npb-body kn-wrap">
		<div class="npb-table"><table>
			<thead><tr><td></td><th scope="col">Packaged drinking water</th><th scope="col">Natural mineral water</th></tr></thead>
			<tbody>
				<tr><th scope="row">Suits</th><td>Offices, staff, large events</td><td>Hotel rooms, restaurant tables, meetings</td></tr>
				<tr><th scope="row">Bottle</th><td>PLA, 0% PET</td><td>PLA, 0% PET</td></tr>
				<tr><th scope="row">Size</th><td>1 litre</td><td>1 litre</td></tr>
				<tr><th scope="row">Pack</th><td>12 bottles</td><td>12 bottles</td></tr>
				<tr><th scope="row">Link</th><td><a href="<?php echo $b; ?>/our-products/packaged-drinking-water/" target="_blank" rel="noopener">See packaged drinking water</a></td><td><a href="<?php echo $b; ?>/our-products/natural-mineral-water/" target="_blank" rel="noopener">See natural mineral water</a></td></tr>
			</tbody>
		</table></div>
	</section>

	<?php echo $head( '003', 'Compare', 'PLA bottle, PET bottle or carton' ); ?>
	<section class="npb-body kn-wrap">
		<div class="npb-table"><table>
			<thead><tr><td></td><th scope="col">PLA bottle</th><th scope="col">PET bottle</th><th scope="col">Our cartons</th></tr></thead>
			<tbody>
				<tr><th scope="row">Made mainly from</th><td>Plant sugars</td><td>Usually petroleum</td><td>Paperboard, 74%</td></tr>
				<tr><th scope="row">Contains plastic</th><td>Yes, PLA</td><td>Yes, PET</td><td>Yes, a thin inner layer</td></tr>
				<tr><th scope="row">After use</th><td>Industrial composting, where a facility accepts it</td><td>PET recycling, where it is collected</td><td>A collector that accepts cartons</td></tr>
			</tbody>
		</table></div>
		<p>Prefer a carton? See <a href="<?php echo $u( '/kevala-niru/' ); ?>">Kevala Niru</a>, <a href="<?php echo $u( '/boxed-aqua/' ); ?>">Boxed Aqua</a> and <a href="<?php echo $u( '/alkind-wtr/' ); ?>">AlKind Wtr</a>.</p>
	</section>

	<?php echo $head( '004', 'After use', 'After you drink it' ); ?>
	<section class="npb-body npb-cols kn-wrap">
		<div>
			<p>PLA breaks down in an industrial composting facility, which keeps it hot and damp for weeks. It does not break down in a home compost bin, in soil or in the sea.</p>
			<p>Keep empty bottles apart from PET, because the two are not recycled together. Hotels and event teams can ask their waste contractor whether an industrial composter near them accepts PLA.</p>
		</div>
		<div>
			<h3>Storing the bottles</h3>
			<p>Keep them in a cool, shaded place, out of direct sun and away from parked cars. PLA softens at about 60 °C, so never fill the bottle with hot water.</p>
		</div>
	</section>

	<?php echo $head( '005', 'Order', 'How to order' ); ?>
	<section class="npb-body kn-wrap">
		<ol class="npb-steps">
			<li>Send the type of water, the quantity and your city.</li>
			<li>You get a quote and a delivery schedule.</li>
			<li>Try a sample before you confirm.</li>
		</ol>
		<p>Not a PET Bottle has its own website, and orders are handled there. Our cartons are sold in <a href="<?php echo $u( '/products/' ); ?>">the Kevala Niru shop</a>.</p>
		<div class="kn-actions"><a class="npb-btn npb-btn--dark" href="<?php echo $b; ?>/contact/" target="_blank" rel="noopener">Ask for a quote</a></div>
	</section>

	<?php echo $head( '006', 'Questions', 'Questions about PLA water bottles' ); ?>
	<section class="npb-body kn-wrap">
		<?php foreach ( $faq as $q => $a ) : ?>
			<details class="kd-faq"><summary><h3><?php echo esc_html( $q ); ?></h3></summary><div class="kn-prose"><p><?php echo kn_text( $a ); ?></p></div></details>
		<?php endforeach; ?>
	</section>

	<?php echo $head( '007', 'Trees', '10 trees for every 1,000 packs' ); ?>
	<section class="npb-body npb-last kn-wrap">
		<p>For every 1,000 cartons and bottles sold across our brands, we fund 10 trees through Grow Billion Trees. See <a href="<?php echo $u( '/sustainability/' ); ?>">our sustainability page</a>.</p>
	</section>
</div>
<?php
return array(
	'fonts'    => 'https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;600;800&family=JetBrains+Mono:wght@400;500&display=swap',
	'sections' => array( array( 'type' => 'html', 'html' => ob_get_clean() ) ),
);
