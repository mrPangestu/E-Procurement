<?php
include '../../config/database.php';
include '../../includes/header.php';

// Filter parameters
$filter_user = $_GET['user_id'] ?? '';
$filter_table = $_GET['table_name'] ?? '';
$filter_date = $_GET['date'] ?? '';

$query = "SELECT a.*, u.username FROM audit_logs a LEFT JOIN users u ON a.user_id = u.id WHERE 1=1";
$params = [];

if($filter_user) {
    $query .= " AND a.user_id = ?";
    $params[] = $filter_user;
}
if($filter_table) {
    $query .= " AND a.table_name = ?";
    $params[] = $filter_table;
}
if($filter_date) {
    $query .= " AND DATE(a.created_at) = ?";
    $params[] = $filter_date;
}

$query .= " ORDER BY a.created_at DESC LIMIT 500";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$logs = $stmt->fetchAll();

$users = $pdo->query("SELECT id, username FROM users")->fetchAll();
$tables = $pdo->query("SELECT DISTINCT table_name FROM audit_logs")->fetchAll();
?>

<div class="container-fluid">
    <h1 class="mt-4">Audit Trail</h1>
    
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" class="row">
                <div class="col-md-3">
                    <label>User</label>
                    <select name="user_id" class="form-control">
                        <option value="">Semua User</option>
                        <?php foreach($users as $user): ?>
                        <option value="<?= $user['id'] ?>" <?= $filter_user == $user['id'] ? 'selected' : '' ?>>
                            <?= $user['username'] ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Module</label>
                    <select name="table_name" class="form-control">
                        <option value="">Semua Module</option>
                        <?php foreach($tables as $table): ?>
                        <option value="<?= $table['table_name'] ?>" <?= $filter_table == $table['table_name'] ? 'selected' : '' ?>>
                            <?= strtoupper($table['table_name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Tanggal</label>
                    <input type="date" name="date" class="form-control" value="<?= $filter_date ?>">
                </div>
                <div class="col-md-3">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary d-block">Filter</button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="auditTable">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>User</th>
                            <th>Aksi</th>
                            <th>Module</th>
                            <th>Record ID</th>
                            <th>Perubahan Data</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($logs as $log): ?>
                        <tr>
                            <td><?= $log['created_at'] ?></td>
                            <td><?= $log['username'] ?? 'System' ?></td>
                            <td>
                                <span class="badge bg-<?= 
                                    strpos($log['action'], 'create') !== false ? 'success' : 
                                    (strpos($log['action'], 'delete') !== false ? 'danger' : 'warning') 
                                ?>">
                                    <?= $log['action'] ?>
                                </span>
                            </td>
                            <td><?= strtoupper($log['table_name']) ?></td>
                            <td><?= $log['record_id'] ?></td>
                            <td>
                                <?php if($log['old_value']): ?>
                                <small>Old: <?= substr($log['old_value'], 0, 100) ?></small><br>
                                <?php endif; ?>
                                <?php if($log['new_value']): ?>
                                <small>New: <?= substr($log['new_value'], 0, 100) ?></small>
                                <?php endif; ?>
                            </td>
                            <td><?= $log['ip_address'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#auditTable').DataTable({
        order: [[0, 'desc']],
        pageLength: 50
    });
});
</script>

<?php include '../../includes/footer.php'; ?>