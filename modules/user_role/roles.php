<?php
include '../../config/database.php';
include '../../includes/header.php';

// Handle CRUD
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['action'])) {
        switch($_POST['action']) {
            case 'add':
                $stmt = $pdo->prepare("INSERT INTO roles (role_name, permissions) VALUES (?, ?)");
                $stmt->execute([$_POST['role_name'], json_encode($_POST['permissions'] ?? [])]);
                break;
            case 'edit':
                $stmt = $pdo->prepare("UPDATE roles SET role_name=?, permissions=? WHERE id=?");
                $stmt->execute([$_POST['role_name'], json_encode($_POST['permissions'] ?? []), $_POST['id']]);
                break;
            case 'delete':
                $stmt = $pdo->prepare("DELETE FROM roles WHERE id=?");
                $stmt->execute([$_POST['id']]);
                break;
        }
    }
}

$roles = $pdo->query("SELECT * FROM roles")->fetchAll();
$permissions_list = [
    'view_dashboard', 'manage_users', 'manage_vendors', 'manage_pr', 
    'manage_tender', 'manage_po', 'manage_gr', 'manage_invoice',
    'manage_contract', 'view_report', 'view_audit'
];
?>

<div class="container-fluid">
    <h1 class="mt-4">Role Management</h1>
    
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addRoleModal">
        <i class="fas fa-plus"></i> Tambah Role
    </button>
    
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr><th>ID</th><th>Role Name</th><th>Permissions</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php foreach($roles as $role): 
                        $perms = json_decode($role['permissions'], true) ?? [];
                    ?>
                    <tr>
                        <td><?= $role['id'] ?></td>
                        <td><?= $role['role_name'] ?></td>
                        <td>
                            <?php foreach($perms as $perm): ?>
                            <span class="badge bg-info"><?= $perm ?></span>
                            <?php endforeach; ?>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="editRole(<?= $role['id'] ?>)">Edit</button>
                            <form method="POST" style="display:inline">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $role['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Add Role -->
<div class="modal fade" id="addRoleModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-3">
                        <label>Nama Role</label>
                        <input type="text" name="role_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Permissions</label>
                        <?php foreach($permissions_list as $perm): ?>
                        <div class="form-check">
                            <input type="checkbox" name="permissions[]" value="<?= $perm ?>" class="form-check-input">
                            <label class="form-check-label"><?= strtoupper(str_replace('_', ' ', $perm)) ?></label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>