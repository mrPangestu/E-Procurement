<?php
include '../../config/database.php';
include '../../includes/header.php';

$pr_id = $_GET['pr_id'] ?? 0;
$pr = $pdo->prepare("SELECT * FROM purchase_requisitions WHERE id = ? AND status = 'approved'");
$pr->execute([$pr_id]);
$pr_data = $pr->fetch();

if (!$pr_data) {
    echo "<script>alert('PR tidak ditemukan atau belum approved!'); window.location.href='../pr/pr_list.php';</script>";
    exit();
}

$vendors = $pdo->query("SELECT id, company_name FROM vendors WHERE status='active'")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $po_number = 'PO' . date('Ymd') . rand(1000, 9999);
    
    $stmt = $pdo->prepare("INSERT INTO purchase_orders (po_number, pr_id, vendor_id, total_amount, issue_date, delivery_date, status) VALUES (?,?,?,?,?,?, 'issued')");
    $stmt->execute([$po_number, $pr_id, $_POST['vendor_id'], $_POST['total_amount'], date('Y-m-d'), $_POST['delivery_date']]);
    
    $po_id = $pdo->lastInsertId();
    
    // Generate PDF (simplified)
    $pdf_content = "PURCHASE ORDER\nNo: {$po_number}\nVendor: {$_POST['vendor_id']}\nTotal: {$_POST['total_amount']}";
    file_put_contents("../../uploads/po/PO_{$po_number}.txt", $pdf_content);
    
    // Update PR status
    $update_pr = $pdo->prepare("UPDATE purchase_requisitions SET status = 'procured' WHERE id = ?");
    $update_pr->execute([$pr_id]);
    
    logAudit($pdo, $_SESSION['user_id'], 'create_po', 'purchase_orders', $po_id, NULL, $po_number);
    
    echo "<script>alert('PO berhasil dibuat!'); window.location.href='po_list.php';</script>";
}
?>

<div class="container">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4>Buat Purchase Order dari PR: <?= $pr_data['pr_number'] ?></h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Pilih Vendor *</label>
                            <select name="vendor_id" class="form-control" required>
                                <option value="">Pilih Vendor</option>
                                <?php foreach($vendors as $vendor): ?>
                                <option value="<?= $vendor['id'] ?>"><?= $vendor['company_name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Tanggal Delivery</label>
                            <input type="date" name="delivery_date" class="form-control" required>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label>Item yang dipesan</label>
                    <textarea class="form-control" rows="3" readonly><?= $pr_data['description'] ?></textarea>
                </div>
                
                <div class="mb-3">
                    <label>Total Amount (Rp)</label>
                    <input type="number" name="total_amount" class="form-control" value="<?= $pr_data['estimated_budget'] ?>" required>
                </div>
                
                <div class="mb-3">
                    <label>Terms & Conditions</label>
                    <textarea class="form-control" rows="2">Pembayaran 30 hari setelah invoice. Denda keterlambatan 0.1%/hari.</textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Generate PO</button>
                <a href="po_list.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>