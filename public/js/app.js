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

    document.querySelectorAll('[data-outlet-modal], [data-review-modal]').forEach((modal) => {
        let opener = null;
        const openers = modal.matches('[data-outlet-modal]')
            ? document.querySelectorAll('[data-outlet-open]')
            : document.querySelectorAll('[data-review-open]');

        openers.forEach((button) => {
            button.addEventListener('click', () => {
                opener = button;
                modal.showModal();
                modal.querySelector('[data-modal-close]')?.focus();
            });
        });

        modal.querySelector('[data-modal-close]')?.addEventListener('click', () => modal.close());
        modal.addEventListener('click', (event) => {
            if (event.target === modal) modal.close();
        });
        modal.addEventListener('close', () => opener?.focus());
    });

    const emailChangeDialog = document.querySelector('[data-email-change-dialog]');
    let emailChangeOpener = null;

    document.querySelectorAll('[data-email-change-open]').forEach((button) => {
        button.addEventListener('click', () => {
            if (!(emailChangeDialog instanceof HTMLDialogElement)) return;

            emailChangeOpener = button;
            emailChangeDialog.showModal();
            emailChangeDialog.querySelector('input')?.focus();
        });
    });

    emailChangeDialog?.querySelector('[data-email-change-close]')?.addEventListener('click', () => {
        if (emailChangeDialog instanceof HTMLDialogElement) emailChangeDialog.close();
    });
    emailChangeDialog?.addEventListener('close', () => emailChangeOpener?.focus());

    const emailVerificationDialog = document.querySelector('[data-email-verification-dialog]');

    emailVerificationDialog?.querySelector('[data-email-verification-close]')?.addEventListener('click', () => {
        if (emailVerificationDialog instanceof HTMLDialogElement) emailVerificationDialog.close();
    });

    document.querySelectorAll('[data-auto-open-modal]').forEach((dialog) => {
        if (!(dialog instanceof HTMLDialogElement) || dialog.open) return;

        dialog.showModal();
        dialog.querySelector('input')?.focus();
    });

    if (emailVerificationDialog && !emailVerificationDialog.hasAttribute('data-email-verification-closable')) {
        emailVerificationDialog.addEventListener('cancel', (event) => event.preventDefault());
    }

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
                button.querySelector('[data-copy-label]')?.replaceChildren(
                    document.createTextNode(button.dataset.copiedLabel || 'Kode berhasil disalin'),
                );
            } catch {
                button.querySelector('[data-copy-label]')?.replaceChildren(
                    document.createTextNode(`${button.dataset.copyFallbackLabel || 'Salin manual'}: ${code}`),
                );
            }
        });
    });

    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.passwordToggle);

            if (!(input instanceof HTMLInputElement)) return;

            const showPassword = input.type === 'password';
            input.type = showPassword ? 'text' : 'password';
            button.setAttribute(
                'aria-label',
                showPassword ? button.dataset.labelHide || 'Sembunyikan kata sandi' : button.dataset.labelShow || 'Tampilkan kata sandi',
            );
            button.querySelector('.material-symbols-outlined')?.replaceChildren(
                document.createTextNode(showPassword ? 'visibility_off' : 'visibility'),
            );
        });
    });

    document.querySelectorAll('[data-product-order]').forEach((form) => {
        const quantity = form.querySelector('[data-quantity-input]');
        const total = form.querySelector('[data-order-total]');
        const priceValue = form.querySelector('[data-price-value]');
        const variantInput = form.querySelector('[data-selected-variant]');
        const sugarInput = form.querySelector('[data-selected-sugar]');
        const submitButton = form.querySelector('[type="submit"]');
        let unitPrice = Number(form.dataset.unitPrice);

        if (!(quantity instanceof HTMLInputElement) || !(total instanceof HTMLElement) || !Number.isFinite(unitPrice)) return;

        const updateTotal = () => {
            const value = Number.parseInt(quantity.value, 10);
            const maxQuantity = Math.min(20, Number(form.dataset.maxQuantity) || 0);
            const safeQuantity = maxQuantity > 0 && Number.isFinite(value)
                ? Math.min(maxQuantity, Math.max(1, value))
                : 1;
            quantity.value = String(safeQuantity);
            quantity.max = String(Math.max(1, maxQuantity));
            if (submitButton instanceof HTMLButtonElement) submitButton.disabled = maxQuantity < 1;
            total.textContent = `Rp ${new Intl.NumberFormat('id-ID').format(unitPrice * safeQuantity)}`;
        };

        quantity.addEventListener('input', updateTotal);
        quantity.addEventListener('change', updateTotal);
        form.querySelectorAll('[data-quantity-step]').forEach((button) => {
            button.addEventListener('click', () => {
                quantity.value = String(Number.parseInt(quantity.value, 10) + Number(button.dataset.quantityStep));
                updateTotal();
            });
        });

        form.querySelectorAll('[data-variant-option]').forEach((button) => {
            button.addEventListener('click', () => {
                unitPrice = Number(button.dataset.variantPrice);
                form.dataset.maxQuantity = button.dataset.variantStock || '0';
                if (variantInput instanceof HTMLInputElement) variantInput.value = button.dataset.variantId || '';
                form.querySelectorAll('[data-variant-option]').forEach((option) => {
                    const selected = option === button;
                    option.classList.toggle('is-selected', selected);
                    option.setAttribute('aria-pressed', String(selected));
                });
                if (priceValue instanceof HTMLElement) {
                    priceValue.textContent = new Intl.NumberFormat('id-ID').format(unitPrice);
                }
                updateTotal();
            });
        });

        form.querySelectorAll('[data-sugar-option]').forEach((button) => {
            button.addEventListener('click', () => {
                if (sugarInput instanceof HTMLInputElement) sugarInput.value = button.dataset.sugarLevel || 'normal';
                form.querySelectorAll('[data-sugar-option]').forEach((option) => {
                    const selected = option === button;
                    option.classList.toggle('is-selected', selected);
                    option.setAttribute('aria-pressed', String(selected));
                });
            });
        });

        updateTotal();
    });

    const galleryMain = document.querySelector('[data-product-gallery-main]');

    if (galleryMain instanceof HTMLImageElement) {
        const thumbnails = [...document.querySelectorAll('[data-gallery-image]')];
        let currentImage = 0;

        const showGalleryImage = (index) => {
            if (thumbnails.length === 0) return;

            currentImage = (index + thumbnails.length) % thumbnails.length;
            const thumbnail = thumbnails[currentImage];
            galleryMain.src = thumbnail.dataset.galleryImage;
            galleryMain.alt = thumbnail.dataset.galleryAlt || '';
            document.querySelector('[data-gallery-current]')?.replaceChildren(
                document.createTextNode(String(currentImage + 1)),
            );
            document.querySelector('[data-gallery-caption]')?.replaceChildren(
                document.createTextNode(thumbnail.dataset.galleryCaption || ''),
            );
            thumbnails.forEach((item) => {
                const selected = item === thumbnail;
                item.classList.toggle('is-selected', selected);
                item.setAttribute('aria-pressed', String(selected));
            });
        };

        thumbnails.forEach((thumbnail, index) => {
            thumbnail.addEventListener('click', () => showGalleryImage(index));
        });
        document.querySelector('[data-gallery-prev]')?.addEventListener('click', () => {
            showGalleryImage(currentImage - 1);
        });
        document.querySelector('[data-gallery-next]')?.addEventListener('click', () => {
            showGalleryImage(currentImage + 1);
        });
    }

    const profileButtons = [...document.querySelectorAll('[data-profile-target]')];
    const profilePanels = [...document.querySelectorAll('[data-profile-panel]')];

    profileButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const selectedPanel = button.dataset.profileTarget;

            if (!selectedPanel) return;

            profileButtons.forEach((item) => {
                const isSelected = item === button;
                item.classList.toggle('is-active', isSelected);
                item.setAttribute('aria-pressed', String(isSelected));
            });
            profilePanels.forEach((panel) => {
                panel.hidden = !panel.dataset.profilePanel.split(/\s+/).includes(selectedPanel);
            });

            const activePanel = profilePanels.find((panel) => panel.dataset.profilePanel.split(/\s+/).includes(selectedPanel));
            activePanel?.scrollIntoView({ behavior: 'smooth', block: 'start' });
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
