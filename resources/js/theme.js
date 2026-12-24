const root = document.documentElement;
const button = document.querySelector('[data-theme-toggle]');

if (button) {
    function updateToggle() {
        const next = root.dataset.theme === 'light' ? 'dark' : 'light';
        const label = button.dataset[next];
        button.setAttribute('aria-label', label);
        button.title = label;
    }

    updateToggle();
    button.hidden = false;
    button.addEventListener('click', () => {
        const theme = root.dataset.theme === 'light' ? 'dark' : 'light';
        root.dataset.theme = theme;
        try {
            localStorage.setItem('portfolio-theme', theme);
        } catch {
            // The currently selected theme still applies when storage is disabled.
        }
        updateToggle();
    });
}
