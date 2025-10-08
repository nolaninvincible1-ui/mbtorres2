<?php

require_once 'config.php';
require_once 'includes/header.php';

// Check if user is admin
if (!hasPermission('admin')) {
    $_SESSION['error'] = 'Access denied. Admin privileges required.';
    redirect('dashboard.php');
}

// Get filter parameters - PHP 5.6 compatible
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : date('Y-m-d', strtotime('-30 days'));
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : date('Y-m-d');
$user_filter = isset($_GET['user_filter']) ? $_GET['user_filter'] : '';
$action_filter = isset($_GET['action_filter']) ? $_GET['action_filter'] : '';
$table_filter = isset($_GET['table_filter']) ? $_GET['table_filter'] : '';

// Build query conditions
$where_conditions = array("DATE(al.created_at) BETWEEN :date_from AND :date_to");
$params = array(':date_from' => $date_from, ':date_to' => $date_to);

if (!empty($user_filter)) {
    $where_conditions[] = "al.user_id = :user_id";
    $params[':user_id'] = $user_filter;
}

if (!empty($action_filter)) {
    $where_conditions[] = "al.action_type = :action_type";
    $params[':action_type'] = $action_filter;
}

if (!empty($table_filter)) {
    $where_conditions[] = "al.table_name = :table_name";
    $params[':table_name'] = $table_filter;
}

$where_clause = implode(' AND ', $where_conditions);

