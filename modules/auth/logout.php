<?php
session_start();
include '../../config/database.php';

// Log audit
if(isset($_SESSION['user_id'])) {
    $log = $pdo->prepare("INSERT INTO audit_logs (user_id, action, table_name, ip_address) VALUES (?, 'logout', 'users', ?)");
    $log->execute([$_SESSION['user_id'], $_SERVER['REMOTE_ADDR']]);
}

session_destroy();
header("Location: login.php");
exit();
?>