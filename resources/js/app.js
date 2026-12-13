import './bootstrap';

document.addEventListener('submit', (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-single-submit')) {
        return;
    }

    if (form.dataset.submitting === 'true') {
        event.preventDefault();
        return;
    }

    form.dataset.submitting = 'true';

    const button = form.querySelector('button[type="submit"]');

    if (button) {
        button.disabled = true;
        button.textContent = button.dataset.pendingLabel ?? button.textContent;
    }
});

const menuToggle = document.querySelector('[data-menu-toggle]');
const sidebarOverlay = document.querySelector('[data-sidebar-overlay]');
const sidebar = document.querySelector('#app-sidebar');

if (menuToggle instanceof HTMLButtonElement && sidebarOverlay instanceof HTMLButtonElement && sidebar) {
    const setMenuOpen = (isOpen) => {
        document.body.classList.toggle('sidebar-open', isOpen);
        menuToggle.setAttribute('aria-expanded', String(isOpen));
        menuToggle.setAttribute('aria-label', isOpen ? 'Tutup menu' : 'Buka menu');

        if (isOpen) {
            sidebar.querySelector('a')?.focus();
        } else {
            menuToggle.focus();
        }
    };

    menuToggle.addEventListener('click', () => {
        setMenuOpen(menuToggle.getAttribute('aria-expanded') !== 'true');
    });

    sidebarOverlay.addEventListener('click', () => setMenuOpen(false));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') {
            setMenuOpen(false);
        }
    });
}
