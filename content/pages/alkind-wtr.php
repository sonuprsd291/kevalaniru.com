<?php
/** AlKind WTR brand page (lavender accent). */
$socials = array(
	'facebook'  => 'https://www.facebook.com/people/Alkind-wtr/61568732304791/',
	'instagram' => 'https://www.instagram.com/alkindwtr/',
	'youtube'   => 'https://www.youtube.com/@alkindwtr',
);
return array(
	'accent'   => '#b7b2e8',
	'sections' => array(
		array(
			'type'    => 'split_hero',
			'tone'    => 'dark',
			'eyebrow' => 'Naturally',
			'title'   => 'Hydration that reaches new heights.',
			'text'    => 'AlKind WTR is naturally alkaline water sourced from the pristine foothills of the Himalayas, enriched with naturally occurring minerals for a crisp, refreshing taste — packaged in an eco-friendly carton instead of plastic.',
			'checks'  => array( 'Naturally alkaline, sourced from the Himalayan foothills', 'Enriched with naturally occurring minerals', 'Packaged in paper, not plastic' ),
			'button'  => array( 'label' => 'Shop AlKind WTR Now', 'url' => '/product/alkind-wtr/' ),
			'image'   => '/wp-content/uploads/2026/07/magnific_create-a-genuine-commerci_YV6aCZxWeC.webp',
			'alt'     => 'AlKind WTR alkaline water carton',
		),
		array(
			'type'    => 'stats',
			'eyebrow' => 'A Choice for You and the Planet',
			'title'   => 'Alkaline water, without the plastic trade-off.',
			'text'    => 'Choosing AlKind WTR is a choice for your own wellbeing and for the environment — naturally alkaline hydration, delivered in a paper carton instead of a plastic bottle. Every sip carries the purity of its Himalayan source, with none of the packaging waste that usually comes with it.',
			'stats'   => array(
				array( 'value' => '74', 'suffix' => '%', 'label' => 'FSC-certified paperboard in every Gable Top carton — the same standard used across every Kevala Niru brand.' ),
			),
		),
		array(
			'type'    => 'banner',
			'bg'      => '/wp-content/uploads/2026/07/magnific_replace-both-orange-juice_Uys2eVXwny.webp',
			'eyebrow' => 'Built for Movement',
			'title'   => 'Equip yourself for your next workout.',
			'text'    => 'Order now and bring alkaline hydration along — in packaging that’s as considered as your training.',
			'button'  => array( 'label' => 'Shop AlKind WTR Now', 'url' => '/product/alkind-wtr/' ),
		),
		array(
			'type'       => 'split',
			'tone'       => 'cream',
			'image_left' => true,
			'image'      => '/wp-content/uploads/2026/07/magnific_replace-both-orange-juice_Uys2eVXwny.webp',
			'alt'        => 'AlKind WTR cartons',
			'eyebrow'    => 'Our Answer',
			'title'      => 'Gable Top paperboard, built to do less harm.',
			'text'       => 'We package AlKind WTR in Gable Top Pak cartons made from FSC-certified paperboard — durable enough to protect the water, recyclable enough to leave a lighter footprint than plastic or glass.',
			'checks'     => array( 'Reduces environmental impact without compromising freshness', 'Designed to be both durable and recyclable' ),
		),
		array(
			'type'    => 'cta',
			'style'   => 'background:linear-gradient(35deg,#8681c3 0%,#7570b5 100%);color:#fff;',
			'class'   => 'kn-tone-dark',
			'eyebrow' => 'Choose AlKind WTR',
			'title'   => 'Himalayan purity meets sustainable living.',
			'text'    => 'Naturally alkaline hydration, delivered without compromise — for your day, your training, and the planet.',
			'button'  => array( 'label' => 'Apply For Dealership', 'url' => '/master-distributor-page/', 'style' => 'light' ),
			'socials' => $socials,
		),
	),
);
