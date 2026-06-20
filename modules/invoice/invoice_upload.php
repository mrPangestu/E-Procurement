<?php
include '../../config/database.php';
include '../../includes/header.php';

$po_list = $pdo->query("SELECT po.id, po.po_number, v.company_name FROM purchase_orders po JOIN vendors v ON po.vendor_id = v.id WHERE po.status = 'delivered'")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $invoice_number = $_POST['invoice_number'];
    $po_id = $_POST['po_id'];
    $amount = $_POST['amount'];
    
    // Upload invoice file
    $file_path = '';
    if(isset($_FILES['invoice_file']) && $_FILES['invoice_file']['error'] == 0) {
        $upload_dir = '../../uploads/invoices/';
        if(!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);
        $file_path = $upload_dir . time() . '_' . $_FILES['invoice_file']['name'];
        move_uploaded_file($_FILES['invoice_file']['tmp_name'], $file_path);
    }
    
    // Get GR ID from PO
    $gr = $pdo->prepare("SELECT id FROM goods_receipts WHERE po_id = ?");
    $gr->execute([$po_id]);
    $gr_id = $gr->fetchColumn();
    
    $stmt = $pdo->prepare("INSERT INTO invoices (invoice_number, po_id, gr_id, vendor_id, amount, invoice_file, status) VALUES (?,?,?,?,?,?, 'pending')");
    
    // Get vendor_id from PO
    $po = $pdo->prepare("SELECT vendor_id FROM purchase_orders WHERE id = ?");
    $po->execute([$po_id]);
    $vendor_id = $po->fetchColumn();
    
    $stmt->execute([$invoice_number, $po_id, $gr_id, $vendor_id, $amount, $file_path]);
    $invoice_id = $pdo->lastInsertId();
    
    // Run Three-Way Matching
    include 'three_way_match.php';
    $match_result = threeWayMatch($po_id, $gr_id, $invoice_id, $pdo);
    
    echo "<div class='alert alert-info'>Invoice uploaded! Three-Way Matching Result: <strong>" . strtoupper($match_result) . "</strong></div>";
}
?>

<div class="container">
    <div class="card">
        <div class="card-header bg-success text-white">
            <h4>Upload & Match Invoice</h4>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label>Nomor Invoice *</label>
                    <input type="text" name="invoice_number" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Pilih PO</label>
                    <select name="po_id" class="form-control" required>
                        <option value="">Pilih PO yang sudah diterima</option>
                        <?php foreach($po_list as $po): ?>
                        <option value="<?= $po['id'] ?>"><?= $po['po_number'] ?> - <?= $po['company_name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Nilai Invoice (Rp)</label>
                    <input type="number" name="amount" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>File Invoice (PDF/Image)</label>
                    <input type="file" name="invoice_file" class="form-control" accept=".pdf,.jpg,.png" required>
                </div>
                <button type="submit" class="btn btn-success">Upload & Match</button>
            </form>
        </div>
    </div>
    
    <div class="card mt-3">
        <div class="card-header">
            <h5>Penjelasan Three-Way Matching</h5>
        </div>
        <div class="card-body">
            <div class="row text-center">
                <div class="col-md-4">
                    <div class="border p-3">
                        <i class="fas fa-file-invoice fa-3x text-primary"></i>
                        <h6>Purchase Order</h6>
                        <small>Harga & Quantity</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border p-3">
                        <i class="fas fa-boxes fa-3x text-warning"></i>
                        <h6>Goods Receipt</h6>
                        <small>Quantity Diterima</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border p-3">
                        <i class="fas fa-receipt fa-3x text-success"></i>
                        <h6>Invoice</h6>
                        <small>Tagihan dari Vendor</small>
                    </div>
                </div>
            </div>
            <div class="text-center mt-3">
                <i class="fas fa-arrow-right"></i>
                <strong>Matching Result: PO = GR = Invoice (within 5% tolerance)</strong>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>