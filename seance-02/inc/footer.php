<footer>
        <div class="text-center text-muted">
            <p>© 2026 ITUniversity</p>

        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const themeButton = document.getElementById('theme-button');

        themeButton.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-bs-theme');
            let newTheme = 'dark'
            if (currentTheme === 'dark') {
                newTheme = 'light';
            } else {
                newTheme = 'dark';
            }
            document.documentElement.setAttribute('data-bs-theme', newTheme);
            themeButton.textContent = currentTheme;
        });
    </script>
</body>

</html>