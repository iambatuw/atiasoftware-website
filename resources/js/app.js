import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const prefersMotion = () => window.matchMedia('(prefers-reduced-motion: no-preference)').matches;

document.addEventListener('DOMContentLoaded', () => {
    initScrollProgress();
    initMotion();
    initTaglineReveal();
    initHeaderScroll();
    initNavigation();
    initModuleSwitcher();
    initWorkflowStory();
    initFaqAccordions();
    initCopyButtons();
});

function initScrollProgress() {
    const bar = document.getElementById('scroll-progress');
    if (!bar || !prefersMotion()) return;

    gsap.to(bar, {
        scaleX: 1,
        ease: 'none',
        scrollTrigger: {
            trigger: document.documentElement,
            start: 'top top',
            end: 'bottom bottom',
            scrub: 0.2,
        },
    });
}

function initMotion() {
    const mm = gsap.matchMedia();

    mm.add('(prefers-reduced-motion: no-preference)', () => {
        const heroTl = gsap.timeline({
            defaults: { ease: 'power3.out' },
        });

        const heroItems = document.querySelectorAll('.hero-stagger');
        if (heroItems.length) {
            heroTl.from(heroItems, {
                autoAlpha: 0,
                y: 28,
                duration: 0.72,
                stagger: 0.1,
                clearProps: 'transform,opacity,visibility',
            });
        }

        const stage = document.querySelector('.hero-stage-motion');
        if (stage) {
            heroTl.from(
                stage,
                {
                    autoAlpha: 0,
                    y: 36,
                    scale: 0.96,
                    duration: 0.82,
                    clearProps: 'transform,opacity,visibility',
                },
                '<0.14'
            );
        }

        const sidebarLinks = document.querySelectorAll('.hero-stage-motion nav a, .hero-stage-motion .space-y-1 > a');
        if (sidebarLinks.length) {
            heroTl.from(
                sidebarLinks,
                {
                    autoAlpha: 0,
                    x: -14,
                    duration: 0.45,
                    stagger: 0.055,
                    clearProps: 'transform,opacity,visibility',
                },
                '<0.18'
            );
        }

        const bars = document.querySelectorAll('.hero-bar');
        if (bars.length) {
            heroTl.from(
                bars,
                {
                    scaleY: 0,
                    transformOrigin: 'bottom center',
                    duration: 0.68,
                    stagger: 0.06,
                    ease: 'back.out(1.6)',
                    clearProps: 'transform',
                },
                '<0.14'
            );

            // Giriş tamamlandıktan sonra grafik sütunlarında hafif canlı nabız akışı
            heroTl.add(() => {
                gsap.to(bars, {
                    scaleY: 1.07,
                    transformOrigin: 'bottom center',
                    duration: 1.35,
                    stagger: {
                        each: 0.16,
                        repeat: -1,
                        yoyo: true,
                    },
                    ease: 'sine.inOut',
                });
            });
        }

        const feedRows = document.querySelectorAll('.hero-feed-row');
        if (feedRows.length) {
            heroTl.from(
                feedRows,
                {
                    autoAlpha: 0,
                    x: 24,
                    duration: 0.5,
                    stagger: 0.09,
                    clearProps: 'transform,opacity,visibility',
                },
                '<0.1'
            );
        }

        const moduleTabs = document.querySelectorAll('[data-switch-tab]');
        if (moduleTabs.length) {
            gsap.set(moduleTabs, { autoAlpha: 0, x: -16 });
            ScrollTrigger.create({
                trigger: moduleTabs[0].parentElement,
                start: 'top 88%',
                once: true,
                onEnter: () => {
                    gsap.to(moduleTabs, {
                        autoAlpha: 1,
                        x: 0,
                        duration: 0.45,
                        stagger: 0.05,
                        ease: 'power2.out',
                        clearProps: 'transform,opacity,visibility',
                    });
                },
            });
        }

        const desktopMm = gsap.matchMedia();
        desktopMm.add('(min-width: 1024px)', () => {
            const floatPos = document.querySelector('.float-pos');
            const floatCompanion = document.querySelector('.float-companion');

            if (floatPos) {
                heroTl.from(
                    floatPos,
                    {
                        autoAlpha: 0,
                        y: 22,
                        scale: 0.96,
                        duration: 0.6,
                        ease: 'back.out(1.3)',
                        clearProps: 'opacity,visibility',
                    },
                    '<0.08'
                );
            }

            if (floatCompanion) {
                heroTl.from(
                    floatCompanion,
                    {
                        autoAlpha: 0,
                        y: 22,
                        scale: 0.96,
                        duration: 0.6,
                        ease: 'back.out(1.3)',
                        clearProps: 'opacity,visibility',
                    },
                    '<0.08'
                );
            }

            // Kartlarda hafif nefes alan yüzer salınım ve işaretçi paralaksı
            heroTl.add(() => {
                if (floatPos) {
                    gsap.to(floatPos, {
                        y: -5,
                        duration: 2.6,
                        repeat: -1,
                        yoyo: true,
                        ease: 'sine.inOut',
                    });
                }
                if (floatCompanion) {
                    gsap.to(floatCompanion, {
                        y: 5,
                        duration: 2.9,
                        repeat: -1,
                        yoyo: true,
                        ease: 'sine.inOut',
                    });
                }
            });

            if (stage && window.matchMedia('(hover: hover) and (pointer: fine)').matches && (floatPos || floatCompanion)) {
                const posX = floatPos ? gsap.quickTo(floatPos, 'x', { duration: 0.45, ease: 'power3.out' }) : null;
                const companionX = floatCompanion ? gsap.quickTo(floatCompanion, 'x', { duration: 0.45, ease: 'power3.out' }) : null;

                stage.addEventListener('pointermove', (e) => {
                    const rect = stage.getBoundingClientRect();
                    const nx = (e.clientX - rect.left) / rect.width - 0.5;
                    if (posX) posX(nx * 10);
                    if (companionX) companionX(nx * -10);
                });

                stage.addEventListener('pointerleave', () => {
                    if (posX) posX(0);
                    if (companionX) companionX(0);
                });
            }
        });

        // Sayfa genelindeki kartları ve bölümleri belirgin yaylı dalga halinde görünür kılar
        const revealTargets = Array.from(
            new Set(document.querySelectorAll('.gsap-reveal, .reveal, .atia-card'))
        );

        if (revealTargets.length) {
            gsap.set(revealTargets, { autoAlpha: 0, y: 28, scale: 0.97 });

            ScrollTrigger.batch(revealTargets, {
                interval: 0.08,
                batchMax: 6,
                start: 'top 90%',
                once: true,
                onEnter: (batch) => {
                    gsap.to(batch, {
                        autoAlpha: 1,
                        y: 0,
                        scale: 1,
                        duration: 0.62,
                        stagger: 0.085,
                        ease: 'power3.out',
                        overwrite: true,
                        clearProps: 'transform,opacity,visibility',
                    });
                },
            });
        }
    });
}

