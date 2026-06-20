<?php
include '../../config/database.php';
include '../../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pr_number = 'PR' . date('Ymd') . rand(1000, 9999);
    
    $stmt = $pdo->prepare("INSERT INTO purchase_requisitions (pr_number, user_id, department, description, estimated_budget, required_date, status) VALUES (?,?,?,?,?,?, 'pending')");
    $stmt->execute([$pr_number, $_SESSION['user_id'], $_POST['department'], $_POST['description'], $_POST['estimated_budget'], $_POST['required_date']]);
    
    $pr_id = $pdo->lastInsertId();
    
    // Create approval workflow
    $amount = $_POST['estimated_budget'];
    if($amount < 10000000) {
        $approval_level = 1;
        $approver_id = 2; // Supervisor ID
    } elseif($amount <= 100000000) {
        $approval_level = 2;
        $approver_id = 3; // Manager ID
    } else {
        $approval_level = 3;
        $approver_id = 4; // Director ID
    }
    
    $approval = $pdo->prepare("INSERT INTO approvals (module_type, record_id, approver_id, approval_level) VALUES ('PR', ?, ?, ?)");
    $approval->execute([$pr_id, $approver_id, $approval_level]);
    
    logAudit($pdo, $_SESSION['user_id'], 'create_pr', 'purchase_requisitions', $pr_id, NULL, $pr_number);
    
    echo "<script>alert('PR berhasil dibuat! Menunggu approval.'); window.location.href='pr_list.php';</script>";
}

$user = $pdo->prepare("SELECT department FROM users WHERE id = ?");
$user->execute([$_SESSION['user_id']]);
$dept = $user->fetchColumn();
?>

<div class="container">
    <div class="card">
        <div class="card-header bg-success text-white">
            <h4>Buat Purchase Requisition (PR)</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label>Department</label>
                    <input type="text" name="department" class="form-control" value="<?= $dept ?>" readonly>
                </div>
                <div class="mb-3">
                    <label>Deskripsi Barang/Jasa *</label>
                    <textarea name="description" class="form-control" rows="3" required placeholder="Nama barang, spesifikasi, quantity, dll"></textarea>
                </div>
                <div class="mb-3">
                    <label>Estimasi Budget (Rp) *</label>
                    <input type="number" name="estimated_budget" class="form-control" required>
                    <small class="text-muted">Approval otomatis berdasarkan nilai: 
                        < Rp10jt (Supervisor), Rp10-100jt (Manager), >Rp100jt (Direktur)
                    </small>
                </div>
                <div class="mb-3">
                    <label>Tanggal Dibutuhkan</label>
                    <input type="date" name="required_date" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Upload Dokumen Pendukung</label>
                    <input type="file" class="form-control">
                </div>
                <button type="submit" class="btn btn-success">Submit PR</button>
                <a href="pr_list.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>