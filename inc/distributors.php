<?php
/**
 * Distributor pages: the shared layout for the 19 area pages
 * (content/pages/water-distributorship-{area}.php), the section types they
 * use, and the one-time set-up of the WordPress pages.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Areas with their own page: slug suffix => name, main brand.
 */
function kn_distributor_areas() {
	return array(
		'himachal-pradesh' => array( 'Himachal Pradesh', 'ba' ),
		'uttarakhand'      => array( 'Uttarakhand', 'ba' ),
		'punjab'           => array( 'Punjab', 'ba' ),
		'haryana'          => array( 'Haryana', 'ba' ),
		'chandigarh'       => array( 'Chandigarh', 'ak' ),
		'delhi'            => array( 'Delhi', 'ak' ),
		'rajasthan'        => array( 'Rajasthan', 'ba' ),
		'uttar-pradesh'    => array( 'Uttar Pradesh', 'ba' ),
		'kanpur'           => array( 'Kanpur', 'ak' ),
		'indore'           => array( 'Indore', 'ak' ),
		'bihar'            => array( 'Bihar', 'ba' ),
		'jharkhand'        => array( 'Jharkhand', 'ba' ),
		'odisha'           => array( 'Odisha', 'ba' ),
		'west-bengal'      => array( 'West Bengal', 'ba' ),
		'bengaluru'        => array( 'Bengaluru', 'kn' ),
		'chennai'          => array( 'Chennai', 'kn' ),
		'hyderabad'        => array( 'Hyderabad', 'kn' ),
		'kochi'            => array( 'Kochi', 'kn' ),
		'visakhapatnam'    => array( 'Visakhapatnam', 'kn' ),
	);
}

function kn_distributor_url( $area ) {
	return '/water-distributorship-' . $area . '/';
}

/**
 * The three waters, as described to distributors.
 */
function kn_distributor_waters() {
	return array(
		'ba' => array(
			'title' => 'Boxed Aqua: natural mineral water',
			'text'  => 'Sizes: 250, 330, 350, 500 and 750 ml.',
			'image' => '/wp-content/uploads/2026/08/BA.jpg',
			'hero'  => '/wp-content/uploads/2026/08/magnific_replace-both-plastic-wate_SOLRcFRUb8.jpeg',
			'alt'   => 'Boxed Aqua natural mineral water in a gable-top carton',
			'url'   => '/boxed-aqua/',
		),
		'ak' => array(
			'title' => 'AlKind Wtr: alkaline water',
			'text'  => 'From the Himalayan foothills. Sizes: 250, 500 and 750 ml.',
			'image' => '/wp-content/uploads/2026/07/magnific_replace-both-orange-juice_Uys2eVXwny.webp',
			'hero'  => '/wp-content/uploads/2026/07/magnific_create-a-genuine-commerci_YV6aCZxWeC.webp',
			'alt'   => 'AlKind Wtr alkaline water in gable-top cartons',
			'url'   => '/alkind-wtr/',
		),
		'kn' => array(
			'title' => 'Kevala Niru: packaged drinking water',
			'text'  => 'Purified in several stages, with added minerals. Sizes: 250, 330, 500 and 750 ml.',
			'image' => '/wp-content/uploads/2026/08/KN-2.jpg',
			'hero'  => '/wp-content/uploads/2026/07/magnific_create-an-ultrarealistic-_gJjR3XjSXO.webp',
			'alt'   => 'Kevala Niru packaged drinking water in a gable-top carton',
			'url'   => '/kevala-niru/',
		),
	);
}

/**
 * Build an area page from its content.
 */
