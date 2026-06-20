<?php
include '../../config/database.php';
include '../../includes/header.php';

function threeWayMatch($po_id, $gr_id, $invoice_id, $pdo) {
    // Ambil data
    $po = $pdo->prepare("SELECT total_amount FROM purchase_orders WHERE id=?");
    $po->execute([$po_id]);
    $po_amount = $po->fetchColumn();
    
    $gr = $pdo->prepare("SELECT quantity_received FROM goods_receipts WHERE id=?");
    $gr->execute([$gr_id]);
    $gr_qty = $gr->fetchColumn();
    
    $inv = $pdo->prepare("SELECT amount FROM invoices WHERE id=?");
    $inv->execute([$invoice_id]);
    $inv_amount = $inv->fetchColumn();
    
    // Simulasi harga per unit dari PO
    $po_qty = 100; // contoh, idealnya dari detail PO
    $unit_price = $po_amount / $po_qty;
    $calculated_amount = $gr_qty * $unit_price;
    
    $match_status = ($inv_amount <= $calculated_amount * 1.05 && $inv_amount >= $calculated_amount * 0.95) 
                    ? 'matched' : 'mismatched';
    
    // Update status invoice
    $update = $pdo->prepare("UPDATE invoices SET status=? WHERE id=?");
    $update->execute([$match_status, $invoice_id]);
    
    return $match_status;
}

// Contoh penggunaan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $result = threeWayMatch($_POST['po_id'], $_POST['gr_id'], $_POST['invoice_id'], $pdo);
    echo "<div class='alert alert-info'>Three-Way Matching Result: " . strtoupper($result) . "</div>";
}
?>

<div class="container">
    <h2>Three-Way Matching</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Purchase Order ID</label>
            <input type="number" name="po_id" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Goods Receipt ID</label>
            <input type="number" name="gr_id" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Invoice ID</label>
            <input type="number" name="invoice_id" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Match Now</button>
    </form>
</div>