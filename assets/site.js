document.addEventListener('DOMContentLoaded', function () {
	const toggle = document.querySelector('.nav-toggle');
	const nav = document.querySelector('.main-nav');

	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			const open = nav.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});

		nav.querySelectorAll('a').forEach(function (link) {
			link.addEventListener('click', function () {
				nav.classList.remove('is-open');
				toggle.setAttribute('aria-expanded', 'false');
			});
		});
	}

	document.querySelectorAll('[data-carousel]').forEach(function (carousel) {
		const slides = Array.from(carousel.querySelectorAll('.hero__slide'));
		const indicators = Array.from(carousel.querySelectorAll('[data-carousel-slide]'));

		if (slides.length < 2) {
			return;
		}

		let activeIndex = 0;
		let timer = null;
		let hovered = false;
		let focused = false;
		let paused = false;
		const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

		function showSlide(index) {
			activeIndex = (index + slides.length) % slides.length;
			slides.forEach(function (slide, slideIndex) {
				const active = slideIndex === activeIndex;
				slide.classList.toggle('is-active', active);
				slide.setAttribute('aria-hidden', active ? 'false' : 'true');
			});
			indicators.forEach(function (indicator, indicatorIndex) {
				const active = indicatorIndex === activeIndex;
				indicator.classList.toggle('is-active', active);
				indicator.setAttribute('aria-current', active ? 'true' : 'false');
			});
		}

		function stopAutoplay() {
			if (timer !== null) {
				window.clearInterval(timer);
				timer = null;
			}
		}

		function startAutoplay() {
			if (reducedMotion || paused || hovered || focused || document.hidden || timer !== null) {
				return;
			}
			timer = window.setInterval(function () {
				showSlide(activeIndex + 1);
			}, 5000);
		}

		indicators.forEach(function (indicator, index) {
			indicator.addEventListener('click', function () {
				showSlide(index);
			});
		});

		carousel.addEventListener('mouseenter', function () {
			hovered = true;
			stopAutoplay();
		});
		carousel.addEventListener('mouseleave', function () {
			hovered = false;
			startAutoplay();
		});
		carousel.addEventListener('focusin', function () {
			focused = true;
			stopAutoplay();
		});
		carousel.addEventListener('focusout', function () {
			window.setTimeout(function () {
				focused = carousel.contains(document.activeElement);
				if (focused) {
					stopAutoplay();
				} else {
					startAutoplay();
				}
			}, 0);
		});
		document.addEventListener('visibilitychange', function () {
			if (document.hidden) {
				stopAutoplay();
			} else {
				startAutoplay();
			}
		});

		startAutoplay();
	});
});
