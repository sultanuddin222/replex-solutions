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

	// Contact form: get a captcha when the form comes near, send without leaving the page.
	document.querySelectorAll( '[data-contact]' ).forEach( function ( form ) {
		var img = form.querySelector( '.captcha__img' );
		var question = form.querySelector( '.captcha__question' );
		var notice = form.querySelector( '.form__notice[role]' );
		var button = form.querySelector( '[type="submit"]' );
		var url = form.getAttribute( 'action' );

		function say( type, text ) {
			notice.className = 'form__notice form__notice--' + type;
			notice.textContent = text;
			notice.hidden = false;
		}
		function fail() {
			say( 'error', form.dataset.failed );
		}
		function newCaptcha() {
			return fetch( url + '?action=replex_captcha', { cache: 'no-store' } )
				.then( function ( r ) {
					return r.json();
				} )
				.then( function ( r ) {
					form.elements.captcha_token.value = r.data.token;
					form.elements.captcha.value = '';
					img.hidden = ! r.data.image;
					if ( r.data.image ) {
						img.src = r.data.image;
					}
					question.hidden = ! r.data.question;
					question.textContent = r.data.question;
				} );
		}

		form.querySelector( '.captcha__new' ).addEventListener( 'click', function () {
			newCaptcha().then( function () {
				form.elements.captcha.focus();
			} ).catch( fail );
		} );
		new IntersectionObserver( function ( entries, observer ) {
			if ( entries[ 0 ].isIntersecting ) {
				observer.disconnect();
				newCaptcha().catch( fail );
			}
		}, { rootMargin: '600px' } ).observe( form );

		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			button.disabled = true;
			fetch( url, { method: 'POST', body: new FormData( form ) } )
				.then( function ( r ) {
					return r.json();
				} )
				.then( function ( r ) {
					say( r.success ? 'ok' : 'error', r.data.message );
					if ( r.success ) {
						form.reset();
					}
					// A used captcha can't be sent again.
					var field = r.data.field;
					return ( r.success || ! field || field === 'captcha' ? newCaptcha() : Promise.resolve() ).then( function () {
						if ( field ) {
							form.elements[ field ].focus();
						}
					} );
				} )
				.catch( fail )
				.then( function () {
					button.disabled = false;
				} );
		} );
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
