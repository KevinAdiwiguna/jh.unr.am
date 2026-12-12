import gsap from 'gsap';
import ScrollTrigger from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
const desktop = window.matchMedia('(min-width: 1024px)').matches;

/* ------------------------------------------------------------------ */
/* Theme                                                               */
/* ------------------------------------------------------------------ */

const themeQuery = window.matchMedia('(prefers-color-scheme: dark)');
let themeMediaBound = false;

function readStoredTheme() {
    try {
        return localStorage.getItem('theme');
    } catch (error) {
        return null;
    }
}

function applyTheme(theme, persist = false) {
    const dark = theme === 'dark';

    document.documentElement.classList.toggle('dark', dark);

    if (persist) {
        try {
            localStorage.setItem('theme', theme);
        } catch (error) {
            /* Storage unavailable — theme still applies for this page. */
        }
    }

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.setAttribute('aria-pressed', String(dark));
        button.setAttribute('aria-label', dark ? 'Switch to light theme' : 'Switch to dark theme');
    });
}

function initTheme() {
    if (document.documentElement.hasAttribute('data-theme-fixed')) {
        return;
    }

    const toggles = Array.from(document.querySelectorAll('[data-theme-toggle]'));

    applyTheme(readStoredTheme() || (themeQuery.matches ? 'dark' : 'light'));

    toggles.forEach((button) => {
        if (button.dataset.themeBound === 'true') {
            return;
        }

        button.dataset.themeBound = 'true';

        button.addEventListener('click', () => {
            const next = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
            applyTheme(next, true);
        });
    });

    if (!themeMediaBound) {
        themeMediaBound = true;

        themeQuery.addEventListener('change', (event) => {
            if (!readStoredTheme()) {
                applyTheme(event.matches ? 'dark' : 'light');
            }
        });
    }
}

/* ------------------------------------------------------------------ */
/* Navigation                                                          */
/* ------------------------------------------------------------------ */

