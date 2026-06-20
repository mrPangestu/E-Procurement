<?php
include '../../config/database.php';
include '../../includes/header.php';

// Get spend data by category
$spend_by_vendor = $pdo->query("
    SELECT v.company_name, SUM(i.amount) as total_spent 
    FROM invoices i 
    JOIN vendors v ON i.vendor_id = v.id 
    WHERE i.status = 'paid' 
    GROUP BY v.id 
    ORDER BY total_spent DESC 
    LIMIT 10
")->fetchAll();

$spend_by_month = $pdo->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(amount) as total 
    FROM invoices 
    WHERE status = 'paid' 
    GROUP BY month 
    ORDER BY month DESC 
    LIMIT 12
")->fetchAll();

$budget_utilization = $pdo->query("
    SELECT 
        SUM(estimated_budget) as total_budget,
        (SELECT SUM(amount) FROM invoices WHERE status='paid') as total_spent
    FROM purchase_requisitions
")->fetch();

$savings = $pdo->query("
    SELECT 
        SUM(estimated_budget) - SUM(total_amount) as total_savings
    FROM purchase_requisitions pr
    JOIN purchase_orders po ON pr.id = po.pr_id
    WHERE pr.status = 'procured'
")->fetchColumn();
?>

<div class="container-fluid">
    <h1 class="mt-4">Spend Analysis & Reporting</h1>
    
    <div class="row">
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5>Total Budget</h5>
                    <h3>Rp <?= number_format($budget_utilization['total_budget'] ?? 0, 0, ',', '.') ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5>Total Spent</h5>
                    <h3>Rp <?= number_format($budget_utilization['total_spent'] ?? 0, 0, ',', '.') ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Total Savings</h5>
                    <h3>Rp <?= number_format($savings ?? 0, 0, ',', '.') ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h5>Budget Utilization</h5>
                    <h3>
                        <?php 
                        $utilization = ($budget_utilization['total_budget'] > 0) 
                            ? ($budget_utilization['total_spent'] / $budget_utilization['total_budget'] * 100) 
                            : 0;
                        echo number_format($utilization, 1) . '%';
                        ?>
                    </h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Spend by Vendor (Top 10)</h5>
                </div>
                <div class="card-body">
                    <canvas id="vendorSpendChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Monthly Spend Trend</h5>
                </div>
                <div class="card-body">
                    <canvas id="monthlySpendChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Recomendations for Cost Savings</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        <li class="list-group-item list-group-item-success">
                            <i class="fas fa-chart-line"></i> 
                            Consolidate purchases with top 3 vendors to get volume discount (potensi saving 15-20%)
                        </li>
                        <li class="list-group-item list-group-item-info">
                            <i class="fas fa-tag"></i> 
                            Negotiate long-term contract with <?= $spend_by_vendor[0]['company_name'] ?? 'top vendor' ?> (potensi saving 10%)
                        </li>
                        <li class="list-group-item list-group-item-warning">
                            <i class="fas fa-calendar"></i> 
                            Plan purchases to avoid rush orders (potensi saving 5-8%)
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Vendor Spend Chart
new Chart(document.getElementById('vendorSpendChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($spend_by_vendor, 'company_name')) ?>,
        datasets: [{
            label: 'Total Spend (Juta)',
            data: <?= json_encode(array_map(function($item) { return $item['total_spent'] / 1000000; }, $spend_by_vendor)) ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.5)'
        }]
    }
});

// Monthly Spend Chart
new Chart(document.getElementById('monthlySpendChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode(array_column($spend_by_month, 'month')) ?>,
        datasets: [{
            label: 'Spend (Juta)',
            data: <?= json_encode(array_map(function($item) { return $item['total'] / 1000000; }, $spend_by_month)) ?>,
            borderColor: 'green',
            fill: false
        }]
    }
});
</script>

<?php include '../../includes/footer.php'; ?>