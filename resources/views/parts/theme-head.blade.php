<script id="portfolio-theme-init">
    try {
        if (localStorage.getItem('portfolio-theme') === 'light') {
            document.documentElement.dataset.theme = 'light';
        }
        if (localStorage.getItem('portfolio-motion') === 'paused') {
            document.documentElement.dataset.motion = 'paused';
        }
    } catch {}
</script>
