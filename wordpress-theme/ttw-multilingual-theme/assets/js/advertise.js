(function () {
	document.querySelectorAll('[data-ad-tabs]').forEach(function (tabs) {
		var buttons = tabs.querySelectorAll('[data-ad-tab]');
		var panels = tabs.querySelectorAll('[data-ad-panel]');

		buttons.forEach(function (button) {
			button.addEventListener('click', function () {
				var target = button.getAttribute('data-ad-tab');

				buttons.forEach(function (item) {
					var isActive = item === button;
					item.classList.toggle('is-active', isActive);
					item.setAttribute('aria-selected', isActive ? 'true' : 'false');
				});

				panels.forEach(function (panel) {
					var isActive = panel.getAttribute('data-ad-panel') === target;
					panel.classList.toggle('is-active', isActive);
					panel.hidden = !isActive;
				});
			});
		});
	});
})();
