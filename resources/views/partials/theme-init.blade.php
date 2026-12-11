{{-- Prevent white-screen flash by applying saved theme before stylesheets paint --}}
<script>
    (function () {
        try {
            var saved = localStorage.getItem('fwr_theme');
            var theme = (saved === 'dark' || saved === 'light') ? saved : 'light';
            var root = document.documentElement;
            root.setAttribute('data-bs-theme', theme);
            root.setAttribute('data-theme', theme);
            root.style.backgroundColor = theme === 'dark' ? '#0f172a' : '#ffffff';
            root.style.colorScheme = theme;
        } catch (e) {
            document.documentElement.setAttribute('data-bs-theme', 'light');
            document.documentElement.setAttribute('data-theme', 'light');
        }
    })();
</script>
