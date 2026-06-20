<?php
session_start();
include '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password']; // PLAIN TEXT
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    // CEK LANGSUNG, TANPA HASH
    if ($user && $password == $user['password']) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role_id'] = $user['role_id'];
        
        // Audit log
        $log = $pdo->prepare("INSERT INTO audit_logs (user_id, action, table_name, ip_address) VALUES (?, 'login', 'users', ?)");
        $log->execute([$user['id'], $_SERVER['REMOTE_ADDR']]);
        
        header("Location: ../../dashboard.php");
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - eProcurement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h4 class="mb-0">e-Procurement System</h4>
                        <small>Login</small>
                    </div>
                    <div class="card-body">
                        <?php if(isset($error)): ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>
                        
                        <?php if(isset($_SESSION['login_error'])): ?>
                            <div class="alert alert-danger"><?= $_SESSION['login_error'] ?></div>
                            <?php unset($_SESSION['login_error']); ?>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" required placeholder="Masukkan username">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required placeholder="Masukkan password">
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>
                        
                        <div class="mt-3 text-center">
                            <small class="text-muted">Password default: 12345</small>
                        </div>
                    </div>
                </div>
                
                <div class="card mt-3">
                    <div class="card-body text-center">
                        <small>Demo Accounts:</small><br>
                        <span class="badge bg-success">admin</span>
                        <span class="badge bg-primary">procmanager</span>
                        <span class="badge bg-warning">procstaff</span>
                        <span class="badge bg-info">deptuser</span>
                        <span class="badge bg-danger">finance</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>