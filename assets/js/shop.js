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

	// Per-pack price, e.g. "₹35 per pack · 24 packs", from the "Pack of 24" option.
	var unit = document.querySelector( '.kn-pdp__unit' );
	function showUnit( v ) {
		if ( ! unit ) {
			return;
		}
		var packs = 0;
		if ( v && v.attributes ) {
			Object.keys( v.attributes ).forEach( function ( k ) {
				var m = /pack/i.test( k ) && String( v.attributes[ k ] ).match( /(\d+)/ );
				if ( m ) {
					packs = parseInt( m[1], 10 );
				}
			} );
		}
		if ( ! packs || ! v.display_price ) {
			unit.hidden = true;
			return;
		}
		var each = v.display_price / packs;
		unit.textContent = '₹' + ( Math.round( each * 100 ) / 100 ).toLocaleString( 'en-IN' ) + ' per pack · ' + packs + ' packs in the box';
		unit.hidden = false;
	}

	// Sticky add-to-cart bar on phones once the main button scrolls away.
	var sticky = document.querySelector( '.kn-sticky' );
	var mainBtn = document.querySelector( '.kn-pdp .single_add_to_cart_button' );
	function syncSticky() {
		if ( ! sticky ) {
			return;
		}
		var p = sticky.querySelector( '.kn-sticky__price' );
		if ( p && priceBox ) {
			p.innerHTML = priceBox.innerHTML;
		}
	}
	if ( sticky && mainBtn && 'IntersectionObserver' in window ) {
		new IntersectionObserver( function ( entries ) {
			var gone = ! entries[0].isIntersecting && entries[0].boundingClientRect.top < 0;
			sticky.hidden = ! gone;
			document.body.classList.toggle( 'kn-has-sticky', gone );
		} ).observe( mainBtn );
		sticky.querySelector( '.kn-sticky__btn' ).addEventListener( 'click', function () {
			if ( mainBtn.classList.contains( 'disabled' ) ) {
				document.querySelector( '.kn-pdp__cart' ).scrollIntoView( { behavior: 'smooth', block: 'center' } );
			} else {
				mainBtn.click();
			}
		} );
	}

	// Long benefit lists: show four, then "Show more".
	var list = document.querySelector( '.kn-pdp__excerpt ul' );
	if ( list && list.children.length > 4 ) {
		list.classList.add( 'is-clipped' );
		var more = document.createElement( 'button' );
		more.type = 'button';
		more.className = 'kn-more-btn';
		more.textContent = 'Show more';
		more.addEventListener( 'click', function () {
			var open = list.classList.toggle( 'is-clipped' ) === false;
			more.textContent = open ? 'Show less' : 'Show more';
		} );
		list.after( more );
	}

	// Pick the first available value for any option left empty, so the price shows straight away.
	$( function () {
		var form = $( 'form.variations_form' );
		setTimeout( function () {
			form.find( 'table.variations select' ).each( function () {
				if ( ! this.value ) {
					var opt = $( this ).find( 'option' ).filter( function () {
						return this.value && ! this.disabled;
					} ).first();
					if ( opt.length ) {
						$( this ).val( opt.val() ).trigger( 'change' );
					}
				}
			} );
		}, 300 );
	} );

	$( 'form.variations_form' )
		.on( 'found_variation', function ( e, v ) {
			showBadge( map[ v.variation_id ] );
			if ( priceBox && v.price_html ) {
				priceBox.innerHTML = v.price_html;
			}
			showUnit( v );
			syncSticky();
		} )
		.on( 'reset_data', function () {
			showBadge( badge ? badge.getAttribute( 'data-default' ) : 0 );
			if ( priceBox ) {
				priceBox.innerHTML = priceBox.getAttribute( 'data-default' ) || '';
			}
			showUnit( null );
			syncSticky();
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