function kn_distributor_area( $d ) {
	$waters = kn_distributor_waters();
	$areas  = kn_distributor_areas();
	$first  = $waters[ array_key_first( $d['waters']['notes'] ) ];
	$one    = 1 === count( $d['waters']['notes'] );
	$card   = function ( $item ) {
		return array( 'title' => $item[0], 'text' => $item[1] );
	};

	$sections = array(
		array(
			'type'    => 'split_hero',
			'tone'    => 'dark',
			'eyebrow' => 'Distributorship: ' . $d['name'],
			'title'   => $d['h1'],
			'text'    => $d['intro'],
			'buttons' => array(
				array( 'label' => 'Apply for ' . $d['name'], 'url' => '#apply' ),
				array( 'label' => 'Call ' . kn_site( 'phone' ), 'url' => kn_site( 'phone_href' ) ),
			),
			'image'   => $first['hero'],
			'alt'     => $first['alt'],
		),
		array(
			'type'  => 'prose',
			'title' => $d['local']['title'],
			'html'  => wpautop( $d['local']['text'] ),
		),
		array(
			'type'  => 'cards',
			'tone'  => 'cream',
			'class' => 'kd-cards',
			'title' => $d['buyers']['title'],
			'cards' => array_map( $card, $d['buyers']['items'] ),
		),
	);

	if ( $one ) {
		$sections[] = array(
			'type'   => 'split',
			'title'  => $d['waters']['title'],
			'text'   => '<strong>' . $first['title'] . '.</strong> ' . $first['text'] . "\n\n" . reset( $d['waters']['notes'] ) . "\n\nCases hold 24 cartons, and the shelf life is 9 months.",
			'image'  => $first['image'],
			'alt'    => $first['alt'],
			'button' => array( 'label' => 'See the product', 'url' => $first['url'], 'style' => 'dark' ),
		);
	} else {
		$cards = array();
		foreach ( $d['waters']['notes'] as $key => $note ) {
			$w       = $waters[ $key ];
			$cards[] = array(
				'title'  => $w['title'],
				'text'   => $w['text'] . ' ' . $note,
				'image'  => $w['image'],
				'alt'    => $w['alt'],
				'button' => array( 'label' => 'See the product', 'url' => $w['url'], 'style' => 'dark' ),
			);
		}
		$sections[] = array(
			'type'    => 'cards',
			'class'   => 'kd-waters',
			'title'   => $d['waters']['title'],
			'text'    => 'Both come in cases of 24 cartons, with a shelf life of 9 months.',
			'columns' => 2,
			'cards'   => $cards,
		);
	}

	$near = array();
	foreach ( $d['near'] as $area ) {
		$near[ kn_distributor_url( $area ) ] = $areas[ $area ][0];
	}

	return array(
		'seo_title'       => $d['seo_title'],
		'seo_description' => $d['seo_description'],
		'sections'        => array_merge( $sections, array(
			array(
				'type'  => 'cards',
				'tone'  => 'tint',
				'class' => 'kd-cards',
				'title' => $d['tips']['title'],
				'cards' => array_map( $card, $d['tips']['items'] ),
			),
			array(
				'type'  => 'facts',
				'title' => $d['start'],
				'rows'  => array(
					'Minimum investment' => '₹5–7 lakh',
					'First order'        => '9 tonnes, about 690 cases of 500 ml',
					'Experience'         => 'Selling water',
					'Storage'            => 'Dry and covered',
					'Delivery'           => $d['delivery'],
				),
				'after' => 'Read <a href="' . esc_url( home_url( '/master-distributor-page/' ) ) . '">how the distributorship works</a> for the five steps from enquiry to first order.',
			),
			array(
				'type'  => 'faq',
				'tone'  => 'cream',
				'title' => 'Questions about distributing in ' . $d['name'],
				'items' => $d['faqs'],
			),
			array(
				'type'  => 'enquiry',
				'title' => 'Apply for ' . $d['name'],
				'text'  => $d['apply'] . "\n\nAfter you send the form, our team speaks with you about your area and buyers, then shares the price list and terms.",
			),
			array(
				'type'  => 'link_list',
				'tone'  => 'cream',
				'title' => 'Nearby areas',
				'links' => array( '' => $near ),
			),
		) ),
	);
}

/**
 * Section types used by the distributor pages. Returns false for other types.
 */
