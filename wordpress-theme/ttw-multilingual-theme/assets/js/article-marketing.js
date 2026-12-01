(function () {
	var questions = document.querySelectorAll('.am-faq-question');

	questions.forEach(function (question) {
		question.addEventListener('click', function () {
			var answer = document.getElementById(question.getAttribute('aria-controls'));
			var isOpen = question.getAttribute('aria-expanded') === 'true';

			questions.forEach(function (item) {
				var itemAnswer = document.getElementById(item.getAttribute('aria-controls'));
				item.setAttribute('aria-expanded', 'false');
				if (itemAnswer) {
					itemAnswer.hidden = true;
				}
			});

			question.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
			if (answer) {
				answer.hidden = isOpen;
			}
		});
	});

	document.querySelectorAll('[data-am-slider]').forEach(function (slider) {
		var track = slider.querySelector('.am-brand-slider__track');
		var prev = slider.querySelector('[data-am-slider-prev]');
		var next = slider.querySelector('[data-am-slider-next]');
		var cards = slider.querySelectorAll('.am-brand-card');
		var index = 0;
		var timer;

		if (!track || !prev || !next || !cards.length) {
			return;
		}

		function cardsPerView() {
			var sliderStyles = window.getComputedStyle(slider);
			var sliderWidth = slider.clientWidth - parseFloat(sliderStyles.paddingLeft) - parseFloat(sliderStyles.paddingRight);
			var cardWidth = cards[0].getBoundingClientRect().width || 1;
			var gap = parseFloat(window.getComputedStyle(track).columnGap || window.getComputedStyle(track).gap) || 0;
			return Math.max(1, Math.floor((sliderWidth + gap) / (cardWidth + gap)));
		}

		function update() {
			var cardWidth = cards[0].getBoundingClientRect().width;
			var styles = window.getComputedStyle(track);
			var gap = parseFloat(styles.columnGap || styles.gap) || 0;
			var maxIndex = Math.max(0, cards.length - cardsPerView());

			index = Math.max(0, Math.min(index, maxIndex));
			track.style.transform = 'translateX(-' + (index * (cardWidth + gap)) + 'px)';
		}

		function goPrev() {
			var maxIndex = Math.max(0, cards.length - cardsPerView());
			index = index <= 0 ? maxIndex : index - 1;
			update();
		}

		function goNext() {
			var maxIndex = Math.max(0, cards.length - cardsPerView());
			index = index >= maxIndex ? 0 : index + 1;
			update();
		}

		function startAutoSlide() {
			window.clearInterval(timer);
			timer = window.setInterval(goNext, 2600);
		}

		function stopAutoSlide() {
			window.clearInterval(timer);
		}

		prev.addEventListener('click', function () {
			goPrev();
			startAutoSlide();
		});

		next.addEventListener('click', function () {
			goNext();
			startAutoSlide();
		});

		window.addEventListener('resize', update, { passive: true });
		slider.addEventListener('mouseenter', stopAutoSlide);
		slider.addEventListener('mouseleave', startAutoSlide);
		slider.addEventListener('focusin', stopAutoSlide);
		slider.addEventListener('focusout', startAutoSlide);
		update();
		startAutoSlide();
	});
})();
