<?php
/** Boxed Aqua brand page. */
$socials = array(
	'facebook'  => 'https://www.facebook.com/share/aCkLm31DEQSH8AkZ/?mibextid=kFxxJD',
	'instagram' => 'https://www.instagram.com/boxedaqua/',
	'youtube'   => 'https://youtube.com/@boxedaqua?si=QAwF8YVGfkq1SbYV',
);
$checks  = array( 'Naturally mineral-rich water', 'Sourced from protected mountain springs', 'Bottled at the source to preserve purity and freshness' );
return array(
	'sections' => array(
		array(
			'type'    => 'split_hero',
			'tone'    => 'dark',
			'eyebrow' => 'Himalayan Spring Water',
			'title'   => 'The purest water, straight from nature’s heart.',
			'text'    => 'Boxed Aqua is drawn from protected Himalayan mountain springs and bottled at the source — naturally rich in calcium, magnesium, and potassium, with nothing added and nothing to hide.',
			'checks'  => $checks,
			'button'  => array( 'label' => 'Shop Boxed Aqua Now', 'url' => '/product/boxed-aqua/' ),
			'image'   => '/wp-content/uploads/2026/08/magnific_replace-both-plastic-wate_SOLRcFRUb8.jpeg',
			'alt'     => 'Boxed Aqua cartons of Himalayan spring water',
		),
		array(
			'type'    => 'stats',
			'eyebrow' => 'A Step Toward a Greener Earth',
			'title'   => 'Ditch plastic and glass.',
			'text'    => 'Plastic and glass have led bottled water for decades, at real environmental cost — glass production is energy- and carbon-intensive, and plastic can take centuries to break down. Boxed Aqua’s carton is different by design: 100% recyclable and made largely from renewable material.',
			'stats'   => array(
				array( 'value' => '100', 'suffix' => '%', 'label' => 'Recyclable, renewable packaging' ),
				array( 'value' => '74', 'suffix' => '%', 'label' => 'Renewable resources in every carton' ),
				array( 'value' => '8', 'suffix' => 'M tonnes', 'label' => 'Plastic entering the world’s oceans every year — the problem Boxed Aqua’s carton was built to avoid' ),
			),
		),
		array(
			'type'    => 'image_cards',
			'tone'    => 'dark',
			'eyebrow' => 'Boxed Aqua, Everywhere',
			'title'   => 'Wherever the day takes you.',
			'cards'   => array(
				array( 'label' => 'Morning, outdoors', 'image' => '/wp-content/uploads/2026/07/magnific_replace-the-plastic-water_3G9ME22REY.webp' ),
				array( 'label' => 'Boxed Aqua at a night market', 'image' => '/wp-content/uploads/2026/07/magnific_create-a-premium-advertis_brQ97XZ5Y2.webp' ),
				array( 'label' => 'Evening out', 'image' => '/wp-content/uploads/2026/08/BA.jpg' ),
			),
		),
		array(
			'type'       => 'split',
			'tone'       => 'cream',
			'image_left' => true,
			'image'      => '/wp-content/uploads/2026/08/magnific_create-a-highend-minimali_tfyndTUmZJ.png',
			'alt'        => 'Boxed Aqua carton',
			'eyebrow'    => 'Sustainable Luxury, Engineered In',
			'title'      => 'Hydration redefined — pure, pristine, sustainable.',
			'text'       => 'Boxed Aqua uses Gable Top Pak cartons to protect exactly what makes this water worth drinking: its natural mineral composition and taste. The result is a clean hydration experience that doesn’t ask you to trade sustainability for quality.',
			'checks'     => $checks,
		),
		array(
			'type'    => 'cta',
			'tone'    => 'dark',
			'eyebrow' => 'Join Us in the Change',
			'title'   => 'Stay hydrated. Stay sustainable.',
			'text'    => 'Take a step toward a greener Earth by choosing Boxed Aqua.',
			'button'  => array( 'label' => 'Apply For Dealership', 'url' => '/master-distributor-page/' ),
			'socials' => $socials,
		),
	),
);
