<?php
include '../../config/database.php';
include '../../includes/header.php';

// Manually trigger reminder
if (isset($_GET['run'])) {
    include '../../includes/functions.php';
    sendContractReminder($pdo);
    echo "<div class='alert alert-success'>Reminder berhasil dijalankan!</div>";
}

$expiring_contracts = $pdo->query("
    SELECT c.*, v.company_name, v.email as vendor_email 
    FROM contracts c 
    JOIN vendors v ON c.vendor_id = v.id 
    WHERE c.end_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)
    AND c.reminder_sent = FALSE
")->fetchAll();

$expired_contracts = $pdo->query("
    SELECT c.*, v.company_name 
    FROM contracts c 
    JOIN vendors v ON c.vendor_id = v.id 
    WHERE c.end_date < CURDATE()
")->fetchAll();
?>

<div class="container-fluid">
    <h1 class="mt-4">Contract Reminder</h1>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card border-warning">
                <div class="card-header bg-warning">
                    <h5>⚠️ Kontrak Akan Berakhir (30 Hari)</h5>
                </div>
                <div class="card-body">
                    <?php if(count($expiring_contracts) > 0): ?>
                    <ul class="list-group">
                        <?php foreach($expiring_contracts as $contract): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?= $contract['title'] ?> - <?= $contract['company_name'] ?>
                            <span class="badge bg-warning">
                                <?= date('d M Y', strtotime($contract['end_date'])) ?>
                            </span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php else: ?>
                    <p class="text-success">Tidak ada kontrak yang akan berakhir dalam 30 hari</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card border-danger">
                <div class="card-header bg-danger text-white">
                    <h5>❌ Kontrak Telah Berakhir</h5>
                </div>
                <div class="card-body">
                    <?php if(count($expired_contracts) > 0): ?>
                    <ul class="list-group">
                        <?php foreach($expired_contracts as $contract): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?= $contract['title'] ?> - <?= $contract['company_name'] ?>
                            <span class="badge bg-danger">
                                Expired: <?= date('d M Y', strtotime($contract['end_date'])) ?>
                            </span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php else: ?>
                    <p class="text-success">Tidak ada kontrak yang sudah berakhir</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-3">
        <a href="?run=1" class="btn btn-primary">Jalankan Reminder Manual</a>
        <small class="text-muted">(Reminder otomatis berjalan setiap hari)</small>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>