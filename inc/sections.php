<?php
/**
 * Section components for native pages. A page is a list of sections defined
 * in content/pages/{slug}.php; each section is an array with a 'type'.
 *
 * Text values may contain basic HTML (they are run through wp_kses_post).
 * Image paths starting with "/" are resolved against the site URL.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kn_url( $path ) {
	if ( ! $path ) {
		return '';
	}
	return 0 === strpos( $path, '/' ) && 0 !== strpos( $path, '//' ) ? home_url( $path ) : $path;
}

function kn_text( $html ) {
	return wp_kses_post( $html );
}

function kn_eyebrow( $s ) {
	return empty( $s['eyebrow'] ) ? '' : '<p class="kn-eyebrow">' . esc_html( $s['eyebrow'] ) . '</p>';
}

function kn_checklist( $items ) {
	if ( empty( $items ) ) {
		return '';
	}
	$out = '<ul class="kn-checks">';
	foreach ( $items as $item ) {
		$out .= '<li><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M5 12.5l4.2 4.2L19 7" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg><span>' . kn_text( $item ) . '</span></li>';
	}
	return $out . '</ul>';
}

function kn_buttons( $s ) {
	$buttons = isset( $s['buttons'] ) ? $s['buttons'] : ( isset( $s['button'] ) ? array( $s['button'] ) : array() );
	if ( ! $buttons ) {
		return '';
	}
	$out = '<div class="kn-actions">';
	foreach ( $buttons as $i => $b ) {
		$style = isset( $b['style'] ) ? $b['style'] : ( $i ? 'ghost' : 'primary' );
		$ext   = isset( $b['url'] ) && 0 === strpos( $b['url'], 'http' ) && false === strpos( $b['url'], wp_parse_url( home_url(), PHP_URL_HOST ) );
		$out  .= sprintf( '<a class="kn-btn kn-btn--%s" href="%s"%s>%s</a>', esc_attr( $style ), esc_url( kn_url( $b['url'] ) ), $ext ? ' target="_blank" rel="noopener"' : '', esc_html( $b['label'] ) );
	}
	return $out . '</div>';
}

function kn_socials( $links ) {
	if ( empty( $links ) ) {
		return '';
	}
	$icons = array(
		'facebook'  => '<path d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8z"/>',
		'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/>',
		'youtube'   => '<rect x="2" y="5" width="20" height="14" rx="4"/><path d="m10 9 5 3-5 3z"/>',
	);
	$out = '<ul class="kn-socials">';
	foreach ( $links as $network => $url ) {
		$out .= sprintf( '<li><a href="%s" target="_blank" rel="noopener" aria-label="%s"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" aria-hidden="true">%s</svg></a></li>', esc_url( $url ), esc_attr( ucfirst( $network ) ), $icons[ $network ] );
	}
	return $out . '</ul>';
}

function kn_img( $src, $alt = '', $class = '', $eager = false ) {
	if ( ! $src ) {
		return '';
	}
	return sprintf( '<img class="%s" src="%s" alt="%s" loading="%s" decoding="async">', esc_attr( $class ), esc_url( kn_url( $src ) ), esc_attr( $alt ), $eager ? 'eager' : 'lazy' );
}

function kn_heading( $s, $tag = 'h2', $class = 'kn-title' ) {
	return empty( $s['title'] ) ? '' : sprintf( '<%1$s class="%2$s">%3$s</%1$s>', $tag, $class, kn_text( $s['title'] ) );
}

function kn_section_attrs( $s, $base ) {
	$classes = array( 'kn-sec', $base );
	if ( ! empty( $s['tone'] ) ) {
		$classes[] = 'kn-tone-' . $s['tone']; // dark | light | cream | tint | accent
	}
	if ( ! empty( $s['class'] ) ) {
		$classes[] = $s['class'];
	}
	$style = '';
	if ( ! empty( $s['bg'] ) ) {
		$style .= '--kn-bg-img:url(' . esc_url( kn_url( $s['bg'] ) ) . ');';
	}
	if ( ! empty( $s['style'] ) ) {
		$style .= $s['style'];
	}
	$id = empty( $s['id'] ) ? '' : ' id="' . esc_attr( $s['id'] ) . '"';
	return sprintf( '%s class="%s"%s', $id, esc_attr( implode( ' ', $classes ) ), $style ? ' style="' . esc_attr( $style ) . '"' : '' );
}

/**
 * Render one section.
 */
