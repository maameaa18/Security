(() => {
    const form = document.querySelector('#branding-form');
    if (!form) return;
    const file = form.querySelector('#logo');
    const remove = form.querySelector('#remove-logo');
    const images = [...form.querySelectorAll('.branding-preview-image')];
    const defaults = [...form.querySelectorAll('.branding-default')];
    const feedback = form.querySelector('#branding-feedback');
    const saved = images[0].getAttribute('src');
    const favicon = form.querySelector('.branding-favicon-preview');
    const savedFavicon = favicon.src;
    let objectUrl;
    function preview() {
        if (objectUrl) URL.revokeObjectURL(objectUrl);
        file.setCustomValidity('');
        const selected = file.files[0];
        if (selected && !remove?.checked && (!['image/png','image/jpeg','image/webp'].includes(selected.type) || selected.size > 2097152)) {
            file.setCustomValidity('Choose a PNG, JPG or WebP image of 2 MB or less.');
            feedback.textContent = file.validationMessage;
            return;
        }
        const source = remove?.checked ? '' : selected ? (objectUrl = URL.createObjectURL(selected)) : saved;
        images.forEach(image => { image.hidden = !source; if (source) image.src = source; });
        defaults.forEach(element => element.hidden = !!source);
        favicon.src = remove?.checked ? '/images/favicon.svg' : selected && source ? source : savedFavicon;
        feedback.textContent = remove?.checked ? 'The default logo will be restored when you save.' : selected ? 'Previewing ' + selected.name + '. Save to apply this logo.' : 'Choose a file to preview it before saving.';
    }
    file.addEventListener('change', () => { if (remove) remove.checked = false; preview(); });
    remove?.addEventListener('change', preview);
    form.addEventListener('submit', () => {
        const button = form.querySelector('[type=submit]');
        button.disabled = true;
        button.textContent = 'Saving…';
    });
})();
