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
// import Chart from 'chart.js/auto';,
// import { getRelativePosition } from 'chart.js/helpers';
import { Chart, ChartData, ChartOptions, registerables } from 'chart.js';

// Chart.js komponensek regisztrálása
Chart.register(...registerables);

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

type DiagramPayload = {
    labels: string[];
    revenues: number[];
    quantities: number[];
};

function readDiagramPayload(): DiagramPayload | null {
    const el = document.getElementById('diagram-payload');
    if (!el) return null;
    try {
        return JSON.parse(el.textContent || '{}') as DiagramPayload;
    } catch {
        console.warn('Invalid diagram payload JSON');
        return null;
    }
}

const fmtHU = (n: number) => new Intl.NumberFormat('hu-HU').format(n);

function initChartJs(): void {
    const payload = readDiagramPayload();
    const canvas = document.getElementById('revenueChart') as HTMLCanvasElement | null;

    if (!payload || !canvas) return; // nincs diagram ezen az oldalon

    const data: ChartData<'bar' | 'line'> = {
        labels: payload.labels,
        datasets: [
            {
                type: 'bar',
                label: 'Bevétel (Ft)',
                data: payload.revenues,
                backgroundColor: '#69b3a2',
                borderWidth: 0,
                yAxisID: 'y',
            },
            {
                type: 'line',
                label: 'Mennyiség',
                data: payload.quantities,
                borderColor: '#4c78a8',
                backgroundColor: '#4c78a8',
                borderWidth: 2,
                tension: 0.25,
                fill: false,
                yAxisID: 'y1',
            },
        ],
    };

    const options: ChartOptions<'bar' | 'line'> = {
        responsive: true,
        maintainAspectRatio: false,
        aspectRatio: 2,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: { display: false },
            title: { display: true, text: 'Legtöbb termék – Bevétel & mennyiség' },
            tooltip: {
                callbacks: {
                    label: (ctx) =>
                        ctx.datasetIndex === 0
                            ? ` Bevétel: ${fmtHU(Number(ctx.parsed.y))} Ft`
                            : ` Mennyiség: ${fmtHU(Number(ctx.parsed.y))}`,
                },
            },
        },
        scales: {
            x: { ticks: { maxRotation: 45, minRotation: 0 } },
            y: {
                position: 'left',
                title: { display: true, text: 'Bevétel (Ft)' },
                ticks: { callback: v => fmtHU(Number(v)) },
                grid: { drawOnChartArea: true },
            },
            y1: {
                position: 'right',
                title: { display: true, text: `Mennyiség` },
                ticks: { callback: v => fmtHU(Number(v)) },
                grid: { drawOnChartArea: false },
            },
        },
    };

    new Chart(canvas, { type: 'bar', data, options });
}

// Initializálás
document.addEventListener('DOMContentLoaded', () => {
    initSwiper();
    initJarallax();
    initChocolat();
    initChartJs();
});
