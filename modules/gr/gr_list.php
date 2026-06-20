<?php
include '../../config/database.php';
include '../../includes/header.php';

$grs = $pdo->query("
    SELECT gr.*, po.po_number, v.company_name, u.fullname as received_by 
    FROM goods_receipts gr 
    JOIN purchase_orders po ON gr.po_id = po.id 
    JOIN vendors v ON po.vendor_id = v.id 
    JOIN users u ON gr.created_by = u.id 
    ORDER BY gr.created_at DESC
")->fetchAll();
?>

<div class="container-fluid">
    <h1 class="mt-4">Goods Receipt List</h1>
    
    <a href="gr_create.php" class="btn btn-warning mb-3">
        <i class="fas fa-plus"></i> Buat GR Baru
    </a>
    
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered" id="grTable">
                <thead>
                    <tr>
                        <th>GR Number</th>
                        <th>PO</th>
                        <th>Vendor</th>
                        <th>Received Date</th>
                        <th>Quantity</th>
                        <th>Condition</th>
                        <th>Received By</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($grs as $gr): ?>
                    <tr>
                        <td><?= $gr['gr_number'] ?></td>
                        <td><?= $gr['po_number'] ?></td>
                        <td><?= $gr['company_name'] ?></td>
                        <td><?= $gr['received_date'] ?></td>
                        <td><?= $gr['quantity_received'] ?></td>
                        <td>
                            <span class="badge bg-<?= 
                                $gr['condition_good']=='yes' ? 'success' : 
                                ($gr['condition_good']=='partial' ? 'warning' : 'danger') 
                            ?>">
                                <?= strtoupper($gr['condition_good']) ?>
                            </span>
                        </td>
                        <td><?= $gr['received_by'] ?></td>
                        <td>
                            <button class="btn btn-sm btn-info" onclick="viewGR(<?= $gr['id'] ?>)">Detail</button>
                            <a href="../invoice/invoice_upload.php?gr_id=<?= $gr['id'] ?>" class="btn btn-sm btn-success">Upload Invoice</a>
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
    $('#grTable').DataTable();
});
</script>

<?php include '../../includes/footer.php'; ?>