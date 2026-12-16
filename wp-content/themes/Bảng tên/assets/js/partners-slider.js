/* Đối tác: chuyển slide bằng thanh bên dưới, tự chuyển sau 5 giây.
   Desktop 12 logo/slide (6×2); mobile 6 logo/slide (3×2) để không bị dài. */
(function () {
	'use strict';
	document.addEventListener('DOMContentLoaded', function () {
		var mq = window.matchMedia('(max-width: 767px)');

		document.querySelectorAll('.home-partners__slider').forEach(function (root) {
			var track = root.querySelector('.home-partners__track');
			var bars = root.querySelector('.home-partners__bars');
			if (!track) { return; }
			var items = Array.prototype.slice.call(track.querySelectorAll('.home-partners__item'));
			if (!items.length) { return; }
			if (!bars) {
				bars = document.createElement('div');
				bars.className = 'home-partners__bars';
				bars.setAttribute('aria-label', 'Chuyển slide đối tác');
				root.appendChild(bars);
			}
			var index = 0, timer = null, btns = [], pages = [];

			function build() {
				var perPage = mq.matches ? 6 : 12;
				clearInterval(timer);
				track.innerHTML = '';
				bars.innerHTML = '';
				btns = [];
				pages = [];
				for (var i = 0; i < items.length; i += perPage) {
					var ul = document.createElement('ul');
					ul.className = 'home-partners__page';
					ul.setAttribute('role', 'list');
					items.slice(i, i + perPage).forEach(function (li) { ul.appendChild(li); });
					track.appendChild(ul);
					pages.push(ul);
				}
				bars.hidden = pages.length < 2;
				pages.forEach(function (_, n) {
					var b = document.createElement('button');
					b.type = 'button';
					b.className = 'home-partners__bar';
					b.setAttribute('aria-label', 'Slide ' + (n + 1));
					b.addEventListener('click', function () { go(n); restart(); });
					bars.appendChild(b);
					btns.push(b);
				});
				go(0);
				restart();
			}
			function go(n) {
				index = (n + pages.length) % pages.length;
				track.style.transform = 'translateX(' + (-100 * index) + '%)';
				btns.forEach(function (b, k) { b.classList.toggle('is-active', k === index); });
			}
			function restart() {
				clearInterval(timer);
				if (pages.length < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }
				timer = setInterval(function () { go(index + 1); }, 5000);
			}
			root.addEventListener('mouseenter', function () { clearInterval(timer); });
			root.addEventListener('mouseleave', restart);
			if (mq.addEventListener) { mq.addEventListener('change', build); }
			build();
		});
	});
})();
