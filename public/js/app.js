(() => {
    const drawer = document.querySelector('#site-drawer');
    const backdrop = document.querySelector('[data-drawer-backdrop]');
    const drawerToggle = document.querySelector('[data-drawer-toggle]');
    let lastDrawerFocus = null;

    function setDrawerOpen(open) {
        if (!drawer || !backdrop || !drawerToggle) return;

        drawer.hidden = false;
        backdrop.hidden = false;
        drawer.classList.toggle('is-open', open);
        backdrop.classList.toggle('is-visible', open);
        drawerToggle.setAttribute('aria-expanded', String(open));
        drawer.setAttribute('aria-hidden', String(!open));
        drawer.inert = !open;
        document.body.classList.toggle('drawer-open', open);

        if (open) {
            lastDrawerFocus = document.activeElement;
            drawer.querySelector('a, button')?.focus();
        } else {
            drawerToggle.focus();
            if (lastDrawerFocus instanceof HTMLElement) lastDrawerFocus.focus();
        }
    }

    drawerToggle?.addEventListener('click', () => setDrawerOpen(true));
    document.querySelector('[data-drawer-close]')?.addEventListener('click', () => setDrawerOpen(false));
    backdrop?.addEventListener('click', () => setDrawerOpen(false));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && drawer?.classList.contains('is-open')) {
            setDrawerOpen(false);
        }
    });

    document.querySelectorAll('[data-auth-tab]').forEach((tab) => {
        tab.addEventListener('click', () => {
            const activeTab = tab.dataset.authTab;

            document.querySelectorAll('[data-auth-tab][role="tab"]').forEach((button) => {
                button.setAttribute('aria-selected', String(button.dataset.authTab === activeTab));
            });
            document.querySelectorAll('[data-auth-panel]').forEach((panel) => {
                panel.hidden = panel.dataset.authPanel !== activeTab;
            });

            const target = document.querySelector(`#auth-panel-${activeTab === 'masuk' ? 'login' : 'register'}`);
            target?.querySelector('input:not([type="checkbox"])')?.focus();
        });
    });

    const heroTrack = document.querySelector('[data-hero-track]');

    if (heroTrack) {
        const slides = [...heroTrack.querySelectorAll('.hero-slide')];
        const dots = [...document.querySelectorAll('[data-hero-dot]')];
        const hero = heroTrack.closest('.hero-carousel');
        let currentSlide = 0;
        let timer;

        function showSlide(index) {
            currentSlide = (index + slides.length) % slides.length;
            heroTrack.style.transform = `translateX(-${currentSlide * 100}%)`;
            dots.forEach((dot, dotIndex) => {
                dot.classList.toggle('is-active', dotIndex === currentSlide);
                dot.setAttribute('aria-pressed', String(dotIndex === currentSlide));
            });
        }

        function stopRotation() {
            window.clearInterval(timer);
        }

        function startRotation() {
            stopRotation();

            if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                timer = window.setInterval(() => showSlide(currentSlide + 1), 7000);
            }
        }

        document.querySelector('[data-hero-prev]')?.addEventListener('click', () => {
            showSlide(currentSlide - 1);
            startRotation();
        });
        document.querySelector('[data-hero-next]')?.addEventListener('click', () => {
            showSlide(currentSlide + 1);
            startRotation();
        });
        dots.forEach((dot) => dot.addEventListener('click', () => {
            showSlide(Number(dot.dataset.heroDot));
            startRotation();
        }));
        hero?.addEventListener('mouseenter', stopRotation);
        hero?.addEventListener('mouseleave', startRotation);
        hero?.addEventListener('focusin', stopRotation);
        hero?.addEventListener('focusout', startRotation);
        showSlide(0);
        startRotation();
    }

    const categoryFilters = [...document.querySelectorAll('[data-category-filter]')];
    const menuCards = [...document.querySelectorAll('[data-menu-card]')];

    categoryFilters.forEach((filter) => {
        filter.addEventListener('click', () => {
            categoryFilters.forEach((button) => button.classList.toggle('is-active', button === filter));
            menuCards.forEach((card) => {
                card.hidden = filter.dataset.categoryFilter !== 'semua'
                    && card.dataset.category !== filter.dataset.categoryFilter;
            });
        });
    });

    document.querySelectorAll('[data-copy-code]').forEach((button) => {
        button.addEventListener('click', async () => {
            const code = button.dataset.copyCode;

            try {
                await navigator.clipboard.writeText(code);
                button.querySelector('[data-copy-label]')?.replaceChildren(document.createTextNode('Kode berhasil disalin'));
            } catch {
                button.querySelector('[data-copy-label]')?.replaceChildren(document.createTextNode(`Salin manual: ${code}`));
            }
        });
    });

    document.querySelectorAll('[data-fallback-image]').forEach((image) => {
        const showPlaceholder = () => {
            image.hidden = true;
            const placeholder = image.parentElement?.querySelector('[data-fallback-placeholder]');

            if (placeholder) {
                placeholder.hidden = false;
            }
        };

        image.addEventListener('error', showPlaceholder, { once: true });

        if (image.complete && image.naturalWidth === 0) {
            showPlaceholder();
        }
    });
})();
