        </div> <!-- End of content-wrapper -->
    </main> <!-- End of main-content -->

    <!-- Scripts -->
    <script>
        // Simple sidebar toggle
        document.querySelector('.toggle-sidebar').addEventListener('click', function() {
            const sidebar = document.querySelector('.sidebar');
            if (sidebar.style.width === '70px') {
                sidebar.style.width = '250px';
                document.querySelectorAll('.sidebar-menu span, .sidebar-header h2').forEach(el => el.style.display = 'block');
            } else {
                sidebar.style.width = '70px';
                document.querySelectorAll('.sidebar-menu span, .sidebar-header h2').forEach(el => el.style.display = 'none');
            }
        });
    </script>
</body>
</html>