// Get activity logs
$db = new Database();
$db->query("
    SELECT al.*, u.full_name, u.username, u.role
    FROM activity_logs al
    JOIN users u ON al.user_id = u.user_id
    WHERE $where_clause
    ORDER BY al.created_at DESC
    LIMIT 500
");

foreach ($params as $key => $value) {
    $db->bind($key, $value);
}

$logs = $db->resultset();

// Get filter options
$db->query('SELECT DISTINCT action_type FROM activity_logs ORDER BY action_type');
$action_types = $db->resultset();

$db->query('SELECT DISTINCT table_name FROM activity_logs WHERE table_name IS NOT NULL ORDER BY table_name');
$table_names = $db->resultset();

$db->query('SELECT user_id, full_name, username FROM users WHERE status = "active" ORDER BY full_name');
$users = $db->resultset();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-history"></i> Activity Logs</h2>
    <button class="btn btn-success" onclick="exportLogs()">
        <i class="fas fa-download"></i> Export Logs
    </button>
</div>

<!-- Filter Section -->
<div class="card mb-4">
    <div class="card-header">
        <h6 class="mb-0"><i class="fas fa-filter"></i> Filter Logs</h6>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-2">
                <label class="form-label">Date From</label>
                <input type="date" name="date_from" class="form-control" value="<?php echo $date_from; ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Date To</label>
                <input type="date" name="date_to" class="form-control" value="<?php echo $date_to; ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">User</label>
                <select name="user_filter" class="form-control">
                    <option value="">All Users</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?php echo $user['user_id']; ?>" 
                                <?php echo $user_filter == $user['user_id'] ? 'selected' : ''; ?>>
                            <?php echo $user['full_name']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Action</label>
                <select name="action_filter" class="form-control">
                    <option value="">All Actions</option>
                    <?php foreach ($action_types as $action): ?>
                        <option value="<?php echo $action['action_type']; ?>" 
                                <?php echo $action_filter == $action['action_type'] ? 'selected' : ''; ?>>
                            <?php echo ucfirst(str_replace('_', ' ', $action['action_type'])); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Table</label>
                <select name="table_filter" class="form-control">
                    <option value="">All Tables</option>
                    <?php foreach ($table_names as $table): ?>
                        <option value="<?php echo $table['table_name']; ?>" 
                                <?php echo $table_filter == $table['table_name'] ? 'selected' : ''; ?>>
                            <?php echo ucfirst($table['table_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Activity Logs Table -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-list"></i> Activity History (<?php echo count($logs); ?> entries)</h5>
    </div>
    <div class="card-body">
        <?php if (empty($logs)): ?>
            <div class="text-center py-5">
                <i class="fas fa-history fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No activity logs found</h5>
                <p class="text-muted">Try adjusting your filter criteria or check back later.</p>
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table id="logsTable" class="table table-hover table-sm">
                <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>User</th>
                        <th>Role</th>
                        <th>Action</th>
                        <th>Table</th>
                        <th>Description</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $log): ?>
                    <tr>
                        <td>
                            <div style="min-width: 130px;">
                                <?php echo date('M d, Y', strtotime($log['created_at'])); ?><br>
                                <small class="text-muted"><?php echo date('g:i A', strtotime($log['created_at'])); ?></small>
                            </div>
                        </td>
                        <td>
                            <div style="min-width: 120px;">
                                <strong><?php echo $log['full_name']; ?></strong><br>
                                <small class="text-muted">@<?php echo $log['username']; ?></small>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-<?php echo $log['role'] == 'admin' ? 'danger' : ($log['role'] == 'manager' ? 'warning' : 'info'); ?>">
                                <?php echo ucfirst($log['role']); ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-<?php 
                                if (strpos($log['action_type'], 'create') !== false || strpos($log['action_type'], 'add') !== false) {
                                    echo 'success';
                                } elseif (strpos($log['action_type'], 'update') !== false || strpos($log['action_type'], 'edit') !== false) {
                                    echo 'warning';
                                } elseif (strpos($log['action_type'], 'delete') !== false) {
                                    echo 'danger';
                                } elseif (strpos($log['action_type'], 'login') !== false) {
                                    echo 'info';
                                } else {
                                    echo 'secondary';
                                }
                            ?>">
                                <?php echo ucfirst(str_replace('_', ' ', $log['action_type'])); ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($log['table_name']): ?>
                                <span class="badge bg-light text-dark"><?php echo ucfirst($log['table_name']); ?></span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="max-width: 300px;">
                                <?php echo htmlspecialchars($log['description']); ?>
                            </div>
                        </td>
                        <td>
                            <code style="font-size: 0.75rem;">
                                <?php echo $log['ip_address'] ? $log['ip_address'] : '127.0.0.1'; ?>
                            </code>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<script>
$(document).ready(function() {
    $('#logsTable').DataTable({
        responsive: true,
        pageLength: 50,
        order: ,
        columnDefs: [
            { width: "130px", targets: 0 },
            { width: "120px", targets: 1 },
            { width: "80px", targets: 2 },
            { width: "100px", targets: 3 },
            { width: "80px", targets: 4 },
            { width: "300px", targets: 5 },
            { width: "100px", targets: 6 }
        ],
        language: {
            search: "Search logs:",
            lengthMenu: "Show _MENU_ entries per page",
            info: "Showing _START_ to _END_ of _TOTAL_ log entries",
            emptyTable: "No activity logs found",
            zeroRecords: "No matching logs found"
        }
    });
});

function exportLogs() {
    var table = $('#logsTable').DataTable();
    var data = table.rows().data();

    var csv = 'Timestamp,User,Role,Action,Table,Description,IP Address\n';

    for (var i = 0; i < data.length; i++) {
        var row = data[i];
        var cleanRow = [];
        for (var j = 0; j < 7; j++) {
            var cell = row[j];
            if (typeof cell === 'string') {
                cell = cell.replace(/<[^>]*>/g, '').replace(/"/g, '""').replace(/\n/g, ' ').trim();
            }
            cleanRow.push('"' + cell + '"');
        }
        csv += cleanRow.join(',') + '\n';
    }

    var blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    var url = window.URL.createObjectURL(blob);
    var link = document.createElement('a');
    link.setAttribute('href', url);
    link.setAttribute('download', 'activity_logs_' + new Date().toISOString().slice(0, 10) + '.csv');
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
</script>

<style>
/* Enhanced table styling */
.table-hover tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.05);
}

/* Badge styling */
.badge {
    font-size: 0.75em;
    padding: 0.35em 0.65em;
}

/* Card enhancements */
.card {
    transition: all 0.3s ease;
    border: none;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.card:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

/* Code styling */
code {
    background-color: #f8f9fa;
    color: #e83e8c;
    padding: 0.2rem 0.4rem;
    border-radius: 0.25rem;
}

/* Button hover effects */
.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

/* Filter card styling */
.card-header {
    background: linear-gradient(135deg,rgb(8, 61, 114) 0%, #e9ecef 100%);
    border-bottom: 1px solid #dee2e6;
}

/* Form enhancements */
.form-control, .form-select {
    border: 1px solid #ced4da;
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

/* Ensure proper table column widths */
#logsTable th, #logsTable td {
    vertical-align: middle;
    word-wrap: break-word;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .table-responsive table {
        font-size: 0.85rem;
    }
    
    .badge {
        font-size: 0.65em;
    }
    
    h2 {
        font-size: 1.5rem;
    }
    
    .btn {
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
    }
    
    .card-body {
        padding: 1rem;
    }
}

/* Empty state styling */
.text-center.py-5 {
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    border-radius: 15px;
    border: 2px dashed #dee2e6;
    margin: 2rem 0;
}

/* Enhanced scrollbar */
::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
}

::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: #555;
}
</style>