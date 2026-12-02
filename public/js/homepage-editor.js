(() => {
    const form = document.querySelector('#homepage-form');
    if (!form) return;
    const page = form.closest('.homepage-editor-page');
    const sections = [...form.querySelectorAll('.editor-section')];
    const links = [...form.querySelectorAll('[data-section]')];
    function activate(id, updateHash = true) {
        if (!sections.some(section => section.id === 'section-' + id)) id = 'hero';
        sections.forEach(section => section.hidden = section.id !== 'section-' + id);
        links.forEach(link => {
            const active = link.dataset.section === id;
            link.classList.toggle('is-active', active);
            if (active) link.setAttribute('aria-current', 'true');
            else link.removeAttribute('aria-current');
        });
        if (updateHash) history.replaceState(null, '', '#section-' + id);
    }
    links.forEach(link => link.addEventListener('click', event => {
        event.preventDefault();
        activate(link.dataset.section);
    }));
    const firstError = form.querySelector('.is-invalid');
    activate(firstError ? firstError.closest('section').id.replace('section-', '') : location.hash.replace('#section-', ''), false);
    form.addEventListener('invalid', event => {
        activate(event.target.closest('section').id.replace('section-', ''));
    }, true);
    const controls = [...form.querySelectorAll('input:not([type=hidden]),textarea')];
    form.querySelector('[type=submit]').addEventListener('click', event => {
        const invalid = controls.find(control => !control.validity.valid);
        if (!invalid) return;
        event.preventDefault();
        activate(invalid.closest('section').id.replace('section-', ''));
        invalid.focus();
        invalid.reportValidity();
    });
    const snapshot = () => JSON.stringify(controls.map(control => control.type === 'checkbox' ? control.checked : control.value));
    const original = snapshot();
    let dirty = false;
    form.addEventListener('input', event => {
        const counter = form.querySelector('[data-count-for="' + event.target.id + '"]');
        if (counter) counter.textContent = [...event.target.value].length + ' / ' + event.target.maxLength;
        dirty = snapshot() !== original;
        page.classList.toggle('is-dirty', dirty);
        document.querySelector('#editor-state').textContent = dirty ? 'Unsaved changes' : 'No unsaved changes';
    });
    form.addEventListener('submit', () => {
        dirty = false;
        const button = form.querySelector('[type=submit]');
        button.disabled = true;
        button.textContent = 'Saving…';
    });
    window.addEventListener('beforeunload', event => {
        if (dirty) { event.preventDefault(); event.returnValue = ''; }
    });
})();
