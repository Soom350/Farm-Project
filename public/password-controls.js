const passwordLabels = document.currentScript.dataset;

document.querySelectorAll('input[type="password"]').forEach((input, index) => {
    const wrapper = document.createElement('span');
    wrapper.className = 'password-control';
    input.before(wrapper);
    wrapper.append(input);
    if (!input.id) input.id = 'password-field-' + index;

    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'password-toggle';
    button.setAttribute('aria-controls', input.id);
    button.innerHTML = '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/><line x1="3" y1="3" x2="21" y2="21"/></svg>';
    function updateLabel() {
        const visible = input.type === 'text';
        button.setAttribute('aria-pressed', String(visible));
        button.title = visible ? passwordLabels.hide : passwordLabels.show;
        button.setAttribute('aria-label', button.title);
    }
    button.addEventListener('click', () => {
        input.type = input.type === 'password' ? 'text' : 'password';
        updateLabel();
    });
    updateLabel();
    wrapper.append(button);
});
