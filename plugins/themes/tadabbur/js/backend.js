/*! Copyright (c) 2026 Moustafa Mahmoud & Khibrat Taibah for Research and Studies — GPL-3.0-or-later */
/* Backend menu toggle on small screens. The button lives outside the Vue app (#app) so re-renders cannot remove it. */
(function () {
	// The script is loaded in <head>, where document.body is still null (OJT round 2): read body only if it exists.
	var html = document.documentElement, rtl = (html.getAttribute('dir') || (document.body && document.body.getAttribute('dir')) || '').toLowerCase() === 'rtl' || /^ar/.test(html.lang || '');
	html.classList.add('tdb-be-js');
	function ready(f) { if (document.readyState !== 'loading') f(); else document.addEventListener('DOMContentLoaded', f); }
	ready(function () {
		var b = document.createElement('button');
		b.type = 'button'; b.className = 'tdb-be-toggle'; b.setAttribute('aria-controls', 'app-nav'); b.setAttribute('aria-expanded', 'false');
		var open = rtl ? 'القائمة' : 'Menu', close = rtl ? 'إغلاق القائمة' : 'Close menu';
		b.textContent = '☰ ' + open;
		b.addEventListener('click', function () {
			var on = html.classList.toggle('tdb-be-nav-open');
			b.setAttribute('aria-expanded', on ? 'true' : 'false'); b.textContent = (on ? '✕ ' + close : '☰ ' + open);
			if (on) { var n = document.getElementById('app-nav'); if (n) n.scrollIntoView({ block: 'start' }); }
		});
		document.body.appendChild(b);
	});
})();
