// App shell (layouts/app.blade.php): sidebar collapse (remembered in localStorage) and the off-canvas sidebar below
// the lg breakpoint. The classes live on <html> so the saved state applies before first paint (see the inline script
// in the layout's <head>). On pages without the shell (login, register) nothing here matches, so it does nothing.

const root = document.documentElement;
const STORAGE_KEY = 'am-sidebar';
const LG = window.matchMedia('(min-width: 992px)');

function setCollapsed(collapsed) {
    root.classList.toggle('am-sidebar-collapsed', collapsed);
    try {
        localStorage.setItem(STORAGE_KEY, collapsed ? 'collapsed' : 'expanded');
    } catch (e) {
        // Storage unavailable (private mode): the choice lasts for this page only.
    }
    document.querySelectorAll('[data-am-sidebar-collapse]').forEach((button) => {
        button.setAttribute('aria-pressed', collapsed ? 'true' : 'false');
        button.setAttribute('aria-label', collapsed ? 'Expand sidebar' : 'Collapse sidebar');
    });
}

function setOpen(open) {
    root.classList.toggle('am-sidebar-open', open);
    document.querySelectorAll('[data-am-sidebar-open]').forEach((button) => button.setAttribute('aria-expanded', open ? 'true' : 'false'));
}

document.addEventListener('click', (event) => {
    if (event.target.closest('[data-am-sidebar-collapse]')) {
        setCollapsed(!root.classList.contains('am-sidebar-collapsed'));
    } else if (event.target.closest('[data-am-sidebar-open]')) {
        setOpen(true);
    } else if (event.target.closest('[data-am-sidebar-close]')) {
        setOpen(false);
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && root.classList.contains('am-sidebar-open')) {
        setOpen(false);
    }
});

// Back to desktop width: the off-canvas state no longer applies.
LG.addEventListener('change', (event) => {
    if (event.matches) {
        setOpen(false);
    }
});

// Pages without the shell (login, register) also load app.js: do not touch the saved state there, or visiting the
// login page would reset the collapse choice.
document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('am-sidebar')) {
        setCollapsed(root.classList.contains('am-sidebar-collapsed'));
    }
});
