const selectors = {
    backToTop: '.back-to-top',
    revealItems: '.reveal',
    sidebarToggle: '.sidebar-toggle',
    sidebar: '.sidebar',
};

function showToast(message, type = 'success') {
    const container = document.querySelector('.toast-container');
    if (!container) return;
    const toast = document.createElement('div');
    toast.className = `toast ${type === 'error' ? 'error' : ''}`.trim();
    toast.textContent = message;
    container.appendChild(toast);
    window.setTimeout(() => {
        toast.remove();
    }, 4200);
}

function initBackToTop() {
    const button = document.querySelector(selectors.backToTop);
    if (!button) return;
    window.addEventListener('scroll', () => {
        if (window.scrollY > 320) {
            button.classList.add('visible');
        } else {
            button.classList.remove('visible');
        }
    });
    button.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

function initReveal() {
    const items = document.querySelectorAll(selectors.revealItems);
    if (!items.length) return;
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.18 });
    items.forEach((item) => observer.observe(item));
}

function initSidebarToggle() {
    const toggle = document.querySelector(selectors.sidebarToggle);
    const sidebar = document.querySelector(selectors.sidebar);
    if (!toggle || !sidebar) return;
    toggle.addEventListener('click', () => {
        sidebar.classList.toggle('open');
    });
}

function initForms() {
    const forms = document.querySelectorAll('form');
    forms.forEach((form) => {
        form.addEventListener('submit', () => {
            const input = form.querySelector('button[type="submit"]');
            if (input) {
                input.disabled = true;
                window.setTimeout(() => {
                    input.disabled = false;
                }, 500);
            }
        });
    });
}

function initPage() {
    initBackToTop();
    initReveal();
    initSidebarToggle();
    initForms();
    markActiveNav();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPage);
} else {
    initPage();
}

function markActiveNav() {
    try {
        const current = window.location.pathname.split('/').pop();
        document.querySelectorAll('.nav-list a').forEach((a) => {
            const href = a.getAttribute('href');
            if (!href) return;
            const link = href.split('/').pop();
            if (link === current || (current === '' && link === 'index.php')) {
                a.classList.add('active');
                a.setAttribute('aria-current', 'page');
            }
        });
    } catch (e) {
        // silence
    }
}
