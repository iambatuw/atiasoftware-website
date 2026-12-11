import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const prefersMotion = () => window.matchMedia('(prefers-reduced-motion: no-preference)').matches;

document.addEventListener('DOMContentLoaded', () => {
    initMotion();
    initTaglineReveal();
    initHeaderScroll();
    initNavigation();
    initModuleSwitcher();
    initWorkflowStory();
    initFaqAccordions();
    initCopyButtons();
    initImageLightbox();
    initHeroShowcaseAutoplay();
    initPhoneInputs();
});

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
                y: 20,
                duration: 0.6,
                stagger: 0.08,
                clearProps: 'transform,opacity,visibility',
            });
        }

        const stage = document.querySelector('.hero-stage-motion');
        if (stage) {
            heroTl.from(
                stage,
                {
                    autoAlpha: 0,
                    y: 26,
                    scale: 0.985,
                    duration: 0.72,
                    clearProps: 'transform,opacity,visibility',
                },
                '<0.16'
            );
        }

        const bars = document.querySelectorAll('.hero-bar');
        if (bars.length) {
            heroTl.from(
                bars,
                {
                    scaleY: 0,
                    transformOrigin: 'bottom center',
                    duration: 0.55,
                    stagger: 0.045,
                    ease: 'back.out(1.2)',
                    clearProps: 'transform',
                },
                '<0.2'
            );
        }

        const feedRows = document.querySelectorAll('.hero-feed-row');
        if (feedRows.length) {
            heroTl.from(
                feedRows,
                {
                    autoAlpha: 0,
                    x: 16,
                    duration: 0.45,
                    stagger: 0.07,
                    clearProps: 'transform,opacity,visibility',
                },
                '<0.08'
            );
        }

        // Katmanlı POS ve E-Dönüşüm kartları masaüstünde sahneyle senkronize açılır
        const desktopMm = gsap.matchMedia();
        desktopMm.add('(min-width: 1024px)', () => {
            const floatPos = document.querySelector('.float-pos');
            const floatCompanion = document.querySelector('.float-companion');

            if (floatPos) {
                heroTl.from(
                    floatPos,
                    {
                        autoAlpha: 0,
                        x: 20,
                        duration: 0.55,
                        clearProps: 'opacity,visibility',
                    },
                    '<0.1'
                );
            }

            if (floatCompanion) {
                heroTl.from(
                    floatCompanion,
                    {
                        autoAlpha: 0,
                        x: 20,
                        duration: 0.55,
                        clearProps: 'opacity,visibility',
                    },
                    '<0.08'
                );
            }

            // İnce işaretçi takibi ile eşlikçi kartlara hafif derinlik verir
            if (stage && window.matchMedia('(hover: hover) and (pointer: fine)').matches && (floatPos || floatCompanion)) {
                const posX = floatPos ? gsap.quickTo(floatPos, 'x', { duration: 0.5, ease: 'power3.out' }) : null;
                const companionX = floatCompanion ? gsap.quickTo(floatCompanion, 'x', { duration: 0.5, ease: 'power3.out' }) : null;

                stage.addEventListener('pointermove', (e) => {
                    const rect = stage.getBoundingClientRect();
                    const nx = (e.clientX - rect.left) / rect.width - 0.5;
                    if (posX) posX(nx * 8);
                    if (companionX) companionX(nx * 5);
                });

                stage.addEventListener('pointerleave', () => {
                    if (posX) posX(0);
                    if (companionX) companionX(0);
                });
            }
        });

        // Sayfa genelindeki kartları ve bölümleri toplu dalga halinde görünür kılar
        const revealTargets = Array.from(
            new Set(document.querySelectorAll('.gsap-reveal, .reveal, .atia-card'))
        );

        if (revealTargets.length) {
            gsap.set(revealTargets, { autoAlpha: 0, y: 20 });

            ScrollTrigger.batch(revealTargets, {
                interval: 0.08,
                batchMax: 6,
                start: 'top 90%',
                once: true,
                onEnter: (batch) => {
                    gsap.to(batch, {
                        autoAlpha: 1,
                        y: 0,
                        duration: 0.55,
                        stagger: 0.07,
                        ease: 'power2.out',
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
        { opacity: 0.24, y: 8 },
        {
            opacity: 1,
            y: 0,
            stagger: 0.12,
            ease: 'none',
            scrollTrigger: {
                trigger: container,
                start: 'top 82%',
                end: 'bottom 48%',
                scrub: 0.5,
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
                { autoAlpha: 0, y: -6 },
                { autoAlpha: 1, y: 0, duration: 0.22, ease: 'power2.out', overwrite: true, clearProps: 'transform,opacity,visibility' }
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
                    { autoAlpha: 0, y: 12 },
                    { autoAlpha: 1, y: 0, duration: 0.28, ease: 'power2.out', clearProps: 'transform,opacity,visibility' }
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
                                { autoAlpha: 0, y: 12 },
                                {
                                    autoAlpha: 1,
                                    y: 0,
                                    duration: 0.36,
                                    stagger: 0.06,
                                    ease: 'power2.out',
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
                            { autoAlpha: 0, y: 8 },
                            { autoAlpha: 1, y: 0, duration: 0.3, ease: 'power2.out', overwrite: true, clearProps: 'transform,opacity,visibility' }
                        );
                        if (rows.length) {
                            gsap.fromTo(
                                rows,
                                { autoAlpha: 0, x: 14 },
                                {
                                    autoAlpha: 1,
                                    x: 0,
                                    duration: 0.32,
                                    stagger: 0.06,
                                    ease: 'power2.out',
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
                    { autoAlpha: 0, y: -4 },
                    { autoAlpha: 1, y: 0, duration: 0.24, ease: 'power2.out', overwrite: true, clearProps: 'transform,opacity,visibility' }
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

function initImageLightbox() {
    const triggers = document.querySelectorAll('[data-lightbox-src]');
    if (!triggers.length) return;

    const modal = document.createElement('div');
    modal.className = 'hidden fixed inset-0 z-50 bg-slate-950/85 backdrop-blur-xs p-3 sm:p-6 flex items-center justify-center';
    modal.setAttribute('role', 'dialog');
    modal.setAttribute('aria-modal', 'true');
    modal.setAttribute('aria-label', 'Büyütülmüş Ekran Görüntüsü');

    modal.innerHTML = `
        <div class="relative w-full max-w-6xl rounded-2xl border border-surface-border bg-surface-card p-2 sm:p-4 shadow-2xl">
            <div class="flex items-center justify-between gap-3 px-2 pb-2.5">
                <p data-lightbox-caption class="text-xs sm:text-sm font-semibold text-ink truncate"></p>
                <button type="button" data-lightbox-close class="touch-target shrink-0 rounded-full border border-surface-border bg-surface-soft px-3.5 py-1.5 text-xs font-bold text-ink hover:bg-atia-100 cursor-pointer">
                    Kapat ✕
                </button>
            </div>
            <div class="overflow-auto max-h-[82vh] rounded-xl border border-surface-border bg-white">
                <img data-lightbox-img src="" alt="" class="w-full min-w-[780px] sm:min-w-0 h-auto block">
            </div>
        </div>
    `;

    document.body.appendChild(modal);
    const imgEl = modal.querySelector('[data-lightbox-img]');
    const captionEl = modal.querySelector('[data-lightbox-caption]');
    const closeBtn = modal.querySelector('[data-lightbox-close]');

    const closeModal = () => {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    };

    triggers.forEach((btn) => {
        btn.addEventListener('click', () => {
            const src = btn.getAttribute('data-lightbox-src');
            const alt = btn.getAttribute('data-lightbox-alt') || '';
            if (!src) return;
            imgEl.setAttribute('src', src);
            imgEl.setAttribute('alt', alt);
            captionEl.textContent = alt;
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        });
    });

    closeBtn?.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
}

function initHeroShowcaseAutoplay() {
    const showcase = document.querySelector('[data-hero-showcase]');
    if (!showcase) return;

    const tabs = Array.from(showcase.querySelectorAll('[data-hero-tab]'));
    const panels = Array.from(showcase.querySelectorAll('[data-hero-panel]'));
    const topTitleEl = showcase.querySelector('[data-hero-top-title]');
    const topBadgeEl = showcase.querySelector('[data-hero-top-badge]');
    const footerLabelEl = showcase.querySelector('[data-hero-footer-label]');
    const footerValueEl = showcase.querySelector('[data-hero-footer-value]');
    if (!tabs.length || !panels.length) return;

    let currentIdx = 0;
    let timer = null;
    let paused = false;

    const activate = (nextIdx, animate = true) => {
        currentIdx = nextIdx;

        tabs.forEach((btn, idx) => {
            const active = idx === nextIdx;
            btn.setAttribute('aria-selected', String(active));
            btn.classList.toggle('bg-atia-100', active);
            btn.classList.toggle('text-atia-700', active);
            btn.classList.toggle('font-semibold', active);
            btn.classList.toggle('text-ink-secondary', !active);
            btn.classList.toggle('font-medium', !active);

            if (active) {
                if (topTitleEl) topTitleEl.textContent = btn.getAttribute('data-top-title') || '';
                if (topBadgeEl) topBadgeEl.textContent = btn.getAttribute('data-top-badge') || '';
                if (footerLabelEl) footerLabelEl.textContent = btn.getAttribute('data-footer-label') || '';
                if (footerValueEl) footerValueEl.textContent = btn.getAttribute('data-footer-value') || '';
            }
        });

        panels.forEach((panel, idx) => {
            const match = idx === nextIdx;
            if (!match) {
                panel.classList.add('hidden');
                return;
            }
            panel.classList.remove('hidden');

            if (animate && prefersMotion()) {
                gsap.fromTo(
                    panel,
                    { autoAlpha: 0.35, y: 6 },
                    { autoAlpha: 1, y: 0, duration: 0.38, ease: 'power2.out', overwrite: true, clearProps: 'transform,opacity,visibility' }
                );

                const bars = panel.querySelectorAll('.hero-bar');
                if (bars.length) {
                    gsap.fromTo(
                        bars,
                        { scaleY: 0 },
                        { scaleY: 1, transformOrigin: 'bottom center', duration: 0.45, stagger: 0.04, ease: 'back.out(1.2)', overwrite: true, clearProps: 'transform' }
                    );
                }

                const visualItems = panel.querySelectorAll('.hero-visual-item');
                if (visualItems.length) {
                    gsap.fromTo(
                        visualItems,
                        { autoAlpha: 0, y: 8 },
                        { autoAlpha: 1, y: 0, duration: 0.36, stagger: 0.05, ease: 'power2.out', overwrite: true, clearProps: 'transform,opacity,visibility' }
                    );
                }

                const rows = panel.querySelectorAll('.hero-feed-row');
                if (rows.length) {
                    gsap.fromTo(
                        rows,
                        { autoAlpha: 0, x: 12 },
                        { autoAlpha: 1, x: 0, duration: 0.35, stagger: 0.06, ease: 'power2.out', overwrite: true, clearProps: 'transform,opacity,visibility' }
                    );
                }
            }
        });
    };

    const startCycle = () => {
        if (timer) return;
        timer = window.setInterval(() => {
            if (!paused && !document.hidden) {
                activate((currentIdx + 1) % tabs.length, true);
            }
        }, 3200);
    };

    tabs.forEach((btn, idx) => {
        btn.addEventListener('click', () => {
            if (timer) {
                window.clearInterval(timer);
                timer = null;
            }
            activate(idx, true);
            startCycle();
        });
    });

    showcase.addEventListener('mouseenter', () => { paused = true; });
    showcase.addEventListener('mouseleave', () => { paused = false; });
    showcase.addEventListener('focusin', () => { paused = true; });
    showcase.addEventListener('focusout', () => { paused = false; });

    startCycle();
}

function initPhoneInputs() {
    const fields = document.querySelectorAll('[data-phone-field]');
    if (!fields.length) return;

    fields.forEach((field) => {
        const btn = field.querySelector('[data-phone-country-btn]');
        const dropdown = field.querySelector('[data-phone-dropdown]');
        const searchInput = field.querySelector('[data-phone-search]');
        const options = Array.from(field.querySelectorAll('[data-phone-option]'));
        const localInput = field.querySelector('[data-phone-local]');
        const fullInput = field.querySelector('[data-phone-full]');
        const countryInput = field.querySelector('[data-phone-country]');
        const dialInput = field.querySelector('[data-phone-dial]');
        const activeFlag = field.querySelector('[data-phone-active-flag]');
        const activeDial = field.querySelector('[data-phone-active-dial]');
        const hintEl = field.querySelector('[data-phone-hint]');
        const errorEl = field.querySelector('[data-phone-error]');
        const boxEl = field.querySelector('[data-phone-box]');

        if (!btn || !dropdown || !localInput || !fullInput || !countryInput || !dialInput) return;

        let currentMeta = {
            iso: countryInput.value || 'TR',
            name: 'Türkiye',
            dial: dialInput.value || '+90',
            min: 10,
            max: 10,
        };

        const initialOpt = options.find((o) => o.dataset.iso === currentMeta.iso);
        if (initialOpt) {
            currentMeta = {
                iso: initialOpt.dataset.iso,
                name: initialOpt.dataset.name,
                dial: initialOpt.dataset.dial,
                min: Number(initialOpt.dataset.min || 7),
                max: Number(initialOpt.dataset.max || 15),
            };
        }

        const formatLocal = (raw, meta) => {
            let digits = String(raw || '').replace(/\D+/g, '');
            if (meta.dial === '+90') {
                digits = digits.replace(/^0+/, '').slice(0, 10);
                if (digits.length > 8) return `${digits.slice(0, 3)} ${digits.slice(3, 6)} ${digits.slice(6, 8)} ${digits.slice(8)}`;
                if (digits.length > 6) return `${digits.slice(0, 3)} ${digits.slice(3, 6)} ${digits.slice(6)}`;
                if (digits.length > 3) return `${digits.slice(0, 3)} ${digits.slice(3)}`;
                return digits;
            }
            digits = digits.slice(0, meta.max);
            return digits.replace(/(\d{3})(?=\d)/g, '$1 ').trim();
        };

        const showError = (msg) => {
            if (errorEl) {
                errorEl.textContent = msg;
                errorEl.classList.remove('hidden');
            }
            localInput.setAttribute('aria-invalid', 'true');
            if (boxEl) {
                boxEl.classList.remove('border-surface-border', 'bg-[#dce2e8]');
                boxEl.classList.add('border-red-500', 'bg-red-50/40');
            }
        };

        const clearError = () => {
            if (errorEl) {
                errorEl.textContent = '';
                errorEl.classList.add('hidden');
            }
            localInput.setAttribute('aria-invalid', 'false');
            if (boxEl) {
                boxEl.classList.remove('border-red-500', 'bg-red-50/40');
                boxEl.classList.add('border-surface-border', 'bg-[#dce2e8]');
            }
        };

        const syncValue = () => {
            const formatted = formatLocal(localInput.value, currentMeta);
            localInput.value = formatted;
            const digits = formatted.replace(/\D+/g, '');
            fullInput.value = digits ? `${currentMeta.dial} ${formatted}` : '';
            if (digits.length >= currentMeta.min && digits.length <= currentMeta.max) {
                clearError();
            }
        };

        const closeDropdown = () => {
            dropdown.classList.add('hidden');
            btn.setAttribute('aria-expanded', 'false');
        };

        const openDropdown = () => {
            dropdown.classList.remove('hidden');
            btn.setAttribute('aria-expanded', 'true');
            if (searchInput) {
                searchInput.value = '';
                options.forEach((opt) => opt.classList.remove('hidden'));
                window.setTimeout(() => searchInput.focus(), 20);
            }
        };

        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            if (dropdown.classList.contains('hidden')) {
                openDropdown();
            } else {
                closeDropdown();
            }
        });

        options.forEach((opt) => {
            opt.addEventListener('click', () => {
                currentMeta = {
                    iso: opt.dataset.iso,
                    name: opt.dataset.name,
                    dial: opt.dataset.dial,
                    min: Number(opt.dataset.min || 7),
                    max: Number(opt.dataset.max || 15),
                };
                countryInput.value = currentMeta.iso;
                dialInput.value = currentMeta.dial;
                if (activeDial) activeDial.textContent = currentMeta.dial;
                const optFlag = opt.querySelector('[data-option-flag]');
                if (activeFlag && optFlag) activeFlag.innerHTML = optFlag.innerHTML;
                localInput.placeholder = opt.dataset.placeholder || '';

                if (hintEl) {
                    hintEl.textContent = currentMeta.dial === '+90'
                        ? 'Başında 0 olmadan 10 hane girin (örn. 5XX XXX XX XX).'
                        : `${currentMeta.name} (${currentMeta.dial}) formatında numaranızı girin.`;
                }

                options.forEach((item) => {
                    const selected = item === opt;
                    item.setAttribute('aria-selected', selected ? 'true' : 'false');
                    item.classList.toggle('bg-atia-100', selected);
                    item.classList.toggle('font-semibold', selected);
                });

                syncValue();
                closeDropdown();
                localInput.focus();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', () => {
                const q = searchInput.value.trim().toLowerCase();
                options.forEach((opt) => {
                    const hay = opt.dataset.search || '';
                    opt.classList.toggle('hidden', q !== '' && !hay.includes(q));
                });
            });
            searchInput.addEventListener('click', (e) => e.stopPropagation());
        }

        localInput.addEventListener('input', syncValue);
        localInput.addEventListener('blur', () => {
            const digits = localInput.value.replace(/\D+/g, '');
            if (digits.length > 0 && (digits.length < currentMeta.min || digits.length > currentMeta.max)) {
                showError(
                    currentMeta.dial === '+90'
                        ? `${currentMeta.name} telefon numarası alan kodu hariç 10 haneli olmalıdır (örn. 5XX XXX XX XX).`
                        : `${currentMeta.name} için ${currentMeta.min}–${currentMeta.max} haneli geçerli bir numara girin.`
                );
            }
        });

        const form = field.closest('form');
        if (form) {
            form.addEventListener('submit', (e) => {
                syncValue();
                const digits = localInput.value.replace(/\D+/g, '');
                if (digits.length < currentMeta.min || digits.length > currentMeta.max) {
                    e.preventDefault();
                    showError(
                        digits.length === 0
                            ? 'Sizi arayabilmemiz için telefon numaranızı girin.'
                            : (currentMeta.dial === '+90'
                                ? `${currentMeta.name} telefon numarası alan kodu hariç 10 haneli olmalıdır (örn. 5XX XXX XX XX).`
                                : `${currentMeta.name} için ${currentMeta.min}–${currentMeta.max} haneli geçerli bir numara girin.`)
                    );
                    localInput.focus();
                }
            });
        }

        document.addEventListener('click', (e) => {
            if (!field.contains(e.target)) closeDropdown();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeDropdown();
        });

        syncValue();
    });
}
