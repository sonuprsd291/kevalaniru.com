<?php
/** Kevala Niru brand page. */
$socials = array(
	'facebook'  => 'https://www.facebook.com/share/aCkLm31DEQSH8AkZ/?mibextid=kFxxJD',
	'instagram' => 'https://www.instagram.com/boxedaqua/',
	'youtube'   => 'https://youtube.com/@boxedaqua?si=QAwF8YVGfkq1SbYV',
);
return array(
	'sections' => array(
		array(
			'type'    => 'split_hero',
			'tone'    => 'dark',
			'eyebrow' => 'The Flagship Carton',
			'title'   => 'Kevala Niru: drinking water in a paper water box',
			'text'    => 'People call it water in a paper bottle, a cardboard water bottle or a paper water box. It is packaged drinking water in a gable-top carton made mainly from paperboard, purified in several stages and with minerals added.',
			'checks'  => array( 'Purified in several stages', 'Minerals added', 'Carton with a spout that closes again' ),
			'button'  => array( 'label' => 'Shop Kevala Niru Now', 'url' => '/product/kevala-niru-packaged-drinking-water/' ),
			'image'   => '/wp-content/uploads/2026/07/magnific_create-an-ultrarealistic-_gJjR3XjSXO.webp',
			'alt'     => 'Kevala Niru paper carton of drinking water on a desk',
		),
		array(
			'type'    => 'stats',
			'eyebrow' => 'What is in the pack',
			'title'   => 'What the paper water box is made of',
			'text'    => 'The paperboard gives the carton its shape. The thin inner layers hold the water and protect it.',
			'stats'   => array(
				array( 'value' => '74', 'suffix' => '%', 'label' => 'Paperboard, which gives the carton its shape' ),
				array( 'value' => '21', 'suffix' => '%', 'label' => 'Polyethylene, the layer that holds the water' ),
				array( 'value' => '5', 'suffix' => '%', 'label' => 'Aluminium, which protects the water' ),
			),
		),
		array(
			'type'    => 'image_cards',
			'tone'    => 'dark',
			'eyebrow' => 'Kevala Niru, Everywhere',
			'title'   => 'Wherever the day takes you.',
			'cards'   => array(
				array( 'label' => 'Morning, outdoors', 'image' => '/wp-content/uploads/2026/08/KN-2.jpg' ),
				array( 'label' => 'Kevala Niru at a night market', 'image' => '/wp-content/uploads/2026/07/magnific_create-a-premium-beverage_MXcSW5TDCm.webp' ),
				array( 'label' => 'Evening out', 'image' => '/wp-content/uploads/2026/07/magnific_a-genuine-candid-lifestyl_1sby5CYr4r.webp' ),
			),
		),
		array(
			'type'       => 'split',
			'tone'       => 'cream',
			'image_left' => true,
			'image'      => '/wp-content/uploads/2026/08/KN.jpg',
			'alt'        => 'Kevala Niru Gable Top carton',
			'eyebrow'    => 'Our Answer',
			'title'      => 'Why we use a carton',
			'text'       => 'Kevala Niru comes in cartons made with FSC-certified paperboard, so most of the pack is paper and not plastic. The flat sides pack closely together in a case.',
		),
		array(
			'type'  => 'faq',
			'title' => 'Questions about water in a paper carton',
			'items' => array(
				array( 'Is it really a paper bottle?', 'It is a carton, not a bottle. Paperboard makes up about three-quarters of it.' ),
				array( 'Does the paper get wet or change the taste?', 'The water touches a polyethylene layer, not the paperboard.' ),
				array( 'Is it natural mineral water in a paper bottle?', 'No, Kevala Niru is purified drinking water with added minerals. <a href="/boxed-aqua/">Boxed Aqua</a> is the natural mineral water.' ),
				array( 'Where can I buy water in a paper carton in India?', '<a href="/product/kevala-niru-packaged-drinking-water/">Buy Kevala Niru online</a>, with the price per case and per carton.' ),
				array( 'Can I sell it in South India?', 'Yes. We are appointing distributors in <a href="/packaged-drinking-water-distributor-bangalore/">Bangalore</a>, <a href="/packaged-drinking-water-distributor-chennai/">Chennai</a>, <a href="/packaged-drinking-water-distributor-hyderabad/">Hyderabad</a>, <a href="/packaged-drinking-water-distributor-kochi/">Kochi</a> and <a href="/packaged-drinking-water-distributor-visakhapatnam/">Visakhapatnam</a>.' ),
			),
		),
		array(
			'type'    => 'cta',
			'tone'    => 'dark',
			'eyebrow' => 'For distributors',
			'title'   => 'Sell Kevala Niru in your city',
			'text'    => 'We are appointing distributors in South India for Kevala Niru packaged drinking water.',
			'button'  => array( 'label' => 'Apply For Dealership', 'url' => '/water-distributorship/' ),
			'socials' => $socials,
		),
	),
);