function initTaglineReveal() {
    const container = document.getElementById('tagline-reveal');
    if (!container) return;

    const words = container.querySelectorAll('.tagline-word');
    if (!words.length) return;

    if (!prefersMotion()) {
        words.forEach((w) => {
            w.style.opacity = '1';
        });
        return;
    }

    gsap.fromTo(
        words,
        { opacity: 0.14, y: 18, scale: 0.96 },
        {
            opacity: 1,
            y: 0,
            scale: 1,
            stagger: 0.16,
            ease: 'none',
            scrollTrigger: {
                trigger: container,
                start: 'top 84%',
                end: 'bottom 46%',
                scrub: 0.45,
            },
        }
    );
}

function initHeaderScroll() {
    const pill = document.querySelector('#site-header .nav-pill-glass');
    if (!pill) return;

    ScrollTrigger.create({
        start: 36,
        end: 'max',
        onToggle: (self) => {
            pill.classList.toggle('nav-pill-scrolled', self.isActive);
        },
    });
}

function initNavigation() {
    const dropdownWrappers = document.querySelectorAll('[data-dropdown-wrapper]');
    const dropdownTriggers = document.querySelectorAll('[data-dropdown-trigger]');
    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mobileDrawer = document.getElementById('mobile-drawer');
    const mobileClose = document.getElementById('mobile-menu-close');
    const canHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    let hoverCloseTimer = null;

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

    const openDropdown = (btn, panel) => {
        if (btn.getAttribute('aria-expanded') === 'true') {
            return;
        }
        closeAllDropdowns();
        btn.setAttribute('aria-expanded', 'true');
        panel.classList.remove('hidden');
        if (prefersMotion()) {
            gsap.fromTo(
                panel,
                { autoAlpha: 0, y: -8, scale: 0.98 },
                { autoAlpha: 1, y: 0, scale: 1, duration: 0.26, ease: 'back.out(1.4)', overwrite: true, clearProps: 'transform,opacity,visibility' }
            );
        }
    };

    dropdownWrappers.forEach((wrapper) => {
        const btn = wrapper.querySelector('[data-dropdown-trigger]');
        if (!btn) return;
        const targetId = btn.getAttribute('data-dropdown-trigger');
        const panel = document.getElementById(targetId);
        if (!panel) return;

        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = btn.getAttribute('aria-expanded') === 'true';
            const openedAt = Number(wrapper.dataset.hoverOpenedAt || 0);
            if (isOpen && (!canHover || performance.now() - openedAt > 350)) {
                closeAllDropdowns();
            } else {
                openDropdown(btn, panel);
            }
        });

        if (canHover) {
            wrapper.addEventListener('mouseenter', () => {
                clearTimeout(hoverCloseTimer);
                wrapper.dataset.hoverOpenedAt = String(performance.now());
                openDropdown(btn, panel);
            });

            wrapper.addEventListener('mouseleave', () => {
                hoverCloseTimer = setTimeout(closeAllDropdowns, 130);
            });
        }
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
            if (prefersMotion()) {
                gsap.fromTo(
                    mobileDrawer,
                    { autoAlpha: 0, y: 16 },
                    { autoAlpha: 1, y: 0, duration: 0.32, ease: 'power3.out', clearProps: 'transform,opacity,visibility' }
                );
            }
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
            if (!isExpanded && prefersMotion()) {
                gsap.fromTo(
                    list.children,
                    { autoAlpha: 0, y: -6 },
                    { autoAlpha: 1, y: 0, duration: 0.25, stagger: 0.03, ease: 'power2.out', overwrite: true, clearProps: 'transform,opacity,visibility' }
                );
            }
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
                    t.classList.toggle('bg-surface-card', !active);
                    t.classList.toggle('text-ink-secondary', !active);
                    t.classList.toggle('border', !active);
                    t.classList.toggle('border-surface-border', !active);
                });

                panels.forEach((p) => {
                    const match = p.getAttribute('data-switch-panel') === target;
                    if (match) {
                        p.classList.remove('hidden');
                        if (prefersMotion()) {
                            gsap.fromTo(
                                p.children,
                                { autoAlpha: 0, y: 18, scale: 0.985 },
                                {
                                    autoAlpha: 1,
                                    y: 0,
                                    scale: 1,
                                    duration: 0.44,
                                    stagger: 0.08,
                                    ease: 'power3.out',
                                    overwrite: true,
                                    clearProps: 'transform,opacity,visibility',
                                }
                            );
                        }
                    } else {
                        p.classList.add('hidden');
                    }
                });
            });
        });
    });
}

