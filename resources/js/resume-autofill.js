const block = document.querySelector('[data-resume-autofill]');

if (block) {
    const form = block.closest('form');
    const file = form.querySelector('input[name="file"]');
    const button = block.querySelector('[data-resume-autofill-button]');
    const consent = block.querySelector('[data-resume-consent]');
    const status = block.querySelector('[data-resume-autofill-status]');
    // Reuse the actual attachment input: the chosen file also accompanies Save.
    block.querySelector('[data-resume-file-slot]').append(file.parentElement);
    form.querySelector('[data-resume-file-section]')?.classList.add('hidden');

    button.addEventListener('click', async () => {
        if (!file.files[0] || !consent.checked) {
            status.textContent = block.dataset.select;
            return;
        }
        const selectedFile = file.files[0];
        const snapshot = Object.fromEntries([...form.elements].filter(el => el.name && el.type !== 'file').map(el => [el.name, el.value]));
        const data = new FormData();
        data.append('file', selectedFile);
        data.append('consent', '1');
        button.disabled = true;
        status.textContent = block.dataset.loading;
        try {
            const response = await fetch(block.dataset.endpoint, {
                method: 'POST',
                headers: { Accept: 'application/json', 'X-CSRF-TOKEN': form.querySelector('[name="_token"]').value },
                body: data,
            });
            const payload = await response.json();
            if (!response.ok) throw new Error(Object.values(payload.errors || {}).flat()[0] || payload.message || block.dataset.error);
            if (file.files[0] !== selectedFile || !consent.checked) {
                status.textContent = block.dataset.select;
                return;
            }
            let filled = 0;
            const allowed = ['title', 'phone', 'city', 'experience_years', 'summary', 'skills', 'education', 'expected_salary', 'currency'];
            for (const name of allowed) {
                const field = form.elements.namedItem(name);
                let value = payload.fields?.[name];
                if (!field || value === null || value === undefined || value === '') continue;
                // Never replace manual input, including edits made while waiting.
                if (snapshot[name]?.trim() || field.value.trim()) continue;
                if (name === 'skills' && Array.isArray(value)) value = value.join(', ');
                if (value === '') continue;
                field.value = String(value);
                field.dispatchEvent(new Event('input', { bubbles: true }));
                filled++;
            }
            status.textContent = filled ? block.dataset.done : block.dataset.empty;
        } catch (error) {
            status.textContent = error.message || block.dataset.error;
        } finally {
            button.disabled = false;
        }
    });
}
