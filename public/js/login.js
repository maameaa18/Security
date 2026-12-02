(() => {
    const form = document.querySelector('#loginForm');
    const password = document.querySelector('#passwordField');
    const toggle = document.querySelector('#togglePassword');
    toggle.addEventListener('click', () => {
        const show = password.type === 'password';
        password.type = show ? 'text' : 'password';
        toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        toggle.setAttribute('aria-pressed', String(show));
        toggle.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
    });
    password.addEventListener('keyup', event => {
        document.querySelector('#capsWarning').hidden = !event.getModifierState('CapsLock');
    });
    password.addEventListener('blur', () => document.querySelector('#capsWarning').hidden = true);
    form.addEventListener('submit', () => {
        const button = document.querySelector('#loginBtn');
        button.disabled = true;
        button.textContent = 'Signing in…';
    });
    window.addEventListener('pageshow', () => {
        const button = document.querySelector('#loginBtn');
        button.disabled = false;
        button.textContent = 'Sign in';
    });
})();