function initWorkflowStory() {
    const steps = document.querySelectorAll('[data-story-step]');
    const panels = document.querySelectorAll('[data-story-panel]');
    if (!steps.length || !panels.length) return;

    steps.forEach((step) => {
        step.addEventListener('click', () => {
            const target = step.getAttribute('data-story-step');

            steps.forEach((s) => {
                const active = s === step;
                s.setAttribute('aria-selected', String(active));
                s.classList.toggle('bg-surface-card', active);
                s.classList.toggle('shadow-lg', active);
                s.classList.toggle('border-atia-400/60', active);
                s.classList.toggle('bg-surface-soft', !active);
                s.classList.toggle('border-surface-border', !active);

                const badge = s.querySelector('[data-step-badge]');
                if (badge) {
                    badge.classList.toggle('bg-atia-600', active);
                    badge.classList.toggle('text-white', active);
                    badge.classList.toggle('bg-surface-canvas', !active);
                    badge.classList.toggle('text-ink-secondary', !active);
                    if (active && prefersMotion()) {
                        gsap.fromTo(
                            badge,
                            { scale: 1.24 },
                            { scale: 1, duration: 0.36, ease: 'back.out(2)', overwrite: true, clearProps: 'transform' }
                        );
                    }
                }
            });

            panels.forEach((p) => {
                const match = p.getAttribute('data-story-panel') === target;
                if (match) {
                    p.classList.remove('hidden');
                    if (prefersMotion()) {
                        const rows = p.querySelectorAll('[data-story-row]');
                        gsap.fromTo(
                            p,
                            { autoAlpha: 0, y: 12 },
                            { autoAlpha: 1, y: 0, duration: 0.35, ease: 'power3.out', overwrite: true, clearProps: 'transform,opacity,visibility' }
                        );
                        if (rows.length) {
                            gsap.fromTo(
                                rows,
                                { autoAlpha: 0, x: 22 },
                                {
                                    autoAlpha: 1,
                                    x: 0,
                                    duration: 0.4,
                                    stagger: 0.08,
                                    ease: 'power3.out',
                                    overwrite: true,
                                    clearProps: 'transform,opacity,visibility',
                                }
                            );
                        }
                    }
                } else {
                    p.classList.add('hidden');
                }
            });
        });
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
            if (!isOpen && prefersMotion()) {
                gsap.fromTo(
                    body,
                    { autoAlpha: 0, y: -6 },
                    { autoAlpha: 1, y: 0, duration: 0.28, ease: 'power2.out', overwrite: true, clearProps: 'transform,opacity,visibility' }
                );
            }
            if (icon) {
                icon.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(45deg)';
            }
        });
    });
}

function initCopyButtons() {
    document.querySelectorAll('[data-copy-text]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const text = btn.getAttribute('data-copy-text');
            if (!text || !navigator.clipboard) return;
            try {
                await navigator.clipboard.writeText(text);
                const original = btn.textContent.trim();
                btn.textContent = 'Kopyalandı';
                setTimeout(() => {
                    btn.textContent = original;
                }, 1800);
            } catch {
                // Tarayıcı pano izni yoksa sessizce yoksay
            }
        });
    });
}
