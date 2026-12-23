<?php
/** Boxed Aqua brand page. */
$socials = array(
	'facebook'  => 'https://www.facebook.com/share/aCkLm31DEQSH8AkZ/?mibextid=kFxxJD',
	'instagram' => 'https://www.instagram.com/boxedaqua/',
	'youtube'   => 'https://youtube.com/@boxedaqua?si=QAwF8YVGfkq1SbYV',
);
$checks  = array( 'Natural mineral water', 'Bottled at source', 'Boxed in a carton with a spout that closes again' );
return array(
	'sections' => array(
		array(
			'type'    => 'split_hero',
			'tone'    => 'dark',
			'eyebrow' => 'Natural Mineral Water',
			'title'   => 'Boxed Aqua: boxed water, filled with natural mineral water',
			'text'    => 'Boxed Aqua is natural mineral water, bottled at source and packed in a carton. It contains naturally occurring calcium, magnesium and potassium.',
			'checks'  => $checks,
			'button'  => array( 'label' => 'Shop Boxed Aqua Now', 'url' => '/product/boxed-aqua/' ),
			'image'   => '/wp-content/uploads/2026/08/magnific_replace-both-plastic-wate_SOLRcFRUb8.jpeg',
			'alt'     => 'Boxed Aqua cartons of natural mineral water',
		),
		array(
			'type'    => 'stats',
			'eyebrow' => 'Boxed water, explained',
			'title'   => 'What is boxed water?',
			'text'    => 'Boxed water is drinking water sold in a carton in place of a plastic or glass bottle. These are the materials in the Boxed Aqua carton.',
			'stats'   => array(
				array( 'value' => '74', 'suffix' => '%', 'label' => 'Paperboard, which gives the carton its shape' ),
				array( 'value' => '21', 'suffix' => '%', 'label' => 'Polyethylene, the layer that holds the water' ),
				array( 'value' => '5', 'suffix' => '%', 'label' => 'Aluminium, which protects the water' ),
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
			'eyebrow'    => 'Where it fits',
			'title'      => 'A water box for the table, the desk and the road',
			'text'       => 'The carton stands upright, pours from a spout and closes again. Hotels and restaurants use the larger sizes for tables, and the smaller ones suit meetings and travel.',
		),
		array(
			'type'  => 'faq',
			'title' => 'Questions about boxed water',
			'items' => array(
				array( 'What is the price of boxed water in India?', 'The <a href="/product/boxed-aqua/">Boxed Aqua shop page</a> shows today’s price per case, carton and litre.' ),
				array( 'Is Boxed Aqua a Tetra Pak?', 'It is a gable-top carton, which has a folded, roof-shaped top. Tetra Pak is another company’s brand name, though many people use it for any drinks carton.' ),
				array( 'Is boxed water safe for the environment?', 'Every pack has an impact. Ours uses mostly paperboard in place of a PET bottle, and it still contains thin plastic and aluminium layers. <a href="/sustainability/">Read more about our packaging</a>.' ),
				array( 'Can I buy Boxed Aqua in Kerala?', 'Yes, order it from <a href="/product/boxed-aqua/">our online shop</a>.' ),
				array( 'How long does boxed water last?', '9 months from filling. <a href="/how-long-does-boxed-water-last/">More on boxed water shelf life</a>.' ),
			),
		),
		array(
			'type'    => 'cta',
			'tone'    => 'dark',
			'eyebrow' => 'For distributors',
			'title'   => 'Sell Boxed Aqua in your city',
			'text'    => 'We are appointing distributors for Boxed Aqua natural mineral water.',
			'button'  => array( 'label' => 'Apply For Dealership', 'url' => '/water-distributorship/' ),
			'socials' => $socials,
		),
	),
);
