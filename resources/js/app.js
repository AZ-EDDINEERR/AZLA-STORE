const menuToggle = document.querySelector('.menu-toggle');
const nav = document.querySelector('.public-nav');

menuToggle?.addEventListener('click', () => nav?.classList.toggle('open'));
menuToggle?.addEventListener('click', () => {
    const open = nav?.classList.contains('open') ?? false;
    menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
});
nav?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => nav.classList.remove('open'));
});

document.querySelectorAll('.filter').forEach((button) => {
    button.addEventListener('click', () => {
        document.querySelectorAll('.filter').forEach((item) => item.classList.remove('active'));
        button.classList.add('active');
        const category = button.dataset.category;
        document.querySelectorAll('#vetements .product-card').forEach((card) => {
            card.style.display = category === 'Tous' || card.dataset.category === category ? '' : 'none';
        });

    });
});

const heroSlides = Array.from(document.querySelectorAll('.hero-slide'));
let heroIndex = 0;
let heroTimer;

function showHeroSlide(index) {
    if (!heroSlides.length) return;
    heroIndex = (index + heroSlides.length) % heroSlides.length;
    heroSlides.forEach((slide, index) => slide.classList.toggle('active', index === heroIndex));
}

function startHeroTimer() {
    window.clearInterval(heroTimer);
    if (heroSlides.length > 1) {
        heroTimer = window.setInterval(() => showHeroSlide(heroIndex + 1), 4500);
    }
}

document.querySelector('.hero-prev')?.addEventListener('click', () => {
    showHeroSlide(heroIndex - 1);
    startHeroTimer();
});
document.querySelector('.hero-next')?.addEventListener('click', () => {
    showHeroSlide(heroIndex + 1);
    startHeroTimer();
});

showHeroSlide(0);
startHeroTimer();

const hero = document.querySelector('.hero');
let heroTouchStart = null;
hero?.addEventListener('touchstart', (event) => {
    heroTouchStart = event.changedTouches[0].clientX;
}, { passive: true });
hero?.addEventListener('touchend', (event) => {
    if (heroTouchStart === null) return;
    const distance = event.changedTouches[0].clientX - heroTouchStart;
    if (Math.abs(distance) > 50) {
        showHeroSlide(heroIndex + (distance < 0 ? 1 : -1));
        startHeroTimer();
    }
    heroTouchStart = null;
}, { passive: true });

const productScroll = document.querySelector('.product-scroll');
document.querySelector('.product-prev')?.addEventListener('click', () => {
    productScroll?.scrollBy({ left: -280, behavior: 'smooth' });
});
document.querySelector('.product-next')?.addEventListener('click', () => {
    productScroll?.scrollBy({ left: 280, behavior: 'smooth' });
});

if (productScroll) {
    let productTimer = window.setInterval(() => {
        const reachedEnd = productScroll.scrollLeft + productScroll.clientWidth >= productScroll.scrollWidth - 2;
        productScroll.scrollTo({ left: reachedEnd ? 0 : productScroll.scrollLeft + 280, behavior: 'smooth' });
    }, 3500);
    productScroll.addEventListener('pointerdown', () => window.clearInterval(productTimer));
}
