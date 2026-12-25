<?php
/** Not a PET Bottle brand page. Same sections as the other brand pages. */
$b  = 'https://www.notapetbottle.com';
$up = '/wp-content/uploads/2026/07/';
$a  = function ( $url, $text ) {
	return 0 === strpos( $url, '/' )
		? sprintf( '<a href="%s">%s</a>', esc_url( home_url( $url ) ), esc_html( $text ) )
		: sprintf( '<a href="%s" target="_blank" rel="noopener">%s</a>', esc_url( $url ), esc_html( $text ) );
};
ob_start();
?>
<section class="kn-sec">
	<div class="kn-wrap">
		<div class="kn-sec__head"><p class="kn-eyebrow">Compare</p><h2 class="kn-title">PLA bottle, PET bottle or carton</h2></div>
		<div class="kn-compare"><table>
			<thead><tr><td></td><th scope="col">PLA bottle</th><th scope="col">PET bottle</th><th scope="col">Our cartons</th></tr></thead>
			<tbody>
				<tr><th scope="row">Made mainly from</th><td>Plant sugars</td><td>Usually petroleum</td><td>Paperboard, 74%</td></tr>
				<tr><th scope="row">Contains plastic</th><td>Yes, PLA</td><td>Yes, PET</td><td>Yes, a thin inner layer</td></tr>
				<tr><th scope="row">After use</th><td>Industrial composting, where a facility accepts it</td><td>PET recycling, where it is collected</td><td>A collector that accepts cartons</td></tr>
			</tbody>
		</table></div>
		<div class="kn-prose kd-after"><p>Prefer a carton? See <?php echo $a( '/kevala-niru/', 'Kevala Niru' ); ?>, <?php echo $a( '/boxed-aqua/', 'Boxed Aqua' ); ?> and <?php echo $a( '/alkind-wtr/', 'AlKind Wtr' ); ?>.</p></div>
	</div>
