    </div>
    <!-- End of Main Content -->
</div>
<!-- End of Wrapper -->

<!-- Bootstrap core JavaScript-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Core plugin JavaScript-->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // --- Sidebar Logic ---
        var sidebar = document.getElementById('sidebar');
        var sidebarToggleTop = document.getElementById('sidebarToggleTop');
        
        if(sidebarToggleTop && sidebar) {
            sidebarToggleTop.addEventListener('click', function(e) {
                e.preventDefault();
                sidebar.classList.toggle('active');
            });
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            if (window.innerWidth < 768 && sidebar && sidebarToggleTop) {
                var isClickInside = sidebar.contains(event.target) || sidebarToggleTop.contains(event.target);
                if (!isClickInside && sidebar.classList.contains('active')) {
                    sidebar.classList.remove('active');
                }
            }
        });

        // --- Dark Mode Logic ---
        const darkModeToggle = document.getElementById('darkModeToggle');
        // We use document.documentElement (html tag) or body. 
        // header.php CSS uses [data-theme="dark"] on root, so document.documentElement is better, 
        // but let's check if the selector in CSS matches. 
        // CSS: [data-theme="dark"] { ... } - this works on html or body if attribute is present.
        const targetElement = document.documentElement; 
        
        if(darkModeToggle) {
            const icon = darkModeToggle.querySelector('i');

            // Check local storage
            if (localStorage.getItem('theme') === 'dark') {
                targetElement.setAttribute('data-theme', 'dark');
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun');
            }

            darkModeToggle.addEventListener('click', function(e) {
                e.preventDefault();
                if (targetElement.getAttribute('data-theme') === 'dark') {
                    targetElement.removeAttribute('data-theme');
                    localStorage.setItem('theme', 'light');
                    icon.classList.remove('fa-sun');
                    icon.classList.add('fa-moon');
                } else {
                    targetElement.setAttribute('data-theme', 'dark');
                    localStorage.setItem('theme', 'dark');
                    icon.classList.remove('fa-moon');
                    icon.classList.add('fa-sun');
                }
            });
        }
    });
</script>
</body>
</html>
