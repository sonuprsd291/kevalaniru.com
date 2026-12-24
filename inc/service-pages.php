<?php
/**
 * Product, brand, home and Sustainability pages: the text under the buy box on
 * product pages (content/products/{slug}.php), product data for Google, and the
 * one-time move of new names, titles and descriptions into WordPress.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Text for a product page, or an empty array when it has no content file. */
function kn_product_content( $slug ) {
	$file = get_stylesheet_directory() . '/content/products/' . sanitize_file_name( $slug ) . '.php';
	$data = $slug && is_readable( $file ) ? include $file : array();
	return is_array( $data ) ? $data : array();
}

/** Sizes people can buy now, smallest first: size, ml, packs and price. */
function kn_price_rows( $product ) {
	$rows = array();
	if ( ! $product->is_type( 'variable' ) ) {
		return $rows;
	}
	foreach ( $product->get_available_variations( 'objects' ) as $v ) {
		if ( ! $v->is_in_stock() || ! $v->is_purchasable() ) {
			continue;
		}
		$row = array( 'ml' => 0, 'packs' => 0, 'price' => (float) wc_get_price_to_display( $v ) );
		foreach ( $v->get_attributes() as $name => $value ) {
			if ( false !== stripos( $name, 'size' ) && preg_match( '/(\d+)\s*-?ml/i', $value, $m ) ) {
				$row['ml'] = (int) $m[1];
			} elseif ( false !== stripos( $name, 'pack' ) && preg_match( '/\d+/', $value, $m ) ) {
				$row['packs'] = (int) $m[0];
			}
		}
		if ( $row['ml'] && $row['packs'] && $row['price'] > 0 ) {
			$row['litre'] = $row['price'] / ( $row['ml'] * $row['packs'] / 1000 );
			$rows[]       = $row;
		}
	}
	usort( $rows, function ( $a, $b ) {
		return array( $a['ml'], $a['packs'] ) <=> array( $b['ml'], $b['packs'] );
	} );
	return $rows;
}

/** Price table from the shop's own prices and stock. */
function kn_price_table( $product ) {
	$rows = kn_price_rows( $product );
	if ( ! $rows ) {
		return '';
	}
	$body = '';
	// Whole rupees; pounds need the pence, or a carton shows as £0.
	$format = array( 'decimals' => 'INR' === get_woocommerce_currency() ? 0 : 2 );
	foreach ( $rows as $r ) {
		$body .= sprintf(
			'<tr><th scope="row">%d ml</th><td>%d cartons</td><td>%s</td><td>%s</td><td>%s</td></tr>',
			$r['ml'],
			$r['packs'],
			wc_price( $r['price'], $format ),
			wc_price( $r['price'] / $r['packs'], $format ),
			wc_price( $r['litre'], $format )
		);
	}
	$note   = 'Prices include all taxes.';
	$litres = array_column( $rows, 'litre' );
	$best   = $rows[ array_search( min( $litres ), $litres, true ) ];
	if ( min( $litres ) < 0.95 * max( $litres ) ) {
		$note .= sprintf( ' The %d ml case costs less per litre.', $best['ml'] );
	}
	return '<div class="kn-prices"><table><thead><tr><th scope="col">Size</th><th scope="col">Case</th><th scope="col">Price</th><th scope="col">Per carton</th><th scope="col">Per litre</th></tr></thead><tbody>' . $body . '</tbody></table></div><p class="kn-prices__note">' . esc_html( $note ) . '</p>';
}

/* ---------- Product photo descriptions ---------- */
add_filter( 'woocommerce_gallery_image_html_attachment_image_params', function ( $params, $attachment_id ) {
	$product = is_product() ? wc_get_product( get_queried_object_id() ) : null;
	if ( ! $product ) {
		return $params;
	}
	$alts = kn_product_content( $product->get_slug() )['alts'] ?? array();
	$ids  = array_merge( array( (int) $product->get_image_id() ), array_map( 'intval', $product->get_gallery_image_ids() ) );
	$i    = array_search( (int) $attachment_id, $ids, true );
	if ( false !== $i && isset( $alts[ $i ] ) && count( $alts ) === count( $ids ) ) {
		$params['alt'] = $alts[ $i ];
	}
	return $params;
}, 10, 2 );

