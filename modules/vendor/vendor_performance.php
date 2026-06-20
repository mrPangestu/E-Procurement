<?php
include '../../config/database.php';
include '../../includes/header.php';

$vendor_id = $_GET['id'] ?? 0;

// Get vendor data
$vendor = $pdo->prepare("SELECT * FROM vendors WHERE id = ?");
$vendor->execute([$vendor_id]);
$vendor_data = $vendor->fetch();

if(!$vendor_data) {
    echo "<script>alert('Vendor tidak ditemukan!'); window.location.href='vendor_list.php';</script>";
    exit();
}

// Get performance metrics
$metrics = [];

// 1. On-time delivery rate
$po_count = $pdo->prepare("
    SELECT COUNT(*) as total,
           SUM(CASE WHEN delivery_date >= issue_date THEN 1 ELSE 0 END) as on_time
    FROM purchase_orders 
    WHERE vendor_id = ? AND status = 'delivered'
");
$po_count->execute([$vendor_id]);
$po_data = $po_count->fetch();
$metrics['on_time_delivery'] = $po_data['total'] > 0 ? ($po_data['on_time'] / $po_data['total'] * 100) : 0;

// 2. Quality rate (from GR)
$gr_count = $pdo->prepare("
    SELECT COUNT(*) as total,
           SUM(CASE WHEN condition_good = 'yes' THEN 1 ELSE 0 END) as good
    FROM goods_receipts gr
    JOIN purchase_orders po ON gr.po_id = po.id
    WHERE po.vendor_id = ?
");
$gr_count->execute([$vendor_id]);
$gr_data = $gr_count->fetch();
$metrics['quality_rate'] = $gr_data['total'] > 0 ? ($gr_data['good'] / $gr_data['total'] * 100) : 0;

// 3. Total spend
$spend = $pdo->prepare("
    SELECT SUM(amount) as total 
    FROM invoices 
    WHERE vendor_id = ? AND status = 'paid'
");
$spend->execute([$vendor_id]);
$metrics['total_spend'] = $spend->fetchColumn() ?? 0;

// 4. Average KPI
$metrics['kpi_score'] = $vendor_data['kpi_score'] ?? 0;

// 5. Contract count
$contract_count = $pdo->prepare("SELECT COUNT(*) FROM contracts WHERE vendor_id = ?");
$contract_count->execute([$vendor_id]);
$metrics['contract_count'] = $contract_count->fetchColumn();

// 6. Bid win rate
$bid_stats = $pdo->prepare("
    SELECT 
        COUNT(*) as total_bids,
        SUM(CASE WHEN status = 'accepted' THEN 1 ELSE 0 END) as won
    FROM bids 
    WHERE vendor_id = ?
");
$bid_stats->execute([$vendor_id]);
$bid_data = $bid_stats->fetch();
$metrics['win_rate'] = $bid_data['total_bids'] > 0 ? ($bid_data['won'] / $bid_data['total_bids'] * 100) : 0;

// Calculate overall score
$overall_score = (
    $metrics['on_time_delivery'] * 0.3 +
    $metrics['quality_rate'] * 0.3 +
    $metrics['kpi_score'] * 0.2 +
    $metrics['win_rate'] * 0.2
);

$performance_grade = $overall_score >= 90 ? 'A (Excellent)' : 
                     ($overall_score >= 75 ? 'B (Good)' : 
                     ($overall_score >= 60 ? 'C (Average)' : 'D (Poor)'));
?>

<div class="container-fluid">
    <h1 class="mt-4">Vendor Performance: <?= $vendor_data['company_name'] ?></h1>
    
    <div class="row">
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6>Overall Performance</h6>
                    <h2><?= number_format($overall_score, 1) ?>%</h2>
                    <span class="badge bg-light text-dark"><?= $performance_grade ?></span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6>On-Time Delivery</h6>
                    <h2><?= number_format($metrics['on_time_delivery'], 1) ?>%</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6>Quality Rate</h6>
                    <h2><?= number_format($metrics['quality_rate'], 1) ?>%</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6>Win Rate</h6>
                    <h2><?= number_format($metrics['win_rate'], 1) ?>%</h2>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-3">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Performance Metrics</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Metric</th>
                            <th>Value</th>
                            <th>Status</th>
                        </tr>
                        <tr>
                            <td>KPI Score</td>
                            <td><?= number_format($metrics['kpi_score'], 1) ?></td>
                            <td>
                                <span class="badge bg-<?= $metrics['kpi_score'] >= 80 ? 'success' : 'warning' ?>">
                                    <?= $metrics['kpi_score'] >= 80 ? 'Good' : 'Needs Improvement' ?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td>Total Spend</td>
                            <td>Rp <?= number_format($metrics['total_spend'], 0, ',', '.') ?></td>
                            <td><span class="badge bg-info"><?= $metrics['total_spend'] > 0 ? 'Active' : 'No Transaction' ?></span></td>
                        </tr>
                        <tr>
                            <td>Contract Count</td>
                            <td><?= $metrics['contract_count'] ?></td>
                            <td><span class="badge bg-primary"><?= $metrics['contract_count'] ?> Contracts</span></td>
                        </tr>
                        <tr>
                            <td>Total Bids</td>
                            <td><?= $bid_data['total_bids'] ?? 0 ?></td>
                            <td><span class="badge bg-secondary"><?= $bid_data['won'] ?? 0 ?> Won</span></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Performance Chart</h5>
                </div>
                <div class="card-body">
                    <canvas id="performanceChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-3">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Recommendations</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        <?php if($metrics['on_time_delivery'] < 80): ?>
                        <li class="list-group-item list-group-item-warning">
                            <i class="fas fa-clock"></i> 
                            <strong>On-Time Delivery</strong> - Tingkatkan ketepatan pengiriman (saat ini <?= number_format($metrics['on_time_delivery'], 1) ?>%)
                        </li>
                        <?php endif; ?>
                        
                        <?php if($metrics['quality_rate'] < 85): ?>
                        <li class="list-group-item list-group-item-warning">
                            <i class="fas fa-check-circle"></i> 
                            <strong>Quality Rate</strong> - Tingkatkan kualitas barang (saat ini <?= number_format($metrics['quality_rate'], 1) ?>%)
                        </li>
                        <?php endif; ?>
                        
                        <?php if($metrics['win_rate'] < 30 && $bid_data['total_bids'] > 0): ?>
                        <li class="list-group-item list-group-item-info">
                            <i class="fas fa-trophy"></i> 
                            <strong>Win Rate</strong> - Perbaiki strategi bidding (saat ini <?= number_format($metrics['win_rate'], 1) ?>%)
                        </li>
                        <?php endif; ?>
                        
                        <?php if($metrics['total_spend'] > 1000000000): ?>
                        <li class="list-group-item list-group-item-success">
                            <i class="fas fa-star"></i> 
                            <strong>Strategic Partner</strong> - Vendor ini adalah partner strategis dengan total spend > Rp 1M
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('performanceChart'), {
    type: 'radar',
    data: {
        labels: ['KPI Score', 'On-Time Delivery', 'Quality Rate', 'Win Rate'],
        datasets: [{
            label: '<?= $vendor_data['company_name'] ?>',
            data: [
                <?= $metrics['kpi_score'] ?>,
                <?= $metrics['on_time_delivery'] ?>,
                <?= $metrics['quality_rate'] ?>,
                <?= $metrics['win_rate'] ?>
            ],
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            borderColor: 'rgba(54, 162, 235, 1)',
            pointBackgroundColor: 'rgba(54, 162, 235, 1)'
        }]
    },
    options: {
        scale: {
            min: 0,
            max: 100
        }
    }
});
</script>

<?php include '../../includes/footer.php'; ?>