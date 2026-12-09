import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

document.addEventListener('DOMContentLoaded', () => {
    initMotion();
    initNavigation();
    initModuleSwitcher();
    initProductRail();
    initFaqAccordions();
});

function initMotion() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const heroItems = document.querySelectorAll('.hero-stagger');
    if (heroItems.length) {
        gsap.from(heroItems, {
            opacity: 0,
            y: 18,
            duration: 0.72,
            stagger: 0.08,
            ease: 'power3.out',
            clearProps: 'transform,opacity',
        });
    }

    const stage = document.querySelector('.hero-stage-motion');
    if (stage) {
        gsap.from(stage, {
            opacity: 0,
            y: 26,
            scale: 0.985,
            duration: 0.85,
            delay: 0.16,
            ease: 'power3.out',
            clearProps: 'transform,opacity',
        });
    }

    document.querySelectorAll('.gsap-reveal').forEach((el) => {
        gsap.from(el, {
            opacity: 0,
            y: 22,
            duration: 0.65,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
            scrollTrigger: {
                trigger: el,
                start: 'top 86%',
                once: true,
            },
        });
    });
}

function initNavigation() {
    const header = document.getElementById('site-header');
    const dropdownTriggers = document.querySelectorAll('[data-dropdown-trigger]');
    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mobileDrawer = document.getElementById('mobile-drawer');
    const mobileClose = document.getElementById('mobile-menu-close');

    if (header) {
        const onScroll = () => {
            if (window.scrollY > 10) {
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
                    t.classList.toggle('bg-atia-600', active);
                    t.classList.toggle('text-white', active);
                    t.classList.toggle('shadow-xs', active);
                    t.classList.toggle('text-ink-secondary', !active);
                    t.classList.toggle('hover:text-ink', !active);
                    t.classList.toggle('hover:bg-atia-100/80', !active);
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

function initProductRail() {
    const rail = document.getElementById('product-rail');
    const prevBtn = document.getElementById('rail-prev');
    const nextBtn = document.getElementById('rail-next');
    if (!rail || !prevBtn || !nextBtn) return;

    const scrollStep = () => Math.min(rail.clientWidth * 0.8, 420);

    prevBtn.addEventListener('click', () => {
        rail.scrollBy({ left: -scrollStep(), behavior: 'smooth' });
    });

    nextBtn.addEventListener('click', () => {
        rail.scrollBy({ left: scrollStep(), behavior: 'smooth' });
    });
}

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
