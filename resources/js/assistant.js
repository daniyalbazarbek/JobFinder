const assistant = document.querySelector('[data-assistant]');

if (assistant) {
    const toggle = assistant.querySelector('[data-assistant-toggle]');
    const panel = assistant.querySelector('[data-assistant-panel]');
    const closeButton = assistant.querySelector('[data-assistant-close]');
    const clearButton = assistant.querySelector('[data-assistant-clear]');
    const form = assistant.querySelector('[data-assistant-form]');
    const input = assistant.querySelector('[data-assistant-input]');
    const sendButton = assistant.querySelector('[data-assistant-send]');
    const messages = assistant.querySelector('[data-assistant-messages]');
    const suggestions = assistant.querySelector('[data-assistant-suggestions]');
    const greeting = assistant.querySelector('[data-assistant-greeting]');

    const i18nElement = document.getElementById('assistant-i18n');
    const i18n = i18nElement ? JSON.parse(i18nElement.textContent) : {};

    const endpoint = assistant.dataset.endpoint;
    const csrf = assistant.dataset.csrf;
    const vacancyId = assistant.dataset.vacancyId;
    const storageKey = 'jobfinder.assistant.history';

    let history = [];
    let busy = false;

    if (toggle && panel && form && input && sendButton && messages) {
        try {
            const stored = JSON.parse(sessionStorage.getItem(storageKey) || '[]');
            history = Array.isArray(stored)
                ? stored.filter((entry) => entry && ['user', 'assistant'].includes(entry.role) && typeof entry.content === 'string')
                : [];
        } catch {
            history = [];
        }

        const scrollToBottom = () => {
            messages.scrollTop = messages.scrollHeight;
        };

        const appendBubble = (role, text) => {
            const bubble = document.createElement('div');
            bubble.dataset.assistantMessage = '';
            bubble.className = role === 'user'
                ? 'ml-auto max-w-[85%] whitespace-pre-line break-words rounded-2xl rounded-br-md bg-blue-600 px-4 py-2.5 text-white'
                : 'mr-auto max-w-[90%] whitespace-pre-line break-words rounded-2xl rounded-bl-md border border-slate-200 bg-white px-4 py-2.5 text-slate-700';
            bubble.textContent = text;
            messages.appendChild(bubble);
            scrollToBottom();

            return bubble;
        };

        const appendVacancies = (vacancies) => {
            if (!Array.isArray(vacancies) || vacancies.length === 0) return;

            const list = document.createElement('div');
            list.dataset.assistantVacancies = '';
            list.className = 'mr-auto max-w-[95%] space-y-2';

            vacancies.forEach((vacancy) => {
                const card = document.createElement('a');
                card.href = vacancy.url || '#';
                card.className = 'block rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-slate-700 transition hover:border-blue-300 hover:text-blue-700';

                const title = document.createElement('p');
                title.className = 'text-sm font-semibold text-slate-900';
                title.textContent = vacancy.title || '';
                card.appendChild(title);

                const metaParts = [vacancy.company, vacancy.location, vacancy.salary].filter(Boolean);

                if (vacancy.match_score !== null && vacancy.match_score !== undefined) {
                    metaParts.push(`${i18n.match || 'Match'}: ${vacancy.match_score}%`);
                }

                if (metaParts.length > 0) {
                    const meta = document.createElement('p');
                    meta.className = 'mt-0.5 text-xs text-slate-500';
                    meta.textContent = metaParts.join(' · ');
                    card.appendChild(meta);
                }

                if (Array.isArray(vacancy.matched_skills) && vacancy.matched_skills.length > 0) {
                    const skills = document.createElement('p');
                    skills.className = 'mt-1 text-xs font-medium text-blue-700';
                    skills.textContent = vacancy.matched_skills.join(', ');
                    card.appendChild(skills);
                }

                list.appendChild(card);
            });

            messages.appendChild(list);
            scrollToBottom();
        };

        const appendAction = (action) => {
            if (!action || typeof action.label !== 'string' || typeof action.url !== 'string') return;

            const link = document.createElement('a');
            link.dataset.assistantAction = '';
            link.href = action.url;
            link.className = 'mr-auto inline-flex w-fit rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700';
            link.textContent = action.label;
            messages.appendChild(link);
            scrollToBottom();
        };

        const appendTyping = () => {
            const bubble = document.createElement('div');
            bubble.dataset.assistantTyping = '';
            bubble.className = 'mr-auto flex w-fit items-center gap-1 rounded-2xl rounded-bl-md border border-slate-200 bg-white px-4 py-3';
            bubble.setAttribute('aria-label', i18n.typing || 'Typing');

            for (let index = 0; index < 3; index += 1) {
                const dot = document.createElement('span');
                dot.className = 'h-1.5 w-1.5 animate-pulse rounded-full bg-slate-400';
                dot.style.animationDelay = `${index * 150}ms`;
                bubble.appendChild(dot);
            }

            messages.appendChild(bubble);
            scrollToBottom();

            return bubble;
        };

        const removeTyping = () => {
            messages.querySelector('[data-assistant-typing]')?.remove();
        };

        const persist = () => {
            try {
                sessionStorage.setItem(storageKey, JSON.stringify(history.slice(-12)));
            } catch {
                // Storage can be unavailable in private mode; chat still works.
            }
        };

        const setBusy = (state) => {
            busy = state;
            sendButton.disabled = state;
        };

        const showError = (message) => {
            const bubble = appendBubble('assistant', message || i18n.error || 'Error');
            bubble.className = 'mr-auto max-w-[90%] whitespace-pre-line break-words rounded-2xl rounded-bl-md border border-red-200 bg-red-50 px-4 py-2.5 text-red-700';
        };

        const send = async (text) => {
            const message = (text || '').trim();

            if (!message || busy) return;

            suggestions?.classList.add('hidden');
            greeting?.classList.add('hidden');

            appendBubble('user', message);
            history.push({ role: 'user', content: message });

            const payload = {
                message,
                history: history.slice(-7, -1),
            };

            if (vacancyId) {
                payload.vacancy_id = Number(vacancyId);
            }

            setBusy(true);
            appendTyping();

            try {
                const response = await fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify(payload),
                });

                const data = await response.json().catch(() => ({}));

                removeTyping();

                if (response.status === 429) {
                    showError(i18n.rateLimited);
                    return;
                }

                if (!response.ok) {
                    showError(data.message || (response.status === 503 ? i18n.unavailable : i18n.error));
                    return;
                }

                const reply = typeof data.reply === 'string' ? data.reply.trim() : '';

                if (reply) {
                    appendBubble('assistant', reply);
                    history.push({ role: 'assistant', content: reply });
                }

                appendVacancies(data.vacancies);
                appendAction(data.action);
                persist();
            } catch {
                removeTyping();
                showError(i18n.error);
            } finally {
                setBusy(false);
                input.focus();
            }
        };

        const renderStoredHistory = () => {
            if (history.length === 0) return;

            greeting?.classList.add('hidden');
            suggestions?.classList.add('hidden');

            history.forEach((entry) => {
                appendBubble(entry.role, entry.content);
            });
        };

        const open = () => {
            panel.classList.remove('hidden');
            panel.classList.add('flex');
            toggle.setAttribute('aria-expanded', 'true');
            input.focus();
            scrollToBottom();
        };

        const close = (restoreFocus = false) => {
            panel.classList.add('hidden');
            panel.classList.remove('flex');
            toggle.setAttribute('aria-expanded', 'false');

            if (restoreFocus) toggle.focus();
        };

        toggle.addEventListener('click', () => {
            if (panel.classList.contains('hidden')) {
                open();
            } else {
                close(true);
            }
        });

        closeButton?.addEventListener('click', () => close(true));

        clearButton?.addEventListener('click', () => {
            history = [];

            try {
                sessionStorage.removeItem(storageKey);
            } catch {
                // Ignore storage errors.
            }

            messages.querySelectorAll('[data-assistant-message], [data-assistant-vacancies], [data-assistant-action]').forEach((element) => element.remove());
            greeting?.classList.remove('hidden');
            suggestions?.classList.remove('hidden');
            input.focus();
        });

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            const text = input.value;
            input.value = '';
            send(text);
        });

        messages.querySelectorAll('[data-assistant-suggestion]').forEach((button) => {
            button.addEventListener('click', () => send(button.dataset.assistantSuggestion));
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !panel.classList.contains('hidden')) {
                close(true);
            }
        });

        renderStoredHistory();
    }
}
