<?php
include '../../config/database.php';
include '../../includes/header.php';

$id = $_GET['id'];
$vendor = $pdo->prepare("SELECT * FROM vendors WHERE id = ?");
$vendor->execute([$id]);
$data = $vendor->fetch();

if (!$data) {
    echo "<script>alert('Vendor tidak ditemukan!'); window.location.href='vendor_list.php';</script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("UPDATE vendors SET company_name=?, pic_name=?, email=?, phone=?, address=?, status=? WHERE id=?");
    $stmt->execute([$_POST['company_name'], $_POST['pic_name'], $_POST['email'], $_POST['phone'], $_POST['address'], $_POST['status'], $id]);
    
    logAudit($pdo, $_SESSION['user_id'], 'edit_vendor', 'vendors', $id, json_encode($data), json_encode($_POST));
    
    echo "<script>alert('Vendor berhasil diupdate!'); window.location.href='vendor_list.php';</script>";
}
?>

<div class="container">
    <div class="card">
        <div class="card-header bg-warning">
            <h4>Edit Vendor: <?= $data['company_name'] ?></h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Nama Perusahaan</label>
                            <input type="text" name="company_name" class="form-control" value="<?= $data['company_name'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>PIC Name</label>
                            <input type="text" name="pic_name" class="form-control" value="<?= $data['pic_name'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="<?= $data['email'] ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Phone</label>
                            <input type="text" name="phone" class="form-control" value="<?= $data['phone'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Address</label>
                            <textarea name="address" class="form-control" rows="3"><?= $data['address'] ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="pending" <?= $data['status']=='pending'?'selected':'' ?>>Pending</option>
                                <option value="verified" <?= $data['status']=='verified'?'selected':'' ?>>Verified</option>
                                <option value="active" <?= $data['status']=='active'?'selected':'' ?>>Active</option>
                                <option value="blacklist" <?= $data['status']=='blacklist'?'selected':'' ?>>Blacklist</option>
                            </select>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-warning">Update</button>
                <a href="vendor_list.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>