<?php
include '../../config/database.php';
include '../../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tender_number = 'TND' . date('Ymd') . rand(1000, 9999);
    
    $stmt = $pdo->prepare("INSERT INTO tenders (tender_number, title, description, budget, start_date, end_date, status) VALUES (?,?,?,?,?,?, 'open')");
    $stmt->execute([$tender_number, $_POST['title'], $_POST['description'], $_POST['budget'], $_POST['start_date'], $_POST['end_date']]);
    
    // Notify vendors (simulation)
    $vendors = $pdo->query("SELECT email FROM vendors WHERE status='active'")->fetchAll();
    foreach($vendors as $vendor) {
        // mail($vendor['email'], "Tender Baru: {$tender_number}", "Silakan ikuti tender di eProcurement");
    }
    
    logAudit($pdo, $_SESSION['user_id'], 'create_tender', 'tenders', $pdo->lastInsertId(), NULL, $tender_number);
    
    echo "<script>alert('Tender berhasil dibuat!'); window.location.href='tender_list.php';</script>";
}
?>

<div class="container">
    <div class="card">
        <div class="card-header bg-danger text-white">
            <h4>Buat RFQ/Tender Baru</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label>Judul Tender *</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Deskripsi & Spesifikasi *</label>
                    <textarea name="description" class="form-control" rows="4" required></textarea>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label>Nilai Anggaran</label>
                            <input type="number" name="budget" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label>Tanggal Mulai</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label>Tanggal Tutup</label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label>Dokumen Tender (RFP/RFQ)</label>
                    <input type="file" class="form-control">
                </div>
                <button type="submit" class="btn btn-danger">Publikasikan Tender</button>
                <a href="tender_list.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>