(function () {
	'use strict';

	function openMagazine(url) {
		if (!url) {
			return;
		}

		window.open(
			url,
			'FlipBook',
			'left=0,top=0,location=no,menubar=no,resizable=yes,scrollbars=yes,status=no,toolbar=no,width=' +
				window.screen.availWidth +
				',height=' +
				window.screen.availHeight
		);
	}

	function setupOpenButtons() {
		document.querySelectorAll('[data-magazine-open]').forEach(function (trigger) {
			trigger.addEventListener('click', function (event) {
				event.preventDefault();
				openMagazine(trigger.getAttribute('data-magazine-open'));
			});
		});
	}

	function setupLanguageSlider(slider) {
		var track = slider.querySelector('.download-language-track');
		var viewport = slider.querySelector('.download-language-viewport');
		var prev = slider.querySelector('[data-download-slider-prev]');
		var next = slider.querySelector('[data-download-slider-next]');
		var cards = track ? Array.prototype.slice.call(track.children) : [];
		var index = 0;
		var timer = null;

		if (!track || cards.length < 2) {
			return;
		}

		function visibleCount() {
			var viewportWidth = viewport.clientWidth;
			var cardWidth = cards[0].getBoundingClientRect().width;

			return Math.max(1, Math.floor(viewportWidth / cardWidth));
		}

		function isMobile() {
			return window.matchMedia('(max-width: 767.98px)').matches;
		}

		function update() {
			var gap = parseFloat(window.getComputedStyle(track).columnGap || window.getComputedStyle(track).gap) || 0;
			var step = cards[0].getBoundingClientRect().width + gap;
			var max = Math.max(0, cards.length - visibleCount());

			if (index > max) {
				index = 0;
			}

			if (isMobile()) {
				track.style.transform = '';
				viewport.scrollTo({
					left: index * step,
					behavior: 'smooth',
				});
				return;
			}

			track.style.transform = 'translateX(' + index * -step + 'px)';
		}

		function goForward() {
			index += 1;
			update();
		}

		function goBack() {
			var max = Math.max(0, cards.length - visibleCount());
			index = index <= 0 ? max : index - 1;
			update();
		}

		function start() {
			stop();
			timer = window.setInterval(goForward, 3200);
		}

		function stop() {
			if (timer) {
				window.clearInterval(timer);
				timer = null;
			}
		}

		if (next) {
			next.addEventListener('click', function () {
				goForward();
				start();
			});
		}

		if (prev) {
			prev.addEventListener('click', function () {
				goBack();
				start();
			});
		}

		slider.addEventListener('mouseenter', stop);
		slider.addEventListener('mouseleave', start);
		slider.addEventListener('focusin', stop);
		slider.addEventListener('focusout', start);
		window.addEventListener('resize', update);

		update();
		start();
	}

	document.addEventListener('DOMContentLoaded', function () {
		setupOpenButtons();
		document.querySelectorAll('[data-download-slider]').forEach(setupLanguageSlider);
	});
})();
