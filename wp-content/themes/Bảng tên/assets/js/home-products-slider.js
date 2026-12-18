/* Sản phẩm theo danh mục (trang chủ, mobile): mỗi trang 2x2 xếp theo hàng ngang (1 2 / 3 4), cuộn ngang, chấm đồng bộ. */
(function () {
	'use strict';
	var PER_PAGE = 4;
	document.addEventListener('DOMContentLoaded', function () {
		var mq = window.matchMedia('(max-width: 640px)');

		document.querySelectorAll('.home-products__slider').forEach(function (root) {
			var grid = root.querySelector('.product-grid');
			if (!grid) { return; }
			var cards = Array.prototype.slice.call(grid.children).filter(function (el) {
				return !el.classList.contains('is-placeholder');
			});
			var dots = document.createElement('div');
			dots.className = 'home-products__dots';
			dots.setAttribute('aria-label', 'Chuyển trang sản phẩm');
			root.appendChild(dots);
			var btns = [], pages = [];

			function build() {
				// Trả thẻ về lưới gốc trước khi chia lại trang.
				var holder = grid.querySelector(".is-placeholder");
				cards.forEach(function (c) { grid.insertBefore(c, holder); });
				pages.forEach(function (p) { p.remove(); });
				pages = []; btns = [];
				dots.innerHTML = '';
				grid.classList.toggle('is-paged', mq.matches);
				if (!mq.matches) { dots.hidden = true; return; }
				for (var i = 0; i < cards.length; i += PER_PAGE) {
					var page = document.createElement('div');
					page.className = 'home-products__page';
					cards.slice(i, i + PER_PAGE).forEach(function (c) { page.appendChild(c); });
					grid.appendChild(page);
					pages.push(page);
				}
				dots.hidden = pages.length < 2;
				pages.forEach(function (_, k) {
					var b = document.createElement('button');
					b.type = 'button';
					b.className = 'home-products__dot';
					b.setAttribute('aria-label', 'Trang ' + (k + 1));
					b.addEventListener('click', function () { grid.scrollTo({ left: k * grid.clientWidth, behavior: 'smooth' }); });
					dots.appendChild(b);
					btns.push(b);
				});
				grid.scrollLeft = 0;
				sync();
			}
			function sync() {
				var w = grid.clientWidth, idx = w ? Math.round(grid.scrollLeft / w) : 0;
				btns.forEach(function (b, k) { b.classList.toggle('is-active', k === idx); });
			}
			grid.addEventListener('scroll', function () { window.requestAnimationFrame(sync); }, { passive: true });
			if (mq.addEventListener) { mq.addEventListener('change', build); }
			build();
		});
	});
})();