function kn_render_distributor_section( $s ) {
	switch ( $s['type'] ) {

		case 'facts':
			$rows = '';
			foreach ( $s['rows'] as $label => $value ) {
				$rows .= sprintf( '<tr><th scope="row">%s</th><td>%s</td></tr>', esc_html( $label ), kn_text( $value ) );
			}
			printf(
				'<section %s><div class="kn-wrap kn-narrow">%s<table class="kd-facts"><tbody>%s</tbody></table>%s</div></section>',
				kn_section_attrs( $s, 'kd-facts-sec' ),
				kn_heading( $s ),
				$rows,
				empty( $s['after'] ) ? '' : '<div class="kn-prose kd-after">' . kn_text( wpautop( $s['after'] ) ) . '</div>'
			); // phpcs:ignore
			return true;

		case 'faq':
			$items = '';
			foreach ( $s['items'] as $item ) {
				$items .= sprintf( '<details class="kd-faq"><summary><h3>%s</h3></summary><div class="kn-prose">%s</div></details>', esc_html( $item[0] ), kn_text( wpautop( $item[1] ) ) );
			}
			printf( '<section %s><div class="kn-wrap kn-narrow">%s%s</div></section>', kn_section_attrs( $s, 'kd-faq-sec' ), kn_heading( $s ), $items ); // phpcs:ignore
			return true;

		case 'link_list':
			$groups = '';
			foreach ( $s['links'] as $label => $links ) {
				$groups .= '' === $label ? '' : '<h3 class="kd-links__label">' . esc_html( $label ) . '</h3>';
				$groups .= '<ul class="kd-links">';
				foreach ( $links as $url => $text ) {
					$groups .= sprintf( '<li><a href="%s">%s</a></li>', esc_url( kn_url( $url ) ), esc_html( $text ) );
				}
				$groups .= '</ul>';
			}
			printf(
				'<section %s><div class="kn-wrap kn-narrow">%s%s%s</div></section>',
				kn_section_attrs( $s, 'kd-links-sec' ),
				kn_heading( $s ),
				$groups,
				empty( $s['after'] ) ? '' : '<div class="kn-prose kd-after">' . kn_text( wpautop( $s['after'] ) ) . '</div>'
			); // phpcs:ignore
			return true;

		case 'enquiry':
			$s['id'] = 'apply';
			printf(
				'<section %s><div class="kn-wrap kd-enquiry"><div>%s<div class="kn-prose">%s</div><ul class="kn-contact__list"><li><span class="kn-contact__icon">%s</span><span><strong>Call us</strong><a href="%s">%s</a></span></li><li><span class="kn-contact__icon">%s</span><span><strong>Email us</strong><a href="mailto:%s">%s</a></span></li></ul></div><div class="kd-enquiry__form" data-kn-enquiry="Distributorship">%s</div></div></section>',
				kn_section_attrs( $s, 'kd-enquiry-sec' ),
				kn_heading( $s ),
				kn_text( wpautop( $s['text'] ) ),
				kn_icon( 'phone' ),
				esc_attr( kn_site( 'phone_href' ) ),
				esc_html( kn_site( 'phone' ) ),
				kn_icon( 'mail' ),
				antispambot( kn_site( 'email' ) ),
				antispambot( kn_site( 'email' ) ),
				kn_contact_form()
			); // phpcs:ignore
			return true;
	}
	return false;
}

/**
 * One-time: publish the area pages and set the Rank Math title and
 * description on them and on the main distributor page. Runs once. A page that
 * already exists is not changed, apart from empty SEO fields. After this,
 * titles and descriptions are edited in WordPress.
 */
add_action( 'wp_loaded', function () {
	if ( get_option( 'kn_distributor_pages_2026_12' ) || wp_doing_ajax() || ! defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}
	// Wait until every content file has been uploaded.
	$dir = get_stylesheet_directory() . '/content/pages/';
	foreach ( array_keys( kn_distributor_areas() ) as $area ) {
		if ( ! is_readable( $dir . trim( kn_distributor_url( $area ), '/' ) . '.php' ) ) {
			return;
		}
	}
	if ( ! is_readable( $dir . 'master-distributor-page.php' ) ) {
		return;
	}
	$log = array( 'time' => gmdate( 'c' ) );
	// add_option() fails if another request got here first.
	if ( ! add_option( 'kn_distributor_pages_2026_12', $log, '', false ) ) {
		return;
	}

	$main = get_page_by_path( 'master-distributor-page' );
	$todo = array( 'master-distributor-page' => 'Water distributorship' );
	foreach ( kn_distributor_areas() as $area => $info ) {
		$todo[ trim( kn_distributor_url( $area ), '/' ) ] = 'Water distributorship in ' . $info[0];
	}
	foreach ( $todo as $slug => $title ) {
		$content = kn_page_sections( $slug );
		$page    = get_page_by_path( $slug );
		if ( ! $content ) {
			continue;
		}
		$is_main = 'master-distributor-page' === $slug;
		$id      = $page ? $page->ID : 0;
		if ( ! $id && ! $is_main ) {
			$id = wp_insert_post( array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_name'   => $slug,
				'post_title'  => $title,
				'post_author' => $main ? $main->post_author : 0,
			) );
			$log['created'][] = $id;
		}
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		foreach ( array( 'title', 'description' ) as $field ) {
			if ( $is_main || '' === (string) get_post_meta( $id, 'rank_math_' . $field, true ) ) {
				$log['seo'][ $id ] = array_merge( $log['seo'][ $id ] ?? array(), kn_seo_set( $id, $field, $content[ 'seo_' . $field ] ) );
			}
		}
	}
	update_option( 'kn_distributor_pages_2026_12', $log, false );
}, 20 );
