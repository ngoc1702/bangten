/* Quy trình: khi cuộn tới section, đường cong xanh tự chạy một lần qua các bước. */
(function () {
	'use strict';
	var DURATION = 3200; // ms

	document.addEventListener('DOMContentLoaded', function () {
		var section = document.querySelector('.home-process');
		if (!section) { return; }
		var path = section.querySelector('.home-process__path');
		var steps = Array.prototype.slice.call(section.querySelectorAll('.home-process__step'));
		if (!path || !path.getTotalLength) { return; }
		if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || window.innerWidth <= 900 || !('IntersectionObserver' in window)) { return; }

		var total = path.getTotalLength();
		// Vị trí của từng chấm dọc đường cong (tỉ lệ 0..1).
		var marks = steps.map(function (li) {
			var x = parseFloat(li.style.getPropertyValue('--x')) / 100 * 1170;
			var y = parseFloat(li.style.getPropertyValue('--y')) / 100 * 640;
			var best = 0, bestD = Infinity;
			for (var l = 0; l <= total; l += total / 300) {
				var p = path.getPointAtLength(l);
				var d = (p.x - x) * (p.x - x) + (p.y - y) * (p.y - y);
				if (d < bestD) { bestD = d; best = l; }
			}
			return best / total;
		});

		path.style.strokeDasharray = total;
		path.style.strokeDashoffset = total;
		section.classList.add('is-scroll-draw');

		function render(progress) {
			path.style.strokeDashoffset = total * (1 - progress);
			steps.forEach(function (li, i) {
				li.classList.toggle('is-reached', progress >= marks[i] - 0.02);
			});
		}
		render(0);

		function play() {
			var t0 = null;
			function frame(now) {
				if (t0 === null) { t0 = now; }
				var t = Math.min(1, (now - t0) / DURATION);
				var eased = t < 0.5 ? 2 * t * t : 1 - Math.pow(-2 * t + 2, 2) / 2; // easeInOutQuad
				render(eased);
				if (t < 1) { requestAnimationFrame(frame); }
			}
			requestAnimationFrame(frame);
		}

		var io = new IntersectionObserver(function (entries) {
			if (entries.some(function (e) { return e.isIntersecting; })) {
				io.disconnect();
				play();
			}
		}, { threshold: 0.35 });
		io.observe(section);
	});
})();
