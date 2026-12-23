<?php
/** AlKind Wtr brand page (lavender accent). */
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
			'eyebrow' => 'AlKind Wtr alkaline water',
			'title'   => 'AlKind Wtr: naturally alkaline water in a carton',
			'text'    => 'AlKind Wtr is alkaline water from the foothills of the Himalayas, with naturally occurring minerals. It comes in a gable-top carton made mainly from paperboard.',
			'checks'  => array( 'Naturally alkaline, from the Himalayan foothills', 'Naturally occurring minerals', 'Carton with a spout that closes again' ),
			'button'  => array( 'label' => 'Shop AlKind Wtr Now', 'url' => '/product/alkind-wtr/' ),
			'image'   => '/wp-content/uploads/2026/07/magnific_create-a-genuine-commerci_YV6aCZxWeC.webp',
			'alt'     => 'AlKind Wtr alkaline water carton',
		),
		array(
			'type'    => 'stats',
			'eyebrow' => 'What is in the pack',
			'title'   => 'Alkaline water in a carton',
			'text'    => 'AlKind Wtr comes in a carton that is about 74% paperboard, with thin layers of polyethylene and aluminium.',
			'stats'   => array(
				array( 'value' => '74', 'suffix' => '%', 'label' => 'Paperboard, which gives the carton its shape' ),
				array( 'value' => '21', 'suffix' => '%', 'label' => 'Polyethylene, the layer that holds the water' ),
				array( 'value' => '5', 'suffix' => '%', 'label' => 'Aluminium, which protects the water' ),
			),
		),
		array(
			'type'    => 'banner',
			'bg'      => '/wp-content/uploads/2026/07/magnific_replace-both-orange-juice_Uys2eVXwny.webp',
			'eyebrow' => 'Built for Movement',
			'title'   => 'Equip yourself for your next workout.',
			'text'    => 'Put a 330 ml or 600 ml carton in your gym bag. The spout closes again between sets.',
			'button'  => array( 'label' => 'Shop AlKind Wtr Now', 'url' => '/product/alkind-wtr/' ),
		),
		array(
			'type'       => 'split',
			'tone'       => 'cream',
			'image_left' => true,
			'image'      => '/wp-content/uploads/2026/07/magnific_replace-both-orange-juice_Uys2eVXwny.webp',
			'alt'        => 'AlKind Wtr cartons',
			'eyebrow'    => 'Our Answer',
			'title'      => 'Why we use a carton',
			'text'       => 'AlKind Wtr comes in cartons made with FSC-certified paperboard, so most of the pack is paper and not plastic. The flat sides pack closely together in a case.',
		),
		array(
			'type'  => 'faq',
			'title' => 'Questions about AlKind Wtr',
			'items' => array(
				array( 'What is alkaline water?', 'Water with a higher alkalinity than ordinary drinking water.' ),
				array( 'Is AlKind Wtr naturally alkaline?', 'Yes. It comes from the Himalayan foothills with naturally occurring minerals.' ),
				array( 'Who is behind AlKind?', 'AlKind Wtr is one of three waters sold by Kevala Niru, based in New Delhi.' ),
				array( 'Does it have health benefits?', 'We don’t make health claims. It is drinking water, and people choose it for its taste.' ),
				array( 'How much does it cost?', 'See the <a href="/product/alkind-wtr/">alkaline water price for each size</a>.' ),
			),
		),
		array(
			'type'    => 'cta',
			'style'   => 'background:linear-gradient(35deg,#8681c3 0%,#7570b5 100%);color:#fff;',
			'class'   => 'kn-tone-dark',
			'eyebrow' => 'For distributors',
			'title'   => 'Sell AlKind Wtr in your city',
			'text'    => 'We are appointing distributors in North and East India.',
			'button'  => array( 'label' => 'Apply For Dealership', 'url' => '/water-distributorship/', 'style' => 'light' ),
			'socials' => $socials,
		),
	),
);
