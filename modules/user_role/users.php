<?php
session_start();
include '../../config/database.php';
include '../../includes/header.php';

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch($_POST['action']) {
            case 'add':
                $stmt = $pdo->prepare("INSERT INTO users (username, password, fullname, email, role_id, department) VALUES (?,?,?,?,?,?)");
                $stmt->execute([$_POST['username'], $_POST['password'], $_POST['fullname'], $_POST['email'], $_POST['role_id'], $_POST['department']]);
                break;
            case 'delete':
                $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
                $stmt->execute([$_POST['id']]);
                break;
        }
    }
}

$users = $pdo->query("SELECT u.*, r.role_name FROM users u LEFT JOIN roles r ON u.role_id = r.id")->fetchAll();
$roles = $pdo->query("SELECT * FROM roles")->fetchAll();
?>

<div class="container-fluid">
    <h1 class="mt-4">User Management</h1>
    
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addUserModal">
        <i class="fas fa-plus"></i> Tambah User
    </button>
    
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered" id="dataTable">
                <thead>
                    <tr><th>ID</th><th>Username</th><th>Fullname</th><th>Email</th><th>Role</th><th>Department</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php foreach($users as $user): ?>
                    <tr>
                        <td><?= $user['id'] ?></td>
                        <td><?= $user['username'] ?></td>
                        <td><?= $user['fullname'] ?></td>
                        <td><?= $user['email'] ?></td>
                        <td><?= $user['role_name'] ?></td>
                        <td><?= $user['department'] ?></td>
                        <td>
                            <a href="user_edit.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <form method="POST" style="display:inline">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $user['id'] ?>">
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

<!-- Modal Add User -->
<div class="modal fade" id="addUserModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="text" name="password" class="form-control" value="12345" required>
                    </div>
                    <div class="mb-3">
                        <label>Fullname</label>
                        <input type="text" name="fullname" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Role</label>
                        <select name="role_id" class="form-control">
                            <?php foreach($roles as $role): ?>
                            <option value="<?= $role['id'] ?>"><?= $role['role_name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Department</label>
                        <input type="text" name="department" class="form-control">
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