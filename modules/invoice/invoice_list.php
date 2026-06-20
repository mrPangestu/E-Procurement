<?php
include '../../config/database.php';
include '../../includes/header.php';

$invoices = $pdo->query("
    SELECT i.*, v.company_name, po.po_number, gr.gr_number 
    FROM invoices i 
    JOIN vendors v ON i.vendor_id = v.id 
    LEFT JOIN purchase_orders po ON i.po_id = po.id 
    LEFT JOIN goods_receipts gr ON i.gr_id = gr.id 
    ORDER BY i.created_at DESC
")->fetchAll();
?>

<div class="container-fluid">
    <h1 class="mt-4">Invoice Management</h1>
    
    <a href="invoice_upload.php" class="btn btn-success mb-3">
        <i class="fas fa-upload"></i> Upload Invoice Baru
    </a>
    
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered" id="invoiceTable">
                <thead>
                    <tr>
                        <th>Invoice Number</th>
                        <th>PO</th>
                        <th>GR</th>
                        <th>Vendor</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>File</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($invoices as $inv): ?>
                    <tr>
                        <td><?= $inv['invoice_number'] ?></td>
                        <td><?= $inv['po_number'] ?? '-' ?></td>
                        <td><?= $inv['gr_number'] ?? '-' ?></td>
                        <td><?= $inv['company_name'] ?></td>
                        <td>Rp <?= number_format($inv['amount'], 0, ',', '.') ?></td>
                        <td>
                            <span class="badge bg-<?= 
                                $inv['status']=='paid' ? 'success' : 
                                ($inv['status']=='matched' ? 'info' : 
                                ($inv['status']=='mismatched' ? 'danger' : 'warning')) 
                            ?>">
                                <?= strtoupper($inv['status']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if($inv['invoice_file']): ?>
                            <a href="<?= $inv['invoice_file'] ?>" target="_blank" class="btn btn-sm btn-info">Lihat</a>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-primary" onclick="matchInvoice(<?= $inv['id'] ?>)">Three-Way Match</button>
                            <?php if($inv['status'] == 'matched'): ?>
                            <button class="btn btn-sm btn-success" onclick="payInvoice(<?= $inv['id'] ?>)">Bayar</button>
                            <?php endif; ?>