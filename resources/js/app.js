document.addEventListener('DOMContentLoaded', () => {
    initScrollReveal();
    initNavigation();
    initModuleSwitcher();
    initFaqAccordions();
});

/**
 * Scroll-driven reveal using IntersectionObserver with reduced-motion respect.
 */
function initScrollReveal() {
    const elements = document.querySelectorAll('.reveal');
    if (!elements.length) return;

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
        elements.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.08, rootMargin: '0px 0px -32px 0px' }
    );

    elements.forEach((el) => observer.observe(el));
}

/**
 * Accessible desktop mega-dropdowns and mobile drawer navigation.
 */
function initNavigation() {
    const header = document.getElementById('site-header');
    const dropdownTriggers = document.querySelectorAll('[data-dropdown-trigger]');
    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mobileDrawer = document.getElementById('mobile-drawer');
    const mobileClose = document.getElementById('mobile-menu-close');

    // Sticky header border & subtle shadow on scroll
    if (header) {
        const onScroll = () => {
            if (window.scrollY > 12) {
                header.classList.add('border-surface-border', 'shadow-xs');
                header.classList.remove('border-transparent');
            } else {
                header.classList.remove('border-surface-border', 'shadow-xs');
                header.classList.add('border-transparent');
            }
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    const closeAllDropdowns = () => {
        dropdownTriggers.forEach((btn) => {
            const targetId = btn.getAttribute('data-dropdown-trigger');
            const panel = document.getElementById(targetId);
            btn.setAttribute('aria-expanded', 'false');
            if (panel) {
                panel.classList.add('hidden');
            }
        });
    };

    dropdownTriggers.forEach((btn) => {
        const targetId = btn.getAttribute('data-dropdown-trigger');
        const panel = document.getElementById(targetId);
        if (!panel) return;

        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = btn.getAttribute('aria-expanded') === 'true';
            closeAllDropdowns();
            if (!isOpen) {
                btn.setAttribute('aria-expanded', 'true');
                panel.classList.remove('hidden');
            }
        });
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('[data-dropdown-wrapper]')) {
            closeAllDropdowns();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAllDropdowns();
            if (mobileDrawer && !mobileDrawer.classList.contains('hidden')) {
                setMobileDrawer(false);
            }
        }
    });

    const setMobileDrawer = (open) => {
        if (!mobileDrawer || !mobileToggle) return;
        if (open) {
            mobileDrawer.classList.remove('hidden');
            mobileToggle.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
        } else {
            mobileDrawer.classList.add('hidden');
            mobileToggle.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
        }
    };

    if (mobileToggle) {
        mobileToggle.addEventListener('click', () => {
            const isOpen = mobileToggle.getAttribute('aria-expanded') === 'true';
            setMobileDrawer(!isOpen);
        });
    }

    if (mobileClose) {
        mobileClose.addEventListener('click', () => setMobileDrawer(false));
    }

    // Mobile drawer sub-accordions
    document.querySelectorAll('[data-mobile-accordion]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-mobile-accordion');
            const list = document.getElementById(targetId);
            const icon = btn.querySelector('[data-accordion-icon]');
            if (!list) return;

            const isExpanded = btn.getAttribute('aria-expanded') === 'true';
            btn.setAttribute('aria-expanded', String(!isExpanded));
            list.classList.toggle('hidden', isExpanded);
            if (icon) {
                icon.style.transform = isExpanded ? 'rotate(0deg)' : 'rotate(180deg)';
            }
        });
    });
}

/**
 * Interactive product preview switcher on homepage & product pages.
 */
function initModuleSwitcher() {
    document.querySelectorAll('[data-switcher]').forEach((container) => {
        const tabs = container.querySelectorAll('[data-switch-tab]');
        const panels = container.querySelectorAll('[data-switch-panel]');

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const target = tab.getAttribute('data-switch-tab');

                tabs.forEach((t) => {
                    const active = t === tab;
                    t.setAttribute('aria-selected', String(active));
                    t.classList.toggle('bg-atia-500', active);
                    t.classList.toggle('text-white', active);
                    t.classList.toggle('shadow-sm', active);
                    t.classList.toggle('bg-white', !active);
                    t.classList.toggle('text-ink', !active);
                    t.classList.toggle('border', !active);
                    t.classList.toggle('border-surface-border', !active);
                });

                panels.forEach((p) => {
                    const match = p.getAttribute('data-switch-panel') === target;
                    if (match) {
                        p.classList.remove('hidden');
                        p.classList.remove('panel-swap');
                        void p.offsetWidth;
                        p.classList.add('panel-swap');
                    } else {
                        p.classList.add('hidden');
                    }
                });
            });
        });
    });
}

/**
 * Accessible FAQ / documentation accordions.
 */
function initFaqAccordions() {
    document.querySelectorAll('[data-faq-btn]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-faq-btn');
            const body = document.getElementById(targetId);
            const icon = btn.querySelector('[data-faq-icon]');
            if (!body) return;

            const isOpen = btn.getAttribute('aria-expanded') === 'true';
            btn.setAttribute('aria-expanded', String(!isOpen));
            body.classList.toggle('hidden', isOpen);
            if (icon) {
                icon.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(45deg)';
            }
        });
    });
}
