/* Đối tác: chuyển slide bằng thanh bên dưới, tự chuyển sau 5 giây. */
(function () {
	'use strict';
	document.addEventListener('DOMContentLoaded', function () {
		document.querySelectorAll('.home-partners__slider').forEach(function (root) {
			var track = root.querySelector('.home-partners__track');
			var pages = root.querySelectorAll('.home-partners__page');
			var bars = root.querySelector('.home-partners__bars');
			if (!track || pages.length < 2 || !bars) { return; }
			var index = 0, timer = null, btns = [];
			pages.forEach(function (_, n) {
				var b = document.createElement('button');
				b.type = 'button';
				b.className = 'home-partners__bar';
				b.setAttribute('aria-label', 'Slide ' + (n + 1));
				b.addEventListener('click', function () { go(n); restart(); });
				bars.appendChild(b);
				btns.push(b);
			});
			function go(n) {
				index = (n + pages.length) % pages.length;
				track.style.transform = 'translateX(' + (-100 * index) + '%)';
				btns.forEach(function (b, k) { b.classList.toggle('is-active', k === index); });
			}
			function restart() {
				clearInterval(timer);
				if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }
				timer = setInterval(function () { go(index + 1); }, 5000);
			}
			root.addEventListener('mouseenter', function () { clearInterval(timer); });
			root.addEventListener('mouseleave', restart);
			go(0);
			restart();
		});
	});
})();
