<?php
include '../../config/database.php';
include '../../includes/header.php';

// Handle CRUD
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['action'])) {
        switch($_POST['action']) {
            case 'add':
                $stmt = $pdo->prepare("INSERT INTO catalogs (product_name, category, vendor_id, price, stock_available, is_active) VALUES (?,?,?,?,?,1)");
                $stmt->execute([$_POST['product_name'], $_POST['category'], $_POST['vendor_id'], $_POST['price'], $_POST['stock_available']]);
                break;
            case 'edit':
                $stmt = $pdo->prepare("UPDATE catalogs SET product_name=?, category=?, price=?, stock_available=? WHERE id=?");
                $stmt->execute([$_POST['product_name'], $_POST['category'], $_POST['price'], $_POST['stock_available'], $_POST['id']]);
                break;
            case 'toggle':
                $stmt = $pdo->prepare("UPDATE catalogs SET is_active = NOT is_active WHERE id=?");
                $stmt->execute([$_POST['id']]);
                break;
        }
    }
}

$catalogs = $pdo->query("
    SELECT c.*, v.company_name 
    FROM catalogs c 
    LEFT JOIN vendors v ON c.vendor_id = v.id 
    ORDER BY c.category, c.product_name
")->fetchAll();

$vendors = $pdo->query("SELECT id, company_name FROM vendors WHERE status='active'")->fetchAll();
$categories = $pdo->query("SELECT DISTINCT category FROM catalogs")->fetchAll();
?>

<div class="container-fluid">
    <h1 class="mt-4">Catalog Management</h1>
    
    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5>Tambah Produk ke Catalog</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="add">
                        <div class="mb-2">
                            <label>Nama Produk</label>
                            <input type="text" name="product_name" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label>Kategori</label>
                            <input type="text" name="category" class="form-control" list="categories">
                            <datalist id="categories">
                                <?php foreach($categories as $cat): ?>
                                <option value="<?= $cat['category'] ?>">
                                <?php endforeach; ?>
                            </datalist>
                        </div>
                        <div class="mb-2">
                            <label>Vendor</label>
                            <select name="vendor_id" class="form-control">
                                <option value="">Internal Catalog</option>
                                <?php foreach($vendors as $vendor): ?>
                                <option value="<?= $vendor['id'] ?>"><?= $vendor['company_name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label>Harga (Rp)</label>
                            <input type="number" name="price" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label>Stok Tersedia</label>
                            <input type="number" name="stock_available" class="form-control" value="0">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Tambah ke Catalog</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h5>Product Catalog</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php foreach($catalogs as $item): ?>
                        <div class="col-md-4 mb-3">
                            <div class="card h-100 <?= !$item['is_active'] ? 'bg-light' : '' ?>">
                                <div class="card-body">
                                    <h6><?= $item['product_name'] ?></h6>
                                    <small class="text-muted"><?= $item['category'] ?></small>
                                    <p class="mt-2">
                                        <strong>Rp <?= number_format($item['price'], 0, ',', '.') ?></strong><br>
                                        Vendor: <?= $item['company_name'] ?? 'Internal' ?><br>
                                        Stok: <?= $item['stock_available'] ?>
                                    </p>
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-warning" onclick="editProduct(<?= $item['id'] ?>)">Edit</button>
                                        <form method="POST" style="display:inline">
                                            <input type="hidden" name="action" value="toggle">
                                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                            <button type="submit" class="btn btn-sm <?= $item['is_active'] ? 'btn-danger' : 'btn-success' ?>">
                                                <?= $item['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function editProduct(id) {
    // Fetch product data and show edit modal
    window.location.href = 'catalog_edit.php?id=' + id;
}
</script>

<?php include '../../includes/footer.php'; ?>