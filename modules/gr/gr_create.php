<?php
include '../../config/database.php';
include '../../includes/header.php';

$po_id = $_GET['po_id'] ?? 0;
$po = $pdo->prepare("SELECT po.*, v.company_name FROM purchase_orders po JOIN vendors v ON po.vendor_id = v.id WHERE po.id = ?");
$po->execute([$po_id]);
$po_data = $po->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $gr_number = 'GR' . date('Ymd') . rand(1000, 9999);
    
    $stmt = $pdo->prepare("INSERT INTO goods_receipts (gr_number, po_id, received_date, quantity_received, condition_good, notes, created_by) VALUES (?,?,?,?,?,?,?)");
    $stmt->execute([$gr_number, $po_id, $_POST['received_date'], $_POST['quantity_received'], $_POST['condition_good'], $_POST['notes'], $_SESSION['user_id']]);
    
    // Update PO status
    $update_po = $pdo->prepare("UPDATE purchase_orders SET status = 'delivered' WHERE id = ?");
    $update_po->execute([$po_id]);
    
    logAudit($pdo, $_SESSION['user_id'], 'create_gr', 'goods_receipts', $pdo->lastInsertId(), NULL, $gr_number);
    
    echo "<script>alert('Goods Receipt berhasil dibuat!'); window.location.href='gr_list.php';</script>";
}
?>

<div class="container">
    <div class="card">
        <div class="card-header bg-warning">
            <h4>Buat Goods Receipt - PO: <?= $po_data['po_number'] ?></h4>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <strong>Vendor:</strong> <?= $po_data['company_name'] ?><br>
                <strong>PO Total:</strong> Rp <?= number_format($po_data['total_amount'], 0, ',', '.') ?>
            </div>
            
            <form method="POST">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Tanggal Terima Barang *</label>
                            <input type="date" name="received_date" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Quantity Diterima *</label>
                            <input type="number" name="quantity_received" class="form-control" required>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label>Kondisi Barang</label>
                    <select name="condition_good" class="form-control">
                        <option value="yes">Baik & Sesuai</option>
                        <option value="no">Rusak/Tidak Sesuai</option>
                        <option value="partial">Sebagian Sesuai</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label>Catatan / Berita Acara</label>
                    <textarea name="notes" class="form-control" rows="3"></textarea>
                </div>
                
                <div class="mb-3">
                    <label>Upload Foto/Dokumen Penerimaan</label>
                    <input type="file" class="form-control">
                </div>
                
                <button type="submit" class="btn btn-warning">Buat GR</button>
                <a href="gr_list.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>