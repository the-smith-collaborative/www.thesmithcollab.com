// Site header: large on load, compact once the page scrolls, plus the mobile
// menu below 900px. Styles are in resources/css/site/layout/header.css.
const header = document.querySelector('.site-header');

if (header) {
    initCompactHeader(header);
    initMobileNav(header);
}

function initCompactHeader(header) {
    const root = document.documentElement;
    // Two thresholds so the header doesn't flicker when the page rests near
    // one line (trackpad bounce, scroll snapping).
    const COMPACT_AT = 64;
    const EXPAND_AT = 16;
    let compact = false;
    let frame = 0;
    let needsMeasure = false;

    // Reserve the header's full (not compact) height on <body>, so compacting
    // never moves the page. Measured with transitions off, inside one frame.
    const measure = () => {
        header.classList.add('is-measuring');
        header.classList.remove('is-scrolled');
        root.style.setProperty('--header-h', `${header.offsetHeight}px`);
        header.classList.toggle('is-scrolled', compact);
        void header.offsetHeight; // apply the compact size before transitions come back
        header.classList.remove('is-measuring');
    };

    const update = () => {
        const y = window.scrollY;
        const next = compact ? y > EXPAND_AT : y > COMPACT_AT;
        if (next !== compact) {
            compact = next;
            header.classList.toggle('is-scrolled', compact);
        }
    };

    // At most one run per frame, and only touch the DOM when the state changes.
    const schedule = (remeasure = false) => {
        needsMeasure ||= remeasure;
        if (frame) return;
        frame = requestAnimationFrame(() => {
            frame = 0;
            update();
            if (needsMeasure) {
                needsMeasure = false;
                measure();
            }
        });
    };

    window.addEventListener('scroll', () => schedule(), { passive: true });
    window.addEventListener('resize', () => schedule(true));
    document.fonts?.ready.then(() => schedule(true));

    compact = window.scrollY > COMPACT_AT;
    measure();
}

function initMobileNav(header) {
    const button = header.querySelector('.nav-toggle');
    const nav = header.querySelector('.site-nav');
    if (!button || !nav) return;

    const wide = window.matchMedia('(min-width: 900px)');

    const setOpen = (open, { returnFocus = false } = {}) => {
        button.setAttribute('aria-expanded', String(open));
        nav.classList.toggle('is-open', open);
        if (!open && returnFocus) button.focus();
    };
    const isOpen = () => button.getAttribute('aria-expanded') === 'true';

    button.addEventListener('click', () => setOpen(!isOpen()));

    // Close after choosing a link (the # links stay on the same page).
    nav.addEventListener('click', (event) => {
        if (event.target.closest('a')) setOpen(false);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isOpen()) setOpen(false, { returnFocus: true });
    });

    // Close when clicking or tapping anywhere outside the header.
    document.addEventListener('click', (event) => {
        if (isOpen() && !header.contains(event.target)) setOpen(false);
    });

    // Close when keyboard focus leaves the header.
    header.addEventListener('focusout', (event) => {
        if (isOpen() && event.relatedTarget && !header.contains(event.relatedTarget)) setOpen(false);
    });

    wide.addEventListener('change', () => setOpen(false));
}

// Lift the floating navigation links while the footer's legal row is on screen,
// so it doesn't cover the links or the staff crab at the end of that row.
const floatingLinks = document.querySelectorAll('.back-to-top, .staff-return');
const legalRow = document.querySelector('.footer-legal');
if (floatingLinks.length && legalRow && 'IntersectionObserver' in window) {
    new IntersectionObserver(([entry]) => {
        floatingLinks.forEach(link => link.classList.toggle('is-lifted', entry.isIntersecting));
    }).observe(legalRow);
}
