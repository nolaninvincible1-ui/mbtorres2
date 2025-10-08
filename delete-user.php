<?php
require_once 'config.php';
require_once 'includes/header.php';

// Check if user is admin
if (!hasPermission('admin')) {
    $_SESSION['error'] = 'Access denied. Admin privileges required.';
    redirect('users.php');
}

// Get user ID
$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$user_id) {
    $_SESSION['error'] = 'Invalid user ID';
    redirect('users.php');
}

// Prevent deleting yourself
if ($user_id == $_SESSION['user_id']) {
    $_SESSION['error'] = 'You cannot delete your own account!';
    redirect('users.php');
}

// Get user details
$db = new Database();
$db->query('SELECT * FROM users WHERE user_id = :user_id');
$db->bind(':user_id', $user_id);
$user = $db->single();

if (!$user) {
    $_SESSION['error'] = 'User not found';
    redirect('users.php');
}

// Handle delete confirmation
if (isset($_POST['confirm_delete'])) {
    try {
        // Check if this is the last admin
        if ($user['role'] == 'admin') {
            $db->query('SELECT COUNT(*) as count FROM users WHERE role = "admin" AND status = "active" AND user_id != :user_id');
            $db->bind(':user_id', $user_id);
            $admin_count = $db->single();
            
            if ($admin_count['count'] == 0) {
                $_SESSION['error'] = 'Cannot delete the last admin user! System needs at least one admin.';
                redirect('delete-user.php?id=' . $user_id);
                exit();
            }
        }
        
        // Check if user has activity logs or sales
        $db->query('SELECT COUNT(*) as count FROM activity_logs WHERE user_id = :user_id');
        $db->bind(':user_id', $user_id);
        $activity_count = $db->single();
        
        $db->query('SELECT COUNT(*) as count FROM sales WHERE user_id = :user_id');
        $db->bind(':user_id', $user_id);
        $sales_count = $db->single();
        
        if ($activity_count['count'] > 0 || $sales_count['count'] > 0) {
            // If user has activities or sales, just mark as inactive
            $db->query('UPDATE users SET status = "inactive" WHERE user_id = :user_id');
            $db->bind(':user_id', $user_id);
            $db->execute();
            
            logActivity('delete', "User marked as inactive: " . $user['full_name'] . " (has system activity)", 'users', $user_id, $user, null);
            
            $_SESSION['success'] = 'User account deactivated (has system activity history)';
        } else {
            // No activity - safe to delete completely
            $db->query('DELETE FROM users WHERE user_id = :user_id');
            $db->bind(':user_id', $user_id);
            $db->execute();
            
            logActivity('delete', "Permanently deleted user: " . $user['full_name'], 'users', $user_id, $user, null);
            
            $_SESSION['success'] = 'User permanently deleted from database!';
        }
        
        redirect('users.php');
        
    } catch (Exception $e) {
        $_SESSION['error'] = 'Failed to delete user: ' . $e->getMessage();
    }
}

// Get additional user stats
$db->query('SELECT COUNT(*) as count FROM activity_logs WHERE user_id = :user_id');
$db->bind(':user_id', $user_id);
$activity_count = $db->single()['count'];

$db->query('SELECT COUNT(*) as count FROM sales WHERE user_id = :user_id');
$db->bind(':user_id', $user_id);
$sales_count = $db->single()['count'];

$db->query('SELECT COUNT(*) as count FROM stock_movements WHERE user_id = :user_id');
$db->bind(':user_id', $user_id);
$movements_count = $db->single()['count'];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-trash text-danger"></i> Delete User</h2>
    <a href="users.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Users
    </a>
</div>

<?php if (isset($_SESSION['error'])): ?>
<div class="alert alert-danger alert-dismissible fade show">
    <i class="fas fa-times"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Confirm User Deletion</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <h6><i class="fas fa-exclamation-triangle"></i> Warning!</h6>
                    <p>You are about to delete the following user account:</p>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-user"></i> User Information</h6>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">Full Name:</th>
                                        <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Username:</th>
                                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Role:</th>
                                        <td>
                                            <span class="badge bg-<?php echo $user['role'] == 'admin' ? 'danger' : ($user['role'] == 'manager' ? 'warning' : 'info'); ?>">
                                                <?php echo ucfirst($user['role']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Email:</th>
                                        <td><?php echo $user['email'] ? htmlspecialchars($user['email']) : 'N/A'; ?></td>
                                    </tr>
                                    <tr>
                                        <th>Status:</th>
                                        <td>
                                            <span class="badge bg-<?php echo $user['status'] == 'active' ? 'success' : 'secondary'; ?>">
                                                <?php echo ucfirst($user['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Created:</th>
                                        <td><?php echo formatDate($user['created_at']); ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-chart-bar"></i> Activity Summary</h6>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="60%">Activity Logs:</th>
                                        <td>
                                            <span class="badge bg-info"><?php echo number_format($activity_count); ?></span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Sales Transactions:</th>
                                        <td>
                                            <span class="badge bg-success"><?php echo number_format($sales_count); ?></span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Stock Movements:</th>
                                        <td>
                                            <span class="badge bg-warning"><?php echo number_format($movements_count); ?></span>
                                        </td>
                                    </tr>
                                </table>
                                
                                <?php if ($activity_count > 0 || $sales_count > 0 || $movements_count > 0): ?>
                                <div class="alert alert-info">
                                    <small><i class="fas fa-info-circle"></i> This user has system activity. Account will be deactivated instead of deleted to preserve data integrity.</small>
                                </div>
                                <?php else: ?>
                                <div class="alert alert-success">
                                    <small><i class="fas fa-check-circle"></i> User has no system activity. Safe to permanently delete.</small>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <?php if ($user['role'] == 'admin'): ?>
                <div class="alert alert-danger mt-3">
                    <h6><i class="fas fa-exclamation-triangle"></i> ADMIN USER WARNING</h6>
                    <p class="mb-0">You are deleting an ADMIN user. Please ensure there are other admin users in the system before proceeding.</p>
                </div>
                <?php endif; ?>
                
                <div class="alert alert-info mt-3">
                    <h6><i class="fas fa-info-circle"></i> What happens when you delete:</h6>
                    <ul class="mb-0">
                        <?php if ($activity_count > 0 || $sales_count > 0 || $movements_count > 0): ?>
                        <li>User account will be marked as <strong>INACTIVE</strong> to preserve system data integrity</li>
                        <li>User will not be able to log in but historical data remains intact</li>
                        <li>All activity logs, sales records, and stock movements will be preserved</li>
                        <?php else: ?>
                        <li>User account will be <strong>permanently deleted</strong> from the database</li>
                        <li>This action cannot be undone</li>
                        <li>User has no system activity, so deletion is safe</li>
                        <?php endif; ?>
                    </ul>
                </div>
                
                <form method="POST">
                    <div class="d-flex gap-3 justify-content-end mt-4">
                        <a href="users.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <button type="submit" name="confirm_delete" class="btn btn-danger" 
                                onclick="return confirm('Are you absolutely sure you want to delete this user? Type YES to confirm.')">
                            <i class="fas fa-trash"></i> 
                            <?php echo ($activity_count > 0 || $sales_count > 0 || $movements_count > 0) ? 'Deactivate User' : 'Delete User Permanently'; ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<style>
.card.border-danger {
    border-width: 2px !important;
}

.alert {
    border-radius: 10px;
}

.badge {
    font-size: 0.85em;
    padding: 0.5em 0.75em;
}

.btn-danger:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
}
</style>