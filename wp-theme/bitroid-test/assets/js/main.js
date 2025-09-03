document.addEventListener('DOMContentLoaded', () => {
    const burger = document.querySelector('[data-js="burger"]');
    const mobile = document.querySelector('[data-js="mobile-nav"]');
    const backdrop = document.querySelector('[data-js="backdrop"]');

    if (burger && mobile && backdrop) {
        const open = () => {
            mobile.removeAttribute('hidden');
            backdrop.removeAttribute('hidden');
            requestAnimationFrame(() => {
                mobile.classList.add('is-open');
                backdrop.classList.add('is-visible');
                burger.classList.add('is-open');
                burger.setAttribute('aria-expanded', 'true');
                document.body.classList.add('no-scroll');
            });
        };

        const close = () => {
            mobile.classList.remove('is-open');
            backdrop.classList.remove('is-visible');
            burger.classList.remove('is-open');
            burger.setAttribute('aria-expanded', 'false');
            document.body.classList.remove('no-scroll');
            const hide = () => {
                mobile.setAttribute('hidden', '');
                backdrop.setAttribute('hidden', '');
                mobile.removeEventListener('transitionend', hide);
            };
            mobile.addEventListener('transitionend', hide, {once: true});
        };

        let isOpen = false;
        burger.addEventListener('click', () => {
            isOpen ? close() : open();
            isOpen = !isOpen;
        });
        backdrop.addEventListener('click', () => {
            if (isOpen) {
                close();
                isOpen = false;
            }
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && isOpen) {
                close();
                isOpen = false;
            }
        });
        mobile.addEventListener('click', (e) => {
            if (e.target.closest('a, button, [type="submit"]')) {
                if (isOpen) {
                    close();
                    isOpen = false;
                }
            }
        });
    }

    document.addEventListener('click', (e) => {
        const tab = e.target.closest('.news-hub__tabs [role="tab"]');
        if (!tab) return;
        const list = tab.parentElement;
        list.querySelectorAll('[role="tab"]').forEach(t => {
            const active = t === tab;
            t.classList.toggle('is-active', active);
            t.setAttribute('aria-selected', active ? 'true' : 'false');
        });
        const title = document.getElementById('news-hub-title');
        if (title) title.textContent = tab.textContent.toUpperCase();
    });

    document.querySelectorAll('.filter-group').forEach(group => {
        const btn = group.querySelector('.btn--sm');
        const grid = group.querySelector('.checkbox-grid');
        if (!btn || !grid) return;
        let expanded = false;
        btn.addEventListener('click', () => {
            expanded = !expanded;
            grid.style.maxHeight = expanded ? 'none' : '';
            btn.textContent = expanded ? 'Свернуть' : 'Ещё';
        });
    });
});
