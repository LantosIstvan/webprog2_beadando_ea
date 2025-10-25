import 'bootstrap';
// Swiper 9+ modulárisan:
import Swiper from 'swiper';
import type { SwiperOptions } from 'swiper/types';
import { Navigation, Pagination, Thumbs, EffectFade } from 'swiper/modules';
// Chocolat lightbox
import Chocolat from 'chocolat';
// Jarallax
import { jarallax } from 'jarallax';
// Chart.js: https://www.chartjs.org/docs/latest/getting-started/integration.html
import Chart from 'chart.js/auto';
import { getRelativePosition } from 'chart.js/helpers';

// Utils
const $$ = (sel: string, ctx: Document | Element = document): HTMLElement[] =>
    Array.from(ctx.querySelectorAll(sel));

// Chocolat
function initChocolat(): void {
    const links = document.querySelectorAll('.image-link');
    if (links.length) {
        Chocolat(links, {
            imageSize: 'contain',
            loop: true,
        });
    }
}

// Swiper
function initSwiper(): void {
    // Fő slider
    const mainSwiperEl = document.querySelector('.main-swiper') as HTMLElement;
    if (mainSwiperEl) {
        new Swiper(mainSwiperEl, {
            modules: [Pagination],
            speed: 500,
            pagination: { el: '.swiper-pagination', clickable: true },
        });
    }

    // Kategória carousel
    const categoryCarouselEl = document.querySelector('.category-carousel') as HTMLElement;
    if (categoryCarouselEl) {
        new Swiper(categoryCarouselEl, {
            modules: [Navigation],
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
        const container = wrap.querySelector('.swiper') as HTMLElement;
        const nextBtn = wrap.querySelector('.products-carousel-next') as HTMLElement;
        const prevBtn = wrap.querySelector('.products-carousel-prev') as HTMLElement;

        if (container) {
            new Swiper(container, {
                modules: [Navigation],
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
    const thumbsEl = document.querySelector('.product-thumbnail-slider') as HTMLElement;
    const largeEl = document.querySelector('.product-large-slider') as HTMLElement;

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
            modules: [Thumbs, EffectFade, Pagination],
            slidesPerView: 1,
            spaceBetween: 0,
            effect: 'fade',
            thumbs: { swiper: thumbSlider },
            pagination: { el: '.swiper-pagination', clickable: true },
        });
    }
}

// Jarallax
function initJarallax(): void {
    const j1 = document.querySelectorAll('.jarallax');
    const j2 = document.querySelectorAll('.jarallax-keep-img');

    if (j1.length) jarallax(j1);
    if (j2.length) jarallax(j2, { keepImg: true });
}

// Chart.js
function initChartJs(): void {
    // TODO
}

// Initializálás
document.addEventListener('DOMContentLoaded', () => {
    initSwiper();
    initJarallax();
    initChocolat();
    initChartJs();
});
