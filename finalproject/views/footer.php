<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

<script>
(function () {
    'use strict';

    const forms = document.querySelectorAll('.needs-validation');

    Array.from(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);

        form.addEventListener('reset', function () {
            form.classList.remove('was-validated');
        });
    });
})();
</script>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.11/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.11/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (!window.jQuery || !jQuery.fn.DataTable) return;

    jQuery('.js-data-table').each(function () {
        jQuery(this).DataTable({
            dom: 'Blfrtip',
            buttons: [{
                extend: 'excelHtml5',
                text: 'Export Excel',
                className: 'btn btn-success',
                title: 'PetCarry_' + this.id,
                exportOptions: {
                    columns: ':not(.no-export)',
                    modifier: { search: 'applied', order: 'applied', page: 'all' },
                    format: {
                        body: function (data) {
                            const node = document.createElement('div');
                            node.innerHTML = data == null ? '' : String(data);
                            const value = node.textContent.trim();
                            // Keep untrusted text from becoming a spreadsheet formula.
                            return /^[=+@-]/.test(value) ? "'" + value : value;
                        }
                    }
                }
            }],
            searching: true,
            ordering: true,
            paging: true,
            pageLength: 10,
            columnDefs: [
                { targets: 'no-export', orderable: false, searchable: false }
            ],
            language: { emptyTable: 'No records found' }
        });
    });
});
</script>

</body>
</html>
