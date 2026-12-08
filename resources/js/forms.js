document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    const target = document.getElementById(button.dataset.passwordToggle);

    if (!target) return;

    const openIcon = button.querySelector('[data-eye-open]');
    const closedIcon = button.querySelector('[data-eye-closed]');
    const showLabel = button.getAttribute('aria-label') || '';
    const hideLabel = button.dataset.hideLabel || showLabel;

    button.addEventListener('click', () => {
        const willShow = target.type === 'password';

        target.type = willShow ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(willShow));
        button.setAttribute('aria-label', willShow ? hideLabel : showLabel);
        openIcon?.classList.toggle('hidden', willShow);
        closedIcon?.classList.toggle('hidden', !willShow);
    });
});

document.querySelectorAll('form[data-submit-loading]').forEach((form) => {
    form.addEventListener('submit', () => {
        const button = form.querySelector('button[type="submit"]');

        if (!button || button.disabled) return;

        button.disabled = true;
        button.classList.add('cursor-not-allowed', 'opacity-70');
        button.dataset.originalText = button.textContent;
        button.textContent = form.dataset.loadingText || button.dataset.loadingText || '…';
    });
});
