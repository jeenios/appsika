<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
<script src="{{ asset('js/admin.js') }}"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const datatablesSimple = document.getElementById('datatablesSimple');

        if (datatablesSimple) {
            new simpleDatatables.DataTable(datatablesSimple);
        }

    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const sidebar = document.getElementById('accordionSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggleTop = document.getElementById('sidebarToggleTop');

        if (!sidebar || !overlay) return;

        overlay.addEventListener('click', function() {
            document.body.classList.remove('sidebar-toggled');
        });

        sidebar.querySelectorAll('.nav-link').forEach(function(link) {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 767.98) {
                    document.body.classList.remove('sidebar-toggled');
                }
            });
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && window.innerWidth <= 767.98) {
                document.body.classList.remove('sidebar-toggled');
            }
        });

    });
</script>
