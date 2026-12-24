import './section-rail';

const root = document.documentElement;
const button = document.querySelector('[data-theme-toggle]');
const motion = document.querySelector('[data-motion-toggle]');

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

if (motion && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    function updateMotion() {
        const label = root.dataset.motion === 'paused' ? motion.dataset.play : motion.dataset.pause;
        motion.setAttribute('aria-label', label);
        motion.title = label;
    }

    updateMotion();
    motion.hidden = false;
    motion.addEventListener('click', () => {
        const preference = root.dataset.motion === 'paused' ? 'running' : 'paused';
        root.dataset.motion = preference;
        try {
            localStorage.setItem('portfolio-motion', preference);
        } catch {
            // The currently selected motion preference still applies when storage is disabled.
        }
        updateMotion();
    });
}
