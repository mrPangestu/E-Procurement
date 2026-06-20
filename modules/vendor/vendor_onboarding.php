<?php
include '../../config/database.php';
include '../../includes/header.php';

// Dashboard untuk onboarding vendor baru
$pending_vendors = $pdo->query("SELECT COUNT(*) FROM vendors WHERE status='pending'")->fetchColumn();
$verified_vendors = $pdo->query("SELECT COUNT(*) FROM vendors WHERE status='verified'")->fetchColumn();
$active_vendors = $pdo->query("SELECT COUNT(*) FROM vendors WHERE status='active'")->fetchColumn();

$onboarding_list = $pdo->query("
    SELECT * FROM vendors WHERE status IN ('pending', 'verified') 
    ORDER BY created_at DESC LIMIT 20
")->fetchAll();
?>

<div class="container-fluid">
    <h1 class="mt-4">Vendor Onboarding</h1>
    
    <div class="row">
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5>Pending Verifikasi</h5>
                    <h2><?= $pending_vendors ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5>Verified</h5>
                    <h2><?= $verified_vendors ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5>Active</h5>
                    <h2><?= $active_vendors ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5>Total Vendor</h5>
                    <h2><?= $pending_vendors + $verified_vendors + $active_vendors ?></h2>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card mt-3">
        <div class="card-header">
            <h5>Onboarding Checklist</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr><th>Vendor</th><th>Legal Document</th><th>Verifikasi</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php foreach($onboarding_list as $vendor): ?>
                    <tr>
                        <td><?= $vendor['company_name'] ?></td>
                        <td>
                            <?php if($vendor['legal_document']): ?>
                            <a href="<?= $vendor['legal_document'] ?>" target="_blank" class="btn btn-sm btn-info">Lihat</a>
                            <?php else: ?>
                            <span class="text-danger">Belum upload</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form method="POST" action="vendor_list.php">
                                <input type="hidden" name="action" value="verify">
                                <input type="hidden" name="id" value="<?= $vendor['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-success" <?= $vendor['status']!='pending'?'disabled':'' ?>>
                                    Verifikasi
                                </button>
                            </form>
                        </td>
                        <td>
                            <span class="badge bg-<?= 
                                $vendor['status']=='active'?'success':
                                ($vendor['status']=='verified'?'info':
                                ($vendor['status']=='pending'?'warning':'danger'))
                            ?>">
                                <?= strtoupper($vendor['status']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="vendor_edit.php?id=<?= $vendor['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>