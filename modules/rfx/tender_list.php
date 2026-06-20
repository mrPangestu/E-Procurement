<?php
include '../../config/database.php';
include '../../includes/header.php';

// Handle tender actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['action'])) {
        switch($_POST['action']) {
            case 'close':
                $stmt = $pdo->prepare("UPDATE tenders SET status='closed' WHERE id=?");
                $stmt->execute([$_POST['id']]);
                logAudit($pdo, $_SESSION['user_id'], 'close_tender', 'tenders', $_POST['id'], NULL, 'closed');
                break;
            case 'delete':
                $stmt = $pdo->prepare("DELETE FROM tenders WHERE id=?");
                $stmt->execute([$_POST['id']]);
                break;
        }
    }
}

$tenders = $pdo->query("
    SELECT t.*, 
           (SELECT COUNT(*) FROM bids WHERE tender_id = t.id) as bid_count,
           (SELECT MIN(bid_amount) FROM bids WHERE tender_id = t.id) as lowest_bid,
           v.company_name as winner_name
    FROM tenders t
    LEFT JOIN vendors v ON t.winning_vendor_id = v.id
    ORDER BY t.created_at DESC
")->fetchAll();
?>

<div class="container-fluid">
    <h1 class="mt-4">RFQ/Tender Management</h1>
    
    <ul class="nav nav-tabs mb-3">
        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#all">Semua Tender</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#open">Open</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#closed">Closed</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#awarded">Awarded</a></li>
    </ul>
    
    <div class="tab-content">
        <div class="tab-pane fade show active" id="all">
            <a href="tender_create.php" class="btn btn-danger mb-3">
                <i class="fas fa-plus"></i> Buat Tender Baru
            </a>
            
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered" id="tenderTable">
                        <thead>
                            <tr>
                                <th>No. Tender</th>
                                <th>Judul</th>
                                <th>Budget</th>
                                <th>Periode</th>
                                <th>Bids</th>
                                <th>Lowest Bid</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($tenders as $tender): ?>
                            <tr>
                                <td><?= $tender['tender_number'] ?></td>
                                <td><?= $tender['title'] ?></td>
                                <td>Rp <?= number_format($tender['budget'], 0, ',', '.') ?></td>
                                <td>
                                    <?= date('d/m', strtotime($tender['start_date'])) ?> - 
                                    <?= date('d/m/Y', strtotime($tender['end_date'])) ?>
                                </td>
                                <td><?= $tender['bid_count'] ?></td>
                                <td>
                                    <?php if($tender['lowest_bid']): ?>
                                    Rp <?= number_format($tender['lowest_bid'], 0, ',', '.') ?>
                                    <?php else: ?>
                                    -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?= 
                                        $tender['status']=='open' ? 'success' : 
                                        ($tender['status']=='closed' ? 'warning' : 
                                        ($tender['status']=='awarded' ? 'info' : 'secondary')) 
                                    ?>">
                                        <?= strtoupper($tender['status']) ?>
                                    </span>
                                    <?php if($tender['status'] == 'awarded'): ?>
                                    <br><small>Winner: <?= $tender['winner_name'] ?? '-' ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($tender['status'] == 'open'): ?>
                                    <a href="bidding.php?id=<?= $tender['id'] ?>" class="btn btn-sm btn-success">
                                        <i class="fas fa-gavel"></i> Bidding
                                    </a>
                                    <a href="evaluation.php?id=<?= $tender['id'] ?>" class="btn btn-sm btn-info">
                                        <i class="fas fa-chart-bar"></i> Evaluasi
                                    </a>
                                    <form method="POST" style="display:inline">
                                        <input type="hidden" name="action" value="close">
                                        <input type="hidden" name="id" value="<?= $tender['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-warning" onclick="return confirm('Tutup tender ini?')">
                                            <i class="fas fa-lock"></i> Tutup
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                    <?php if($tender['status'] == 'closed'): ?>
                                    <a href="evaluation.php?id=<?= $tender['id'] ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-trophy"></i> Pilih Pemenang
                                    </a>
                                    <?php endif; ?>
                                    <?php if($tender['status'] == 'awarded'): ?>
                                    <a href="../po/po_create.php?tender_id=<?= $tender['id'] ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-file-invoice"></i> Buat PO
                                    </a>
                                    <?php endif; ?>
                                    <form method="POST" style="display:inline">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $tender['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus tender?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#tenderTable').DataTable();
});
</script>

<?php include '../../includes/footer.php'; ?>