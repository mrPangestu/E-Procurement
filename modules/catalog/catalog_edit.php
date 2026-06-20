<?php
include '../../config/database.php';
include '../../includes/header.php';

$id = $_GET['id'];
$item = $pdo->prepare("SELECT * FROM catalogs WHERE id = ?");
$item->execute([$id]);
$data = $item->fetch();

if(!$data) {
    echo "<script>alert('Produk tidak ditemukan!'); window.location.href='catalog_management.php';</script>";
    exit();
}

$vendors = $pdo->query("SELECT id, company_name FROM vendors WHERE status='active'")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("UPDATE catalogs SET product_name=?, category=?, vendor_id=?, price=?, stock_available=?, is_active=? WHERE id=?");
    $stmt->execute([$_POST['product_name'], $_POST['category'], $_POST['vendor_id'], $_POST['price'], $_POST['stock_available'], $_POST['is_active'], $id]);
    
    echo "<script>alert('Produk berhasil diupdate!'); window.location.href='catalog_management.php';</script>";
}
?>

<div class="container">
    <div class="card">
        <div class="card-header bg-warning">
            <h4>Edit Product: <?= $data['product_name'] ?></h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Nama Produk</label>
                            <input type="text" name="product_name" class="form-control" value="<?= $data['product_name'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Kategori</label>
                            <input type="text" name="category" class="form-control" value="<?= $data['category'] ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Vendor</label>
                            <select name="vendor_id" class="form-control">
                                <option value="">Internal Catalog</option>
                                <?php foreach($vendors as $vendor): ?>
                                <option value="<?= $vendor['id'] ?>" <?= $data['vendor_id']==$vendor['id']?'selected':'' ?>>
                                    <?= $vendor['company_name'] ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Harga (Rp)</label>
                            <input type="number" name="price" class="form-control" value="<?= $data['price'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Stok</label>
                            <input type="number" name="stock_available" class="form-control" value="<?= $data['stock_available'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Status</label>
                            <select name="is_active" class="form-control">
                                <option value="1" <?= $data['is_active']?'selected':'' ?>>Aktif</option>
                                <option value="0" <?= !$data['is_active']?'selected':'' ?>>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-warning">Update</button>
                <a href="catalog_management.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>