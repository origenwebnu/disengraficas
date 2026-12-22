(function () {
    const header = document.getElementById('site-header');
    if (header) {
        const onScroll = () => {
            const stuck = window.scrollY > 8;
            header.classList.toggle('is-stuck', stuck);
            document.body.classList.toggle('has-stuck-header', stuck);
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    const searchToggle = document.getElementById('search-toggle');
    const searchFlyout = document.getElementById('search-flyout');
    if (searchToggle && searchFlyout) {
        const input = searchFlyout.querySelector('input');
        const close = () => {
            searchFlyout.classList.add('hidden');
            searchToggle.setAttribute('aria-expanded', 'false');
        };
        searchToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            searchFlyout.classList.toggle('hidden');
            const isOpen = !searchFlyout.classList.contains('hidden');
            searchToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            if (isOpen) input?.focus();
        });
        document.addEventListener('click', (e) => {
            if (!searchFlyout.classList.contains('hidden') && !searchFlyout.contains(e.target) && e.target !== searchToggle) {
                close();
            }
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') close();
        });
    }

    const navToggle = document.getElementById('nav-mobile-toggle');
    const navPanel = document.getElementById('nav-mobile');
    navToggle?.addEventListener('click', () => {
        navPanel?.classList.toggle('hidden');
    });

    const slides = document.querySelectorAll('.home-hero__slide');
    const dots = document.querySelectorAll('.home-hero__dot');
    if (slides.length > 1) {
        let index = 0;
        let timer;
        const show = (i) => {
            index = (i + slides.length) % slides.length;
            slides.forEach((el, n) => el.classList.toggle('is-active', n === index));
            dots.forEach((el, n) => el.classList.toggle('is-active', n === index));
        };
        const next = () => show(index + 1);
        const restart = () => {
            clearInterval(timer);
            timer = setInterval(next, 6000);
        };
        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                show(Number(dot.dataset.goto));
                restart();
            });
        });
        restart();
    }

    document.querySelectorAll('[data-carousel]').forEach((root) => {
        const track = root.querySelector('[data-carousel-track]');
        const pages = track?.children.length ?? 0;
        if (!track || pages <= 1) {
            root.querySelectorAll('[data-carousel-prev],[data-carousel-next]').forEach((b) => b.classList.add('hidden'));
            return;
        }
        let page = 0;
        const update = () => {
            track.style.transform = `translateX(-${page * 100}%)`;
        };
        root.querySelector('[data-carousel-prev]')?.addEventListener('click', () => {
            page = (page - 1 + pages) % pages;
            update();
        });
        root.querySelector('[data-carousel-next]')?.addEventListener('click', () => {
            page = (page + 1) % pages;
            update();
        });
    });
})();