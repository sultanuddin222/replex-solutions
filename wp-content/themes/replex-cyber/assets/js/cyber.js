( function () {
	// Features: show the picture of the one being pointed at, focused or tapped.
	document.querySelectorAll( '[data-feats]' ).forEach( function ( list ) {
		function pick( e ) {
			var item = e.target.closest( '.feat__text' );
			item = item && item.closest( '.feat' );
			if ( ! item || item.classList.contains( 'is-on' ) ) {
				return;
			}
			list.querySelectorAll( '.feat' ).forEach( function ( f ) {
				f.classList.toggle( 'is-on', f === item );
				f.querySelector( 'button' ).removeAttribute( 'aria-current' );
			} );
			item.querySelector( 'button' ).setAttribute( 'aria-current', 'true' );
		}
		[ 'pointerover', 'focusin', 'click' ].forEach( function ( type ) {
			list.addEventListener( type, pick );
		} );
	} );

	// Solid header once the page has moved.
	var top = document.querySelector( '.top' );
	function header() {
		top.classList.toggle( 'is-solid', window.scrollY > 40 );
	}
	window.addEventListener( 'scroll', header, { passive: true } );
	header();

	if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	// Rain over the city. It stops while the scene is off screen.
	document.querySelectorAll( '.rain' ).forEach( function ( canvas ) {
		var ctx = canvas.getContext( '2d' );
		var drops = [];
		var frame = 0;
		var last = 0;
		var w, h;

		function size() {
			w = canvas.width = canvas.clientWidth;
			h = canvas.height = canvas.clientHeight;
			drops = Array.from( { length: Math.min( 150, Math.round( w / 9 ) ) }, function ( _, i ) {
				var near = Math.random();
				return {
					x: Math.random() * w * 1.1,
					y: Math.random() * h,
					length: 14 + near * 46,
					speed: 700 + near * 900,
					// Lit by the signs: two blue drops for every red one.
					color: ( i % 3 ? '170,190,255,' : '255,120,130,' ) + ( 0.08 + near * 0.2 ).toFixed( 2 )
				};
			} );
		}
		function draw( now ) {
			var dt = Math.min( 0.05, ( now - last ) / 1000 );
			last = now;
			ctx.clearRect( 0, 0, w, h );
			drops.forEach( function ( d ) {
				d.y += d.speed * dt;
				d.x -= d.speed * dt * 0.12;
				if ( d.y - d.length > h ) {
					d.y = -Math.random() * 80;
					d.x = Math.random() * w * 1.1;
				}
				ctx.strokeStyle = 'rgba(' + d.color + ')';
				ctx.beginPath();
				ctx.moveTo( d.x, d.y );
				ctx.lineTo( d.x + d.length * 0.12, d.y - d.length );
				ctx.stroke();
			} );
			frame = requestAnimationFrame( draw );
		}
		size();
		new ResizeObserver( size ).observe( canvas );
		new IntersectionObserver( function ( entries ) {
			cancelAnimationFrame( frame );
			if ( entries[ entries.length - 1 ].isIntersecting ) {
				last = performance.now();
				frame = requestAnimationFrame( draw );
			}
		} ).observe( canvas );
	} );
}() );
