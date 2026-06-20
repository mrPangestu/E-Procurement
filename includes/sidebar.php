<?php
// Gunakan BASE_URL dari config
$base_url = BASE_URL;
?>

<!-- ============================================= -->
<!-- SIDEBAR - E-PROCUREMENT                      -->
<!-- ============================================= -->
<div class="sidebar">
    <div class="p-3">
        <h4 class="text-white"><i class="fas fa-shopping-cart"></i> e-Procurement</h4>
        <hr class="border-light">
    </div>
    
    <ul class="nav flex-column">
        <!-- Dashboard -->
        <li class="nav-item">
            <a href="<?= $base_url ?>dashboard.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>
        
        <!-- User & Role Management -->
        <li class="nav-item">
            <a href="<?= $base_url ?>modules/user_role/users.php" class="nav-link">
                <i class="fas fa-users-cog"></i> User & Role
            </a>
        </li>
        
        <!-- Vendor Management -->
        <li class="nav-item">
            <a href="<?= $base_url ?>modules/vendor/vendor_list.php" class="nav-link">
                <i class="fas fa-store"></i> Vendor Management
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= $base_url ?>modules/vendor/vendor_onboarding.php" class="nav-link">
                <i class="fas fa-user-plus"></i> &nbsp;&nbsp;Vendor Onboarding
            </a>
        </li>
        
        <!-- Purchase Requisition -->
        <li class="nav-item">
            <a href="<?= $base_url ?>modules/pr/pr_list.php" class="nav-link">
                <i class="fas fa-file-invoice"></i> Purchase Requisition
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= $base_url ?>modules/pr/pr_create.php" class="nav-link">
                <i class="fas fa-plus-circle"></i> &nbsp;&nbsp;Buat PR
            </a>
        </li>
        
        <!-- RFQ/Tender -->
        <li class="nav-item">
            <a href="<?= $base_url ?>modules/rfx/tender_list.php" class="nav-link">
                <i class="fas fa-gavel"></i> RFQ / Tender
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= $base_url ?>modules/rfx/tender_create.php" class="nav-link">
                <i class="fas fa-plus-circle"></i> &nbsp;&nbsp;Buat Tender
            </a>
        </li>
        
        <!-- Purchase Order -->
        <li class="nav-item">
            <a href="<?= $base_url ?>modules/po/po_list.php" class="nav-link">
                <i class="fas fa-file-invoice-dollar"></i> Purchase Order
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= $base_url ?>modules/po/po_create.php" class="nav-link">
                <i class="fas fa-plus-circle"></i> &nbsp;&nbsp;Buat PO
            </a>
        </li>
        
        <!-- Goods Receipt -->
        <li class="nav-item">
            <a href="<?= $base_url ?>modules/gr/gr_list.php" class="nav-link">
                <i class="fas fa-boxes"></i> Goods Receipt
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= $base_url ?>modules/gr/gr_create.php" class="nav-link">
                <i class="fas fa-plus-circle"></i> &nbsp;&nbsp;Buat GR
            </a>
        </li>
        
        <!-- Invoice -->
        <li class="nav-item">
            <a href="<?= $base_url ?>modules/invoice/invoice_list.php" class="nav-link">
                <i class="fas fa-receipt"></i> Invoice Management
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= $base_url ?>modules/invoice/invoice_upload.php" class="nav-link">
                <i class="fas fa-upload"></i> &nbsp;&nbsp;Upload Invoice
            </a>
        </li>
        
        <!-- Contract -->
        <li class="nav-item">
            <a href="<?= $base_url ?>modules/contract/contract_list.php" class="nav-link">
                <i class="fas fa-file-signature"></i> Contract Management
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= $base_url ?>modules/contract/contract_reminder.php" class="nav-link">
                <i class="fas fa-bell"></i> &nbsp;&nbsp;Contract Reminder
            </a>
        </li>
        
        <!-- Catalog -->
        <li class="nav-item">
            <a href="<?= $base_url ?>modules/catalog/catalog_management.php" class="nav-link">
                <i class="fas fa-list"></i> Catalog Management
            </a>
        </li>
        
        <!-- Approval Workflow -->
        <li class="nav-item">
            <a href="<?= $base_url ?>modules/approval/workflow.php" class="nav-link">
                <i class="fas fa-check-double"></i> Approval Workflow
            </a>
        </li>
        
        <!-- Report -->
        <li class="nav-item">
            <a href="<?= $base_url ?>modules/report/spend_analysis.php" class="nav-link">
                <i class="fas fa-chart-pie"></i> Spend Analysis
            </a>
        </li>
        
        <!-- Audit Trail -->
        <li class="nav-item">
            <a href="<?= $base_url ?>modules/audit/audit_trail.php" class="nav-link">
                <i class="fas fa-history"></i> Audit Trail
            </a>
        </li>
        
        <!-- Logout -->
        <li class="nav-item mt-3">
            <hr class="border-light">
            <a href="<?= $base_url ?>modules/auth/logout.php" class="nav-link text-danger">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
    </ul>
</div>

<style>
.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    height: 100%;
    width: 260px;
    background: #2c3e50;
    color: white;
    overflow-y: auto;
    z-index: 1000;
    transition: all 0.3s;
}

.sidebar .nav-link {
    color: rgba(255,255,255,0.8);
    padding: 10px 20px;
    border-radius: 0;
    transition: all 0.3s;
    font-size: 14px;
}

.sidebar .nav-link:hover {
    background: rgba(255,255,255,0.1);
    color: white;
}

.sidebar .nav-link i {
    margin-right: 10px;
    width: 20px;
    text-align: center;
}

.sidebar .nav-link.active {
    background: rgba(255,255,255,0.15);
    color: white;
    border-left: 3px solid #3498db;
}

.sidebar hr {
    margin: 10px 0;
}

.sidebar::-webkit-scrollbar {
    width: 5px;
}

.sidebar::-webkit-scrollbar-track {
    background: #2c3e50;
}

.sidebar::-webkit-scrollbar-thumb {
    background: #34495e;
    border-radius: 10px;
}

.sidebar::-webkit-scrollbar-thumb:hover {
    background: #4a6a8a;
}

.content {
    margin-left: 260px;
    padding: 20px;
    min-height: 100vh;
    background: #f8f9fa;
    width: 100%;
}

@media (max-width: 768px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }
    .content {
        margin-left: 0;
    }
}
</style>