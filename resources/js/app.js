import 'bootstrap';
// Swiper 9+ modulárisan:
import Swiper from 'swiper';
import { Navigation, Pagination, Thumbs, EffectFade } from 'swiper/modules';
// Chocolat lightbox
import Chocolat from 'chocolat';
// Jarallax
import { jarallax } from 'jarallax';
// Chart.js: https://www.chartjs.org/docs/latest/getting-started/integration.html
import Chart from 'chart.js/auto';
import { getRelativePosition } from 'chart.js/helpers';

// Utils
const $$ = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));

// Chocolat
function initChocolat() {
	const links = document.querySelectorAll('.image-link');
	if (links.length) {
		Chocolat(links, {
			imageSize: 'contain',
			loop: true,
		});
	}
}

// Swiper
function initSwiper() {
	// Swiper modulok engedélyezése
	Swiper.use([Navigation, Pagination, Thumbs, EffectFade]);

	// Fő slider
	if (document.querySelector('.main-swiper')) {
		new Swiper('.main-swiper', {
			speed: 500,
			pagination: { el: '.swiper-pagination', clickable: true },
		});
	}

	// Kategória carousel
	if (document.querySelector('.category-carousel')) {
		new Swiper('.category-carousel', {
			slidesPerView: 8,
			spaceBetween: 30,
			speed: 500,
			navigation: {
				nextEl: '.category-carousel-next',
				prevEl: '.category-carousel-prev',
			},
			breakpoints: {
				0: { slidesPerView: 2 },
				768: { slidesPerView: 3 },
				991: { slidesPerView: 5 },
				1500: { slidesPerView: 8 },
			},
		});
	}

	// Több products-carousel példány
	$$('.products-carousel').forEach((wrap) => {
		// a wrap-en belül keressük az elemeket, nem ID-re támaszkodunk
		const container = wrap.querySelector('.swiper');
		const nextBtn = wrap.querySelector('.products-carousel-next');
		const prevBtn = wrap.querySelector('.products-carousel-prev');

		if (container) {
			new Swiper(container, {
				slidesPerView: 5,
				spaceBetween: 30,
				speed: 500,
				navigation: nextBtn && prevBtn ? { nextEl: nextBtn, prevEl: prevBtn } : {},
				breakpoints: {
					0: { slidesPerView: 1 },
					768: { slidesPerView: 3 },
					991: { slidesPerView: 4 },
					1500: { slidesPerView: 5 },
				},
			});
		}
	});

	// Termék oldal: thumb + large
	const thumbsEl = document.querySelector('.product-thumbnail-slider');
	const largeEl = document.querySelector('.product-large-slider');

	if (thumbsEl && largeEl) {
		const thumbSlider = new Swiper(thumbsEl, {
			slidesPerView: 5,
			spaceBetween: 20,
			direction: window.innerWidth >= 992 ? 'vertical' : 'horizontal',
			on: {
				resize(swiper) {
					swiper.changeDirection(window.innerWidth >= 992 ? 'vertical' : 'horizontal');
				},
			},
		});

		new Swiper(largeEl, {
			slidesPerView: 1,
			spaceBetween: 0,
			effect: 'fade',
			thumbs: { swiper: thumbSlider },
			pagination: { el: '.swiper-pagination', clickable: true },
		});
	}
}

// Mennyiség (qty) spinner — jQuery nélkül, id helyett data-atribútum
// HTML minta:
// <div class="product-qty" data-qty>
//   <button type="button" class="quantity-left-minus" data-qty-minus>-</button>
//   <input type="number" min="0" step="1" value="1" data-qty-input>
//   <button type="button" class="quantity-right-plus" data-qty-plus>+</button>
// </div>
/* function initProductQty() {
	$$('.product-qty[data-qty]').forEach((wrap) => {
		const input = wrap.querySelector('[data-qty-input]');
		const plus = wrap.querySelector('[data-qty-plus]');
		const minus = wrap.querySelector('[data-qty-minus]');
		if (!input) return;

		const parse = () => parseInt(input.value || '0', 10) || 0;

		plus?.addEventListener('click', (e) => {
			e.preventDefault();
			input.value = String(parse() + 1);
			input.dispatchEvent(new Event('change', { bubbles: true }));
		});

		minus?.addEventListener('click', (e) => {
			e.preventDefault();
			const next = Math.max(0, parse() - 1);
			input.value = String(next);
			input.dispatchEvent(new Event('change', { bubbles: true }));
		});
	});
} */

// Jarallax
function initJarallax() {
	const j1 = document.querySelectorAll('.jarallax');
	const j2 = document.querySelectorAll('.jarallax-keep-img');

	if (j1.length) jarallax(j1);
	if (j2.length) jarallax(j2, { keepImg: true });
}

// Chart.js
function initChartJs() {
    // TODO
}

// Initializálás
document.addEventListener('DOMContentLoaded', () => {
	initSwiper();
	// initProductQty();
	initJarallax();
	initChocolat();
    // Custom
    initChartJs();
});
