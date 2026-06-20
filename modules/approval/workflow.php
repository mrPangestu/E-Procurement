<?php
include '../../config/database.php';
include '../../includes/header.php';

// Get approval rules
$rules = $pdo->query("
    SELECT * FROM approval_rules 
    WHERE module_type = 'PR' 
    ORDER BY min_amount ASC
")->fetchAll();

// Handle CRUD
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['action'])) {
        switch($_POST['action']) {
            case 'add':
                $stmt = $pdo->prepare("INSERT INTO approval_rules (module_type, min_amount, max_amount, approver_role_id, approval_level) VALUES (?,?,?,?,?)");
                $stmt->execute(['PR', $_POST['min_amount'], $_POST['max_amount'], $_POST['approver_role_id'], $_POST['approval_level']]);
                break;
            case 'edit':
                $stmt = $pdo->prepare("UPDATE approval_rules SET min_amount=?, max_amount=?, approver_role_id=?, approval_level=? WHERE id=?");
                $stmt->execute([$_POST['min_amount'], $_POST['max_amount'], $_POST['approver_role_id'], $_POST['approval_level'], $_POST['id']]);
                break;
            case 'delete':
                $stmt = $pdo->prepare("DELETE FROM approval_rules WHERE id=?");
                $stmt->execute([$_POST['id']]);
                break;
        }
    }
}

$roles = $pdo->query("SELECT id, role_name FROM roles")->fetchAll();
?>

<div class="container-fluid">
    <h1 class="mt-4">Approval Workflow Configuration</h1>
    
    <div class="card">
        <div class="card-header bg-info text-white">
            <h5>Current Approval Rules - Purchase Requisition</h5>
        </div>
        <div class="card-body">
            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addRuleModal">
                <i class="fas fa-plus"></i> Tambah Rule
            </button>
            
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Min Amount (Rp)</th>
                        <th>Max Amount (Rp)</th>
                        <th>Approver Role</th>
                        <th>Level</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($rules as $rule): ?>
                    <tr>
                        <td>Rp <?= number_format($rule['min_amount'], 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($rule['max_amount'], 0, ',', '.') ?></td>
                        <td>
                            <?php 
                            $role = $pdo->prepare("SELECT role_name FROM roles WHERE id = ?");
                            $role->execute([$rule['approver_role_id']]);
                            echo $role->fetchColumn() ?? 'N/A';
                            ?>
                        </td>
                        <td><span class="badge bg-info">Level <?= $rule['approval_level'] ?></span></td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="editRule(<?= $rule['id'] ?>)">Edit</button>
                            <form method="POST" style="display:inline">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $rule['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus rule?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="alert alert-info mt-3">
                <h6>How Approval Workflow Works:</h6>
                <ol>
                    <li>System checks the PR budget amount</li>
                    <li>Finds matching rule based on amount range</li>
                    <li>Creates approval request for the specified role</li>
                    <li>Approver can Approve or Reject</li>
                    <li>If rejected, PR goes back to requester</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Modal Add Rule -->
<div class="modal fade" id="addRuleModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Approval Rule</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-3">
                        <label>Min Amount (Rp)</label>
                        <input type="number" name="min_amount" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Max Amount (Rp)</label>
                        <input type="number" name="max_amount" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Approver Role</label>
                        <select name="approver_role_id" class="form-control" required>
                            <option value="">Pilih Role</option>
                            <?php foreach($roles as $role): ?>
                            <option value="<?= $role['id'] ?>"><?= $role['role_name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Approval Level</label>
                        <input type="number" name="approval_level" class="form-control" value="1" min="1" required>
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