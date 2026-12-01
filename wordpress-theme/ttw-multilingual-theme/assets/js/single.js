( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		var container = document.querySelector( '.single-news-preferred-source' );
		var host = container ? container.querySelector( '[google-add-preferred-source-btn]' ) : null;

		if ( ! container || ! host ) {
			return;
		}

		var checks = 0;
		var timer;
		var lastVisible = null;

		function hasRenderedButton() {
			if ( host.shadowRoot && host.shadowRoot.childElementCount ) {
				return true;
			}

			return Boolean( host.querySelector( 'button, a, iframe, img, svg' ) || host.childElementCount );
		}

		function syncVisibility() {
			var isVisible = hasRenderedButton();
			if ( isVisible !== lastVisible ) {
				container.classList.toggle( 'is-visible', isVisible );
				container.setAttribute( 'aria-hidden', String( ! isVisible ) );
				lastVisible = isVisible;
			}

			if ( isVisible && timer ) {
				window.clearInterval( timer );
				timer = null;
			}
			if ( isVisible ) { observer.disconnect(); }
		}

		var observer = new MutationObserver( syncVisibility );
		observer.observe( host, { attributes: true, childList: true, subtree: true } );

		timer = window.setInterval( function () {
			checks += 1;
			syncVisibility();

			if ( checks >= 20 && timer ) {
				window.clearInterval( timer );
				timer = null;
				observer.disconnect();
			}
		}, 500 );

		syncVisibility();
	} );
} )();
