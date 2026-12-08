<script>
    // Apply before styles load so a saved dark theme never flashes white.
    (() => {
        let theme;
        try {
            theme = localStorage.getItem('jobfinder-theme');
        } catch {}
        const dark = theme === 'dark' || (theme !== 'light' && window.matchMedia('(prefers-color-scheme: dark)').matches);
        document.documentElement.classList.toggle('dark', dark);
    })();
</script>
