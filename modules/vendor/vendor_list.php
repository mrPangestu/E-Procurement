<?php
session_start();
include '../../config/database.php';
include '../../includes/header.php';

// Handle vendor actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch($_POST['action']) {
            case 'verify':
                $stmt = $pdo->prepare("UPDATE vendors SET status='verified' WHERE id=?");
                $stmt->execute([$_POST['id']]);
                logAudit($pdo, $_SESSION['user_id'], 'verify_vendor', 'vendors', $_POST['id'], NULL, 'verified');
                break;
            case 'blacklist':
                $stmt = $pdo->prepare("UPDATE vendors SET status='blacklist' WHERE id=?");
                $stmt->execute([$_POST['id']]);
                break;
            case 'update_kpi':
                $stmt = $pdo->prepare("UPDATE vendors SET kpi_score=? WHERE id=?");
                $stmt->execute([$_POST['kpi_score'], $_POST['id']]);
                break;
        }
    }
}

$vendors = $pdo->query("SELECT * FROM vendors ORDER BY created_at DESC")->fetchAll();
?>

<div class="container-fluid">
    <h1 class="mt-4">Vendor Management</h1>
    
    <ul class="nav nav-tabs mb-3">
        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#all">Semua Vendor</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#pending">Pending Verifikasi</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#active">Aktif</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#performance">Performance Scorecard</a></li>
    </ul>
    
    <div class="tab-content">
        <div class="tab-pane fade show active" id="all">
            <button class="btn btn-success mb-3" onclick="window.location.href='vendor_add.php'">
                <i class="fas fa-user-plus"></i> Registrasi Vendor Baru
            </button>
            
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr><th>Kode</th><th>Perusahaan</th><th>PIC</th><th>Email</th><th>Status</th><th>KPI Score</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($vendors as $vendor): ?>
                            <tr>
                                <td><?= $vendor['vendor_code'] ?></td>
                                <td><?= $vendor['company_name'] ?></td>
                                <td><?= $vendor['pic_name'] ?></td>
                                <td><?= $vendor['email'] ?></td>
                                <td>
                                    <span class="badge bg-<?= $vendor['status']=='active'?'success':($vendor['status']=='pending'?'warning':'danger') ?>">
                                        <?= $vendor['status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <?= $vendor['kpi_score'] ? $vendor['kpi_score'] : 'Belum dinilai' ?>
                                    <button class="btn btn-sm btn-info" onclick="updateKPI(<?= $vendor['id'] ?>)">Update</button>
                                </td>
                                <td>
                                    <?php if($vendor['status'] == 'pending'): ?>
                                    <form method="POST" style="display:inline">
                                        <input type="hidden" name="action" value="verify">
                                        <input type="hidden" name="id" value="<?= $vendor['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-success">Verifikasi</button>
                                    </form>
                                    <?php endif; ?>
                                    <button class="btn btn-sm btn-warning" onclick="viewVendor(<?= $vendor['id'] ?>)">Detail</button>
                                    <form method="POST" style="display:inline">
                                        <input type="hidden" name="action" value="blacklist">
                                        <input type="hidden" name="id" value="<?= $vendor['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Blacklist vendor ini?')">Blacklist</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="tab-pane fade" id="performance">
            <div class="card">
                <div class="card-header">
                    <h5>Vendor Performance Dashboard</h5>
                </div>
                <div class="card-body">
                    <canvas id="vendorPerformanceChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function updateKPI(vendorId) {
    let score = prompt('Masukkan KPI Score (0-100):');
    if(score) {
        $('<form method="POST">' +
          '<input type="hidden" name="action" value="update_kpi">' +
          '<input type="hidden" name="id" value="' + vendorId + '">' +
          '<input type="hidden" name="kpi_score" value="' + score + '">' +
          '</form>').appendTo('body').submit();
    }
}

// Performance Chart
var ctx = document.getElementById('vendorPerformanceChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php 
            $vendors_for_chart = $pdo->query("SELECT company_name, kpi_score FROM vendors WHERE kpi_score IS NOT NULL LIMIT 10")->fetchAll();
            echo json_encode(array_column($vendors_for_chart, 'company_name'));
        ?>,
        datasets: [{
            label: 'KPI Score',
            data: <?php echo json_encode(array_column($vendors_for_chart, 'kpi_score')); ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.5)'
        }]
    }
});
</script>

<?php include '../../includes/footer.php'; ?>