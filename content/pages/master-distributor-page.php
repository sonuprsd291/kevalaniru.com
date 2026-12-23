<?php
/** Main distributor page. Area pages: inc/distributors.php. */
$waters = kn_distributor_waters();
$areas  = array();
$groups = array(
	'kn'    => 'Kevala Niru packaged drinking water',
	'north' => 'Boxed Aqua natural mineral water and AlKind Wtr alkaline water',
	'ak'    => 'AlKind Wtr alkaline water',
);
foreach ( kn_distributor_areas() as $area => $info ) {
	$group = 'indore' === $area ? 'ak' : ( 'kn' === $info[1] ? 'kn' : 'north' );
	$areas[ $groups[ $group ] ][ kn_distributor_url( $area ) ] = $info[0];
}
$links = array();
foreach ( $groups as $label ) {
	$links[ $label ] = $areas[ $label ];
}
$water_card = function ( $key, $text ) use ( $waters ) {
	$w = $waters[ $key ];
	return array(
		'title'  => $w['title'],
		'text'   => $text,
		'image'  => 'kn' === $key ? $w['hero'] : $w['image'], // The hero already shows the other Kevala Niru photo.
		'alt'    => $w['alt'],
		'button' => array( 'label' => 'See the product', 'url' => $w['url'], 'style' => 'dark' ),
	);
};
return array(
	'seo_title'       => 'Water Distributorship in India | Kevala Niru',
	'seo_description' => 'Apply for a water distributorship with Kevala Niru. Packaged, natural mineral and alkaline water in cartons. Investment ₹5–7 lakh, first order 9 tonnes.',
	'sections'        => array(
		array(
			'type'    => 'split_hero',
			'tone'    => 'dark',
			'eyebrow' => 'Become a distributor',
			'title'   => 'Water distributorship for drinking water in cartons',
			'text'    => 'Become a distributor for Kevala Niru, Boxed Aqua and AlKind Wtr: three drinking waters, all packed in gable-top cartons instead of PET bottles. You supply hotels, cafés, offices, events and shops in your area. We make the water and support you with digital sales material.',
			'buttons' => array(
				array( 'label' => 'Apply for a distributorship', 'url' => '#apply' ),
				array( 'label' => 'Call ' . kn_site( 'phone' ), 'url' => kn_site( 'phone_href' ) ),
			),
			'image'   => $waters['kn']['image'],
			'alt'     => 'Kevala Niru packaged drinking water cartons on a shelf',
		),
		array(
			'type'  => 'facts',
			'title' => 'At a glance',
			'rows'  => array(
				'Minimum investment' => '₹5–7 lakh',
				'First order'        => '9 tonnes',
				'Experience'         => 'Selling water',
				'Case size'          => '24 cartons',
				'Shelf life'         => '9 months',
				'Products'           => 'Packaged drinking water, natural mineral water, alkaline water',
				'Filled in'          => 'Hyderabad, Bangalore, Coimbatore and Panchkula',
			),
		),
		array(
			'type'  => 'cards',
			'tone'  => 'cream',
			'class' => 'kd-waters',
			'title' => 'Three waters you can distribute',
			'cards' => array(
				$water_card( 'kn', 'Purified in several stages, with added minerals. Sizes: 250, 330, 500 and 750 ml. This is the product for a packaged drinking water distributorship or dealership in South India.' ),
				$water_card( 'ba', 'Bottled at source, with naturally occurring calcium, magnesium and potassium. Sizes: 250, 330, 350, 500 and 750 ml. Choose this for a natural mineral water distributorship or dealership.' ),
				$water_card( 'ak', 'From the Himalayan foothills. Sizes: 250, 500 and 750 ml. Choose this for an alkaline water distributorship or dealership in North and East India.' ),
			),
		),
		array(
			'type'       => 'split',
			'title'      => 'Why a carton is easier to introduce',
			'text'       => 'Most water dealerships sell another PET bottle, so the conversation starts and ends with price. A carton looks different on a hotel bedside table, a café counter or a conference desk, and gives the buyer a reason to talk to you.',
			'checks'     => array(
				'About three-quarters of the carton is paperboard',
				'The spout closes again after opening',
				'The pack is BPA-free',
				'The carton also has thin layers of polyethylene and aluminium that protect the water',
			),
			'image'      => $waters['ba']['hero'],
			'alt'        => 'Boxed Aqua cartons on a restaurant table',
			'image_left' => true,
		),
		array(
			'type'    => 'cards',
			'tone'    => 'tint',
			'class'   => 'kd-cards',
			'columns' => 2,
			'title'   => 'Who buys and who can apply',
			'cards'   => array(
				array(
					'title' => 'Who buys from a distributor',
					'text'  => '<ul><li>Hotels, resorts and homestays, for rooms and restaurants</li><li>Cafés and restaurants that want a better-looking table water</li><li>Offices, for meeting rooms and pantries</li><li>Event and wedding planners</li><li>Premium grocery and convenience shops</li></ul>',
				),
				array(
					'title' => 'Who we are looking for',
					'text'  => 'These are premium waters, so we appoint distributors who have sold water before. The role suits you if you:<ul><li>can invest ₹5–7 lakh and place a first order of 9 tonnes</li><li>have dry, covered storage and a way to deliver locally</li><li>already know hotels, restaurants, offices or shops in your area, or have someone who can visit them</li></ul>If you already distribute water, you can add cartons to the rounds you run today.',
				),
			),
		),
		array(
			'type'  => 'prose',
			'class' => 'kd-steps',
			'title' => 'How to become a mineral water or drinking water distributor',
			'html'  => '<ol><li><strong>Send your enquiry.</strong> Tell us your city, your current business and the product you want.</li><li><strong>Speak to our team.</strong> We go through your area, storage, pack sizes and the likely buyers.</li><li><strong>Get the price list and terms.</strong> We share dealer prices after this conversation.</li><li><strong>Place your first order.</strong> It starts at 9 tonnes.</li><li><strong>Start selling.</strong> You get product information and digital sales material to use with your buyers.</li></ol>',
		),
		array(
			'type'  => 'link_list',
			'tone'  => 'cream',
			'title' => 'Find a water distributorship near you',
			'links' => $links,
			'after' => 'These are the areas where we are appointing mineral water distributors, alkaline water distributors and packaged drinking water distributors. If your city isn’t listed, send an enquiry and tell us where you are.',
		),
		array(
			'type'  => 'faq',
			'title' => 'Water distributorship: cost, terms and other questions',
			'items' => array(
				array( 'What does a water distributorship cost?', 'The minimum investment is ₹5–7 lakh, whether you want a mineral water distributorship, an alkaline one or packaged drinking water. We go through the breakdown with you when we share the price list.' ),
				array( 'Is a water distributorship a good business opportunity?', 'It can be, if you already know the buyers. Hotels, offices and hospitals order water all year, and a carton gives you something different to offer them. An alkaline or bottled water business opportunity without buyers is only stock in a store, so make your list of buyers first.' ),
				array( 'What profit margin does a water distributor make?', 'We share dealer prices and margins with you after your enquiry, not on the website. What you earn depends on your buyers, your delivery costs and how often they reorder, so we don’t promise a return.' ),
				array( 'Do I need experience?', 'Yes. We look for people who have sold water before, because this is a premium category and hotels and offices expect a supplier who knows it.' ),
				array( 'What licence do I need for a mineral water dealership?', 'You need your own registration to sell food products, because packaged water counts as one, and GST registration where it applies. The type depends on your turnover, so confirm it with your accountant or local food safety office before the first order.' ),
				array( 'Where is the water filled?', 'Kevala Niru packaged drinking water is filled in Hyderabad, Bangalore and Coimbatore. Boxed Aqua natural mineral water is filled in Panchkula, Haryana. For AlKind Wtr, we tell you the nearest plant when you enquire.' ),
				array( 'How many cases are in 9 tonnes?', 'A case of 24 cartons weighs about 13 kg in the 500 ml size, so 9 tonnes is about 690 cases. Smaller sizes give more cases.' ),
				array( 'What is the wholesale price of the packaged drinking water?', 'We share the dealer price list after your enquiry, because it depends on the product and pack size.' ),
				array( 'Is a distributorship the same as a dealership or agency?', 'People use the three words for the same thing here. Whether you search for a mineral water agency, a drinking water dealership or a water distributorship, you buy cases from us and sell them to businesses and shops in your area.' ),
				array( 'Is this a water bottle distributorship?', 'It is the same kind of bottled water business, without the bottle. If you run a water bottle dealership today, you can add our cartons to it and sell to the same hotels, offices and shops.' ),
				array( 'What is the difference between packaged drinking water, natural mineral water and alkaline water?', 'Packaged drinking water can come from any source and is treated to make it safe to drink. Natural mineral water comes from an underground source and is bottled there. Alkaline water has a higher alkalinity than ordinary drinking water. Hotels often ask, so learn the difference before you sell.' ),
				array( 'Can I taste the water before I apply?', 'Yes. Buy a pack from <a href="/products/">our online shop</a> and show it to a few buyers you know. Their reaction is the best test of the business in your area.' ),
				array( 'Can I distribute more than one product?', 'Yes, where both are offered in your area. For example, you can take AlKind Wtr and Boxed Aqua together in <a href="' . esc_url( home_url( kn_distributor_url( 'himachal-pradesh' ) ) ) . '">Himachal Pradesh</a>.' ),
				array( 'How long can I store the water?', 'The shelf life is 9 months. Keep cases dry, covered and out of direct sun, and sell the oldest stock first.' ),
				array( 'What if some of my stock doesn’t sell?', 'Plan the first order around sizes your buyers have already asked for. You have 9 months of shelf life to sell the rest. Ask us about supply terms on the call, before you order.' ),
				array( 'What support do you give?', 'Product information and digital sales material. We don’t run field marketing in your area, so your own local contacts matter.' ),
				array( 'Do you supply empty cartons or water with my own label?', 'No. We supply filled cartons under our own brands only.' ),
				array( 'I’m looking for water dealers or an alkaline water supplier near me. Can I buy from you?', 'Yes. For home or a small office, order from <a href="/products/">our online shop</a>. For packaged drinking water wholesale quantities, use the form below and choose “Bulk or corporate supply”.' ),
			),
		),
		array(
			'type'  => 'enquiry',
			'tone'  => 'tint',
			'title' => 'Apply for a distributorship',
			'text'  => 'Tell us your city, your business and the product you are interested in.',
		),
	),
);
