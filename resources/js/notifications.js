const notificationWidgets = Array.from(document.querySelectorAll('[data-notification-widget]'));

if (notificationWidgets.length > 0) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

    const setUnreadCount = (count) => {
        const normalized = Math.max(0, Number(count) || 0);

        document.querySelectorAll('[data-notification-badge]').forEach((badge) => {
            badge.textContent = normalized > 9 ? '9+' : String(normalized);
            badge.classList.toggle('hidden', normalized === 0);
        });

        document.querySelectorAll('[data-notification-read-all]').forEach((button) => {
            button.disabled = normalized === 0;
        });
    };

    const closeWidget = (widget) => {
        widget.querySelector('[data-notification-panel]')?.classList.add('hidden');
        widget.querySelector('[data-notification-toggle]')?.setAttribute('aria-expanded', 'false');
    };

    const closeAllWidgets = (except = null) => {
        notificationWidgets.forEach((widget) => {
            if (widget !== except) closeWidget(widget);
        });
    };

    const renderNotifications = (widget, notifications) => {
        const list = widget.querySelector('[data-notification-list]');

        if (!list) return;

        list.replaceChildren();

        if (!notifications.length) {
            const empty = document.createElement('p');
            empty.className = 'px-4 py-8 text-center text-sm text-slate-500';
            empty.textContent = widget.dataset.notificationEmptyText || '';
            list.appendChild(empty);

            return;
        }

        notifications.forEach((item) => {
            const link = document.createElement('a');
            link.href = item.url;
            link.className = `flex gap-3 border-b border-slate-100 px-4 py-3 transition last:border-b-0 hover:bg-slate-50 ${item.read ? '' : 'bg-blue-50/40'}`;

            const dot = document.createElement('span');
            dot.className = item.read
                ? 'mt-1.5 h-2 w-2 shrink-0 rounded-full bg-slate-300'
                : 'mt-1.5 h-2 w-2 shrink-0 rounded-full bg-blue-600';
            link.appendChild(dot);

            const body = document.createElement('span');
            body.className = 'min-w-0';

            const title = document.createElement('span');
            title.className = 'block text-sm font-semibold text-slate-900';
            title.textContent = item.title || '';
            body.appendChild(title);

            const message = document.createElement('span');
            message.className = 'mt-0.5 line-clamp-2 block text-xs leading-5 text-slate-500';
            message.textContent = item.message || '';
            body.appendChild(message);

            if (item.time) {
                const time = document.createElement('span');
                time.className = 'mt-1 block text-[11px] text-slate-400';
                time.textContent = item.time;
                body.appendChild(time);
            }

            link.appendChild(body);
            list.appendChild(link);
        });
    };

    const loadRecent = async (widget) => {
        const list = widget.querySelector('[data-notification-list]');
        const url = widget.dataset.notificationRecentUrl;

        if (!list || !url) return;

        list.innerHTML = '';
        const loading = document.createElement('p');
        loading.className = 'px-4 py-8 text-center text-sm text-slate-500';
        loading.textContent = widget.dataset.notificationLoadingText || '';
        list.appendChild(loading);

        try {
            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });

            if (!response.ok) return;

            const data = await response.json();
            setUnreadCount(data.unread_count);
            renderNotifications(widget, data.notifications ?? []);
        } catch (error) {
            // Leave the loading state; the user can reopen the panel.
        }
    };

    notificationWidgets.forEach((widget) => {
        const toggle = widget.querySelector('[data-notification-toggle]');
        const panel = widget.querySelector('[data-notification-panel]');
        const readAll = widget.querySelector('[data-notification-read-all]');

        toggle?.addEventListener('click', () => {
            const willOpen = panel?.classList.contains('hidden');

            if (!willOpen) {
                closeWidget(widget);
                return;
            }

            closeAllWidgets(widget);
            panel?.classList.remove('hidden');
            toggle.setAttribute('aria-expanded', 'true');
            loadRecent(widget);
        });

        readAll?.addEventListener('click', async () => {
            const url = widget.dataset.notificationReadAllUrl;

            if (!url) return;

            readAll.disabled = true;

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    credentials: 'same-origin',
                });

                if (!response.ok) return;

                setUnreadCount(0);
                await loadRecent(widget);
            } catch (error) {
                readAll.disabled = false;
            }
        });
    });

    document.addEventListener('click', (event) => {
        if (!event.target.closest('[data-notification-widget]')) {
            closeAllWidgets();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            notificationWidgets.forEach((widget) => {
                if (widget.querySelector('[data-notification-panel]')?.classList.contains('hidden')) return;

                closeWidget(widget);
                widget.querySelector('[data-notification-toggle]')?.focus();
            });
        }
    });

    const refreshUnreadCount = async () => {
        if (document.hidden) return;

        const widget = notificationWidgets[0];
        const url = widget?.dataset.notificationUnreadUrl;

        if (!url) return;

        try {
            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });

            if (!response.ok) return;

            const data = await response.json();
            setUnreadCount(data.count);
        } catch (error) {
            // Ignore transient errors; the next tick retries.
        }
    };

    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) refreshUnreadCount();
    });

    setInterval(refreshUnreadCount, 30000);
}
