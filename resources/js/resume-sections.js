document.querySelectorAll('[data-resume-section]').forEach((section) => {
    const entries = section.querySelector('[data-resume-entries]');
    const template = section.querySelector('[data-entry-template]');
    let nextIndex = Math.max(-1, ...Array.from(entries.querySelectorAll('input[name]'), (input) => Number(input.name.match(/\[(\d+)\]/)?.[1] ?? -1))) + 1;

    const updateDates = (entry) => {
        const current = entry.querySelector('[data-entry-current]');
        const end = entry.querySelector('[data-entry-end]');
        end.disabled = current.checked;
        end.required = !current.checked;
        if (current.checked) end.value = '';
    };
    entries.querySelectorAll('[data-resume-entry]').forEach(updateDates);
    section.querySelector('[data-add-entry]').addEventListener('click', () => {
        if (entries.children.length >= 20) return;
        const holder = document.createElement('template');
        holder.innerHTML = template.innerHTML.replaceAll('__INDEX__', String(nextIndex++));
        const entry = holder.content.firstElementChild;
        entries.append(entry);
        updateDates(entry);
        entry.querySelector('input')?.focus();
    });
    entries.addEventListener('click', (event) => {
        const button = event.target.closest('[data-remove-entry]');
        if (button) button.closest('[data-resume-entry]').remove();
    });
    entries.addEventListener('change', (event) => {
        if (event.target.matches('[data-entry-current]')) updateDates(event.target.closest('[data-resume-entry]'));
    });
});
