( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		initStickyHeader();
		initDropdowns();
		initHeaderSearch();
		initThemeToggle();
		initMobileDrawer();
		initMobileSubmenus();
	} );

	/* ---------------------------------------------------------
	   Sticky header shadow on scroll
	   --------------------------------------------------------- */
	function initStickyHeader() {
		var header = document.querySelector( '.header-main' );
		if ( ! header ) {
			return;
		}

		var ticking = false;
		var adminBar = document.getElementById( 'wpadminbar' );
		var pageRoot = document.documentElement;
		var heightDirty = true;
		var headerHeight = 0;
		var lastOffset = null;
		var lastHeight = null;
		var lastScrolled = null;

		function update() {
			var offset = 0;
			if ( heightDirty ) {
				headerHeight = header.getBoundingClientRect().height;
				heightDirty = false;
			}
			if ( adminBar ) {
				var rect = adminBar.getBoundingClientRect();
				offset = Math.max( 0, Math.min( rect.height, rect.bottom ) );
			}
			var scrolled = window.scrollY > 4;
			if ( offset !== lastOffset ) {
				pageRoot.style.setProperty( '--ttw-admin-offset', offset + 'px' );
				lastOffset = offset;
			}
			if ( headerHeight !== lastHeight ) {
				pageRoot.style.setProperty( '--ttw-sticky-header-height', headerHeight + 'px' );
				lastHeight = headerHeight;
			}
			if ( scrolled !== lastScrolled ) {
				header.classList.toggle( 'is-scrolled', scrolled );
				lastScrolled = scrolled;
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

		function resize() {
			heightDirty = true;
			if ( ! ticking ) {
				ticking = true;
				window.requestAnimationFrame( update );
			}
		}
		window.addEventListener( 'resize', resize );
		if ( 'ResizeObserver' in window ) {
			new ResizeObserver( resize ).observe( header );
		}
		update();
	}

	/* ---------------------------------------------------------
	   Generic click/tap dropdowns (brand switcher, language)
	   Desktop hover is handled purely in CSS.
	   --------------------------------------------------------- */

	function initDropdowns() {
		var dropdowns = Array.prototype.slice.call( document.querySelectorAll( '[data-dropdown]' ) );

		if ( ! dropdowns.length ) {
			return;
		}

		function closeAll( except ) {
			dropdowns.forEach( function ( el ) {
				if ( el === except ) {
					return;
				}
				el.classList.remove( 'is-open' );
				var toggle = el.querySelector( '.dropdown__toggle' );
				if ( toggle ) {
					toggle.setAttribute( 'aria-expanded', 'false' );
				}
			} );
		}

		dropdowns.forEach( function ( dropdown ) {
			var toggle = dropdown.querySelector( '.dropdown__toggle' );
			if ( ! toggle ) {
				return;
			}

			toggle.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				var isOpen = dropdown.classList.contains( 'is-open' );
				closeAll( dropdown );
				dropdown.classList.toggle( 'is-open', ! isOpen );
				toggle.setAttribute( 'aria-expanded', String( ! isOpen ) );

				if ( ! isOpen ) {
					var input = dropdown.querySelector( 'input[type="search"]' );
					if ( input ) {
						window.setTimeout( function () {
							input.focus();
						}, 50 );
					}
				}
			} );
		} );

		document.addEventListener( 'click', function ( e ) {
			if ( ! e.target.closest( '[data-dropdown]' ) ) {
				closeAll();
			}
		} );

		document.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' ) {
				closeAll();
			}
		} );
	}


	/* ---------------------------------------------------------
	   Header search submit
	   --------------------------------------------------------- */
	function initHeaderSearch() {
		var forms = Array.prototype.slice.call( document.querySelectorAll( '.header-search' ) );

		forms.forEach( function ( form ) {
			var input = form.querySelector( 'input[name="s"]' );
			var referrer = form.querySelector( 'input[name="referrerAdCreative"]' );
			if ( referrer ) {
				var value = new URLSearchParams( window.location.search ).get( 'referrerAdCreative' );
				referrer.value = value && value.trim() ? value : 'Search News Page Ad';
			}

			if ( ! input ) {
				return;
			}

			form.addEventListener( 'submit', function ( e ) {
				var keyword = input.value.trim();

				if ( ! keyword ) {
					e.preventDefault();
					input.focus();
					return;
				}

				input.value = keyword;
			} );
		} );
	}

	/* ---------------------------------------------------------
	   Dark / light mode toggle
	   --------------------------------------------------------- */
	function initThemeToggle() {
		var toggle = document.querySelector( '.theme-toggle' );
		if ( ! toggle ) {
			return;
		}

		var root = document.documentElement;

		function isDark() {
			return root.getAttribute( 'data-theme' ) === 'dark';
		}

		toggle.setAttribute( 'aria-checked', String( isDark() ) );

		toggle.addEventListener( 'click', function () {
			var next = isDark() ? 'light' : 'dark';
			root.setAttribute( 'data-theme', next );
			toggle.setAttribute( 'aria-checked', String( next === 'dark' ) );
			try {
				localStorage.setItem( 'ttw-theme', next );
			} catch ( e ) {}
		} );
	}

	/* ---------------------------------------------------------
	   Mobile off-canvas drawer
	   --------------------------------------------------------- */
	function initMobileDrawer() {
		var drawer = document.getElementById( 'mobile-drawer' );
		var openBtns = Array.prototype.slice.call( document.querySelectorAll( '[data-drawer-open]' ) );

		if ( ! drawer || ! openBtns.length ) {
			return;
		}

		var closeEls = drawer.querySelectorAll( '[data-drawer-close]' );

		function setOpenBtnsExpanded( expanded ) {
			openBtns.forEach( function ( btn ) {
				btn.setAttribute( 'aria-expanded', String( expanded ) );
			} );
		}

		function open() {
			drawer.classList.add( 'is-open' );
			drawer.setAttribute( 'aria-hidden', 'false' );
			setOpenBtnsExpanded( true );
			document.documentElement.classList.add( 'no-scroll' );
			document.body.classList.add( 'no-scroll' );
		}

		function close() {
			drawer.classList.remove( 'is-open' );
			drawer.setAttribute( 'aria-hidden', 'true' );
			setOpenBtnsExpanded( false );
			document.documentElement.classList.remove( 'no-scroll' );
			document.body.classList.remove( 'no-scroll' );
			openBtns[ 0 ].focus();
		}

		openBtns.forEach( function ( btn ) {
			btn.addEventListener( 'click', open );
		} );

		closeEls.forEach( function ( el ) {
			el.addEventListener( 'click', close );
		} );

		document.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' && drawer.classList.contains( 'is-open' ) ) {
				close();
			}
		} );
	}

	/* ---------------------------------------------------------
	   Tap-to-expand submenus inside the mobile drawer (hover
	   dropdowns don't work on touch, so parent items toggle
	   their submenu instead of navigating).
	   --------------------------------------------------------- */
	function initMobileSubmenus() {
		var links = document.querySelectorAll( '.mobile-drawer__list .menu-item-has-children > a' );

		links.forEach( function ( link ) {
			link.setAttribute( 'aria-expanded', 'false' );

			link.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				var parent = link.parentElement;
				var isOpen = parent.classList.toggle( 'is-sub-open' );
				link.setAttribute( 'aria-expanded', String( isOpen ) );
			} );
		} );
	}
} )();
