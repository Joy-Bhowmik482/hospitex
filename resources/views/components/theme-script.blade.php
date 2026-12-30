<script>
    (function () {
        const themeStorageKey = 'hospitex-theme';
        const root = document.documentElement;
        const themeColor = document.querySelector('meta[name="theme-color"]');

        function synchronizeToggle() {
            const isDark = root.dataset.theme === 'dark';

            document.querySelectorAll('[data-theme-toggle]').forEach(function (toggle) {
                const label = isDark ? 'Switch to day mode' : 'Switch to night mode';
                toggle.setAttribute('aria-label', label);
                toggle.setAttribute('title', label);
                toggle.setAttribute('aria-pressed', String(isDark));
            });
        }

        function applyTheme(theme) {
            const isDark = theme === 'dark';
            root.dataset.theme = isDark ? 'dark' : 'light';
            root.classList.toggle('dark', isDark);

            if (themeColor) {
                themeColor.content = isDark ? '#101816' : '#123b35';
            }

            synchronizeToggle();
        }

        let savedTheme = null;

        try {
            savedTheme = window.localStorage.getItem(themeStorageKey);
        } catch (error) {
            console.warn('Unable to read the saved Hospitex theme preference.', error);
        }

        applyTheme(savedTheme === 'dark' ? 'dark' : 'light');

        document.addEventListener('DOMContentLoaded', synchronizeToggle, { once: true });

        document.addEventListener('click', function (event) {
            if (!(event.target instanceof Element)) {
                return;
            }

            const toggle = event.target.closest('[data-theme-toggle]');

            if (!toggle) {
                return;
            }

            const nextTheme = root.dataset.theme === 'dark' ? 'light' : 'dark';
            applyTheme(nextTheme);

            try {
                window.localStorage.setItem(themeStorageKey, nextTheme);
            } catch (error) {
                console.warn('Unable to save the Hospitex theme preference.', error);
            }
        });
    })();
</script>
