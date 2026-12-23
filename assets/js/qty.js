// +/- quantity buttons on the product page and in the cart.
( function ( $ ) {
	if ( ! $ ) {
		return;
	}
	function addButtons() {
		document.querySelectorAll( '.kn-pdp .quantity, .kn-cart-sec .quantity' ).forEach( function ( q ) {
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
	}
	addButtons();
	// WooCommerce redraws the cart table after "Update cart".
	$( document.body ).on( 'updated_wc_div updated_cart_totals', addButtons );
} )( window.jQuery );
