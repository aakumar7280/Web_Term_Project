    </main>

    <!-- Footer -->
    <footer class="bg-black border-top border-secondary mt-auto py-4">
        <div class="container">
            <div class="text-center">
                <p class="mb-0 text-white-50">
                    <i class="fas fa-laptop-code me-2"></i>
                    &copy; <?php echo date('Y'); ?> Computer Store. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="<?php echo $base_path; ?>node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Theme Toggle Script -->
    <script>
        // Check for saved theme preference or default to dark
        const savedTheme = localStorage.getItem('theme') || 'dark';
        document.documentElement.setAttribute('data-bs-theme', savedTheme);
        updateThemeIcon(savedTheme);

        function toggleTheme() {
            const currentTheme = document.documentElement.getAttribute('data-bs-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            document.documentElement.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        }

        function updateThemeIcon(theme) {
            const icon = document.getElementById('themeIcon');
            if (icon) {
                icon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
            }
        }
    </script>
    
    <!-- Custom JS -->
    <script src="<?php echo $base_path; ?>js/script.js"></script>
</body>
</html>