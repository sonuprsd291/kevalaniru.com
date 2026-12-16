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
				if ( window.matchMedia( '(max-width: 1100px)' ).matches ) {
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
	if ( count ) {
		syncCount();
		if ( window.jQuery ) {
			window.jQuery( document.body ).on( 'wc_fragments_refreshed wc_fragments_loaded added_to_cart removed_from_cart', syncCount );
		}
	}
} )();