function initNavigation() {
    const nav = document.querySelector('[data-nav]');

    if (!nav) {
        return;
    }

    const onScroll = () => {
        nav.dataset.scrolled = window.scrollY > 24 ? 'true' : 'false';
    };

    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    const toggle = nav.querySelector('[data-nav-toggle]');
    const panel = nav.querySelector('[data-nav-panel]');

    if (toggle && panel) {
        const setOpen = (open) => {
            toggle.setAttribute('aria-expanded', String(open));
            panel.hidden = !open;
        };

        toggle.addEventListener('click', () => {
            setOpen(toggle.getAttribute('aria-expanded') !== 'true');
        });

        panel.addEventListener('click', (event) => {
            if (event.target.closest('a')) {
                setOpen(false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                setOpen(false);
            }
        });
    }
}

/* ------------------------------------------------------------------ */
/* Motion                                                              */
/* ------------------------------------------------------------------ */

function initMotion() {
    if (prefersReducedMotion) {
        return;
    }

    document.documentElement.classList.add('gsap');

    const safety = window.setTimeout(() => {
        document.querySelectorAll('[data-reveal]').forEach((el) => {
            el.style.opacity = '1';
            el.style.clipPath = 'none';
        });

        document.querySelectorAll('[data-hero-media], [data-hero-name], [data-hero-line]').forEach((el) => {
            el.style.opacity = '1';
            el.style.clipPath = 'none';
        });
    }, 3000);

    const hero = document.querySelector('[data-hero]');

    if (hero) {
        const timeline = gsap.timeline({
            defaults: { ease: 'power3.out', duration: 0.8 },
            onComplete: () => window.clearTimeout(safety),
        });

        const nav = document.querySelector('.site-nav__inner');
        const media = hero.querySelector('[data-hero-media]');
        const name = hero.querySelector('[data-hero-name]');
        const lines = hero.querySelectorAll('[data-hero-line]');
        const meta = hero.querySelectorAll('[data-hero-meta]');
        const cells = hero.querySelectorAll('[data-hero-cell]');

        if (nav) {
            timeline.from(nav, { y: -14, opacity: 0, duration: 0.55 }, 0);
        }

        if (media) {
            timeline.fromTo(
                media,
                { clipPath: 'inset(0 0 100% 0)' },
                { clipPath: 'inset(0 0 0% 0)', duration: 0.95 },
                0.12,
            );
        }

        if (lines.length) {
            timeline.fromTo(
                lines,
                { clipPath: 'inset(0 0 105% 0)', yPercent: 28 },
                {
                    clipPath: 'inset(0 0 -8% 0)',
                    yPercent: 0,
                    duration: 0.95,
                    stagger: 0.1,
                    ease: 'power3.out',
                },
                0.22,
            );
        } else if (name) {
            timeline.fromTo(
                name,
                { clipPath: 'inset(0 0 105% 0)', y: 10 },
                { clipPath: 'inset(0 0 -5% 0)', y: 0, duration: 0.9 },
                0.22,
            );
        }

        if (meta.length) {
            timeline.from(meta, { y: 14, opacity: 0, stagger: 0.08, duration: 0.6 }, 0.5);
        }

        if (cells.length) {
            timeline.from(cells, { y: 22, opacity: 0, stagger: 0.08, duration: 0.7 }, 0.6);
        }
    }

    const revealElements = Array.from(document.querySelectorAll('[data-reveal]'));

    const siblingIndex = (el) => {
        const parent = el.parentElement;

        if (!parent) {
            return 0;
        }

        const siblings = Array.from(parent.children).filter((child) => child.hasAttribute('data-reveal'));

        return Math.max(0, siblings.indexOf(el));
    };

    revealElements.forEach((el) => {
        if (el.closest('[data-hero]')) {
            return;
        }

        const masked = el.dataset.reveal === 'mask';
        const explicitDelay = el.dataset.revealDelay;
        const delay = explicitDelay !== undefined
            ? Number(explicitDelay)
            : Math.min(siblingIndex(el) * 0.06, 0.36);

        gsap.fromTo(
            el,
            {
                opacity: 0,
                y: masked ? 0 : 20,
                clipPath: masked ? 'inset(0 0 100% 0)' : 'none',
            },
            {
                opacity: 1,
                y: 0,
                clipPath: masked ? 'inset(0 0 -2% 0)' : 'none',
                duration: 0.75,
                delay,
                ease: 'power2.out',
                scrollTrigger: {
                    trigger: el,
                    start: 'top 90%',
                    once: true,
                },
            },
        );
    });

    initCounters();

    if (!desktop || !finePointer) {
        return;
    }

    document.querySelectorAll('[data-parallax]').forEach((el) => {
        const distance = Number(el.dataset.parallax || 24);
        const scope = el.closest('[data-parallax-scope]') || el;

        gsap.to(el, {
            y: distance,
            ease: 'none',
            scrollTrigger: {
                trigger: scope,
                start: 'top bottom',
                end: 'bottom top',
                scrub: 0.8,
            },
        });
    });

    document.querySelectorAll('[data-media-parallax] img').forEach((img) => {
        gsap.fromTo(
            img,
            { yPercent: -6, scale: 1.1 },
            {
                yPercent: 6,
                scale: 1.1,
                ease: 'none',
                scrollTrigger: {
                    trigger: img.closest('[data-media-parallax]'),
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1,
                },
            },
        );
    });
}

/* ------------------------------------------------------------------ */
/* Counters                                                            */
/* ------------------------------------------------------------------ */

function initCounters() {
    const targets = document.querySelectorAll('[data-count]');

    if (!targets.length || prefersReducedMotion) {
        return;
    }

    const formatter = new Intl.NumberFormat('en-US');

    targets.forEach((el) => {
        if (el.dataset.countBound === 'true') {
            return;
        }

        el.dataset.countBound = 'true';

        const target = Number(el.dataset.count);

        if (! Number.isFinite(target) || target <= 0) {
            return;
        }

        const state = { value: 0 };
        const duration = Number(el.dataset.countDuration || 1.4);
        const delay = Number(el.dataset.countDelay || 0);

        gsap.to(state, {
            value: target,
            duration,
            delay,
            ease: 'power2.out',
            scrollTrigger: {
                trigger: el,
                start: 'top 96%',
                once: true,
            },
            onUpdate: () => {
                el.textContent = formatter.format(Math.round(state.value));
            },
            onComplete: () => {
                el.textContent = formatter.format(target);
            },
        });
    });
}

/* ------------------------------------------------------------------ */
/* Reading progress                                                    */
/* ------------------------------------------------------------------ */

function initReadingProgress() {
    const track = document.querySelector('[data-reading-progress]');

    if (!track || track.dataset.progressBound === 'true') {
        return;
    }

    track.dataset.progressBound = 'true';

    const bar = track.querySelector('span');

    if (!bar) {
        return;
    }

    const update = () => {
        const doc = document.documentElement;
        const max = doc.scrollHeight - window.innerHeight;
        const progress = max > 4 ? Math.min(1, Math.max(0, doc.scrollTop / max)) : 0;

        bar.style.transform = `scaleX(${progress.toFixed(4)})`;
    };

    update();
    window.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
}

/* ------------------------------------------------------------------ */
/* Publication drawer                                                  */
/* ------------------------------------------------------------------ */

function initDrawer() {
    const drawer = document.querySelector('[data-drawer]');

    if (!drawer) {
        return;
    }

    const panel = drawer.querySelector('[data-drawer-panel]');
    const closeButton = drawer.querySelector('[data-drawer-close]');
    const backdrop = drawer.querySelector('[data-drawer-backdrop]');
    const status = document.querySelector('[data-copy-status]');
    let lastFocused = null;

    const focusables = () =>
        Array.from(
            panel.querySelectorAll(
                'a[href], button:not([disabled]), input, select, textarea, [tabindex]:not([tabindex="-1"])',
            ),
        );

    const open = async (url, trigger) => {
        lastFocused = trigger || document.activeElement;
        panel.innerHTML = '<p class="meta-line p-6">Loading…</p>';

        try {
            const response = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });

            if (!response.ok) {
                throw new Error('Request failed');
            }

            panel.innerHTML = await response.text();
            drawer.dataset.open = 'true';
            drawer.removeAttribute('inert');
            document.body.style.overflow = 'hidden';
            (focusables()[0] || closeButton).focus();
        } catch (error) {
            panel.innerHTML =
                '<div class="p-6"><p class="prose-editorial">Unable to load this publication. Please try again.</p></div>';
        }
    };

    const close = () => {
        drawer.dataset.open = 'false';
        drawer.setAttribute('inert', '');
        document.body.style.overflow = '';

        if (lastFocused) {
            lastFocused.focus();
        }
    };

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-drawer-trigger]');

        if (trigger) {
            event.preventDefault();
            open(trigger.dataset.drawerTrigger, trigger);
            return;
        }

        if (event.target.closest('[data-drawer-close]') || event.target.closest('[data-drawer-backdrop]')) {
            event.preventDefault();
            close();
            return;
        }

        const copyButton = event.target.closest('[data-copy-target]');

        if (copyButton) {
            event.preventDefault();
            const scope = copyButton.closest('[data-drawer-panel]') || document;
            const target = scope.querySelector(copyButton.dataset.copyTarget);
            const text = target ? target.textContent.trim() : '';
            const successMessage = copyButton.dataset.copyMessage || 'Citation copied to clipboard.';

            const done = () => {
                if (status) {
                    status.textContent = successMessage;
                }

                const original = copyButton.textContent;
                copyButton.textContent = 'Copied';
                window.setTimeout(() => {
                    copyButton.textContent = original;
                }, 1800);
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(done).catch(done);
            } else {
                const helper = document.createElement('textarea');
                helper.value = text;
                helper.setAttribute('readonly', '');
                helper.style.position = 'absolute';
                helper.style.left = '-9999px';
                document.body.appendChild(helper);
                helper.select();
                document.execCommand('copy');
                document.body.removeChild(helper);
                done();
            }
        }
    });

    drawer.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            close();
            return;
        }

        if (event.key !== 'Tab') {
            return;
        }

        const items = focusables();

        if (!items.length) {
            return;
        }

        const first = items[0];
        const last = items[items.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });

    if (!document.body.hasAttribute('data-initialised-drawer')) {
        document.body.setAttribute('data-initialised-drawer', 'true');
    }
}

