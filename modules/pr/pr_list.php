<?php
include '../../config/database.php';
include '../../includes/header.php';

$prs = $pdo->query("
    SELECT pr.*, u.fullname as created_by, 
           (SELECT COUNT(*) FROM approvals WHERE module_type='PR' AND record_id=pr.id AND status='pending') as pending_approvals
    FROM purchase_requisitions pr 
    JOIN users u ON pr.user_id = u.id 
    ORDER BY pr.created_at DESC
")->fetchAll();
?>

<div class="container-fluid">
    <h1 class="mt-4">Purchase Requisition List</h1>
    
    <a href="pr_create.php" class="btn btn-success mb-3">
        <i class="fas fa-plus"></i> Buat PR Baru
    </a>
    
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered" id="prTable">
                <thead>
                    <tr>
                        <th>PR Number</th>
                        <th>Department</th>
                        <th>Deskripsi</th>
                        <th>Budget</th>
                        <th>Status</th>
                        <th>Approval</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($prs as $pr): ?>
                    <tr>
                        <td><?= $pr['pr_number'] ?></td>
                        <td><?= $pr['department'] ?></td>
                        <td><?= substr($pr['description'], 0, 50) ?>...</td>
                        <td>Rp <?= number_format($pr['estimated_budget'], 0, ',', '.') ?></td>
                        <td>
                            <span class="badge bg-<?= 
                                $pr['status']=='approved' ? 'success' : 
                                ($pr['status']=='pending' ? 'warning' : 
                                ($pr['status']=='rejected' ? 'danger' : 'secondary')) 
                            ?>">
                                <?= strtoupper($pr['status']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if($pr['pending_approvals'] > 0): ?>
                            <span class="badge bg-warning"><?= $pr['pending_approvals'] ?> pending</span>
                            <?php else: ?>
                            <span class="badge bg-success">Selesai</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($pr['status'] == 'pending'): ?>
                            <a href="pr_approval.php?id=<?= $pr['id'] ?>" class="btn btn-sm btn-info">Approve</a>
                            <?php endif; ?>
                            <?php if($pr['status'] == 'approved'): ?>
                            <a href="../po/po_create.php?pr_id=<?= $pr['id'] ?>" class="btn btn-sm btn-primary">Buat PO</a>
                            <?php endif; ?>
                            <button class="btn btn-sm btn-secondary" onclick="viewPR(<?= $pr['id'] ?>)">Detail</button>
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
    $('#prTable').DataTable();
});
</script>

<?php include '../../includes/footer.php'; ?>