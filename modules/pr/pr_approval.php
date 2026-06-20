<?php
include '../../config/database.php';
include '../../includes/header.php';

$pr_id = $_GET['id'];
$pr = $pdo->prepare("SELECT * FROM purchase_requisitions WHERE id = ?");
$pr->execute([$pr_id]);
$pr_data = $pr->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = $_POST['status'];
    $remarks = $_POST['remarks'];
    
    // Update approval
    $update_approval = $pdo->prepare("UPDATE approvals SET status = ?, remarks = ?, approved_at = NOW() WHERE module_type='PR' AND record_id = ? AND approver_id = ?");
    $update_approval->execute([$status, $remarks, $pr_id, $_SESSION['user_id']]);
    
    // Check if all approvals done
    $check = $pdo->prepare("SELECT COUNT(*) FROM approvals WHERE module_type='PR' AND record_id = ? AND status = 'pending'");
    $check->execute([$pr_id]);
    $pending = $check->fetchColumn();
    
    if($pending == 0) {
        $final_status = ($status == 'approved') ? 'approved' : 'rejected';
        $update_pr = $pdo->prepare("UPDATE purchase_requisitions SET status = ? WHERE id = ?");
        $update_pr->execute([$final_status, $pr_id]);
    }
    
    logAudit($pdo, $_SESSION['user_id'], 'approve_pr', 'purchase_requisitions', $pr_id, NULL, $status);
    
    echo "<script>alert('Approval berhasil!'); window.location.href='pr_list.php';</script>";
}
?>

<div class="container">
    <div class="card">
        <div class="card-header bg-info text-white">
            <h4>Approval Purchase Requisition</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr><th>PR Number</th><td><?= $pr_data['pr_number'] ?></td></tr>
                <tr><th>Department</th><td><?= $pr_data['department'] ?></td></tr>
                <tr><th>Deskripsi</th><td><?= nl2br($pr_data['description']) ?></td></tr>
                <tr><th>Budget</th><td>Rp <?= number_format($pr_data['estimated_budget'], 0, ',', '.') ?></td></tr>
                <tr><th>Required Date</th><td><?= $pr_data['required_date'] ?></td></tr>
            </table>
            
            <form method="POST">
                <div class="mb-3">
                    <label>Keputusan</label>
                    <select name="status" class="form-control" required>
                        <option value="approved">✅ Approve</option>
                        <option value="rejected">❌ Reject</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Remarks/Catatan</label>
                    <textarea name="remarks" class="form-control" rows="2"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Submit Approval</button>
                <a href="pr_list.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>