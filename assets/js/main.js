(() => {
    'use strict';

    function initNavigation() {
        const initialToggle = document.getElementById('nav-toggle');
        const initialNavigation = document.getElementById('nav-menu');
        if (!initialToggle || !initialNavigation) throw new Error('Elemen navigasi utama tidak ditemukan.');

        let lastTouchToggleAt = 0;
        const getToggle = () => document.getElementById('nav-toggle');
        const getNavigation = () => document.getElementById('nav-menu');
        const isOpen = () => getToggle()?.getAttribute('aria-expanded') === 'true';

        const setMenuOpen = (open, returnFocus = false) => {
            const toggle = getToggle();
            const navigation = getNavigation();
            if (!toggle || !navigation) return;
            toggle.setAttribute('aria-expanded', String(open));
            toggle.setAttribute('aria-label', open
                ? (toggle.dataset.closeLabel || 'Tutup menu')
                : (toggle.dataset.openLabel || 'Buka menu'));
            navigation.classList.toggle('is-open', open);
            if (returnFocus) toggle.focus();
        };

        const handleNavigationEvent = (event, isTouch) => {
            const eventTarget = event.target;
            const target = eventTarget instanceof Element ? eventTarget : null;
            if (!target) return;

            const toggle = target.closest('#nav-toggle');
            const navigation = getNavigation();
            if (!navigation) return;

            if (toggle) {
                if (isTouch) {
                    lastTouchToggleAt = Date.now();
                    event.preventDefault();
                } else if (Date.now() - lastTouchToggleAt < 800) {
                    return;
                }
                setMenuOpen(!isOpen());
                return;
            }

            const link = target.closest('#nav-menu a');
            if (link) {
                setMenuOpen(false);
                const targetUrl = new URL(link.href, window.location.href);
                const normalizePage = (pathname) => pathname.endsWith('/') ? `${pathname}index.php` : pathname;
                const samePage = normalizePage(targetUrl.pathname) === normalizePage(window.location.pathname);
                const section = targetUrl.hash
                    ? document.getElementById(decodeURIComponent(targetUrl.hash.slice(1)))
                    : null;
                if (!samePage || !section) return;

                event.preventDefault();
                window.history.pushState(null, '', targetUrl.hash);
                let reduceMotion = false;
                try {
                    reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                } catch {
                    // Keep normal scrolling if the preference API is unavailable.
                }
                section.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
                setActiveAnchor(section.id);
                return;
            }

            if (isOpen() && !navigation.contains(target)) setMenuOpen(false);
        };

        document.addEventListener('click', (event) => handleNavigationEvent(event, false));
        document.addEventListener('touchend', (event) => handleNavigationEvent(event, true), { passive: false });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && isOpen()) setMenuOpen(false, true);
        });

        try {
            const mobileQuery = window.matchMedia('(max-width: 992px)');
            const closeAtDesktop = (event) => { if (!event.matches) setMenuOpen(false); };
            if (typeof mobileQuery.addEventListener === 'function') mobileQuery.addEventListener('change', closeAtDesktop);
            else if (typeof mobileQuery.addListener === 'function') mobileQuery.addListener(closeAtDesktop);
        } catch {
            // Navigation does not depend on matchMedia support.
        }

        if (window.location.hash) {
            const initialTarget = document.getElementById(decodeURIComponent(window.location.hash.slice(1)));
            if (initialTarget?.dataset.navSection) setActiveAnchor(initialTarget.id);
        }
    }

    function setActiveAnchor(sectionId) {
        document.querySelectorAll('.nav-link').forEach((link) => {
            const active = link.dataset.navAnchor === sectionId;
            link.classList.toggle('is-active', active);
            if (active) link.setAttribute('aria-current', link.dataset.navAnchor ? 'location' : 'page');
            else link.removeAttribute('aria-current');
        });
    }

    function initScrollSpy() {
        const sections = document.querySelectorAll('[data-nav-section]');
        if (!sections.length || !('IntersectionObserver' in window)) return;

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) setActiveAnchor(entry.target.id);
            });
        }, { rootMargin: '-25% 0px -60% 0px', threshold: 0 });

        sections.forEach((section) => observer.observe(section));
    }

    function initHeaderShadow() {
        const header = document.querySelector('#site-header');
        if (!header) return;

        const updateShadow = () => header.classList.toggle('is-scrolled', window.scrollY > 2);
        updateShadow();
        window.addEventListener('scroll', updateShadow, { passive: true });
    }

    function initLightbox() {
        const dialog = document.querySelector('#gallery-lightbox');
        const galleryItems = Array.from(document.querySelectorAll('.gallery-item'));
        if (!dialog || !galleryItems.length || typeof dialog.showModal !== 'function') return;

        const image = dialog.querySelector('.gallery-lightbox__image');
        const placeholder = dialog.querySelector('.gallery-lightbox__placeholder');
        const caption = dialog.querySelector('.gallery-lightbox__caption');
        const counter = dialog.querySelector('.gallery-lightbox__count');
        const closeButton = dialog.querySelector('.gallery-lightbox__close');
        const previousButton = dialog.querySelector('.gallery-lightbox__previous');
        const nextButton = dialog.querySelector('.gallery-lightbox__next');
        const stage = dialog.querySelector('.gallery-lightbox__stage');
        if (!image || !placeholder || !caption || !counter || !closeButton || !previousButton || !nextButton || !stage) return;

        let visibleItems = [];
        let activeIndex = 0;
        let lastTrigger = null;
        let previousBodyOverflow = '';
        let touchStart = null;

        const showItem = (index) => {
            if (!visibleItems.length) return;
            activeIndex = (index + visibleItems.length) % visibleItems.length;
            const item = visibleItems[activeIndex];
            const src = item.dataset.gallerySrc || '';
            const alt = item.dataset.galleryAlt || '';

            if (src) {
                image.src = src;
                image.alt = alt;
                image.hidden = false;
                placeholder.hidden = true;
            } else {
                image.removeAttribute('src');
                image.alt = '';
                image.hidden = true;
                placeholder.setAttribute('aria-label', alt || placeholder.dataset.defaultLabel || '');
                placeholder.hidden = false;
            }

            caption.textContent = item.dataset.galleryCaption || alt;
            counter.textContent = `${activeIndex + 1} / ${visibleItems.length}`;
            previousButton.disabled = visibleItems.length < 2;
            nextButton.disabled = visibleItems.length < 2;
        };

        galleryItems.forEach((item) => {
            item.addEventListener('click', () => {
                visibleItems = galleryItems.filter((galleryItem) => !galleryItem.hidden);
                activeIndex = visibleItems.indexOf(item);
                if (activeIndex < 0) return;

                lastTrigger = item;
                previousBodyOverflow = document.body.style.overflow;
                document.body.style.overflow = 'hidden';
                showItem(activeIndex);
                dialog.showModal();
                closeButton.focus();
            });
        });

        closeButton.addEventListener('click', () => dialog.close());
        previousButton.addEventListener('click', () => showItem(activeIndex - 1));
        nextButton.addEventListener('click', () => showItem(activeIndex + 1));

        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) dialog.close();
        });

        dialog.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                showItem(activeIndex - 1);
            } else if (event.key === 'ArrowRight') {
                event.preventDefault();
                showItem(activeIndex + 1);
            }
        });

        stage.addEventListener('touchstart', (event) => {
            if (event.touches.length === 1) {
                touchStart = { x: event.touches[0].clientX, y: event.touches[0].clientY };
            }
        }, { passive: true });

        stage.addEventListener('touchend', (event) => {
            if (!touchStart || !event.changedTouches.length) return;
            const touchEnd = event.changedTouches[0];
            const deltaX = touchEnd.clientX - touchStart.x;
            const deltaY = touchEnd.clientY - touchStart.y;
            touchStart = null;
            if (Math.abs(deltaX) < 48 || Math.abs(deltaX) < Math.abs(deltaY)) return;
            showItem(activeIndex + (deltaX < 0 ? 1 : -1));
        }, { passive: true });

        dialog.addEventListener('close', () => {
            document.body.style.overflow = previousBodyOverflow;
            if (lastTrigger?.isConnected) {
                try {
                    lastTrigger.focus({ preventScroll: true });
                } catch {
                    lastTrigger.focus();
                }
            }
            lastTrigger = null;
            touchStart = null;
        });
    }

    function initGalleryFilters() {
        const filters = Array.from(document.querySelectorAll('[data-gallery-filter]'));
        const items = Array.from(document.querySelectorAll('.gallery-item'));
        if (!filters.length || !items.length) return;

        filters.forEach((filter) => {
            filter.addEventListener('click', () => {
                const category = filter.dataset.galleryFilter || 'all';
                filters.forEach((button) => {
                    const active = button === filter;
                    button.classList.toggle('is-active', active);
                    button.setAttribute('aria-pressed', String(active));
                });
                items.forEach((item) => {
                    item.hidden = category !== 'all' && item.dataset.galleryCategory !== category;
                });
            });
        });
    }

    function initSite() {
        const safeInit = (featureName, initializer) => {
            try {
                initializer();
                return true;
            } catch (error) {
                console.error(`Inisialisasi ${featureName} gagal:`, error);
                return false;
            }
        };

        if (safeInit('navigasi', initNavigation)) {
            document.documentElement.classList.remove('no-js');
            document.documentElement.classList.add('js');
        }
        safeInit('scroll spy', initScrollSpy);
        safeInit('bayangan navbar', initHeaderShadow);
        safeInit('filter galeri', initGalleryFilters);
        safeInit('lightbox galeri', initLightbox);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSite, { once: true });
    } else {
        initSite();
    }
})();
