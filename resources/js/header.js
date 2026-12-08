const headerMenus = Array.from(document.querySelectorAll('[data-header-menu]'));

if (headerMenus.length > 0) {
    const closeMenu = (menu) => menu.removeAttribute('open');
    const closeAll = (except = null) => {
        headerMenus.forEach((menu) => {
            if (menu !== except) closeMenu(menu);
        });
    };

    headerMenus.forEach((menu) => {
        menu.addEventListener('toggle', () => {
            if (menu.open) closeAll(menu);
        });
    });

    document.addEventListener('click', (event) => {
        if (!event.target.closest('[data-header-menu]')) {
            closeAll();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;

        headerMenus.forEach((menu) => {
            if (!menu.open) return;

            closeMenu(menu);
            menu.querySelector('summary')?.focus();
        });
    });
}
