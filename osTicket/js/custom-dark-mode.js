
(function () {
    const STORAGE_KEY = 'osticket_dark_mode';

    function applyTheme(isDark) {
        document.documentElement.classList.toggle(
            'osticket-dark-mode',
            isDark
        );

        const button = document.getElementById(
            'osticket-theme-toggle'
        );

        if (button) {
            button.textContent = isDark
                ? '☀️ Chế độ sáng'
                : '🌙 Chế độ tối';
        }
    }

    function initializeTheme() {
        const savedTheme = localStorage.getItem(STORAGE_KEY);
        const isDark = savedTheme === 'true';

        applyTheme(isDark);

        const button = document.createElement('button');

        button.id = 'osticket-theme-toggle';
        button.type = 'button';

        document.body.appendChild(button);

        applyTheme(isDark);

        button.addEventListener('click', function () {
            const newTheme = !document.documentElement.classList
                .contains('osticket-dark-mode');

            localStorage.setItem(
                STORAGE_KEY,
                String(newTheme)
            );

            applyTheme(newTheme);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initializeTheme
        );
    } else {
        initializeTheme();
    }
})();