/* ------------------------------------------------------------------ */
/* Gallery lightbox                                                    */
/* ------------------------------------------------------------------ */

function initLightbox() {
    const dialog = document.querySelector('[data-lightbox]');

    if (!dialog) {
        return;
    }

    const image = dialog.querySelector('[data-lightbox-image]');
    const caption = dialog.querySelector('[data-lightbox-caption]');
    const credit = dialog.querySelector('[data-lightbox-credit]');
    const closeButton = dialog.querySelector('[data-lightbox-close]');

    if (dialog.dataset.lightboxBound !== 'true') {
        dialog.dataset.lightboxBound = 'true';

        document.addEventListener('click', (event) => {
            const trigger = event.target.closest('[data-lightbox-trigger]');

            if (!trigger) {
                return;
            }

            event.preventDefault();

            image.src = trigger.dataset.full || trigger.getAttribute('href');
            image.alt = trigger.dataset.alt || '';
            caption.textContent = trigger.dataset.caption || '';
            credit.textContent = trigger.dataset.credit || '';

            dialog.showModal();
            closeButton?.focus();
        });

        closeButton?.addEventListener('click', () => dialog.close());

        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) {
                dialog.close();
            }
        });
    }
}

/* ------------------------------------------------------------------ */
/* Admin navigation                                                    */
/* ------------------------------------------------------------------ */

