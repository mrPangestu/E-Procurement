<?php
include '../../config/database.php';
include '../../includes/header.php';

$po_id = $_GET['id'];
$po = $pdo->prepare("
    SELECT po.*, v.company_name, v.email as vendor_email, pr.pr_number 
    FROM purchase_orders po 
    JOIN vendors v ON po.vendor_id = v.id 
    LEFT JOIN purchase_requisitions pr ON po.pr_id = pr.id 
    WHERE po.id = ?
");
$po->execute([$po_id]);
$po_data = $po->fetch();

if (!$po_data) {
    echo "<script>alert('PO tidak ditemukan!'); window.location.href='po_list.php';</script>";
    exit();
}

// Tracking timeline
$timeline = [
    ['status' => 'draft', 'label' => 'Draft', 'icon' => 'fa-file'],
    ['status' => 'issued', 'label' => 'Issued', 'icon' => 'fa-paper-plane'],
    ['status' => 'confirmed', 'label' => 'Confirmed by Vendor', 'icon' => 'fa-check-circle'],
    ['status' => 'shipped', 'label' => 'Shipped', 'icon' => 'fa-truck'],
    ['status' => 'delivered', 'label' => 'Delivered', 'icon' => 'fa-box']
];

$current_status = $po_data['status'];
$current_index = array_search($current_status, array_column($timeline, 'status'));
?>

<div class="container">
    <h1 class="mt-4">Tracking PO: <?= $po_data['po_number'] ?></h1>
    
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <tr><th>PO Number</th><td><?= $po_data['po_number'] ?></td></tr>
                        <tr><th>PR</th><td><?= $po_data['pr_number'] ?? '-' ?></td></tr>
                        <tr><th>Vendor</th><td><?= $po_data['company_name'] ?></td></tr>
                        <tr><th>Total Amount</th><td>Rp <?= number_format($po_data['total_amount'], 0, ',', '.') ?></td></tr>
                        <tr><th>Delivery Date</th><td><?= $po_data['delivery_date'] ?></td></tr>
                        <tr><th>Status</th><td><span class="badge bg-primary"><?= strtoupper($po_data['status']) ?></span></td></tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h5>Tracking Timeline</h5>
                            <?php foreach($timeline as $index => $step): ?>
                            <div class="d-flex mb-2">
                                <div class="me-3">
                                    <?php if($index <= $current_index): ?>
                                    <i class="fas <?= $step['icon'] ?> text-success fa-2x"></i>
                                    <?php else: ?>
                                    <i class="fas <?= $step['icon'] ?> text-secondary fa-2x"></i>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <strong><?= $step['label'] ?></strong>
                                    <?php if($index == $current_index): ?>
                                    <span class="badge bg-success">Current</span>
                                    <?php endif; ?>
                                    <?php if($index < $current_index): ?>
                                    <span class="badge bg-secondary">Completed</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php if($index < count($timeline)-1): ?>
                            <div class="ms-4 mb-2" style="border-left: 2px dashed #ccc; height: 20px;"></div>
                            <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php if($po_data['status'] == 'issued'): ?>
    <div class="card mt-3">
        <div class="card-header bg-warning">
            <h5>Update Status PO</h5>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-4">
                        <select name="new_status" class="form-control">
                            <option value="confirmed">Confirm by Vendor</option>
                            <option value="shipped">Shipped</option>
                            <option value="delivered">Delivered</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-warning">Update Status</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>
    
    <?php if($po_data['status'] == 'delivered'): ?>
    <div class="alert alert-success mt-3">
        <i class="fas fa-check-circle"></i> 
        PO telah diterima. Silakan buat <a href="../gr/gr_create.php?po_id=<?= $po_id ?>" class="alert-link">Goods Receipt</a> 
        atau <a href="../invoice/invoice_upload.php?po_id=<?= $po_id ?>" class="alert-link">Upload Invoice</a>
    </div>
    <?php endif; ?>
</div>

<?php include '../../includes/footer.php'; ?>