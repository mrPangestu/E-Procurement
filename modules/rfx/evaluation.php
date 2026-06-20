<?php
include '../../config/database.php';
include '../../includes/header.php';

$tender_id = $_GET['id'];
$tender = $pdo->prepare("SELECT * FROM tenders WHERE id = ?");
$tender->execute([$tender_id]);
$tender_data = $tender->fetch();

$bids = $pdo->prepare("
    SELECT b.*, v.company_name, v.kpi_score 
    FROM bids b 
    JOIN vendors v ON b.vendor_id = v.id 
    WHERE b.tender_id = ? 
    ORDER BY b.bid_amount ASC
");
$bids->execute([$tender_id]);
$all_bids = $bids->fetchAll();

// Handle winner selection
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['winner_vendor_id'])) {
    $update = $pdo->prepare("UPDATE tenders SET winning_vendor_id = ?, status='awarded' WHERE id = ?");
    $update->execute([$_POST['winner_vendor_id'], $tender_id]);
    
    logAudit($pdo, $_SESSION['user_id'], 'select_winner', 'tenders', $tender_id, NULL, $_POST['winner_vendor_id']);
    
    echo "<script>alert('Pemenang tender berhasil dipilih!'); window.location.href='tender_list.php';</script>";
}
?>

<div class="container-fluid">
    <h1 class="mt-4">Evaluasi Tender: <?= $tender_data['title'] ?></h1>
    
    <div class="card">
        <div class="card-header bg-info text-white">
            <h5>Daftar Penawaran</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered" id="evaluationTable">
                <thead>
                    <tr>
                        <th>Vendor</th>
                        <th>Bid Amount</th>
                        <th>KPI Score</th>
                        <th>Weighted Score</th>
                        <th>Status</th>
                        <th>Pilih</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $lowest_bid = !empty($all_bids) ? min(array_column($all_bids, 'bid_amount')) : 0;
                    foreach($all_bids as $bid): 
                        // Weighted score: 70% price, 30% KPI
                        $price_score = ($lowest_bid / $bid['bid_amount']) * 70;
                        $kpi_score = ($bid['kpi_score'] / 100) * 30;
                        $weighted_score = $price_score + $kpi_score;
                    ?>
                    <tr>
                        <td><?= $bid['company_name'] ?></td>
                        <td>Rp <?= number_format($bid['bid_amount'], 0, ',', '.') ?></td>
                        <td><?= $bid['kpi_score'] ?? 0 ?></td>
                        <td>
                            <span class="badge bg-<?= $weighted_score >= 80 ? 'success' : ($weighted_score >= 60 ? 'warning' : 'danger') ?>">
                                <?= number_format($weighted_score, 1) ?>
                            </span>
                        </td>
                        <td>
                            <?php if($bid['status'] == 'accepted'): ?>
                            <span class="badge bg-success">Selected</span>
                            <?php elseif($bid['status'] == 'rejected'): ?>
                            <span class="badge bg-danger">Rejected</span>
                            <?php else: ?>
                            <span class="badge bg-secondary">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form method="POST">
                                <input type="hidden" name="winner_vendor_id" value="<?= $bid['vendor_id'] ?>">
                                <button type="submit" class="btn btn-sm btn-success" <?= $tender_data['status']=='awarded'?'disabled':'' ?>>
                                    <i class="fas fa-trophy"></i> Pilih
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <?php if($tender_data['status'] == 'awarded'): ?>
    <div class="alert alert-success mt-3">
        <h5>✅ Tender telah dimenangkan oleh Vendor ID: <?= $tender_data['winning_vendor_id'] ?></h5>
        <a href="../po/po_create.php?tender_id=<?= $tender_id ?>" class="btn btn-primary">Buat PO dari Tender ini</a>
    </div>
    <?php endif; ?>
</div>

<script>
$(document).ready(function() {
    $('#evaluationTable').DataTable({
        order: [[3, 'desc']]
    });
});
</script>

<?php include '../../includes/footer.php'; ?>