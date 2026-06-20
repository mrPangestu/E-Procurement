// Global functions
$(document).ready(function() {
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);
    
    // Confirm delete
    $('.delete-confirm').click(function(e) {
        if(!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
            e.preventDefault();
        }
    });
});

// Format currency
function formatRupiah(amount) {
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
}

// Load data with AJAX
function loadModule(module, params = {}) {
    $.ajax({
        url: 'modules/' + module,
        data: params,
        success: function(response) {
            $('#content-area').html(response);
        },
        error: function() {
            alert('Gagal memuat data!');
        }
    });
}

// Print function
function printPage() {
    window.print();
}

// Export to Excel
function exportToExcel(tableId, filename = 'export') {
    var table = document.getElementById(tableId);
    var html = table.outerHTML;
    var blob = new Blob([html], {type: 'application/vnd.ms-excel'});
    var link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = filename + '.xls';
    link.click();
}