/* WP Starter Theme — main script
   Vanilla JS, no dependencies. Loaded with defer. */

(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		initMobileNav();
		initSmoothAnchors();
	});

	function initMobileNav() {
		var nav = document.querySelector('.site-nav');
		var header = document.querySelector('.site-header__inner');
		if (!nav || !header) return;

		var toggle = document.createElement('button');
		toggle.className = 'nav-toggle';
		toggle.setAttribute('aria-expanded', 'false');
		toggle.setAttribute('aria-controls', 'site-nav');
		toggle.innerHTML = '<span class="screen-reader-text">Menu</span>☰';
		nav.id = 'site-nav';
		header.insertBefore(toggle, nav);

		toggle.addEventListener('click', function () {
			var open = nav.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}

	function initSmoothAnchors() {
		document.querySelectorAll('a[href^="#"]').forEach(function (link) {
			link.addEventListener('click', function (e) {
				var id = link.getAttribute('href');
				if (id.length < 2) return;
				var target = document.querySelector(id);
				if (!target) return;
				e.preventDefault();
				target.scrollIntoView({ behavior: 'smooth', block: 'start' });
			});
		});
	}
})();
