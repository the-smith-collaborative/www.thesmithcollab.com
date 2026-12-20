// Staff backend: fill the reply box from a template, and confirm before sending.

document.querySelectorAll('[data-template-select]').forEach((select) => {
    const box = document.getElementById(select.dataset.templateSelect);
    const templates = JSON.parse(select.dataset.templates || '{}');

    select.addEventListener('change', () => {
        const text = templates[select.value];
        if (!text || !box) return;
        if (box.value.trim() && !window.confirm('Replace what you have typed with this template?')) {
            select.value = '';
            return;
        }
        box.value = text;
        box.focus();
        select.value = '';
    });
});

document.querySelectorAll('[data-confirm]').forEach((button) => {
    button.addEventListener('click', (event) => {
        if (!window.confirm(button.dataset.confirm)) event.preventDefault();
    });
});

// Status menus submit as soon as they change.
document.querySelectorAll('[data-autosubmit]').forEach((select) => {
    select.addEventListener('change', () => select.form.requestSubmit());
});

// Prevent repeated clicking/submission while the confirmed reply is being sent.
document.querySelectorAll('[data-send-form]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (form.dataset.sending === 'true') {
            event.preventDefault();
            return;
        }
        form.dataset.sending = 'true';
        if (event.submitter) {
            event.submitter.disabled = true;
            event.submitter.textContent = 'Sending…';
        }
    });
});
