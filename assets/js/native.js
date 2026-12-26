( function () {
	var burger = document.querySelector( '.kn-burger' );
	var nav = document.getElementById( 'kn-nav' );
	if ( burger && nav ) {
		burger.addEventListener( 'click', function () {
			var open = nav.classList.toggle( 'is-open' );
			burger.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		} );
		// On small screens, the first tap on a parent item opens its submenu.
		nav.querySelectorAll( '.menu-item-has-children > a' ).forEach( function ( link ) {
			link.addEventListener( 'click', function ( e ) {
				if ( window.matchMedia( '(max-width: 1240px)' ).matches ) {
					var li = link.parentElement;
					if ( ! li.classList.contains( 'is-open' ) || link.getAttribute( 'href' ) === '#' ) {
						e.preventDefault();
						li.classList.toggle( 'is-open' );
					}
				}
			} );
		} );
	}
	var count = document.querySelector( '.kn-cart-count' );
	function syncCount() {
		var c = document.querySelector( '.kn-cart-count' );
		if ( c ) {
			c.toggleAttribute( 'data-zero', c.textContent.trim() === '0' );
		}
	}
	// The cart page redraws itself without a reload, so ask the shop for the new number.
	function refreshCount() {
		fetch( '/?wc-ajax=get_refreshed_fragments', { method: 'POST', credentials: 'same-origin' } )
			.then( function ( r ) { return r.json(); } )
			.then( function ( data ) {
				var html = data && data.fragments && data.fragments['span.kn-cart-count'];
				var c = document.querySelector( '.kn-cart-count' );
				if ( html && c ) {
					c.textContent = html.replace( /<[^>]*>/g, '' ).trim();
					syncCount();
				}
			} )
			.catch( function () {} );
	}
	if ( count ) {
		syncCount();
		if ( window.jQuery ) {
			window.jQuery( document.body ).on( 'updated_wc_div wc_cart_emptied', refreshCount );
			window.jQuery( document.body ).on( 'wc_fragments_refreshed wc_fragments_loaded added_to_cart removed_from_cart', syncCount );
		}
	}
} )();

// Count-up numbers in stats sections.
( function () {
	var nums = document.querySelectorAll( '.kn-count[data-to]' );
	if ( ! nums.length || ! ( 'IntersectionObserver' in window ) ) {
		return;
	}
	var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var io = new IntersectionObserver( function ( entries ) {
		entries.forEach( function ( e ) {
			if ( ! e.isIntersecting ) {
				return;
			}
			io.unobserve( e.target );
			var el = e.target, raw = el.getAttribute( 'data-to' ), to = parseFloat( raw ), dec = ( raw.split( '.' )[1] || '' ).length;
			if ( isNaN( to ) || reduce ) {
				return;
			}
			var start = null, dur = 1400;
			function step( t ) {
				if ( ! start ) {
					start = t;
				}
				var p = Math.min( 1, ( t - start ) / dur ), v = to * ( 1 - Math.pow( 1 - p, 3 ) );
				el.textContent = v.toFixed( dec );
				if ( p < 1 ) {
					requestAnimationFrame( step );
				}
			}
			el.textContent = ( 0 ).toFixed( dec );
			requestAnimationFrame( step );
		} );
	}, { threshold: .4 } );
	nums.forEach( function ( n ) { io.observe( n ); } );
} )();

// Distributor pages: the enquiry form opens with its type already chosen.
document.querySelectorAll( '[data-kn-enquiry]' ).forEach( function ( box ) {
	var select = box.querySelector( 'select[name="enquiry"]' );
	if ( ! select ) {
		return;
	}
	var wanted = box.getAttribute( 'data-kn-enquiry' );
	if ( Array.prototype.some.call( select.options, function ( o ) { return o.value === wanted; } ) ) {
		select.value = wanted;
		select.dispatchEvent( new Event( 'change', { bubbles: true } ) );
	}
} );
