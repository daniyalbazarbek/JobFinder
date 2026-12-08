import './bootstrap';
import './theme';
import './assistant';
import './resume-autofill';
import './resume-sections';
import './chat';
import './chat-badge';
import './flash';
import './notifications';
import './forms';
import './header';
import './vacancy-form';

const mobileNav = document.querySelector('[data-mobile-nav]');

if (mobileNav) {
    const toggle = mobileNav.querySelector('[data-mobile-nav-toggle]');
    const menu = mobileNav.querySelector('[data-mobile-nav-menu]');
    const openIcon = toggle?.querySelector('[data-menu-open-icon]');
    const closeIcon = toggle?.querySelector('[data-menu-close-icon]');

    const closeMenu = (restoreFocus = false) => {
        if (!toggle || !menu) return;

        menu.classList.add('hidden');
        toggle.setAttribute('aria-expanded', 'false');
        openIcon?.classList.remove('hidden');
        closeIcon?.classList.add('hidden');

        if (restoreFocus) toggle.focus();
    };

    toggle?.addEventListener('click', () => {
        const willOpen = menu?.classList.contains('hidden');

        if (!willOpen) {
            closeMenu();
            return;
        }

        menu?.classList.remove('hidden');
        toggle.setAttribute('aria-expanded', 'true');
        openIcon?.classList.add('hidden');
        closeIcon?.classList.remove('hidden');
        menu?.querySelector('a, button')?.focus();
    });

    document.addEventListener('click', (event) => {
        if (!mobileNav.contains(event.target)) closeMenu();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && toggle?.getAttribute('aria-expanded') === 'true') {
            closeMenu(true);
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) closeMenu();
    });
}

const filtersToggle = document.querySelector('[data-filters-toggle]');
const filtersPanel = document.querySelector('[data-filters-panel]');
const filtersBackdrop = document.querySelector('[data-filters-backdrop]');

if (filtersToggle && filtersPanel && filtersBackdrop) {
    const filtersCloseButtons = filtersPanel.querySelectorAll('[data-filters-close]');

    const openFilters = () => {
        filtersPanel.classList.remove('hidden');
        filtersBackdrop.classList.remove('hidden');
        filtersToggle.setAttribute('aria-expanded', 'true');
        document.body.classList.add('overflow-hidden');
        filtersPanel.querySelector('input')?.focus();
    };

    const closeFilters = (restoreFocus = false) => {
        filtersPanel.classList.add('hidden');
        filtersBackdrop.classList.add('hidden');
        filtersToggle.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('overflow-hidden');

        if (restoreFocus) filtersToggle.focus();
    };

    filtersToggle.addEventListener('click', () => {
        if (filtersPanel.classList.contains('hidden')) {
            openFilters();
        } else {
            closeFilters();
        }
    });

    filtersCloseButtons.forEach((button) => {
        button.addEventListener('click', () => closeFilters(true));
    });

    filtersBackdrop.addEventListener('click', () => closeFilters(true));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !filtersPanel.classList.contains('hidden')) {
            closeFilters(true);
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024 && !filtersPanel.classList.contains('hidden')) {
            closeFilters();
        }
    });
}

const applyModal = document.getElementById('apply-modal');
const applyModalOpen = document.querySelector('[data-open-apply-modal]');
const applyModalClose = applyModal?.querySelector('[data-close-apply-modal]');

if (applyModal && applyModalOpen && applyModalClose) {
    const closeModal = () => {
        applyModal.classList.add('hidden');
        applyModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
        applyModalOpen.focus();
    };

    applyModalOpen.addEventListener('click', () => {
        applyModal.classList.remove('hidden');
        applyModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
        applyModalClose.focus();
    });

    applyModalClose.addEventListener('click', closeModal);

    applyModal.addEventListener('click', (event) => {
        if (event.target === applyModal) closeModal();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !applyModal.classList.contains('hidden')) closeModal();
    });

    applyModal.addEventListener('keydown', (event) => {
        if (event.key !== 'Tab' || applyModal.classList.contains('hidden')) return;

        const focusable = Array.from(applyModal.querySelectorAll(
            'a[href], button:not([disabled]), textarea:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), [tabindex]:not([tabindex="-1"])'
        )).filter((element) => element.offsetParent !== null);

        if (focusable.length === 0) return;

        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });
}
