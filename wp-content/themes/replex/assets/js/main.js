( function () {
	// Phone menu.
	var toggle = document.querySelector( '.top__toggle' );
	var nav = document.getElementById( 'nav' );
	function setMenu( open ) {
		toggle.setAttribute( 'aria-expanded', open );
		nav.classList.toggle( 'is-open', open );
	}
	toggle.addEventListener( 'click', function () {
		setMenu( toggle.getAttribute( 'aria-expanded' ) !== 'true' );
	} );
	nav.addEventListener( 'click', function ( e ) {
		if ( e.target.closest( 'a' ) ) {
			setMenu( false );
		}
	} );
	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'Escape' && nav.classList.contains( 'is-open' ) ) {
			setMenu( false );
			toggle.focus();
		}
	} );

	// Hide a remote picture that fails to load instead of showing a broken image.
	document.querySelectorAll( '[data-hide-on-error]' ).forEach( function ( img ) {
		function hide() {
			( img.closest( 'li' ) || img ).hidden = true;
		}
		if ( img.complete && img.currentSrc && ! img.naturalWidth ) {
			hide();
		}
		img.addEventListener( 'error', hide );
	} );

	if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	// The mascot watches the pointer.
	var mascots = document.querySelectorAll( '.mascot' );
	var queued = false;
	window.addEventListener( 'pointermove', function ( e ) {
		if ( queued ) {
			return;
		}
		queued = true;
		requestAnimationFrame( function () {
			queued = false;
			mascots.forEach( function ( m ) {
				var r = m.getBoundingClientRect();
				var dx = e.clientX - ( r.left + r.width / 2 );
				var dy = e.clientY - ( r.top + r.height * 0.4 );
				var d = Math.hypot( dx, dy ) || 1;
				var reach = Math.min( 1, d / 200 );
				m.querySelector( '.mascot__pupils' ).style.transform =
					'translate(' + ( dx / d ) * 12 * reach + 'px,' + ( dy / d ) * 17 * reach + 'px)';
			} );
		} );
	} );
}() );
