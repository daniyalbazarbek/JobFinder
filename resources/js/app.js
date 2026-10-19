import './bootstrap';
import './theme';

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
}
