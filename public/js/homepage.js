(() => {
    // Original Aigocy techProgress: extend each bar from 15% when it crosses 80% of the viewport.
    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
    const bars = document.querySelectorAll('.benefits-progress .progress-line');
    if (window.gsap && window.ScrollTrigger && !reducedMotion.matches) {
        gsap.registerPlugin(ScrollTrigger);
        bars.forEach(bar => {
            gsap.fromTo(bar, {width: '15%'}, {
                width: Number(bar.dataset.progress) + '%',
                duration: 1.5,
                ease: 'power3.out',
                scrollTrigger: {trigger: bar, start: 'top 80%', toggleActions: 'play none none none'}
            });
        });
        window.addEventListener('load', () => ScrollTrigger.refresh());
        document.fonts?.ready.then(() => ScrollTrigger.refresh());
    } else {
        bars.forEach(bar => bar.style.width = Number(bar.dataset.progress) + '%');
    }
    const toggle = document.querySelector('.scope-menu-toggle');
    const menu = document.querySelector('#scope-mobile-nav');
    function close() {
        menu.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Open navigation');
    }
    toggle?.addEventListener('click', () => {
        menu.hidden = !menu.hidden;
        toggle.setAttribute('aria-expanded', String(!menu.hidden));
        toggle.setAttribute('aria-label', menu.hidden ? 'Open navigation' : 'Close navigation');
    });
    menu?.querySelectorAll('a').forEach(link => link.addEventListener('click', close));
    document.addEventListener('keydown', event => { if (event.key === 'Escape' && menu && !menu.hidden) { close(); toggle.focus(); } });
    // Content is visible by default; optional movement never gates access to the copy.
    if (!matchMedia('(prefers-reduced-motion: reduce)').matches && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(entries => entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.animate([{transform:'translateY(18px)',opacity:.35},{transform:'translateY(0)',opacity:1}], {duration:650,easing:'ease-out'});
                observer.unobserve(entry.target);
            }
        }), {threshold:.12});
        document.querySelectorAll('.effectFade').forEach(element => observer.observe(element));
    }
})();
