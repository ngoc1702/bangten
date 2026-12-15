/* Banner trang chủ: slide, nút trước/sau, chấm điều hướng, tự chuyển sau 5 giây. */
(function () {
	'use strict';
	function init(hero) {
		var track = hero.querySelector('.home-hero__slider');
		var slides = hero.querySelectorAll('.home-hero__slide');
		if (!track || slides.length < 2) { return; }
		var prev = hero.querySelector('.home-hero__nav--prev');
		var next = hero.querySelector('.home-hero__nav--next');
		var dotsWrap = hero.querySelector('.home-hero__dots');
		var index = 0, timer = null, count = slides.length;
		var dots = [];

		for (var i = 0; i < count; i++) {
			(function (n) {
				var b = document.createElement('button');
				b.type = 'button';
				b.className = 'home-hero__dot';
				b.setAttribute('aria-label', 'Chuyển tới banner ' + (n + 1));
				b.addEventListener('click', function () { go(n, true); });
				dotsWrap.appendChild(b);
				dots.push(b);
			})(i);
		}

		function go(n, user) {
			index = (n + count) % count;
			track.style.transform = 'translateX(' + (-100 * index) + '%)';
			dots.forEach(function (d, k) { d.classList.toggle('is-active', k === index); });
			if (user) { restart(); }
		}
		function restart() {
			clearInterval(timer);
			if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }
			timer = setInterval(function () { go(index + 1); }, 5000);
		}
		if (prev) { prev.addEventListener('click', function () { go(index - 1, true); }); }
		if (next) { next.addEventListener('click', function () { go(index + 1, true); }); }
		hero.addEventListener('mouseenter', function () { clearInterval(timer); });
		hero.addEventListener('mouseleave', restart);

		var startX = null;
		hero.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
		hero.addEventListener('touchend', function (e) {
			if (startX === null) { return; }
			var dx = e.changedTouches[0].clientX - startX;
			if (Math.abs(dx) > 40) { go(index + (dx < 0 ? 1 : -1), true); }
			startX = null;
		});

		hero.classList.add('is-ready');
		go(0);
		restart();
	}
	document.addEventListener('DOMContentLoaded', function () {
		document.querySelectorAll('.home-hero').forEach(init);
	});
})();
