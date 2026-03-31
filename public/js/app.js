/* Agriturismo Leanza La Baita — App JS */
document.addEventListener('DOMContentLoaded', function () {

    // AOS init
    if (typeof AOS !== 'undefined') {
        AOS.init({ duration: 700, easing: 'ease-out-cubic', once: true, offset: 60 });
    }

    // Navbar scroll behavior
    const nav = document.getElementById('mainNav');
    if (nav) {
        const onScroll = () => {
            nav.classList.toggle('scrolled', window.scrollY > 60);
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    // Back to top
    const btt = document.getElementById('backToTop');
    if (btt) {
        window.addEventListener('scroll', () => {
            btt.classList.toggle('visible', window.scrollY > 400);
        }, { passive: true });
        btt.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }

    // Cookie banner
    const cookieBanner = document.getElementById('cookie-banner');
    const cookieBtn    = document.getElementById('cookie-accept');
    if (cookieBanner && !localStorage.getItem('cookieAccepted')) {
        setTimeout(() => { cookieBanner.style.display = 'block'; }, 1200);
    }
    if (cookieBtn) {
        cookieBtn.addEventListener('click', () => {
            localStorage.setItem('cookieAccepted', '1');
            cookieBanner.style.display = 'none';
        });
    }

    // Smooth link scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // Gallery lightbox (simple implementation)
    const lightboxTriggers = document.querySelectorAll('[data-lightbox]');
    if (lightboxTriggers.length) {
        const backdrop = document.createElement('div');
        backdrop.id = 'lightbox-backdrop';
        backdrop.style.cssText = `
            display:none;position:fixed;inset:0;z-index:99999;
            background:rgba(0,0,0,.92);align-items:center;justify-content:center;
            cursor:zoom-out;
        `;
        const img = document.createElement('img');
        img.style.cssText = 'max-width:92vw;max-height:88vh;border-radius:8px;box-shadow:0 0 60px rgba(0,0,0,.6);';
        backdrop.appendChild(img);
        document.body.appendChild(backdrop);

        lightboxTriggers.forEach(trigger => {
            trigger.addEventListener('click', () => {
                img.src = trigger.dataset.lightbox;
                backdrop.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            });
        });
        backdrop.addEventListener('click', () => {
            backdrop.style.display = 'none';
            document.body.style.overflow = '';
        });
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && backdrop.style.display === 'flex') {
                backdrop.style.display = 'none';
                document.body.style.overflow = '';
            }
        });
    }

    // Counter animation for hero stats
    const counters = document.querySelectorAll('.count-up');
    const observeCounters = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                const target = parseInt(el.dataset.target, 10);
                const duration = 1800;
                const step = target / (duration / 16);
                let current = 0;
                const update = () => {
                    current = Math.min(current + step, target);
                    el.textContent = Math.floor(current) + (el.dataset.suffix || '');
                    if (current < target) requestAnimationFrame(update);
                };
                update();
                observeCounters.unobserve(el);
            }
        });
    }, { threshold: 0.5 });
    counters.forEach(c => observeCounters.observe(c));
});
