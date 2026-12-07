const flashRegion = document.querySelector('[data-flash-region]');

if (flashRegion) {
    const dismiss = (element) => {
        element.classList.add('opacity-0', 'transition', 'duration-300');

        window.setTimeout(() => {
            element.remove();

            if (flashRegion.children.length === 0) {
                flashRegion.remove();
            }
        }, 300);
    };

    flashRegion.querySelectorAll('[data-flash]').forEach((flash) => {
        flash.querySelector('[data-flash-close]')?.addEventListener('click', () => dismiss(flash));

        if (flash.dataset.flashType !== 'error') {
            window.setTimeout(() => {
                if (flash.isConnected) dismiss(flash);
            }, 6000);
        }
    });
}
