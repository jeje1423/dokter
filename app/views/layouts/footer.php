<?php
/**
 * Layout Component: Footer
 * Klinik Gigi Dinda Dental Smile Jambi
 */
?>
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle Sidebar untuk Mobile
        const sidebarToggle = document.getElementById('sidebarToggle');
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function () {
                document.getElementById('sidebar').classList.toggle('active');
            });
        }
    </script>
</body>
</html>
