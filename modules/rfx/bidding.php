<?php
include '../../config/database.php';
include '../../includes/header.php';

$tender_id = $_GET['id'];
$tender = $pdo->prepare("SELECT * FROM tenders WHERE id = ?");
$tender->execute([$tender_id]);
$tender_data = $tender->fetch();

// Get current bids
$bids = $pdo->prepare("SELECT b.*, v.company_name FROM bids b JOIN vendors v ON b.vendor_id = v.id WHERE b.tender_id = ? ORDER BY b.bid_amount ASC");
$bids->execute([$tender_id]);
$all_bids = $bids->fetchAll();

$lowest_bid = !empty($all_bids) ? min(array_column($all_bids, 'bid_amount')) : 0;

// Handle bid submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['bid_amount'])) {
    $vendor_id = $_SESSION['vendor_id'] ?? 1; // In real app, get from session
    
    $check = $pdo->prepare("SELECT * FROM bids WHERE tender_id = ? AND vendor_id = ?");
    $check->execute([$tender_id, $vendor_id]);
    
    if($check->rowCount() > 0) {
        $update = $pdo->prepare("UPDATE bids SET bid_amount = ?, submitted_at = NOW() WHERE tender_id = ? AND vendor_id = ?");
        $update->execute([$_POST['bid_amount'], $tender_id, $vendor_id]);
    } else {
        $insert = $pdo->prepare("INSERT INTO bids (tender_id, vendor_id, bid_amount) VALUES (?,?,?)");
        $insert->execute([$tender_id, $vendor_id, $_POST['bid_amount']]);
    }
    
    // Real-time update via AJAX
    echo "<script>location.reload();</script>";
}

// Auto-refresh for real-time bidding
header("Refresh: 10");
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h4>E-Bidding: <?= $tender_data['title'] ?></h4>
                    <small>Tutup: <?= $tender_data['end_date'] ?></small>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <strong>Lowest Current Bid:</strong> 
                        <span id="lowestBid" class="h3 text-success">Rp <?= number_format($lowest_bid, 0, ',', '.') ?></span>
                    </div>
                    
                    <h5>Deskripsi Tender</h5>
                    <p><?= nl2br($tender_data['description']) ?></p>
                    
                    <div class="mb-3">
                        <label>Your Bid Amount (Rp)</label>
                        <form method="POST" id="bidForm">
                            <input type="number" name="bid_amount" class="form-control" required 
                                   placeholder="Masukkan harga penawaran" step="1000">
                            <button type="submit" class="btn btn-danger mt-2">Submit Bid</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5>Leaderboard Penawaran</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead>
                            <tr><th>Vendor</th><th>Bid Amount</th><th>Waktu</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($all_bids as $bid): ?>
                            <tr class="<?= $bid['bid_amount'] == $lowest_bid ? 'table-success' : '' ?>">
                                <td><?= $bid['company_name'] ?></td>
                                <td>Rp <?= number_format($bid['bid_amount'], 0, ',', '.') ?></td>
                                <td><?= date('H:i:s', strtotime($bid['submitted_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-3">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Bidding History Chart (Real-time)</h5>
                </div>
                <div class="card-body">
                    <canvas id="biddingChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Real-time chart update
function updateChart() {
    fetch('get_bids_ajax.php?tender_id=<?= $tender_id ?>')
        .then(response => response.json())
        .then(data => {
            var ctx = document.getElementById('biddingChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.times,
                    datasets: [{
                        label: 'Bid Amount (Juta)',
                        data: data.amounts,
                        borderColor: 'red'
                    }]
                }
            });
        });
}

setInterval(updateChart, 5000);
</script>

<?php include '../../includes/footer.php'; ?>