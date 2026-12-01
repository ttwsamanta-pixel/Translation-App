( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		initBackToTop();
	} );

	function initBackToTop() {
		var btn = document.getElementById( 'back-to-top' );
		if ( ! btn ) {
			return;
		}

		var progressBar = btn.querySelector( '.back-to-top__progress-bar' );
		var circumference = 150.8; // 2 * PI * r(24), matches the SVG circle in footer.php
		var ticking = false;
		var visible = null;
		var lastOffset = null;

		function update() {
			// Read layout before changing classes or SVG styles.
			var scrollY = window.scrollY;
			var nextVisible = scrollY > 400;
			var offset = null;
			if ( progressBar ) {
				var scrollable = document.documentElement.scrollHeight - window.innerHeight;
				var progress = scrollable > 0 ? scrollY / scrollable : 0;
				progress = Math.min( 1, Math.max( 0, progress ) );
				offset = String( circumference * ( 1 - progress ) );
			}
			if ( visible !== nextVisible ) {
				btn.classList.toggle( 'is-visible', nextVisible );
				visible = nextVisible;
			}
			if ( progressBar && offset !== lastOffset ) {
				progressBar.style.strokeDashoffset = offset;
				lastOffset = offset;
			}

			ticking = false;
		}

		window.addEventListener(
			'scroll',
			function () {
				if ( ! ticking ) {
					window.requestAnimationFrame( update );
					ticking = true;
				}
			},
			{ passive: true }
		);

		btn.addEventListener( 'click', function () {
			var reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
			window.scrollTo( {
				top: 0,
				behavior: reduceMotion ? 'auto' : 'smooth',
			} );
		} );

		update();
	}
} )();
