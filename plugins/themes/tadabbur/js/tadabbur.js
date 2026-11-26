/*! Copyright (c) 2026 Moustafa Mahmoud & Khibrat Taibah for Research and Studies — https://github.com/mostafamr2011 · https://khibrattaibah.com — GPL-3.0-or-later */
/* Tadabbur theme: copy DOI/link, share, header shadow, back-to-top, animated counters, reveal on scroll, news ticker (no dependencies) */
(function () {
	document.addEventListener('click', function (e) {
		var b = e.target.closest && e.target.closest('.tdb_copy');
		if (!b) return;
		var t = b.getAttribute('data-copy-self') ? location.href.split('#')[0] : b.getAttribute('data-copy'), done = b.getAttribute('data-done') || 'OK', old = b.textContent;
		var ok = function () { b.textContent = done; b.classList.add('is-done'); setTimeout(function () { b.textContent = old; b.classList.remove('is-done'); }, 1800); };
		if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(t).then(ok); }
		else { var a = document.createElement('textarea'); a.value = t; document.body.appendChild(a); a.select(); try { document.execCommand('copy'); ok(); } catch (x) {} document.body.removeChild(a); }
	});
	var bt = document.querySelector('.tdb-burger'), nv = document.getElementById('tdbNav');
	if (bt && nv) bt.addEventListener('click', function () { setTimeout(function () { bt.setAttribute('aria-expanded', nv.classList.contains('pkp_site_nav_menu--isOpen') ? 'true' : 'false'); }, 0); });
	var h = document.querySelector('.tdb-nav');
	if (h) { var f = function () { h.classList.toggle('is-scrolled', window.scrollY > 8); }; f(); window.addEventListener('scroll', f, { passive: true }); }
	var html = document.documentElement, reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	html.classList.add('tdb-js');
	var rtl = (document.body.getAttribute('dir') || html.getAttribute('dir') || '') === 'rtl';

	// Native share (mobile) — shown only where the Web Share API exists
	var ns = document.querySelector('.tdb_share__native');
	if (ns && navigator.share) {
		ns.hidden = false;
		ns.addEventListener('click', function () { navigator.share({ title: ns.getAttribute('data-title') || document.title, url: location.href.split('#')[0] }).catch(function () {}); });
	}

	// Back to top
	var top = document.createElement('button');
	top.type = 'button'; top.className = 'tdb-top'; top.innerHTML = '&uarr;';
	top.setAttribute('aria-label', rtl ? 'العودة إلى الأعلى' : 'Back to top');
	top.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' }); });
	if (document.body.classList.contains('tdb2')) document.body.appendChild(top);
	var onScroll = function () { top.classList.toggle('is-on', window.scrollY > 600); };
	onScroll(); window.addEventListener('scroll', onScroll, { passive: true });

	// News ticker: duplicate the items once so the loop is seamless
	var tl = document.querySelector('.tdb-ticker__list');
	if (tl && !reduce) {
		Array.prototype.slice.call(tl.children).forEach(function (li) { var c = li.cloneNode(true); c.setAttribute('aria-hidden', 'true'); c.querySelectorAll('a').forEach(function (a) { a.tabIndex = -1; }); tl.appendChild(c); });
		tl.style.animationDuration = Math.max(20, tl.children.length * 4) + 's';
	}

	// Counters + reveal on scroll
	var counters = document.querySelectorAll('.tdb-metrics dd[data-count]');
	var reveals = document.querySelectorAll('.tdb-reveal');
	var count = function (el) {
		var raw = el.getAttribute('data-count'), m = raw.match(/^(\D*)(\d[\d,]*)(.*)$/);
		if (!m || reduce) return;
		var end = parseInt(m[2].replace(/,/g, ''), 10), t0 = null, dur = 1200;
		var step = function (t) { if (!t0) t0 = t; var p = Math.min(1, (t - t0) / dur), v = Math.round(end * (1 - Math.pow(1 - p, 3)));
			el.textContent = m[1] + v + m[3]; if (p < 1) requestAnimationFrame(step); };
		requestAnimationFrame(step);
	};
	if ('IntersectionObserver' in window) {
		var io = new IntersectionObserver(function (es) { es.forEach(function (e) { if (!e.isIntersecting) return;
			if (e.target.hasAttribute('data-count')) count(e.target); else e.target.classList.add('is-in'); io.unobserve(e.target); }); }, { rootMargin: '0px 0px -8% 0px' });
		Array.prototype.forEach.call(counters, function (c) { io.observe(c); });
		Array.prototype.forEach.call(reveals, function (r) { io.observe(r); });
	} else {
		Array.prototype.forEach.call(reveals, function (r) { r.classList.add('is-in'); });
	}
})();
