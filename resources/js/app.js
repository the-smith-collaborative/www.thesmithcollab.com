// Header: large on load, compact once the page scrolls (styles in site/layout/header.css).
const header = document.querySelector('.site-header');

if (header) {
    const update = () => header.classList.toggle('is-scrolled', window.scrollY > 40);
    window.addEventListener('scroll', update, { passive: true });
    update();
}
