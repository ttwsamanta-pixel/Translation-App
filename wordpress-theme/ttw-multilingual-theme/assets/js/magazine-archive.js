(function () {
	'use strict';

	document.addEventListener('click', function (event) {
		if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) {
			return;
		}
		var trigger = event.target.closest('.ttw-archive-content .archive-issue__image a, .ttw-archive-content .archive-issue__link');
		if (!trigger || !trigger.getAttribute('href')) {
			return;
		}
		// Match the sidebar magazine's named, screen-sized reading window.
		var features = 'left=0, top=0, location=no, menubar=no, resizable=no, scrollbars=no, status=no, toolbar=no, width=' + window.screen.availWidth + ', height=' + window.screen.availHeight;
		var reader = window.open(trigger.href, 'FlipBook', features);
		if (reader) {
			event.preventDefault();
		}
	});
})();
