<?php
include '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $stmt = $pdo->prepare("UPDATE invoices SET status = 'paid' WHERE id = ? AND status = 'matched'");
    $stmt->execute([$id]);
    
    logAudit($pdo, $_SESSION['user_id'], 'pay_invoice', 'invoices', $id, NULL, 'paid');
    
    echo json_encode(['success' => true]);
}
?>