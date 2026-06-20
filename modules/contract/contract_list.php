<?php
include '../../config/database.php';
include '../../includes/header.php';

// Check expired contracts daily
include '../../includes/functions.php';
sendContractReminder($pdo);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['action']) && $_POST['action'] == 'upload') {
        $contract_number = 'CTR' . date('Ymd') . rand(1000, 9999);
        
        $file_path = '';
        if(isset($_FILES['contract_file']) && $_FILES['contract_file']['error'] == 0) {
            $upload_dir = '../../uploads/contracts/';
            if(!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);
            $file_path = $upload_dir . time() . '_' . $_FILES['contract_file']['name'];
            move_uploaded_file($_FILES['contract_file']['tmp_name'], $file_path);
        }
        
        $stmt = $pdo->prepare("INSERT INTO contracts (contract_number, vendor_id, title, contract_value, start_date, end_date, contract_file) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([$contract_number, $_POST['vendor_id'], $_POST['title'], $_POST['contract_value'], $_POST['start_date'], $_POST['end_date'], $file_path]);
        
        echo "<script>alert('Kontrak berhasil diupload!');</script>";
    }
}

$contracts = $pdo->query("SELECT c.*, v.company_name FROM contracts c JOIN vendors v ON c.vendor_id = v.id ORDER BY c.end_date ASC")->fetchAll();
$vendors = $pdo->query("SELECT id, company_name FROM vendors WHERE status='active'")->fetchAll();
?>

<div class="container-fluid">
    <h1 class="mt-4">Contract Management</h1>
    
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#uploadContractModal">
        <i class="fas fa-upload"></i> Upload Kontrak Baru
    </button>
    
    <div class="row">
        <?php foreach($contracts as $contract): 
            $days_left = (strtotime($contract['end_date']) - time()) / 86400;
            $alert_class = $days_left <= 30 ? 'danger' : ($days_left <= 60 ? 'warning' : 'success');
        ?>
        <div class="col-md-6 mb-3">
            <div class="card border-<?= $alert_class ?>">
                <div class="card-header bg-<?= $alert_class ?> text-white">
                    <h5><?= $contract['title'] ?></h5>
                </div>
                <div class="card-body">
                    <p><strong>Vendor:</strong> <?= $contract['company_name'] ?></p>
                    <p><strong>Nilai Kontrak:</strong> Rp <?= number_format($contract['contract_value'], 0, ',', '.') ?></p>
                    <p><strong>Periode:</strong> <?= date('d M Y', strtotime($contract['start_date'])) ?> - <?= date('d M Y', strtotime($contract['end_date'])) ?></p>
                    <p><strong>Sisa Masa Berlaku:</strong> 
                        <span class="badge bg-<?= $alert_class ?>"><?= round($days_left) ?> hari</span>
                    </p>
                    <?php if($contract['contract_file']): ?>
                    <a href="<?= $contract['contract_file'] ?>" class="btn btn-sm btn-info" target="_blank">
                        <i class="fas fa-download"></i> Download Kontrak
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Modal Upload Contract -->
<div class="modal fade" id="uploadContractModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Upload Kontrak Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="upload">
                    <div class="mb-3">
                        <label>Judul Kontrak *</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Pilih Vendor</label>
                        <select name="vendor_id" class="form-control" required>
                            <option value="">Pilih Vendor</option>
                            <?php foreach($vendors as $vendor): ?>
                            <option value="<?= $vendor['id'] ?>"><?= $vendor['company_name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Nilai Kontrak (Rp)</label>
                                <input type="number" name="contract_value" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>File Kontrak (PDF)</label>
                                <input type="file" name="contract_file" class="form-control" required accept=".pdf">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Tanggal Mulai</label>
                                <input type="date" name="start_date" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Tanggal Berakhir</label>
                                <input type="date" name="end_date" class="form-control" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>