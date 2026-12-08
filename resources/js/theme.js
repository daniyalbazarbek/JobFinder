const storageKey = 'jobfinder-theme';
const systemTheme = window.matchMedia('(prefers-color-scheme: dark)');
const toggles = document.querySelectorAll('[data-theme-toggle]');

const readPreference = () => {
    try {
        const value = localStorage.getItem(storageKey);
        return value === 'dark' || value === 'light' ? value : null;
    } catch {
        return null;
    }
};

let preference = readPreference();

const applyTheme = (dark) => {
    document.documentElement.classList.toggle('dark', dark);
    toggles.forEach((toggle) => toggle.setAttribute('aria-pressed', String(dark)));
};

applyTheme(preference ? preference === 'dark' : systemTheme.matches);

toggles.forEach((toggle) => {
    toggle.addEventListener('click', () => {
        const dark = !document.documentElement.classList.contains('dark');
        preference = dark ? 'dark' : 'light';
        applyTheme(dark);

        try {
            localStorage.setItem(storageKey, preference);
        } catch {
            // Switching still works when browser storage is unavailable.
        }
    });
});

systemTheme.addEventListener('change', (event) => {
    if (preference === null) applyTheme(event.matches);
});

window.addEventListener('storage', (event) => {
    if (event.key !== storageKey && event.key !== null) return;
    preference = readPreference();
    applyTheme(preference ? preference === 'dark' : systemTheme.matches);
});
