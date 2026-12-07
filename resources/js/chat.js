const chat = document.querySelector('[data-chat]');

if (chat) {
    const messagesEl = chat.querySelector('[data-chat-messages]');
    const form = chat.querySelector('[data-chat-form]');
    const input = chat.querySelector('[data-chat-input]');
    const submit = chat.querySelector('[data-chat-submit]');
    const empty = chat.querySelector('[data-chat-empty]');
    const historyButton = chat.querySelector('[data-chat-history]');
    const feedUrl = chat.dataset.chatFeed;
    const storeUrl = chat.dataset.chatStore;
    const historyUrl = chat.dataset.chatHistoryUrl;
    const currentUserId = Number(chat.dataset.chatUser);
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    const pollInterval = 7000;

    let lastId = Number(chat.dataset.chatLastId) || 0;
    let firstId = Number(chat.dataset.chatFirstId) || 0;
    let sending = false;
    let polling = false;
    let loadingHistory = false;

    const isNearBottom = () => {
        if (!messagesEl) return false;

        return messagesEl.scrollHeight - messagesEl.scrollTop - messagesEl.clientHeight < 120;
    };

    const scrollToBottom = () => {
        if (messagesEl) messagesEl.scrollTop = messagesEl.scrollHeight;
    };

    const createMessageElement = (message) => {
        const own = Number(message.sender_id) === currentUserId;
        const wrapper = document.createElement('div');
        wrapper.className = `flex ${own ? 'justify-end' : 'justify-start'}`;
        wrapper.dataset.messageId = String(message.id);

        const bubble = document.createElement('div');
        bubble.className = own
            ? 'max-w-[85%] rounded-2xl rounded-br-md bg-blue-600 px-4 py-3 text-sm text-white shadow-sm'
            : 'max-w-[85%] rounded-2xl rounded-bl-md border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm';

        if (!own) {
            const name = document.createElement('p');
            name.className = 'mb-1 text-xs font-semibold text-slate-500';
            name.textContent = message.sender_name || '';
            bubble.appendChild(name);
        }

        const body = document.createElement('p');
        body.className = 'whitespace-pre-line break-words leading-6';
        body.textContent = message.body ?? '';
        bubble.appendChild(body);

        const meta = document.createElement('p');
        meta.className = own ? 'mt-2 text-right text-[11px] text-blue-100' : 'mt-2 text-[11px] text-slate-400';
        meta.textContent = message.time ?? '';
        bubble.appendChild(meta);

        wrapper.appendChild(bubble);

        return wrapper;
    };

    const appendMessage = (message) => {
        if (!messagesEl || messagesEl.querySelector(`[data-message-id="${message.id}"]`)) {
            return false;
        }

        empty?.remove();
        messagesEl.appendChild(createMessageElement(message));

        return true;
    };

    const poll = async () => {
        if (polling || document.hidden || !feedUrl) return;

        polling = true;

        try {
            const response = await fetch(`${feedUrl}?after=${encodeURIComponent(lastId)}`, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });

            if (!response.ok) return;

            const data = await response.json();
            const shouldScroll = isNearBottom();
            let added = false;

            (data.messages ?? []).forEach((message) => {
                if (appendMessage(message)) {
                    lastId = Math.max(lastId, Number(message.id));

                    if (firstId === 0) {
                        firstId = Number(message.id);
                    }

                    added = true;
                }
            });

            if (added && shouldScroll) scrollToBottom();
        } catch (error) {
            // A network hiccup: the next poll will retry.
        } finally {
            polling = false;
        }
    };

    const loadHistory = async () => {
        if (!messagesEl || !historyUrl || historyButton === null || loadingHistory) return;

        loadingHistory = true;
        historyButton.disabled = true;

        try {
            const response = await fetch(`${historyUrl}?before=${encodeURIComponent(firstId)}`, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });

            if (!response.ok) return;

            const data = await response.json();
            const previousHeight = messagesEl.scrollHeight;
            const previousTop = messagesEl.scrollTop;
            const fragment = document.createDocumentFragment();
            let newFirstId = firstId;

            (data.messages ?? []).forEach((message) => {
                if (!messagesEl.querySelector(`[data-message-id="${message.id}"]`)) {
                    fragment.appendChild(createMessageElement(message));
                    newFirstId = Math.min(newFirstId, Number(message.id));
                }
            });

            messagesEl.insertBefore(fragment, messagesEl.firstChild);
            firstId = newFirstId;
            messagesEl.scrollTop = previousTop + (messagesEl.scrollHeight - previousHeight);

            if (!data.has_more) {
                historyButton.remove();
            }
        } catch (error) {
            // Keep the button visible so the user can retry.
        } finally {
            loadingHistory = false;

            if (historyButton.isConnected) {
                historyButton.disabled = false;
            }
        }
    };

    form?.addEventListener('submit', async (event) => {
        if (!storeUrl || !input) return;

        event.preventDefault();

        const body = input.value.trim();

        if (body === '' || sending) return;

        sending = true;

        if (submit) submit.disabled = true;

        try {
            const response = await fetch(storeUrl, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new FormData(form),
                credentials: 'same-origin',
            });

            if (!response.ok) {
                // Fall back to a regular form submit so the server can render errors.
                form.submit();
                return;
            }

            const data = await response.json();

            if (data?.message) {
                appendMessage(data.message);
                lastId = Math.max(lastId, Number(data.message.id));

                if (firstId === 0) {
                    firstId = Number(data.message.id);
                }

                input.value = '';
                scrollToBottom();
            }
        } catch (error) {
            form.submit();
        } finally {
            sending = false;
            if (submit) submit.disabled = false;
            input.focus();
        }
    });

    historyButton?.addEventListener('click', loadHistory);

    input?.addEventListener('keydown', (event) => {
        if ((event.metaKey || event.ctrlKey) && event.key === 'Enter') {
            event.preventDefault();
            form?.requestSubmit();
        }
    });

    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) poll();
    });

    scrollToBottom();
    setInterval(poll, pollInterval);
}
