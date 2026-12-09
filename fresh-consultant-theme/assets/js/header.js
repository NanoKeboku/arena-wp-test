document.addEventListener('DOMContentLoaded', function () {
    const searchToggle = document.getElementById('headerSearchToggle');
    const searchDrawer = document.getElementById('headerSearchBar');
    const mobileToggle = document.getElementById('mobileMenuToggle');
    const siteNav = document.getElementById('site-navigation');

    if (searchToggle && searchDrawer) {
        searchToggle.addEventListener('click', function () {
            const isOpen = searchDrawer.hasAttribute('hidden');
            if (isOpen) {
                searchDrawer.removeAttribute('hidden');
                searchToggle.setAttribute('aria-expanded', 'true');
                const input = searchDrawer.querySelector('input[type="search"]');
                if (input) input.focus();
            } else {
                searchDrawer.setAttribute('hidden', '');
                searchToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    if (mobileToggle && siteNav) {
        mobileToggle.addEventListener('click', function () {
            const isOpen = siteNav.classList.toggle('is-open');
            mobileToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }
});