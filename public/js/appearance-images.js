document.querySelectorAll('[data-image-editor]').forEach(editor => {
    const input = editor.querySelector('[data-image-input]');
    const preview = editor.querySelector('[data-image-preview]');
    const remove = editor.querySelector('[data-image-remove]');
    const feedback = editor.querySelector('[data-image-feedback]');
    const saved = preview.src;
    let objectUrl;
    function update() {
        input.setCustomValidity('');
        if (objectUrl) URL.revokeObjectURL(objectUrl);
        const file = input.files[0];
        if (remove?.checked) {
            preview.src = editor.dataset.defaultImage;
            feedback.textContent = 'The default image will be restored when you save.';
        } else if (file) {
            if (!['image/png','image/jpeg','image/webp'].includes(file.type) || file.size > 5242880) {
                input.setCustomValidity('Choose a PNG, JPG or WebP image of 5 MB or less.');
                feedback.textContent = input.validationMessage;
                preview.src = saved;
                return;
            }
            objectUrl = URL.createObjectURL(file);
            preview.src = objectUrl;
            feedback.textContent = 'Previewing ' + file.name + '. Save to publish this image.';
        } else {
            preview.src = saved;
            feedback.textContent = 'Choose an image to preview it before saving.';
        }
    }
    input.addEventListener('change', () => { if (remove) remove.checked = false; update(); });
    remove?.addEventListener('change', update);
});
