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
			'title'   => 'Everyday hydration, reimagined in paper.',
			'text'    => 'Kevala Niru Packaged Drinking Water comes in a paper-based carton shaped like a bottle — purified through advanced multi-stage treatment, enriched with essential minerals, and built for home, work, or wherever your day takes you.',
			'checks'  => array( 'Advanced multi-stage purification', 'Enriched with essential minerals', 'Bottle-shaped paper carton — recognizable, not plastic' ),
			'button'  => array( 'label' => 'Shop Kevala Niru Now', 'url' => '/product/kevala-niru-packaged-drinking-water/' ),
			'image'   => '/wp-content/uploads/2026/07/magnific_create-an-ultrarealistic-_gJjR3XjSXO.webp',
			'alt'     => 'Kevala Niru paper carton of drinking water on a desk',
		),
		array(
			'type'    => 'stats',
			'eyebrow' => 'Why the Carton',
			'title'   => 'Plastic and glass were never built to disappear.',
			'stats'   => array(
				array( 'value' => '25', 'suffix' => '%', 'label' => 'Only around a quarter of PET bottles are recycled in India — the rest persist in landfills, rivers, and oceans, harming wildlife along the way.' ),
				array( 'value' => '20', 'suffix' => 'Uses', 'label' => 'Glass bottles can typically be reused 12–20 times, yet most are still treated as single-use — and once discarded, glass can take an estimated one million years to fully decompose.' ),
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
			'title'      => 'Gable Top paperboard, built to do less harm.',
			'text'       => 'We package Kevala Niru in Gable Top Pak cartons made from FSC-certified paperboard — durable enough to protect the water, recyclable enough to leave a lighter footprint than plastic or glass.',
			'checks'     => array( 'Reduces environmental impact without compromising freshness', 'Designed to be both durable and recyclable' ),
		),
		array(
			'type'    => 'cta',
			'tone'    => 'dark',
			'eyebrow' => 'Join the Movement',
			'title'   => 'Responsible hydration, one sip at a time.',
			'text'    => 'Make the switch to pure water in sustainable packaging — and help push the category toward less plastic, less glass, less waste.',
			'button'  => array( 'label' => 'Apply For Dealership', 'url' => '/master-distributor-page/' ),
			'socials' => $socials,
		),
	),
);
