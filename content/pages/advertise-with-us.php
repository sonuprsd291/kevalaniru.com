<?php
/** Advertise With Us: same layout and copy as the Elementor page. */
$groups = array(
	'Why Advertise with Kevala Niru & Boxed Aqua?' => array(
		'Unmatched Visibility:'  => "Our Water Packs are designed to mark their presence in stores and attract consumers' interest effectively. Your brand will receive exposure and leave an impact whenever a customer chooses our product.",
		'Premium Audience:'      => 'Boxed Aqua & Kevala Niru caters to individuals who prioritise healthiness and environmental consciousness in their lifestyle choices. When you choose to promote your brand with us you will connect with an audience that values quality products and a mindful approach to living.',
		'Eco-Friendly Appeal:'   => 'Our packaging is not only not eye catchy, but also promotes eco-friendliness reflecting positively on your brand as a conscious and sustainable choice.',
	),
	'Benefits of Advertising on Our Kevala Niru & Boxed Aqua Water Paks.' => array(
		'Increased Brand Recognition:' => 'Your branding, promotion and advertisement will stand out on our packaging boxes.It will help customers remember and recognize your brand each time they buy or use our product.',
		'Enhanced Consumer Trust:'     => 'When you team up with Kevala Niru Water Packaging company your brand gains, from our known status, for purity and excellence. This trust spreads to your brand and helps to create an image with customers.',
		'Strategic Marketing:'         => 'Our Gabletop packaging is available in supermarkets and health stores as online platforms to reach a diverse audience and promote your brand effectively.',
	),
	'How to Get Started?' => array(
		'Customizable Advertising Packages:' => 'We provide advertising packages designed to fit your brands requirements and objectives perfectly.Your preference, for a short term promotion or a sustained marketing effort is catered to with options that align with your strategy and goals.',
		'Seamless Integration:'              => "Our design team is committed to collaborating with you to smoothly incorporate your brand into our gabletop carton packaging design for a look that's clear and visually striking.",
		'Contact Us:'                        => 'Ready to elevate your brand with Kevala Niru & Boxed Aqua? Contact our advertising team today to discuss your goals and explore the possibilities. Email us at <a href="mailto:advertisement@kevalaniru.com">advertisement@kevalaniru.com</a>',
	),
);
$body = '';
foreach ( $groups as $heading => $items ) {
	$body .= '<h2 class="kn-title ka-h2">' . esc_html( $heading ) . '</h2>';
	foreach ( $items as $t => $d ) {
		$body .= '<div class="ka-item"><h3>' . esc_html( $t ) . '</h3><p>' . wp_kses_post( $d ) . '</p></div>';
	}
}
$body .= '<p class="ka-outro">Leverage Kevala Niru, Alkind wtr and Boxed Aqua’s Gabletop Pak to boost your brands visibility and credibility while supporting wellness initiatives and sustainable practices through advertising today.</p>';
$html  = sprintf(
	'<section class="kn-sec ka-sec"><div class="kn-wrap ka-grid"><div class="ka-media"><img src="%s" alt="Advertising space on Kevala Niru cartons" loading="lazy"></div><div class="ka-body">%s</div></div></section>',
	esc_url( home_url( '/wp-content/uploads/2025/05/Space-for-ad-01-scaled-e1746121499603.webp' ) ),
	$body
);
return array(
	'sections' => array(
		array( 'type' => 'page_hero', 'title' => 'Advertise With Us', 'text' => 'Leverage the power of our unique packaging to enhance your brand visibility and connect with a wide, health-conscious audience. By advertising on our gabletop pak, your brand will benefit from premium exposure and association with purity, wellness, and environmental consciousness.' ),
		array( 'type' => 'html', 'html' => $html ),
	),
);
