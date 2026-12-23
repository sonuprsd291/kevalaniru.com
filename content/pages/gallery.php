<?php
/** Gallery: Vimeo reels and the Instagram feed, same layout as the Elementor page. */
$v = function ( $ids, $class ) {
	$out = '<div class="kg-grid ' . $class . '">';
	foreach ( $ids as $id ) {
		$out .= sprintf( '<div class="kg-video"><iframe src="https://player.vimeo.com/video/%1$s?autopause=0&amp;title=0&amp;portrait=0&amp;byline=0&amp;dnt=1" title="Kevala Niru video %1$s" allow="fullscreen; picture-in-picture" allowfullscreen loading="lazy"></iframe></div>', esc_attr( $id ) );
	}
	return $out . '</div>';
};
$html  = '<section class="kn-sec kg-sec"><div class="kn-wrap kg-wrap">';
$html .= $v( array( '1102421385', '1102421543', '1102421490', '1102421467', '1102421441', '1102421408' ), 'kg-grid--tall' );
$html .= $v( array( '1102425960', '1102425987', '1102426016', '1102426066' ), 'kg-grid--wide' );
$html .= $v( array( '1102426042', '1102426100', '1102426133', '1102426159', '1102426201', '1102426223', '1102426248', '1102426269', '1102426297', '1102426320', '1102426343', '1102426364', '1102426389', '1102426413', '1102426423', '1102426454' ), 'kg-grid--tall' );
$html .= '<div class="kg-insta">' . do_shortcode( '[instagram-feed feed=1]' ) . '</div>';
$html .= '</div></section>';
return array(
	'sections' => array(
		array( 'type' => 'page_hero', 'title' => 'Gallery' ),
		array( 'type' => 'html', 'html' => $html ),
	),
);