function kn_render_section( $s, $index ) {
	$type = $s['type'];
	$h1   = 0 === $index;
	switch ( $type ) {

		case 'split_hero':
		case 'split':
			$tag   = $h1 ? 'h1' : 'h2';
			$media = '';
			if ( ! empty( $s['video'] ) ) {
				$media = sprintf( '<video class="kn-split__img" src="%s" autoplay muted loop playsinline></video>', esc_url( kn_url( $s['video'] ) ) );
			} elseif ( ! empty( $s['image'] ) ) {
				$media = kn_img( $s['image'], isset( $s['alt'] ) ? $s['alt'] : '', 'kn-split__img', $h1 );
			}
			$body  = kn_eyebrow( $s ) . kn_heading( $s, $tag, 'split_hero' === $type ? 'kn-display' : 'kn-title' );
			$body .= empty( $s['subtitle'] ) ? '' : '<p class="kn-subtitle">' . kn_text( $s['subtitle'] ) . '</p>';
			$body .= empty( $s['text'] ) ? '' : '<div class="kn-prose">' . kn_text( wpautop( $s['text'] ) ) . '</div>';
			$body .= kn_checklist( isset( $s['checks'] ) ? $s['checks'] : array() );
			$body .= empty( $s['after'] ) ? '' : '<div class="kn-prose">' . kn_text( wpautop( $s['after'] ) ) . '</div>';
			$body .= kn_buttons( $s );
			$body .= kn_socials( isset( $s['socials'] ) ? $s['socials'] : array() );
			$flip  = ! empty( $s['image_left'] ) ? ' kn-split--flip' : '';
			printf( '<section %s><div class="kn-wrap kn-split%s"><div class="kn-split__body">%s</div>%s</div></section>', kn_section_attrs( $s, 'kn-sec-' . $type ), $flip, $body, $media ? '<div class="kn-split__media">' . $media . '</div>' : '' ); // phpcs:ignore
			break;

		case 'stats':
			$stats = '';
			foreach ( $s['stats'] as $st ) {
				$stats .= sprintf(
					'<div class="kn-stat"><p class="kn-stat__num"><span class="kn-count" data-to="%s">%s</span><span>%s</span></p><p class="kn-stat__label">%s</p></div>',
					esc_attr( $st['value'] ),
					esc_html( $st['value'] ),
					esc_html( isset( $st['suffix'] ) ? $st['suffix'] : '' ),
					kn_text( $st['label'] )
				);
			}
			$intro = kn_eyebrow( $s ) . kn_heading( $s ) . ( empty( $s['text'] ) ? '' : '<div class="kn-prose">' . kn_text( wpautop( $s['text'] ) ) . '</div>' );
			$layout = empty( $s['layout'] ) ? 'split' : $s['layout']; // split | band
			printf( '<section %s><div class="kn-wrap kn-stats kn-stats--%s">%s<div class="kn-stats__grid">%s</div></div></section>', kn_section_attrs( $s, 'kn-stats-sec' ), esc_attr( $layout ), $intro ? '<div class="kn-stats__intro">' . $intro . '</div>' : '', $stats ); // phpcs:ignore
			break;

		case 'image_cards':
			$cards = '';
			foreach ( $s['cards'] as $c ) {
				$inner = sprintf( '<span class="kn-card-img__label">%s</span>', esc_html( $c['label'] ) );
				$cards .= empty( $c['url'] )
					? sprintf( '<div class="kn-card-img" style="--kn-bg-img:url(%s)">%s</div>', esc_url( kn_url( $c['image'] ) ), $inner )
					: sprintf( '<a class="kn-card-img" href="%s" style="--kn-bg-img:url(%s)">%s</a>', esc_url( kn_url( $c['url'] ) ), esc_url( kn_url( $c['image'] ) ), $inner );
			}
			printf( '<section %s><div class="kn-wrap"><div class="kn-sec__head">%s%s</div><div class="kn-card-imgs">%s</div></div></section>', kn_section_attrs( $s, 'kn-image-cards' ), kn_eyebrow( $s ), kn_heading( $s ), $cards ); // phpcs:ignore
			break;

		case 'cta':
			printf(
				'<section %s><div class="kn-wrap kn-cta"><div class="kn-cta__body">%s%s%s</div><div class="kn-cta__side">%s%s</div></div></section>',
				kn_section_attrs( $s, 'kn-cta-sec' ),
				kn_eyebrow( $s ),
				kn_heading( $s ),
				empty( $s['text'] ) ? '' : '<div class="kn-prose">' . kn_text( wpautop( $s['text'] ) ) . '</div>',
				kn_buttons( $s ),
				kn_socials( isset( $s['socials'] ) ? $s['socials'] : array() )
			); // phpcs:ignore
			break;

		case 'banner':
			printf(
				'<section %s><div class="kn-wrap kn-banner"><div class="kn-banner__body">%s%s%s%s</div></div></section>',
				kn_section_attrs( $s, 'kn-banner-sec' ),
				kn_eyebrow( $s ),
				kn_heading( $s, $h1 ? 'h1' : 'h2' ),
				empty( $s['text'] ) ? '' : '<div class="kn-prose">' . kn_text( wpautop( $s['text'] ) ) . '</div>',
				kn_buttons( $s )
			); // phpcs:ignore
			break;

		case 'video':
			printf( '<section %s><video class="kn-video" src="%s" autoplay muted loop playsinline%s></video></section>', kn_section_attrs( $s, 'kn-video-sec' ), esc_url( kn_url( $s['video'] ) ), empty( $s['poster'] ) ? '' : ' poster="' . esc_url( kn_url( $s['poster'] ) ) . '"' ); // phpcs:ignore
			if ( $h1 && ! empty( $s['title'] ) ) {
				printf( '<h1 class="screen-reader-text">%s</h1>', esc_html( $s['title'] ) );
			}
			break;

		case 'bg_image':
			printf( '<section %s role="img" aria-label="%s"></section>', kn_section_attrs( $s, 'kn-bg-image' ), esc_attr( isset( $s['alt'] ) ? $s['alt'] : '' ) ); // phpcs:ignore
			break;

		case 'panel':
			printf(
				'<section %s><div class="kn-wrap"><div class="kn-panel">%s%s%s</div></div></section>',
				kn_section_attrs( $s, 'kn-panel-sec' ),
				kn_heading( $s ),
				empty( $s['text'] ) ? '' : '<div class="kn-prose">' . kn_text( wpautop( $s['text'] ) ) . '</div>',
				kn_buttons( $s )
			); // phpcs:ignore
			break;

		case 'products':
			$shortcode = isset( $s['shortcode'] ) ? $s['shortcode'] : '[products limit="8" columns="4" orderby="menu_order"]';
			printf( '<section %s><div class="kn-wrap">%s%s<div class="kn-products">%s</div></div></section>', kn_section_attrs( $s, 'kn-products-sec' ), kn_eyebrow( $s ), kn_heading( $s, $h1 ? 'h1' : 'h2' ), do_shortcode( $shortcode ) ); // phpcs:ignore
			break;

		case 'page_hero':
			printf(
				'<section class="kn-hero" style="--kn-texture:url(\'%s\')"><div class="kn-wrap kn-hero__inner"><h1 class="kn-hero__title">%s</h1>%s</div></section>',
				esc_url( home_url( kn_site( 'hero_texture' ) ) ),
				kn_text( isset( $s['title'] ) ? $s['title'] : get_the_title() ),
				empty( $s['text'] ) ? '' : '<p class="kn-hero__text">' . kn_text( $s['text'] ) . '</p>'
			); // phpcs:ignore
			break;

		case 'prose':
			printf( '<section %s><div class="kn-wrap kn-narrow kn-prose kn-prose--page">%s%s</div></section>', kn_section_attrs( $s, 'kn-prose-sec' ), kn_heading( $s ), kn_text( $s['html'] ) ); // phpcs:ignore
			break;

		case 'content':
			// The page's own editor content (WooCommerce shortcodes, etc.).
			echo '<section class="kn-sec kn-content-sec"><div class="kn-wrap kn-content">';
			the_content();
			echo '</div></section>';
			break;

		case 'gallery':
			$items = '';
			foreach ( $s['images'] as $img ) {
				$src    = is_array( $img ) ? $img[0] : $img;
				$items .= sprintf( '<a class="kn-gallery__item" href="%s" target="_blank" rel="noopener">%s</a>', esc_url( kn_url( $src ) ), kn_img( $src, is_array( $img ) && isset( $img[1] ) ? $img[1] : '' ) );
			}
			printf( '<section %s><div class="kn-wrap">%s%s<div class="kn-gallery">%s</div></div></section>', kn_section_attrs( $s, 'kn-gallery-sec' ), kn_eyebrow( $s ), kn_heading( $s ), $items ); // phpcs:ignore
			break;

		case 'cards':
			$cards = '';
			foreach ( $s['cards'] as $c ) {
				$cards .= sprintf(
					'<article class="kn-card">%s<div class="kn-card__body">%s%s%s</div></article>',
					empty( $c['image'] ) ? '' : kn_img( $c['image'], isset( $c['alt'] ) ? $c['alt'] : '', 'kn-card__img' ),
					empty( $c['title'] ) ? '' : '<h3 class="kn-card__title">' . kn_text( $c['title'] ) . '</h3>',
					empty( $c['text'] ) ? '' : '<div class="kn-prose">' . kn_text( wpautop( $c['text'] ) ) . '</div>',
					kn_buttons( $c )
				);
			}
			$cols = isset( $s['columns'] ) ? (int) $s['columns'] : 3;
			printf( '<section %s><div class="kn-wrap"><div class="kn-sec__head">%s%s%s</div><div class="kn-cards" style="--kn-cols:%d">%s</div>%s</div></section>', kn_section_attrs( $s, 'kn-cards-sec' ), kn_eyebrow( $s ), kn_heading( $s ), empty( $s['text'] ) ? '' : '<div class="kn-prose">' . kn_text( wpautop( $s['text'] ) ) . '</div>', $cols, $cards, kn_buttons( $s ) ); // phpcs:ignore
			break;

		case 'html':
			// Bespoke markup for one-off layouts; trusted theme content.
			echo $s['html']; // phpcs:ignore WordPress.Security.EscapeOutput
			break;

		default:
			// facts, faq, link_list, enquiry.
			if ( function_exists( 'kn_render_distributor_section' ) ) {
				kn_render_distributor_section( $s );
			}
			break;
	}
}

/**
 * Sections for a page slug, or null when the page has no native content.
 */
function kn_page_sections( $slug ) {
	static $cache = array();
	if ( array_key_exists( $slug, $cache ) ) {
		return $cache[ $slug ];
	}
	$cache[ $slug ] = kn_load_page_sections( $slug );
	return $cache[ $slug ];
}

function kn_load_page_sections( $slug ) {
	$file = get_stylesheet_directory() . '/content/pages/' . sanitize_file_name( $slug ) . '.php';
	if ( ! $slug || ! file_exists( $file ) ) {
		return null;
	}
	$page = include $file;
	return is_array( $page ) ? $page : null;
}
