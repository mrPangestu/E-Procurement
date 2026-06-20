<?php
include '../../config/database.php';
include '../../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Generate vendor code
    $vendor_code = 'VND' . date('Ymd') . rand(1000, 9999);
    
    // Handle file upload
    $legal_doc_path = '';
    if(isset($_FILES['legal_document']) && $_FILES['legal_document']['error'] == 0) {
        $upload_dir = '../../uploads/legal_docs/';
        if(!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);
        $legal_doc_path = $upload_dir . time() . '_' . $_FILES['legal_document']['name'];
        move_uploaded_file($_FILES['legal_document']['tmp_name'], $legal_doc_path);
    }
    
    $stmt = $pdo->prepare("INSERT INTO vendors (vendor_code, company_name, pic_name, email, phone, address, legal_document, status) VALUES (?,?,?,?,?,?,?, 'pending')");
    $stmt->execute([$vendor_code, $_POST['company_name'], $_POST['pic_name'], $_POST['email'], $_POST['phone'], $_POST['address'], $legal_doc_path]);
    
    logAudit($pdo, $_SESSION['user_id'], 'register_vendor', 'vendors', $pdo->lastInsertId(), NULL, $vendor_code);
    
    echo "<script>alert('Vendor berhasil diregistrasi! Menunggu verifikasi.'); window.location.href='vendor_list.php';</script>";
}
?>

<div class="container">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4>Registrasi Vendor Baru</h4>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Nama Perusahaan *</label>
                            <input type="text" name="company_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>PIC Name *</label>
                            <input type="text" name="pic_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email *</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Phone *</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Alamat Lengkap</label>
                            <textarea name="address" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Dokumen Legalitas (SIUP, NPWP, dll)</label>
                            <input type="file" name="legal_document" class="form-control" accept=".pdf,.jpg,.png">
                            <small class="text-muted">Upload file PDF/JPG/PNG max 5MB</small>
                        </div>
                        <div class="mb-3">
                            <label>Kategori Vendor</label>
                            <select class="form-control">
                                <option>Barang</option>
                                <option>Jasa</option>
                                <option>Konsultan</option>
                                <option>Kontraktor</option>
                            </select>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Registrasi</button>
                <a href="vendor_list.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>