/* ---------- Product data and page type for Google ---------- */
add_filter( 'rank_math/json_ld', function ( $data ) {
	if ( ! is_array( $data ) ) {
		return $data;
	}
	$is_type = function ( $entity, $type ) {
		return is_array( $entity ) && in_array( $type, (array) ( $entity['@type'] ?? '' ), true );
	};
	if ( function_exists( 'is_product' ) && is_product() ) {
		$content = kn_product_content( get_post_field( 'post_name', get_queried_object_id() ) );
		foreach ( $data as $key => $entity ) {
			if ( $content && $is_type( $entity, 'Product' ) ) {
				$data[ $key ]['name']        = wp_strip_all_tags( html_entity_decode( get_the_title( get_queried_object_id() ), ENT_QUOTES, 'UTF-8' ) );
				$data[ $key ]['description'] = $content['excerpt'];
				unset( $data[ $key ]['category'] ); // Only ever "Uncategorized".
			}
		}
	} elseif ( is_page() && in_array( kn_service_page_key(), array_keys( kn_service_pages() ), true ) ) {
		foreach ( $data as $key => $entity ) {
			if ( $is_type( $entity, 'Article' ) ) {
				unset( $data[ $key ] );
			}
		}
	}
	return $data;
}, 99 );

/** Content file name of the page being viewed. */
function kn_service_page_key() {
	return is_front_page() ? 'home' : (string) get_post_field( 'post_name', get_queried_object_id() );
}

/** Google titles and descriptions: content file name => title, description. */
function kn_service_pages() {
	return array(
		'home'            => array( 'Kevala Niru: Drinking Water in Cartons, Made in India', 'Kevala Niru sells packaged drinking water, natural mineral water and alkaline water in gable-top cartons across India. Shop online or become a distributor.' ),
		'kevala-niru'     => array( 'Kevala Niru: Water in Paper Bottle and Paper Water Box', 'Kevala Niru is drinking water in a paper water box, often called water in a paper bottle. See what the carton is made of, the sizes and where to buy it.' ),
		'boxed-aqua'      => array( 'Boxed Aqua: Boxed Water in India, in Paper Cartons', 'Boxed Aqua is boxed water from India: natural mineral water, bottled at source, in a paper carton. See sizes, price and what the box is made of.' ),
		'alkind-wtr'      => array( 'AlKind Wtr: Natural Alkaline Water in Cartons, India', 'AlKind Wtr is naturally alkaline water from the Himalayan foothills, packed in a paper carton. See the sizes, the carton and where to buy it in India.' ),
		'boxed-aqua-kids' => array( 'Boxed Aqua Kids: Mineral Water in Cartons for Children', 'Boxed Aqua Kids is natural mineral water in cartons with animal designs for children. See the sizes, the BPA-free pack and craft ideas for empty cartons.' ),
		'sustainability'  => array( 'Sustainable Bottled Water in Cartons | Kevala Niru', 'How Kevala Niru approaches sustainable bottled water: cartons made mainly from FSC-certified paperboard, what else is in them, and 10 trees per 1,000 packs sold.' ),
		'not-a-pet-bottle' => array( 'PLA Water Bottles, Filled and Sealed | Not a PET Bottle', 'Not a PET Bottle is drinking water in plant-based PLA bottles with 0% PET. See what PLA is, the two waters, the 1 litre pack and how to order in India.' ),
	);
}

/**
 * One-time: put the approved names, titles, descriptions and short texts into
 * WordPress, where they stay editable. The old values are kept in the option
 * kn_service_pages_2026_12, written before anything is changed.
 */
add_action( 'wp_loaded', function () {
	if ( get_option( 'kn_service_pages_2026_12' ) || wp_doing_ajax() || ! defined( 'RANK_MATH_VERSION' ) || ! function_exists( 'wc_get_product' ) || ! function_exists( 'kn_seo_set' ) ) {
		return;
	}
	$jobs = array();
	foreach ( array( 'boxed-aqua', 'kevala-niru-packaged-drinking-water', 'alkind-wtr', 'boxed-aqua-kids-natural-mountain-mineral-water' ) as $slug ) {
		$content = kn_product_content( $slug );
		$post    = get_page_by_path( $slug, OBJECT, 'product' );
		if ( ! $content || ! $post ) {
			return; // Upload still running.
		}
		$jobs[ $post->ID ] = array( $content['seo_title'], $content['seo_description'], $content );
	}
	foreach ( kn_service_pages() as $slug => $seo ) {
		$id = 'home' === $slug ? (int) get_option( 'page_on_front' ) : (int) ( get_page_by_path( $slug )->ID ?? 0 );
		if ( $id ) {
			$jobs[ $id ] = array( $seo[0], $seo[1], null );
		}
	}

	$backup = array( 'time' => gmdate( 'c' ) );
	foreach ( array_keys( $jobs ) as $id ) {
		$backup[ $id ] = array(
			'post_title'            => get_post_field( 'post_title', $id, 'raw' ),
			'post_excerpt'          => get_post_field( 'post_excerpt', $id, 'raw' ),
			'rank_math_title'       => get_post_meta( $id, 'rank_math_title', true ),
			'rank_math_description' => get_post_meta( $id, 'rank_math_description', true ),
		);
	}
	// add_option() fails if another request got here first.
	if ( ! add_option( 'kn_service_pages_2026_12', $backup, '', false ) ) {
		return;
	}
	kses_remove_filters(); // The visitor who triggers this must not have page text filtered.
	foreach ( $jobs as $id => $job ) {
		if ( $job[2] ) {
			wp_update_post( wp_slash( array( 'ID' => $id, 'post_title' => $job[2]['name'], 'post_excerpt' => $job[2]['excerpt'] ) ) );
		}
		$backup[ $id ]['social'] = array_merge( kn_seo_set( $id, 'title', $job[0] ), kn_seo_set( $id, 'description', $job[1] ) );
	}
	kses_init();
	update_option( 'kn_service_pages_2026_12', $backup, false );
	do_action( 'litespeed_purge_all' );
} );

