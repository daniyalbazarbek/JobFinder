const badge = document.querySelector('[data-chat-badge]');

if (badge) {
    const url = badge.dataset.chatUnreadUrl;
    const counter = badge.querySelector('[data-chat-badge-count]');
    const interval = 30000;

    const render = (count) => {
        if (!counter) return;

        counter.textContent = count > 9 ? '9+' : String(count);
        counter.classList.toggle('hidden', count === 0);
    };

    const refresh = async () => {
        if (!url || document.hidden) return;

        try {
            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });

            if (!response.ok) return;

            const data = await response.json();
            render(Number(data.count) || 0);
        } catch (error) {
            // Ignore transient network errors; the next tick retries.
        }
    };

    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) refresh();
    });

    setInterval(refresh, interval);
}