function initAdminNav() {
    const sidebar = document.querySelector('[data-admin-sidebar]');
    const toggle = document.querySelector('[data-admin-toggle]');

    if (!sidebar || !toggle || toggle.dataset.adminNavBound === 'true') {
        return;
    }

    toggle.dataset.adminNavBound = 'true';

    const backdrop = document.querySelector('[data-admin-backdrop]');
    const closeButton = document.querySelector('[data-admin-close]');
    const desktopQuery = window.matchMedia('(min-width: 1024px)');

    const syncInert = () => {
        const hidden = !desktopQuery.matches && !sidebar.classList.contains('is-open');
        sidebar.toggleAttribute('inert', hidden);
    };

    const open = () => {
        sidebar.classList.add('is-open');
        backdrop?.classList.add('is-open');
        toggle.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
        syncInert();
        sidebar.querySelector('a[href], button')?.focus();
    };

    const shut = (returnFocus = true) => {
        sidebar.classList.remove('is-open');
        backdrop?.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
        syncInert();

        if (returnFocus) {
            toggle.focus();
        }
    };

    syncInert();

    toggle.addEventListener('click', () => {
        if (sidebar.classList.contains('is-open')) {
            shut();
        } else {
            open();
        }
    });

    closeButton?.addEventListener('click', () => shut());
    backdrop?.addEventListener('click', () => shut());

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && sidebar.classList.contains('is-open')) {
            shut();
        }
    });

    desktopQuery.addEventListener('change', (event) => {
        if (event.matches) {
            sidebar.classList.remove('is-open');
            backdrop?.classList.remove('is-open');
            document.body.style.overflow = '';
        }

        syncInert();
    });
}

/* ------------------------------------------------------------------ */
/* Filter helpers                                                      */
/* ------------------------------------------------------------------ */

function initAutoSubmit() {
    document.querySelectorAll('[data-auto-submit]').forEach((control) => {
        control.addEventListener('change', () => {
            control.form?.requestSubmit();
        });
    });
}

/* ------------------------------------------------------------------ */

const boot = () => {
    initTheme();
    initNavigation();
    initMotion();
    initDrawer();
    initLightbox();
    initAdminNav();
    initReadingProgress();
    initAutoSubmit();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}

document.addEventListener('turbo:load', boot);
