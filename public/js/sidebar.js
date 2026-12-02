(() => {
    const sidebar = document.querySelector('#workspace-sidebar');
    const toggle = document.querySelector('.sidebar-toggle');
    const backdrop = document.querySelector('.sidebar-backdrop');
    const narrow = matchMedia('(max-width: 1000px)');
    let opened = false;
    function setOpen(value, restoreFocus = true) {
        opened = value;
        document.body.classList.toggle('sidebar-open', value);
        toggle.setAttribute('aria-expanded', String(value));
        backdrop.hidden = !value;
        sidebar.inert = narrow.matches && !value;
        if (narrow.matches && !value) sidebar.setAttribute('aria-hidden', 'true');
        else sidebar.removeAttribute('aria-hidden');
        if (value) sidebar.querySelector('.sidebar-close').focus();
        else if (restoreFocus && narrow.matches) toggle.focus();
    }
    toggle.addEventListener('click', () => setOpen(!opened));
    backdrop.addEventListener('click', () => setOpen(false));
    sidebar.querySelector('.sidebar-close').addEventListener('click', () => setOpen(false));
    narrow.addEventListener('change', () => setOpen(false, false));
    document.addEventListener('keydown', event => {
        if (!opened) return;
        if (event.key === 'Escape') setOpen(false);
        if (event.key === 'Tab') {
            const focusable = [...sidebar.querySelectorAll('a,button')].filter(el => el.getClientRects().length);
            const first = focusable[0], last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
            if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
        }
    });
    setOpen(false, false);
})();
