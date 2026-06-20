<?php
include '../../config/database.php';
include '../../includes/header.php';

$id = $_GET['id'];
$user = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$user->execute([$id]);
$data = $user->fetch();

if(!$data) {
    echo "<script>alert('User tidak ditemukan!'); window.location.href='users.php';</script>";
    exit();
}

$roles = $pdo->query("SELECT * FROM roles")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("UPDATE users SET fullname=?, email=?, role_id=?, department=? WHERE id=?");
    $stmt->execute([$_POST['fullname'], $_POST['email'], $_POST['role_id'], $_POST['department'], $id]);
    
    if(!empty($_POST['password'])) {
        $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt2 = $pdo->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt2->execute([$pass, $id]);
    }
    
    logAudit($pdo, $_SESSION['user_id'], 'edit_user', 'users', $id, json_encode($data), json_encode($_POST));
    
    echo "<script>alert('User berhasil diupdate!'); window.location.href='users.php';</script>";
}
?>

<div class="container">
    <div class="card">
        <div class="card-header bg-warning">
            <h4>Edit User: <?= $data['username'] ?></h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Fullname</label>
                            <input type="text" name="fullname" class="form-control" value="<?= $data['fullname'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="<?= $data['email'] ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Role</label>
                            <select name="role_id" class="form-control">
                                <?php foreach($roles as $role): ?>
                                <option value="<?= $role['id'] ?>" <?= $data['role_id']==$role['id']?'selected':'' ?>>
                                    <?= $role['role_name'] ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Department</label>
                            <input type="text" name="department" class="form-control" value="<?= $data['department'] ?>">
                        </div>
                        <div class="mb-3">
                            <label>Password (kosongkan jika tidak diubah)</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-warning">Update</button>
                <a href="users.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>