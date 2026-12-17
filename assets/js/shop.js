// Native product page: keep the "% OFF" badge in step with the chosen variation.
( function ( $ ) {
	var badge = document.querySelector( '.kn-badge' );
	if ( ! badge || ! $ ) {
		return;
	}
	var num = badge.querySelector( '.kn-badge__num' );
	var map = {};
	try {
		map = JSON.parse( badge.getAttribute( 'data-map' ) || '{}' );
	} catch ( e ) {}
	function show( pct ) {
		pct = parseInt( pct, 10 ) || 0;
		badge.hidden = ! pct;
		if ( pct ) {
			num.textContent = pct;
		}
	}
	$( 'form.variations_form' )
		.on( 'found_variation', function ( e, v ) {
			show( map[ v.variation_id ] );
		} )
		.on( 'reset_data', function () {
			show( badge.getAttribute( 'data-default' ) );
		} );
} )( window.jQuery );
