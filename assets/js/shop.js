// Native product page: price and "Save %" follow the chosen variation; +/- quantity buttons.
( function ( $ ) {
	if ( ! $ ) {
		return;
	}
	var badge = document.querySelector( '.kn-badge' );
	var num = badge ? badge.querySelector( '.kn-badge__num' ) : null;
	var priceBox = document.querySelector( '.kn-pdp__price' );
	var map = {};
	try {
		map = JSON.parse( ( badge && badge.getAttribute( 'data-map' ) ) || '{}' );
	} catch ( e ) {}

	function showBadge( pct ) {
		if ( ! badge ) {
			return;
		}
		pct = parseInt( pct, 10 ) || 0;
		badge.hidden = ! pct;
		if ( pct ) {
			num.textContent = pct;
		}
	}

	$( 'form.variations_form' )
		.on( 'found_variation', function ( e, v ) {
			showBadge( map[ v.variation_id ] );
			if ( priceBox && v.price_html ) {
				priceBox.innerHTML = v.price_html;
			}
		} )
		.on( 'reset_data', function () {
			showBadge( badge ? badge.getAttribute( 'data-default' ) : 0 );
			if ( priceBox ) {
				priceBox.innerHTML = priceBox.getAttribute( 'data-default' ) || '';
			}
		} );

	document.querySelectorAll( '.kn-pdp .quantity' ).forEach( function ( q ) {
		var input = q.querySelector( 'input.qty' );
		if ( ! input || input.type === 'hidden' || q.querySelector( '.kn-qty-btn' ) ) {
			return;
		}
		function btn( label, delta ) {
			var b = document.createElement( 'button' );
			b.type = 'button';
			b.className = 'kn-qty-btn';
			b.textContent = label;
			b.setAttribute( 'aria-label', delta > 0 ? 'Increase quantity' : 'Decrease quantity' );
			b.addEventListener( 'click', function () {
				var step = parseFloat( input.step ) || 1;
				var min = input.min !== '' ? parseFloat( input.min ) : 1;
				var max = input.max !== '' ? parseFloat( input.max ) : Infinity;
				var v = ( parseFloat( input.value ) || min ) + delta * step;
				input.value = Math.min( max, Math.max( min, v ) );
				$( input ).trigger( 'change' );
			} );
			return b;
		}
		q.insertBefore( btn( '−', -1 ), input );
		q.appendChild( btn( '+', 1 ) );
	} );
} )( window.jQuery );
