<?php
include '../../config/database.php';
include '../../includes/header.php';

$pos = $pdo->query("
    SELECT po.*, v.company_name, pr.pr_number 
    FROM purchase_orders po 
    JOIN vendors v ON po.vendor_id = v.id 
    LEFT JOIN purchase_requisitions pr ON po.pr_id = pr.id 
    ORDER BY po.created_at DESC
")->fetchAll();
?>

<div class="container-fluid">
    <h1 class="mt-4">Purchase Order List</h1>
    
    <a href="po_create.php" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Buat PO Baru
    </a>
    
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered" id="poTable">
                <thead>
                    <tr>
                        <th>PO Number</th>
                        <th>PR</th>
                        <th>Vendor</th>
                        <th>Total Amount</th>
                        <th>Issue Date</th>
                        <th>Delivery Date</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($pos as $po): ?>
                    <tr>
                        <td><?= $po['po_number'] ?></td>
                        <td><?= $po['pr_number'] ?? '-' ?></td>
                        <td><?= $po['company_name'] ?></td>
                        <td>Rp <?= number_format($po['total_amount'], 0, ',', '.') ?></td>
                        <td><?= $po['issue_date'] ?></td>
                        <td><?= $po['delivery_date'] ?></td>
                        <td>
                            <span class="badge bg-<?= 
                                $po['status']=='delivered' ? 'success' : 
                                ($po['status']=='issued' ? 'primary' : 
                                ($po['status']=='confirmed' ? 'info' : 
                                ($po['status']=='shipped' ? 'warning' : 'secondary'))) 
                            ?>">
                                <?= strtoupper($po['status']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="po_tracking.php?id=<?= $po['id'] ?>" class="btn btn-sm btn-info">Tracking</a>
                            <?php if($po['status'] != 'delivered'): ?>
                            <a href="../gr/gr_create.php?po_id=<?= $po['id'] ?>" class="btn btn-sm btn-warning">GR</a>
                            <?php endif; ?>
                            <a href="<?= $po['pdf_path'] ?? '#' ?>" class="btn btn-sm btn-secondary" target="_blank">PDF</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#poTable').DataTable();
});
</script>

<?php include '../../includes/footer.php'; ?>