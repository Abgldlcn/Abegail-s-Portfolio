document.addEventListener('DOMContentLoaded', () => {
    const root = document.documentElement;
    const themeToggle = document.getElementById('theme-toggle');
    const mobileMenuBtn = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    const applyTheme = (isDark) => {
        root.classList.toggle('dark', isDark);
        if (themeToggle) {
            themeToggle.setAttribute('aria-pressed', String(isDark));
        }
    };

    const savedTheme = localStorage.getItem('portfolio-theme');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    applyTheme(savedTheme ? savedTheme === 'dark' : prefersDark);

    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const nextDark = !root.classList.contains('dark');
            applyTheme(nextDark);
            localStorage.setItem('portfolio-theme', nextDark ? 'dark' : 'light');
        });
    }

    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.toggle('hidden');
            mobileMenuBtn.setAttribute('aria-expanded', String(!isHidden));
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                mobileMenuBtn.setAttribute('aria-expanded', 'false');
            });
        });
    }

    const filterButtons = document.querySelectorAll('[data-project-filter]');
    const projectCards = document.querySelectorAll('[data-project-category]');

    filterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const selected = button.getAttribute('data-project-filter');

            filterButtons.forEach((btn) => {
                const isActive = btn === button;
                btn.setAttribute('aria-pressed', String(isActive));
                btn.classList.toggle('bg-slate-900', isActive);
                btn.classList.toggle('text-white', isActive);
                btn.classList.toggle('dark:bg-teal-500', isActive);
                btn.classList.toggle('dark:text-slate-950', isActive);
                btn.classList.toggle('bg-white', !isActive);
                btn.classList.toggle('text-slate-600', !isActive);
                btn.classList.toggle('dark:bg-slate-900', !isActive);
                btn.classList.toggle('dark:text-slate-300', !isActive);
            });

            projectCards.forEach((card) => {
                const category = card.getAttribute('data-project-category');
                const visible = selected === 'all' || category === selected;
                card.classList.toggle('hidden', !visible);
            });
        });
    });
});
