        </div>
        <!-- /.container-fluid -->
    </div>
    <!-- /.main-content-wrapper -->

<!-- jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
<!-- Custom JS -->
<script>
// Sidebar toggle functionality
function toggleSidebar() {
    const sidebar = document.getElementById('leftSidebar');
    const mainContent = document.getElementById('mainContent');

    sidebar.classList.toggle('collapsed');
    mainContent.classList.toggle('expanded');

    // Store state in localStorage
    const isCollapsed = sidebar.classList.contains('collapsed');
    localStorage.setItem('sidebarCollapsed', isCollapsed);
}

// Restore sidebar state on page load
window.addEventListener('DOMContentLoaded', function() {
    const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
    if (isCollapsed) {
        document.getElementById('leftSidebar').classList.add('collapsed');
        document.getElementById('mainContent').classList.add('expanded');
    }
});

$(document).ready(function() {
    // Initialize DataTables
    $('#ims-table').DataTable({
        responsive: true,
        pageLength: 25,
        order: [[0, 'desc']]
    });

    // FORCE FIX DROPDOWN AFTER DATATABLES LOADS
    // This ensures dropdowns work properly even after DataTables modifies the DOM
    setTimeout(function() {
        // Force all containers to allow overflow
        $('.dataTables_wrapper, #ims-table_wrapper, .table-responsive').css({
            'overflow': 'visible !important'
        });

        // Force all table elements to allow overflow
        $('.table, .table tr, .table td, .table th, #ims-table, #ims-table tr, #ims-table td, #ims-table th').css({
            'overflow': 'visible !important'
        });

        // Force all select elements to have proper properties
        $('select.form-control, select.form-control-sm, select.form-control-lg').css({
            'z-index': '1000 !important',
            'position': 'relative !important',
            'max-height': 'none !important',
            'height': 'auto !important'
        });
    }, 500); // Wait for DataTables to finish initializing

    // Alerts must be manually dismissed - removed auto-hide
    // User must explicitly close alerts using the close button

    // Prevent bare # in URL from dropdown failures
    $(document).on('click', 'a[href="#"], a[href="javascript:void(0)"]', function(e) {
        e.preventDefault();
        // If it's a dropdown toggle, ensure Bootstrap handles it
        if ($(this).hasClass('dropdown-toggle')) {
            $(this).dropdown('toggle');
        }
    });

    // Fix broken navigation state if # appears
    if (window.location.hash === '#' || window.location.hash === '') {
        // Remove the hash without reloading
        if (history.replaceState) {
            history.replaceState(null, null, window.location.pathname + window.location.search);
        }
    }

    // Confirmation dialogs - only for delete buttons, not create buttons
    $('.btn-danger[data-action="delete"], .btn-danger:contains("Delete")').not('[data-toggle="modal"]').on('click', function(e) {
        if (!confirm('Are you sure you want to delete this Issue?')) {
            e.preventDefault();
        }
    });

    // Generic form validation
    $('form').on('submit', function() {
        var requiredFields = $(this).find('[required]');
        var isValid = true;

        requiredFields.each(function() {
            if (!$(this).val()) {
                $(this).addClass('is-invalid');
                isValid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        if (!isValid) {
            alert('Please fill in all required fields.');
            return false;
        }

        return true;
    });

    // Loading state for buttons
    $('.btn-loading-trigger').on('click', function() {
        $(this).addClass('btn-loading').prop('disabled', true);
    });

    // Mobile sidebar toggle
    if (window.innerWidth <= 768) {
        $('.sidebar-toggle').on('click', function() {
            $('#leftSidebar').toggleClass('show');
        });
    }
});
</script>

</body>
</html>