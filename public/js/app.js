/* Agriturismo Leanza La Baita — App JS */
document.addEventListener('DOMContentLoaded', function () {

    // ── AOS init ──────────────────────────────────────────────
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 700,
            easing: 'ease-out-cubic',
            once: true,
            offset: 50,
            disable: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
        });
    }

    // ── Navbar: scroll effect ─────────────────────────────────
    const nav = document.getElementById('mainNav');
    if (nav) {
        const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 60);
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    // ── Navbar: chiudi menu mobile cliccando un link ──────────
    const navbarCollapse = document.getElementById('navbarMain');
    if (navbarCollapse) {
        navbarCollapse.querySelectorAll('.nav-link, .btn-cta-nav').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 992 && navbarCollapse.classList.contains('show')) {
                    const bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse);
                    if (bsCollapse) bsCollapse.hide();
                }
            });
        });

        // Blocca scroll body quando menu aperto
        navbarCollapse.addEventListener('show.bs.collapse', () => {
            document.body.style.overflow = 'hidden';
        });
        navbarCollapse.addEventListener('hidden.bs.collapse', () => {
            document.body.style.overflow = '';
        });
    }

    // ── Back to top ───────────────────────────────────────────
    const btt = document.getElementById('backToTop');
    if (btt) {
        window.addEventListener('scroll', () => {
            btt.classList.toggle('visible', window.scrollY > 400);
        }, { passive: true });
        btt.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }

    // ── Cookie banner ─────────────────────────────────────────
    const cookieBanner = document.getElementById('cookie-banner');
    const cookieBtn    = document.getElementById('cookie-accept');
    if (cookieBanner && !localStorage.getItem('cookieAccepted')) {
        setTimeout(() => { cookieBanner.style.display = 'block'; }, 1500);
    }
    if (cookieBtn) {
        cookieBtn.addEventListener('click', () => {
            localStorage.setItem('cookieAccepted', '1');
            cookieBanner.style.display = 'none';
        });
    }

    // ── Smooth scroll for anchor links ───────────────────────
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                const offset = nav ? nav.offsetHeight + 16 : 80;
                window.scrollTo({
                    top: target.getBoundingClientRect().top + window.scrollY - offset,
                    behavior: 'smooth',
                });
            }
        });
    });

    // ── Gallery lightbox ─────────────────────────────────────
    const lightboxTriggers = document.querySelectorAll('[data-lightbox]');
    if (lightboxTriggers.length) {
        const backdrop = document.createElement('div');
        backdrop.id = 'lightbox-backdrop';
        Object.assign(backdrop.style, {
            display: 'none', position: 'fixed', inset: 0, zIndex: 99999,
            background: 'rgba(0,0,0,.94)', alignItems: 'center',
            justifyContent: 'center', cursor: 'zoom-out',
        });

        const img = document.createElement('img');
        Object.assign(img.style, {
            maxWidth: '92vw', maxHeight: '88vh',
            borderRadius: '8px', boxShadow: '0 0 60px rgba(0,0,0,.6)',
            userSelect: 'none',
        });

        const closeBtn = document.createElement('button');
        closeBtn.innerHTML = '&times;';
        Object.assign(closeBtn.style, {
            position: 'absolute', top: '1.2rem', right: '1.5rem',
            background: 'none', border: 'none', color: '#fff',
            fontSize: '2.5rem', lineHeight: 1, cursor: 'pointer',
            opacity: '.7', padding: '.25rem .5rem',
        });
        closeBtn.setAttribute('aria-label', 'Chiudi');

        backdrop.appendChild(img);
        backdrop.appendChild(closeBtn);
        document.body.appendChild(backdrop);

        const openLightbox = (src) => {
            img.src = src;
            backdrop.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        };
        const closeLightbox = () => {
            backdrop.style.display = 'none';
            document.body.style.overflow = '';
        };

        lightboxTriggers.forEach(trigger => {
            trigger.addEventListener('click', () => openLightbox(trigger.dataset.lightbox));
        });
        closeBtn.addEventListener('click', closeLightbox);
        backdrop.addEventListener('click', e => { if (e.target === backdrop) closeLightbox(); });
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && backdrop.style.display === 'flex') closeLightbox();
        });
    }

    // ── Counter animation ─────────────────────────────────────
    const counters = document.querySelectorAll('.count-up');
    if (counters.length) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const el     = entry.target;
                const target = parseInt(el.dataset.target, 10);
                const step   = target / (1800 / 16);
                let current  = 0;
                const tick   = () => {
                    current = Math.min(current + step, target);
                    el.textContent = Math.floor(current) + (el.dataset.suffix || '');
                    if (current < target) requestAnimationFrame(tick);
                };
                tick();
                observer.unobserve(el);
            });
        }, { threshold: 0.5 });
        counters.forEach(c => observer.observe(c));
    }

    // ── Gallery filter (pagina galleria) ─────────────────────
    document.querySelectorAll('.gallery-filter-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.gallery-filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const filter = this.dataset.filter;
            document.querySelectorAll('.gallery-masonry-item').forEach(item => {
                item.style.display = (filter === 'all' || item.dataset.category === filter)
                    ? 'block' : 'none';
            });
        });
    });

});
