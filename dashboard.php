<?php
session_start();
include 'config/database.php';
include 'includes/header.php';


// Ambil statistik
$stats = [];
$stats['total_pr'] = $pdo->query("SELECT COUNT(*) FROM purchase_requisitions")->fetchColumn();
$stats['total_po'] = $pdo->query("SELECT COUNT(*) FROM purchase_orders")->fetchColumn();
$stats['total_vendor'] = $pdo->query("SELECT COUNT(*) FROM vendors WHERE status='active'")->fetchColumn();
$stats['total_spent'] = $pdo->query("SELECT SUM(amount) FROM invoices WHERE status='paid'")->fetchColumn();
?>

<div class="container-fluid">
    <h1 class="mt-4">Dashboard Procurement</h1>
    
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5>Purchase Requisition</h5>
                    <h2><?= $stats['total_pr'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5>Purchase Order</h5>
                    <h2><?= $stats['total_po'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5>Vendor Aktif</h5>
                    <h2><?= $stats['total_vendor'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5>Total Spend</h5>
                    <h2>Rp <?= number_format($stats['total_spent'], 0, ',', '.') ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Spend Analysis -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Spend per Bulan</div>
                <div class="card-body">
                    <canvas id="spendChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Aktivitas Terbaru</div>
                <div class="card-body">
                    <ul class="list-group">
                        <?php
                        $logs = $pdo->query("SELECT * FROM audit_logs ORDER BY created_at DESC LIMIT 5")->fetchAll();
                        foreach($logs as $log) {
                            echo "<li class='list-group-item'>{$log['action']} - {$log['created_at']}</li>";
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('spendChart'), {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
        datasets: [{
            label: 'Pengeluaran (Juta)',
            data: [120, 150, 180, 140, 200, 170],
            borderColor: 'blue'
        }]
    }
});
</script>

<?php include 'includes/footer.php'; ?>