( function () {
	'use strict';

	// Stop background autoplay work while its carousel or tab is not visible.
	function visibleInterval( root, callback, delay ) {
		var interval = null;
		var visible = !( 'IntersectionObserver' in window );
		var observer = null;
		var stopped = false;
		function sync() {
			var active = !stopped && visible && !document.hidden;
			if ( active && interval === null ) {
				interval = window.setInterval( callback, delay );
			} else if ( !active && interval !== null ) {
				window.clearInterval( interval );
				interval = null;
			}
		}
		if ( 'IntersectionObserver' in window ) {
			observer = new IntersectionObserver( function ( entries ) {
				visible = entries[entries.length - 1].isIntersecting;
				sync();
			} );
			observer.observe( root );
		}
		document.addEventListener( 'visibilitychange', sync );
		sync();
		return { stop: function () {
			stopped = true;
			sync();
			if ( observer ) { observer.disconnect(); }
			document.removeEventListener( 'visibilitychange', sync );
		} };
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		initCategoryRail();
		initCategoryPicksTabs();
		initWhenNearViewport( '.travel-updates__inner', initTravelUpdatesRail );
		initWhenNearViewport( '[data-luxury-rail]', initLuxuryRail );
		initWhenNearViewport( '[data-events-rail]', initEventsRail );
		initWhenNearViewport( '[data-geo-continent-rail]', initGeoContinentRail );
		initGeoNewsRails();
	} );

	/* START: Section: Deferred Lower-Page Carousel Setup */
	function initWhenNearViewport( selector, initialize ) {
		var root = document.querySelector( selector );
		if ( ! root ) { return; }
		if ( ! ( 'IntersectionObserver' in window ) ) {
			initialize();
			return;
		}
		var initialized = false;
		var observer = new IntersectionObserver( function ( entries ) {
			if ( entries.some( function ( entry ) { return entry.isIntersecting; } ) ) {
				activate();
			}
		}, { rootMargin: '300px 0px' } );
		function activate() {
			if ( initialized ) { return; }
			initialized = true;
			observer.disconnect();
			root.removeEventListener( 'pointerdown', activate, true );
			root.removeEventListener( 'focusin', activate, true );
			root.removeEventListener( 'click', activate, true );
			initialize();
		}
		root.addEventListener( 'pointerdown', activate, true );
		root.addEventListener( 'focusin', activate, true );
		root.addEventListener( 'click', activate, true );
		observer.observe( root );
	}
	/* END: Section: Deferred Lower-Page Carousel Setup */


	function initCategoryRail() {
		var rail = document.querySelector( '[data-category-rail]' );
		var prevBtn = document.querySelector( '[data-category-prev]' );
		var nextBtn = document.querySelector( '[data-category-next]' );
		var root = rail ? rail.closest( '.top-categories__inner' ) : null;

		if ( ! root || ! rail || ! prevBtn || ! nextBtn ) {
			return;
		}

		var AUTO_MS = 4200;
		var cards = Array.prototype.slice.call( rail.querySelectorAll( '.top-category-card' ) );
		var timer = null;
		var controlsTimer = null;
		var isAnimating = false;
		var reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		var coarsePointer = window.matchMedia( '(hover: none), (pointer: coarse)' ).matches;

		if ( cards.length < 2 ) {
			return;
		}

		function getCardDistance() {
			var card = rail.querySelector( '.top-category-card' );
			var style = window.getComputedStyle( rail );
			var gap = parseFloat( style.columnGap || style.gap ) || 0;

			return card ? card.offsetWidth + gap : rail.clientWidth;
		}

		function getMoveCount() {
			return window.innerWidth >= 768 ? 2 : 1;
		}

		function scrollByStep( direction ) {
			if ( isAnimating ) {
				return;
			}

			var count = getMoveCount();
			var amount = getCardDistance() * count;
			var i;

			isAnimating = true;

			if ( direction < 0 ) {
				for ( i = 0; i < count; i++ ) {
					rail.insertBefore( rail.lastElementChild, rail.firstElementChild );
				}
				rail.scrollLeft += amount;
			}

			rail.scrollBy( {
				left: direction > 0 ? amount : -amount,
				behavior: 'smooth',
			} );

			window.setTimeout( function () {
				if ( direction > 0 ) {
					for ( i = 0; i < count; i++ ) {
						rail.appendChild( rail.firstElementChild );
					}
					rail.scrollLeft -= amount;
				}
				isAnimating = false;
			}, 700 );
		}

		function startAuto() {
			if ( reduceMotion ) {
				return;
			}

			stopAuto();
			timer = visibleInterval( root, function () {
				scrollByStep( 1 );
			}, AUTO_MS );
		}

		function stopAuto() {
			if ( timer ) {
				timer.stop();
				timer = null;
			}
		}

		function showTouchControls() {
			if ( ! coarsePointer ) {
				return;
			}

			root.classList.add( 'has-visible-controls' );

			if ( controlsTimer ) {
				window.clearTimeout( controlsTimer );
			}

			controlsTimer = window.setTimeout( function () {
				root.classList.remove( 'has-visible-controls' );
				controlsTimer = null;
			}, 2500 );
		}

		prevBtn.addEventListener( 'click', function () {
			scrollByStep( -1 );
			startAuto();
		} );

		nextBtn.addEventListener( 'click', function () {
			scrollByStep( 1 );
			startAuto();
		} );

		rail.addEventListener( 'mouseenter', stopAuto );
		rail.addEventListener( 'mouseleave', startAuto );
		rail.addEventListener( 'focusin', stopAuto );
		rail.addEventListener( 'focusout', startAuto );
		rail.addEventListener( 'pointerdown', stopAuto, { passive: true } );
		rail.addEventListener( 'pointerup', startAuto, { passive: true } );
		root.addEventListener( 'pointerdown', showTouchControls, { passive: true } );

		startAuto();
	}



	function initCategoryPicksTabs() {
		var root = document.querySelector( '[data-category-picks]' );

		if ( ! root ) {
			return;
		}

		var tabs = Array.prototype.slice.call( root.querySelectorAll( '[data-category-pick-tab]' ) );
		var panels = Array.prototype.slice.call( root.querySelectorAll( '[data-category-pick-panel]' ) );

		if ( ! tabs.length || ! panels.length ) {
			return;
		}

		function show( key ) {
			tabs.forEach( function ( tab ) {
				var isActive = tab.getAttribute( 'data-category-pick-tab' ) === key;
				if ( isActive ) {
					var viewAll = root.querySelector( '[data-picks-view-all]' );
					if ( viewAll && tab.getAttribute( 'data-category-url' ) ) {
						viewAll.href = tab.getAttribute( 'data-category-url' );
					}
				}
				tab.classList.toggle( 'is-active', isActive );
				tab.setAttribute( 'aria-selected', isActive ? 'true' : 'false' );
			} );

			panels.forEach( function ( panel ) {
				var isActive = panel.getAttribute( 'data-category-pick-panel' ) === key;
				panel.classList.toggle( 'is-active', isActive );
				panel.hidden = ! isActive;
			} );
		}

		tabs.forEach( function ( tab ) {
			tab.addEventListener( 'click', function () {
				show( tab.getAttribute( 'data-category-pick-tab' ) );
			} );
		} );
	}

	function initTravelUpdatesRail() {
		var track = document.querySelector( '[data-updates-track]' );
		var prevBtn = document.querySelector( '[data-updates-prev]' );
		var nextBtn = document.querySelector( '[data-updates-next]' );
		var root = track ? track.closest( '.travel-updates__inner' ) : null;

		if ( ! root || ! track || ! prevBtn || ! nextBtn ) {
			return;
		}

		var cards = Array.prototype.slice.call( track.querySelectorAll( '.travel-update-card' ) );

		if ( cards.length < 2 ) {
			return;
		}

		var AUTO_MS = 4800;
		var SLIDE_MS = 560;
		var timer = null;
		var controlsTimer = null;
		var isAnimating = false;
		var reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		var coarsePointer = window.matchMedia( '(hover: none), (pointer: coarse)' ).matches;

		function getStep() {
			var card = track.querySelector( '.travel-update-card' );
			var style = window.getComputedStyle( track );
			var gap = parseFloat( style.columnGap || style.gap ) || 0;

			return card ? card.offsetWidth + gap : track.clientWidth;
		}

		function resetTrack() {
			track.style.transition = 'none';
			track.style.transform = 'translate3d(0, 0, 0)';
			track.offsetHeight;
			track.style.transition = '';
		}

		function goNext() {
			if ( isAnimating ) {
				return;
			}

			if ( reduceMotion ) {
				track.appendChild( track.firstElementChild );
				return;
			}

			isAnimating = true;
			track.style.transform = 'translate3d(' + ( getStep() * -1 ) + 'px, 0, 0)';

			window.setTimeout( function () {
				track.appendChild( track.firstElementChild );
				resetTrack();
				isAnimating = false;
			}, SLIDE_MS );
		}

		function goPrev() {
			if ( isAnimating ) {
				return;
			}

			if ( reduceMotion ) {
				track.insertBefore( track.lastElementChild, track.firstElementChild );
				return;
			}

			isAnimating = true;
			track.insertBefore( track.lastElementChild, track.firstElementChild );
			track.style.transition = 'none';
			track.style.transform = 'translate3d(' + ( getStep() * -1 ) + 'px, 0, 0)';
			track.offsetHeight;
			track.style.transition = '';
			track.style.transform = 'translate3d(0, 0, 0)';

			window.setTimeout( function () {
				isAnimating = false;
			}, SLIDE_MS );
		}

		function startAuto() {
			if ( reduceMotion ) {
				return;
			}

			stopAuto();
			timer = visibleInterval( root, goNext, AUTO_MS );
		}

		function stopAuto() {
			if ( timer ) {
				timer.stop();
				timer = null;
			}
		}

		function showTouchControls() {
			if ( ! coarsePointer ) {
				return;
			}

			root.classList.add( 'has-visible-controls' );

			if ( controlsTimer ) {
				window.clearTimeout( controlsTimer );
			}

			controlsTimer = window.setTimeout( function () {
				root.classList.remove( 'has-visible-controls' );
				controlsTimer = null;
			}, 2500 );
		}

		nextBtn.addEventListener( 'click', function () {
			goNext();
			startAuto();
		} );

		prevBtn.addEventListener( 'click', function () {
			goPrev();
			startAuto();
		} );

		track.addEventListener( 'mouseenter', stopAuto );
		track.addEventListener( 'mouseleave', startAuto );
		track.addEventListener( 'focusin', stopAuto );
		track.addEventListener( 'focusout', startAuto );
		root.addEventListener( 'pointerdown', showTouchControls, { passive: true } );

		startAuto();
	}



	function initLuxuryRail() {
		var track = document.querySelector( '[data-luxury-track]' );
		var prevBtn = document.querySelector( '[data-luxury-prev]' );
		var nextBtn = document.querySelector( '[data-luxury-next]' );
		var root = track ? track.closest( '[data-luxury-rail]' ) : null;

		if ( ! root || ! track || ! prevBtn || ! nextBtn ) {
			return;
		}

		var cards = Array.prototype.slice.call( track.querySelectorAll( '.luxury-card' ) );

		if ( cards.length < 2 ) {
			return;
		}

		var SLIDE_MS = 560;
		var isAnimating = false;
		var reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

		function getStep() {
			var card = track.querySelector( '.luxury-card' );
			var style = window.getComputedStyle( track );
			var gap = parseFloat( style.columnGap || style.gap ) || 0;

			return card ? card.offsetWidth + gap : track.clientWidth;
		}

		function resetTrack() {
			track.style.transition = 'none';
			track.style.transform = 'translate3d(0, 0, 0)';
			track.offsetHeight;
			track.style.transition = '';
		}

		function goNext() {
			if ( isAnimating ) {
				return;
			}

			if ( reduceMotion ) {
				track.appendChild( track.firstElementChild );
				return;
			}

			isAnimating = true;
			track.style.transform = 'translate3d(' + ( getStep() * -1 ) + 'px, 0, 0)';

			window.setTimeout( function () {
				track.appendChild( track.firstElementChild );
				resetTrack();
				isAnimating = false;
			}, SLIDE_MS );
		}

		function goPrev() {
			if ( isAnimating ) {
				return;
			}

			if ( reduceMotion ) {
				track.insertBefore( track.lastElementChild, track.firstElementChild );
				return;
			}

			isAnimating = true;
			track.insertBefore( track.lastElementChild, track.firstElementChild );
			track.style.transition = 'none';
			track.style.transform = 'translate3d(' + ( getStep() * -1 ) + 'px, 0, 0)';
			track.offsetHeight;
			track.style.transition = '';
			track.style.transform = 'translate3d(0, 0, 0)';

			window.setTimeout( function () {
				isAnimating = false;
			}, SLIDE_MS );
		}

		nextBtn.addEventListener( 'click', function () {
			goNext();
		} );

		prevBtn.addEventListener( 'click', function () {
			goPrev();
		} );

		resetTrack();
	}

	function initEventsRail() {
		var track = document.querySelector( '[data-events-track]' );
		var prevBtn = document.querySelector( '[data-events-prev]' );
		var nextBtn = document.querySelector( '[data-events-next]' );
		var root = track ? track.closest( '[data-events-rail]' ) : null;

		if ( ! root || ! track || ! prevBtn || ! nextBtn ) {
			return;
		}

		var cards = Array.prototype.slice.call( track.querySelectorAll( '.travel-event-card' ) );

		if ( cards.length < 2 ) {
			return;
		}

		var SLIDE_MS = 560;
		var isAnimating = false;
		var reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

		function getStep() {
			var card = track.querySelector( '.travel-event-card' );
			var style = window.getComputedStyle( track );
			var gap = parseFloat( style.columnGap || style.gap ) || 0;

			return card ? card.offsetWidth + gap : track.clientWidth;
		}

		function resetTrack() {
			track.style.transition = 'none';
			track.style.transform = 'translate3d(0, 0, 0)';
			track.offsetHeight;
			track.style.transition = '';
		}

		function goNext() {
			if ( isAnimating ) {
				return;
			}

			if ( reduceMotion ) {
				track.appendChild( track.firstElementChild );
				return;
			}

			isAnimating = true;
			track.style.transform = 'translate3d(' + ( getStep() * -1 ) + 'px, 0, 0)';

			window.setTimeout( function () {
				track.appendChild( track.firstElementChild );
				resetTrack();
				isAnimating = false;
			}, SLIDE_MS );
		}

		function goPrev() {
			if ( isAnimating ) {
				return;
			}

			if ( reduceMotion ) {
				track.insertBefore( track.lastElementChild, track.firstElementChild );
				return;
			}

			isAnimating = true;
			track.insertBefore( track.lastElementChild, track.firstElementChild );
			track.style.transition = 'none';
			track.style.transform = 'translate3d(' + ( getStep() * -1 ) + 'px, 0, 0)';
			track.offsetHeight;
			track.style.transition = '';
			track.style.transform = 'translate3d(0, 0, 0)';

			window.setTimeout( function () {
				isAnimating = false;
			}, SLIDE_MS );
		}

		nextBtn.addEventListener( 'click', function () {
			goNext();
		} );

		prevBtn.addEventListener( 'click', function () {
			goPrev();
		} );

		resetTrack();
	}

	function initGeoNewsRails() {
		var continentSelect = document.querySelector( '[data-geo-continent-select]' );
		var rails = Array.prototype.slice.call( document.querySelectorAll( '[data-geo-rail]' ) );

		if ( continentSelect ) {
			continentSelect.addEventListener( 'change', function () {
				if ( continentSelect.value ) {
					window.location.href = continentSelect.value;
				}
			} );
		}

		rails.forEach( function ( root ) {
			var track = root.querySelector( '[data-geo-track]' );
			var prevBtn = root.querySelector( '[data-geo-prev]' );
			var nextBtn = root.querySelector( '[data-geo-next]' );

			if ( ! track || ! prevBtn || ! nextBtn ) {
				return;
			}

			var cards = Array.prototype.slice.call( track.querySelectorAll( '.geo-mini-card' ) );
			var slideTimer = null;

			if ( cards.length < 2 ) {
				return;
			}

			var AUTO_MS = 5200;
			var SLIDE_MS = 520;
			var CONTROLS_VISIBLE_MS = 2500;
			var timer = null;
			var controlsTimer = null;
			var isAnimating = false;
			var reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
			var coarsePointer = window.matchMedia( '(hover: none), (pointer: coarse)' ).matches;

			function getVisibleCards() {
				return Array.prototype.slice.call( track.querySelectorAll( '.geo-mini-card' ) ).filter( function ( card ) {
					return ! card.hidden;
				} );
			}

			function getStep() {
				var card = getVisibleCards()[0];
				var style = window.getComputedStyle( track );
				var gap = parseFloat( style.columnGap || style.gap ) || 0;

				return card ? card.offsetWidth + gap : track.clientWidth;
			}

			function resetTrack() {
				// Idle tracks need no layout flush, including initial filtering.
				if ( ! track.style.transform || track.style.transform === 'translate3d(0px, 0px, 0px)' || track.style.transform === 'translate3d(0, 0, 0)' ) {
					return;
				}
				track.style.transition = 'none';
				track.style.transform = 'translate3d(0, 0, 0)';
				track.offsetHeight;
				track.style.transition = '';
			}

			function goNext() {
				var visibleCards = getVisibleCards();

				if ( isAnimating ) {
					return;
				}

				if ( visibleCards.length < 2 ) {
					return;
				}

				if ( reduceMotion ) {
					track.appendChild( visibleCards[0] );
					return;
				}

				isAnimating = true;
				track.style.transform = 'translate3d(' + ( getStep() * -1 ) + 'px, 0, 0)';

				slideTimer = window.setTimeout( function () {
					track.appendChild( visibleCards[0] );
					resetTrack();
					isAnimating = false;
				}, SLIDE_MS );
			}

			function goPrev() {
				var visibleCards = getVisibleCards();

				if ( isAnimating ) {
					return;
				}

				if ( visibleCards.length < 2 ) {
					return;
				}

				if ( reduceMotion ) {
					track.insertBefore( visibleCards[ visibleCards.length - 1 ], track.firstElementChild );
					return;
				}

				isAnimating = true;
				track.insertBefore( visibleCards[ visibleCards.length - 1 ], track.firstElementChild );
				track.style.transition = 'none';
				track.style.transform = 'translate3d(' + ( getStep() * -1 ) + 'px, 0, 0)';
				track.offsetHeight;
				track.style.transition = '';
				track.style.transform = 'translate3d(0, 0, 0)';

				slideTimer = window.setTimeout( function () {
					isAnimating = false;
				}, SLIDE_MS );
			}

			function startAuto() {
				stopAuto();
				if ( reduceMotion || getVisibleCards().length < 2 ) {
					return;
				}

				stopAuto();
				timer = visibleInterval( root, goNext, AUTO_MS );
			}

			function stopAuto() {
				if ( timer ) {
					timer.stop();
					timer = null;
				}
			}

			function showTouchControls() {
				if ( ! coarsePointer ) {
					return;
				}

				root.classList.add( 'has-visible-controls' );

				if ( controlsTimer ) {
					window.clearTimeout( controlsTimer );
				}

				controlsTimer = window.setTimeout( function () {
					root.classList.remove( 'has-visible-controls' );
					controlsTimer = null;
				}, CONTROLS_VISIBLE_MS );
			}

			nextBtn.addEventListener( 'click', function () {
				goNext();
				startAuto();
			} );

			prevBtn.addEventListener( 'click', function () {
				goPrev();
				startAuto();
			} );

			root.addEventListener( 'mouseenter', stopAuto );
			root.addEventListener( 'mouseleave', startAuto );
			root.addEventListener( 'focusin', stopAuto );
			root.addEventListener( 'focusout', startAuto );
			root.addEventListener( 'pointerdown', showTouchControls, { passive: true } );
			root.addEventListener( 'geo-filtered', function () {
				window.clearTimeout( slideTimer );
				isAnimating = false;
				cards.forEach( function ( card ) { track.appendChild( card ); } );
				resetTrack();
				prevBtn.disabled = nextBtn.disabled = getVisibleCards().length < 2;
				startAuto();
			} );

			resetTrack();
			startAuto();
		} );

		Array.prototype.slice.call( document.querySelectorAll( '[data-geo-filter]' ) ).forEach( function ( select ) {
			select.addEventListener( 'change', function () {
				var section = select.closest( '.geo-news' );
				var type = select.getAttribute( 'data-geo-filter' );
				var continent = '';
				var country = '';
				var countryFilter = null;

				Array.prototype.slice.call( section.querySelectorAll( '[data-geo-filter="' + type + '"]' ) ).forEach( function ( filter ) {
					if ( 'continent' === filter.getAttribute( 'data-geo-filter-type' ) ) {
						continent = filter.value;
					}

					if ( 'country' === filter.getAttribute( 'data-geo-filter-type' ) ) {
						country = filter.value;
						countryFilter = filter;
					}
				} );

				if ( 'city' === type && countryFilter ) {
					Array.prototype.slice.call( countryFilter.options ).forEach( function ( option ) {
						var optionContinent = option.getAttribute( 'data-continent' );

						option.hidden = !! ( option.value && continent && optionContinent !== continent );
						option.disabled = option.hidden;
					} );

					if ( countryFilter.selectedOptions[0] && countryFilter.selectedOptions[0].hidden ) {
						countryFilter.value = '';
						country = '';
					}
				}

				Array.prototype.slice.call( section.querySelectorAll( '[data-geo-card="' + type + '"]' ) ).forEach( function ( card ) {
					var matchesContinent = ! continent || card.getAttribute( 'data-continent' ) === continent;
					var matchesCountry = ! country || card.getAttribute( 'data-country' ) === country;

					card.hidden = ! ( matchesContinent && matchesCountry );
				} );

				Array.prototype.slice.call( section.querySelectorAll( '[data-geo-track]' ) ).forEach( function ( track ) {
					if ( ! track.querySelector( '[data-geo-card="' + type + '"]' ) ) { return; }
					track.closest( '[data-geo-rail]' ).dispatchEvent( new Event( 'geo-filtered' ) );
				} );
			} );
		} );

		// Apply the same filters on initial load, including the current location page.
		document.querySelectorAll( '.geo-news' ).forEach( function ( section ) {
			section.querySelectorAll( '[data-geo-filter]' ).forEach( function ( select ) {
				var key = select.getAttribute( 'data-geo-filter-type' );
				var value = section.getAttribute( 'data-geo-default-' + key ) || '';
				select.value = Array.prototype.some.call( select.options, function ( option ) { return option.value === value; } ) ? value : '';
			} );
			section.querySelectorAll( '[data-geo-filter-type="continent"]' ).forEach( function ( select ) {
				select.dispatchEvent( new Event( 'change' ) );
			} );
		} );
	}

	function initGeoContinentRail() {
		var root = document.querySelector( '[data-geo-continent-rail]' );
		var track = root ? root.querySelector( '[data-geo-continent-track]' ) : null;
		var prevBtn = root ? root.querySelector( '[data-geo-continent-prev]' ) : null;
		var nextBtn = root ? root.querySelector( '[data-geo-continent-next]' ) : null;

		if ( ! root || ! track || ! prevBtn || ! nextBtn ) {
			return;
		}

		var cards = Array.prototype.slice.call( track.querySelectorAll( '.geo-continent-card' ) );

		if ( cards.length < 2 ) {
			return;
		}

		var AUTO_MS = 5600;
		var SLIDE_MS = 560;
		var CONTROLS_VISIBLE_MS = 2500;
		var timer = null;
		var controlsTimer = null;
		var isAnimating = false;
		var reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		var coarsePointer = window.matchMedia( '(hover: none), (pointer: coarse)' ).matches;

		function getStep() {
			var card = track.querySelector( '.geo-continent-card' );
			var style = window.getComputedStyle( track );
			var gap = parseFloat( style.columnGap || style.gap ) || 0;

			return card ? card.offsetWidth + gap : track.clientWidth;
		}

		function resetTrack() {
			track.style.transition = 'none';
			track.style.transform = 'translate3d(0, 0, 0)';
			track.offsetHeight;
			track.style.transition = '';
		}

		function goNext() {
			if ( isAnimating ) {
				return;
			}

			if ( reduceMotion ) {
				track.appendChild( track.firstElementChild );
				return;
			}

			isAnimating = true;
			track.style.transform = 'translate3d(' + ( getStep() * -1 ) + 'px, 0, 0)';

			window.setTimeout( function () {
				track.appendChild( track.firstElementChild );
				resetTrack();
				isAnimating = false;
			}, SLIDE_MS );
		}

		function goPrev() {
			if ( isAnimating ) {
				return;
			}

			if ( reduceMotion ) {
				track.insertBefore( track.lastElementChild, track.firstElementChild );
				return;
			}

			isAnimating = true;
			track.insertBefore( track.lastElementChild, track.firstElementChild );
			track.style.transition = 'none';
			track.style.transform = 'translate3d(' + ( getStep() * -1 ) + 'px, 0, 0)';
			track.offsetHeight;
			track.style.transition = '';
			track.style.transform = 'translate3d(0, 0, 0)';

			window.setTimeout( function () {
				isAnimating = false;
			}, SLIDE_MS );
		}

		function startAuto() {
			if ( reduceMotion ) {
				return;
			}

			stopAuto();
			timer = visibleInterval( root, goNext, AUTO_MS );
		}

		function stopAuto() {
			if ( timer ) {
				timer.stop();
				timer = null;
			}
		}

		function showTouchControls() {
			if ( ! coarsePointer ) {
				return;
			}

			root.classList.add( 'has-visible-controls' );

			if ( controlsTimer ) {
				window.clearTimeout( controlsTimer );
			}

			controlsTimer = window.setTimeout( function () {
				root.classList.remove( 'has-visible-controls' );
				controlsTimer = null;
			}, CONTROLS_VISIBLE_MS );
		}

		nextBtn.addEventListener( 'click', function () {
			goNext();
			startAuto();
		} );

		prevBtn.addEventListener( 'click', function () {
			goPrev();
			startAuto();
		} );

		root.addEventListener( 'mouseenter', stopAuto );
		root.addEventListener( 'mouseleave', startAuto );
		root.addEventListener( 'focusin', stopAuto );
		root.addEventListener( 'focusout', startAuto );
		root.addEventListener( 'pointerdown', showTouchControls, { passive: true } );

		resetTrack();
		startAuto();
	}
} )();