/**
 * One-time: remove the crossed-out prices. They were higher than MRP, so the
 * "Save" badges were not real savings. Each option's current selling price
 * becomes its regular price and the sale price is cleared: customers pay the
 * same. The old values are kept in the option kn_crossed_prices_2026_12.
 */
add_action( 'wp_loaded', function () {
	if ( get_option( 'kn_crossed_prices_2026_12' ) || wp_doing_ajax() || ! function_exists( 'wc_get_product' ) ) {
		return;
	}
	$parents = array();
	$backup  = array();
	foreach ( array( 'boxed-aqua', 'kevala-niru-packaged-drinking-water', 'alkind-wtr', 'boxed-aqua-kids-natural-mountain-mineral-water' ) as $slug ) {
		$post    = get_page_by_path( $slug, OBJECT, 'product' );
		$product = $post ? wc_get_product( $post->ID ) : null;
		if ( ! $product ) {
			return;
		}
		$parents[] = $product->get_id();
		foreach ( $product->get_children() as $id ) {
			// "edit" reads the stored rupee values, not the currency switcher's.
			$v = wc_get_product( $id );
			if ( $v && '' !== $v->get_sale_price( 'edit' ) && (float) $v->get_price( 'edit' ) > 0 ) {
				$from          = $v->get_date_on_sale_from( 'edit' );
				$to            = $v->get_date_on_sale_to( 'edit' );
				$backup[ $id ] = array(
					'price'   => $v->get_price( 'edit' ),
					'regular' => $v->get_regular_price( 'edit' ),
					'sale'    => $v->get_sale_price( 'edit' ),
					'from'    => $from ? $from->getTimestamp() : '',
					'to'      => $to ? $to->getTimestamp() : '',
				);
			}
		}
	}
	// add_option() fails if another request got here first.
	if ( ! add_option( 'kn_crossed_prices_2026_12', array( 'time' => gmdate( 'c' ), 'variations' => $backup ), '', false ) ) {
		return;
	}
	foreach ( $backup as $id => $old ) {
		$v = wc_get_product( $id );
		$v->set_regular_price( $old['price'] );
		$v->set_sale_price( '' );
		$v->set_date_on_sale_from( '' );
		$v->set_date_on_sale_to( '' );
		$v->save();
	}
	foreach ( $parents as $id ) {
		WC_Product_Variable::sync( $id );
		wc_delete_product_transients( $id );
	}
	do_action( 'litespeed_purge_all' );
} );

/**
 * One-time: the Not a PET Bottle page's approved Google title and description.
 * The old ones are kept in the option kn_npb_seo_2026_12.
 */
add_action( 'wp_loaded', function () {
	if ( get_option( 'kn_npb_seo_2026_12' ) || wp_doing_ajax() || ! defined( 'RANK_MATH_VERSION' ) || ! function_exists( 'kn_seo_set' ) ) {
		return;
	}
	$page = get_page_by_path( 'not-a-pet-bottle' );
	if ( ! $page ) {
		return;
	}
	$old = array(
		'title'       => get_post_meta( $page->ID, 'rank_math_title', true ),
		'description' => get_post_meta( $page->ID, 'rank_math_description', true ),
	);
	// add_option() fails if another request got here first.
	if ( ! add_option( 'kn_npb_seo_2026_12', array( 'time' => gmdate( 'c' ), $page->ID => $old ), '', false ) ) {
		return;
	}
	$seo = kn_service_pages()['not-a-pet-bottle'];
	kn_seo_set( $page->ID, 'title', $seo[0] );
	kn_seo_set( $page->ID, 'description', $seo[1] );
	do_action( 'litespeed_purge_all' );
} );
