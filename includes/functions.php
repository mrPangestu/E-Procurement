<?php
function logAudit($pdo, $user_id, $action, $table_name, $record_id, $old_value, $new_value) {
    $ip = $_SERVER['REMOTE_ADDR'];
    $stmt = $pdo->prepare("INSERT INTO audit_logs (user_id, action, table_name, record_id, old_value, new_value, ip_address) VALUES (?,?,?,?,?,?,?)");
    return $stmt->execute([$user_id, $action, $table_name, $record_id, $old_value, $new_value, $ip]);
}

function checkApprovalWorkflow($pdo, $module_type, $record_id, $amount) {
    if($amount < 10000000) {
        $approval_level = 1; // Supervisor
    } elseif($amount <= 100000000) {
        $approval_level = 2; // Manager
    } else {
        $approval_level = 3; // Director
    }
    
    // Cek approval
    $stmt = $pdo->prepare("SELECT * FROM approvals WHERE module_type=? AND record_id=? AND approval_level=?");
    $stmt->execute([$module_type, $record_id, $approval_level]);
    return $stmt->rowCount() > 0;
}

function sendContractReminder($pdo) {
    $today = date('Y-m-d');
    $remind_date = date('Y-m-d', strtotime('+30 days'));
    
    $stmt = $pdo->prepare("SELECT * FROM contracts WHERE end_date <= ? AND reminder_sent = FALSE");
    $stmt->execute([$remind_date]);
    
    $contracts = $stmt->fetchAll();
    foreach($contracts as $contract) {
        // Kirim email reminder
        // mail($vendor_email, "Contract Expiry Reminder", "Contract {$contract['contract_number']} akan berakhir");
        
        // Update reminder_sent
        $update = $pdo->prepare("UPDATE contracts SET reminder_sent = TRUE WHERE id = ?");
        $update->execute([$contract['id']]);
    }
}
    function getApprovalWorkflow($pdo, $module_type, $amount) {
    $stmt = $pdo->prepare("
        SELECT * FROM approval_rules 
        WHERE module_type = ? 
        AND min_amount <= ? 
        AND max_amount >= ?
        ORDER BY approval_level ASC
    ");
    $stmt->execute([$module_type, $amount, $amount]);
    return $stmt->fetchAll();
}

function createApprovalRequest($pdo, $module_type, $record_id, $amount, $created_by) {
    $rules = getApprovalWorkflow($pdo, $module_type, $amount);
    
    foreach($rules as $rule) {
        // Get users with that role
        $users = $pdo->prepare("SELECT id FROM users WHERE role_id = ?");
        $users->execute([$rule['approver_role_id']]);
        $approvers = $users->fetchAll();
        
        foreach($approvers as $approver) {
            $stmt = $pdo->prepare("
                INSERT INTO approvals (module_type, record_id, approver_id, approval_level, status) 
                VALUES (?, ?, ?, ?, 'pending')
            ");
            $stmt->execute([$module_type, $record_id, $approver['id'], $rule['approval_level']]);
        }
    }
    
    logAudit($pdo, $created_by, 'create_approval_workflow', $module_type, $record_id, NULL, 'created');
}

function getVendorScorecard($pdo, $vendor_id) {
    // On-time delivery
    $po = $pdo->prepare("
        SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN delivery_date >= issue_date THEN 1 ELSE 0 END) as on_time
        FROM purchase_orders 
        WHERE vendor_id = ? AND status = 'delivered'
    ");
    $po->execute([$vendor_id]);
    $po_data = $po->fetch();
    $on_time = $po_data['total'] > 0 ? ($po_data['on_time'] / $po_data['total'] * 100) : 0;
    
    // Quality
    $gr = $pdo->prepare("
        SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN condition_good = 'yes' THEN 1 ELSE 0 END) as good
        FROM goods_receipts gr
        JOIN purchase_orders po ON gr.po_id = po.id
        WHERE po.vendor_id = ?
    ");
    $gr->execute([$vendor_id]);
    $gr_data = $gr->fetch();
    $quality = $gr_data['total'] > 0 ? ($gr_data['good'] / $gr_data['total'] * 100) : 0;
    
    // Get vendor KPI
    $vendor = $pdo->prepare("SELECT kpi_score FROM vendors WHERE id = ?");
    $vendor->execute([$vendor_id]);
    $kpi = $vendor->fetchColumn() ?? 0;
    
    return [
        'on_time_delivery' => $on_time,
        'quality_rate' => $quality,
        'kpi_score' => $kpi,
        'overall' => ($on_time * 0.4 + $quality * 0.4 + $kpi * 0.2)
    ];
}

function generatePDFPO($po_data) {
    // Simplified - in real app use TCPDF or Dompdf
    $content = "PURCHASE ORDER\n";
    $content .= "================\n";
    $content .= "PO Number: {$po_data['po_number']}\n";
    $content .= "Date: {$po_data['issue_date']}\n";
    $content .= "Vendor: {$po_data['company_name']}\n";
    $content .= "Total: Rp " . number_format($po_data['total_amount'], 0, ',', '.') . "\n";
    $content .= "Delivery: {$po_data['delivery_date']}\n";
    $content .= "================\n";
    $content .= "Status: " . strtoupper($po_data['status']);
    
    $filename = "../uploads/po/PO_{$po_data['po_number']}.txt";
    file_put_contents($filename, $content);
    return $filename;
}
?>