</section>
<?php
$compare = ob_get_clean();
return array(
	'sections' => array(
		array(
			'type'    => 'split_hero',
			'tone'    => 'dark',
			'eyebrow' => 'The Plant-Based Bottle',
			'title'   => 'Not a PET Bottle: water in PLA bottles',
			'text'    => 'Drinking water, filled and sealed in a bottle made from plant-based PLA. There is no PET in the bottle.',
			'checks'  => array( 'Packaged drinking water or natural mineral water', '1 litre bottles, 12 in a pack', 'Delivered across India' ),
			'buttons' => array(
				array( 'label' => 'See the bottles', 'url' => $b . '/our-products/' ),
				array( 'label' => 'Ask for a quote', 'url' => $b . '/contact/' ),
			),
			'image'   => $up . 'magnific_ultrarealistic-commercial_mCpwmikhJQ.webp',
			'alt'     => 'One person passing a Not a PET Bottle water bottle to another outdoors',
		),
		array(
			'type'    => 'stats',
			'eyebrow' => 'What is in the bottle',
			'title'   => 'What the bottle is made of',
			'text'    => "PLA is short for polylactic acid. It is made from the sugars in plants such as corn and sugarcane. PET, the material of most water bottles, is usually made from petroleum.\n\nPLA looks clear, like PET, and the bottle is used in the same way. PLA is still a plastic. It starts from a plant, and that is the difference.",
			'stats'   => array(
				array( 'value' => '0', 'suffix' => '%', 'label' => 'PET in the bottle' ),
				array( 'value' => '2', 'label' => 'Waters to choose from' ),
				array( 'value' => '1', 'suffix' => ' litre', 'label' => 'Bottle size' ),
				array( 'value' => '12', 'label' => 'Bottles in a pack' ),
			),
		),
		array(
			'type'    => 'image_cards',
			'class'   => 'kn-zoom-first',
			'tone'    => 'dark',
			'eyebrow' => 'Not a PET Bottle, Everywhere',
			'title'   => 'Wherever the day takes you.',
			'cards'   => array(
				array( 'label' => 'On ice', 'image' => $up . 'magnific_replace-all-the-green-can_3GOvpuZREY.webp' ),
				array( 'label' => 'At the coast', 'image' => $up . 'magnific_ultrarealistic-commercial_jSHYVOiLD0.webp' ),
				array( 'label' => 'Courtside', 'image' => $up . 'magnific_replace-the-water-bottle-_wPxGq5W7EI.webp' ),
			),
		),
		array(
			'type'    => 'cards',
			'tone'    => 'cream',
			'class'   => 'kd-waters kn-cards-whole',
			'eyebrow' => 'The range',
			'title'   => 'Two waters, one kind of bottle',
			'text'    => 'Both come in 1 litre PLA bottles with 0% PET, in packs of 12.',
			'columns' => 2,
			'cards'   => array(
				array(
					'title'  => 'Packaged drinking water',
					'text'   => 'Suits offices, staff and large events.',
					'image'  => $up . 'ChatGPT-Image-Jun-22-2026-at-06_00_53-PM-2.webp',
					'alt'    => 'Not a PET Bottle packaged drinking water in a ribbed clear PLA bottle',
					'button' => array( 'label' => 'See packaged drinking water', 'url' => $b . '/our-products/packaged-drinking-water/', 'style' => 'dark' ),
				),
				array(
					'title'  => 'Natural mineral water',
					'text'   => 'Suits hotel rooms, restaurant tables and meetings.',
					'image'  => $up . 'New-Project-9-e1782109069334.webp',
					'alt'    => 'Not a PET Bottle natural mineral water in a clear PLA bottle with a pointed label',
					'button' => array( 'label' => 'See natural mineral water', 'url' => $b . '/our-products/natural-mineral-water/', 'style' => 'dark' ),
				),
			),
		),
		array( 'type' => 'html', 'html' => $compare ),
		array(
			'type'    => 'cards',
			'tone'    => 'tint',
			'class'   => 'kd-cards',
			'eyebrow' => 'Good to know',
			'title'   => 'Using the bottle, and what comes after',
			'cards'   => array(
				array( 'title' => 'After you drink it', 'text' => "PLA breaks down in an industrial composting facility, which keeps it hot and damp for weeks. It does not break down in a home compost bin, in soil or in the sea.\n\nKeep empty bottles apart from PET, because the two are not recycled together. Hotels and event teams can ask their waste contractor whether an industrial composter near them accepts PLA." ),
				array( 'title' => 'Storing the bottles', 'text' => 'Keep them in a cool, shaded place, out of direct sun and away from parked cars. PLA softens at about 60 °C, so never fill the bottle with hot water.' ),
				array( 'title' => 'Trees', 'text' => 'For every 1,000 cartons and bottles sold across our brands, we fund 10 trees through Grow Billion Trees. See ' . $a( '/sustainability/', 'our sustainability page' ) . '.' ),
			),
		),
		array(
			'type'    => 'faq',
			'title'   => 'Questions about PLA water bottles',
			'items'   => array(
				array( 'Is PLA plastic?', 'Yes. PLA is a plastic made from plant sugars. The bottle contains no PET, but it is not plastic-free.' ),
				array( 'Is a PLA water bottle biodegradable?', 'Only in the right conditions. PLA needs the steady heat of an industrial composting facility. If it is thrown on open ground it can stay there for years.' ),
				array( 'Can I compost the bottle at home?', 'No. A home compost bin does not get hot enough.' ),
				array( 'What size is the bottle?', '1 litre, in packs of 12.' ),
				array( 'What does a PLA water bottle cost?', 'The price depends on the water, the quantity and your city. ' . $a( $b . '/contact/', 'Ask for a quote' ) . ' on the Not a PET Bottle website.' ),
				array( 'Do you sell empty PLA bottles?', 'No. Every bottle is sold filled and sealed with water.' ),
				array( 'Where do you deliver?', 'Across India. Share your city and the team confirms the schedule.' ),
				array( 'How is it different from Kevala Niru?', $a( '/kevala-niru/', 'Kevala Niru' ) . ' is packaged drinking water in a paper carton. Not a PET Bottle is for the times when a bottle suits better. Read more in ' . $a( '/meet-notapetbottle-the-same-standards-in-a-different-format/', 'our article on the two formats' ) . '.' ),
			),
		),
		array(
			'type'    => 'cta',
			'tone'    => 'dark',
			'eyebrow' => 'How to order',
			'title'   => 'Order water in PLA bottles',
			'text'    => "Send the type of water, the quantity and your city. You get a quote and a delivery schedule, and you can try a sample before you confirm.\n\nNot a PET Bottle has its own website, and orders are handled there. Our cartons are sold in " . $a( '/products/', 'the Kevala Niru shop' ) . '.',
			'button'  => array( 'label' => 'Ask for a quote', 'url' => $b . '/contact/' ),
		),
	),
);
