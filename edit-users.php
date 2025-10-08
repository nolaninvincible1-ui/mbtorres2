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

// Get user details
$db = new Database();
$db->query('SELECT * FROM users WHERE user_id = :user_id');
$db->bind(':user_id', $user_id);
$user = $db->single();

if (!$user) {
    $_SESSION['error'] = 'User not found';
    redirect('users.php');
}

// Handle form submission
if ($_POST && isset($_POST['update_user'])) {
    $username = trim($_POST['username']);
    $full_name = trim($_POST['full_name']);
    $role = $_POST['role'];
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $status = $_POST['status'];
    
    $errors = array();
    
    if (empty($username)) $errors[] = 'Username is required';
    if (empty($full_name)) $errors[] = 'Full name is required';
    if (empty($role)) $errors[] = 'Role is required';
    
    // Validate email for admin role
    if ($role === 'admin' && empty($email)) {
        $errors[] = 'Email is required for admin role';
    }
    
    // Check if username already exists for other users
    if (empty($errors)) {
        $db = new Database();
        $db->query('SELECT user_id FROM users WHERE username = :username AND user_id != :user_id');
        $db->bind(':username', $username);
        $db->bind(':user_id', $user_id);
        if ($db->single()) {
            $errors[] = 'Username already exists';
        }
    }
    
    if (empty($errors)) {
        try {
            // Get old data for logging
            $db = new Database();
            $db->query('SELECT * FROM users WHERE user_id = :user_id');
            $db->bind(':user_id', $user_id);
            $old_data = $db->single();
            
            if (!empty($_POST['password'])) {
                // Update with new password
                $db->query('
                    UPDATE users 
                    SET username = :username, password = MD5(:password), full_name = :full_name, 
                        role = :role, email = :email, phone = :phone, status = :status 
                    WHERE user_id = :user_id
                ');
                $db->bind(':password', $_POST['password']);
            } else {
                // Update without changing password
                $db->query('
                    UPDATE users 
                    SET username = :username, full_name = :full_name, role = :role, 
                        email = :email, phone = :phone, status = :status 
                    WHERE user_id = :user_id
                ');
            }
            
            $db->bind(':username', $username);
            $db->bind(':full_name', $full_name);
            $db->bind(':role', $role);
            $db->bind(':email', $email);
            $db->bind(':phone', $phone);
            $db->bind(':status', $status);
            $db->bind(':user_id', $user_id);
            
            if ($db->execute()) {
                // Log the activity
                logActivity('update', "Updated user: $full_name (Username: $username)", 'users', $user_id, $old_data, array(
                    'username' => $username,
                    'full_name' => $full_name,
                    'role' => $role,
                    'email' => $email,
                    'phone' => $phone,
                    'status' => $status
                ));
                
                $_SESSION['success'] = 'User updated successfully!';
                redirect('users.php');
            } else {
                $errors[] = 'Failed to update user';
            }
            
        } catch (Exception $e) {
            handleError($e->getMessage(), __FILE__, __LINE__);
            $errors[] = 'Failed to update user: ' . $e->getMessage();
        }
    }
} else {
    // Load existing data for form
    $_POST = $user;
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-user-edit"></i> Edit User</h2>
    <a href="users.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Users
    </a>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger">
    <i class="fas fa-exclamation-triangle"></i>
    <ul class="mb-0">
        <?php foreach ($errors as $error): ?>
            <li><?php echo htmlspecialchars($error); ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-user"></i> User Information</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Username *</label>
                                <input type="text" class="form-control" name="username" 
                                       value="<?php echo htmlspecialchars($_POST['username']); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" class="form-control" name="password">
                                <div class="form-text">Leave blank to keep current password</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" class="form-control" name="full_name" 
                                       value="<?php echo htmlspecialchars($_POST['full_name']); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Role *</label>
                                <select class="form-control" name="role" id="role" required>
                                    <option value="">Select Role</option>
                                    <option value="staff" <?php echo $_POST['role'] == 'staff' ? 'selected' : ''; ?>>Staff</option>
                                    <option value="manager" <?php echo $_POST['role'] == 'manager' ? 'selected' : ''; ?>>Manager</option>
                                    <option value="admin" <?php echo $_POST['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label" id="email_label">Email</label>
                                <input type="email" class="form-control" name="email" id="email"
                                       value="<?php echo htmlspecialchars($_POST['email']); ?>" placeholder="user@example.com">
                                <div class="form-text" id="email_help">Optional</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="phone" 
                                       value="<?php echo htmlspecialchars($_POST['phone']); ?>" placeholder="09xxxxxxxxx">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-control" name="status">
                                    <option value="active" <?php echo $_POST['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                                    <option value="inactive" <?php echo $_POST['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Role Description -->
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle"></i> Role Permissions:</h6>
                        <ul class="mb-0 small">
                            <li><strong>Staff:</strong> Can add products, categories, suppliers, process sales, and view reports</li>
                            <li><strong>Manager:</strong> All staff permissions + edit/delete items, adjust stock, price management</li>
                            <li><strong>Admin:</strong> All permissions + user management, system settings, activity logs + <span class="text-danger">email notifications</span></li>
                        </ul>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="users.php" class="btn btn-secondary me-md-2">Cancel</a>
                        <button type="submit" name="update_user" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- User Information -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Current User Info</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>User ID:</strong></td>
                        <td><?php echo $user['user_id']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Current Username:</strong></td>
                        <td><code><?php echo htmlspecialchars($user['username']); ?></code></td>
                    </tr>
                    <tr>
                        <td><strong>Current Role:</strong></td>
                        <td>
                            <span class="badge bg-<?php echo $user['role'] == 'admin' ? 'danger' : ($user['role'] == 'manager' ? 'warning' : 'info'); ?>">
                                <?php echo ucfirst($user['role']); ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Status:</strong></td>
                        <td>
                            <span class="badge bg-<?php echo $user['status'] == 'active' ? 'success' : 'secondary'; ?>">
                                <?php echo ucfirst($user['status']); ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Created:</strong></td>
                        <td><?php echo formatDate($user['created_at']); ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Warning -->
        <div class="card mt-3 border-warning">
            <div class="card-header bg-warning text-dark">
                <h6 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Important Notes</h6>
            </div>
            <div class="card-body">
                <ul class="mb-0 small">
                    <li><strong>Admin Email:</strong> Required for receiving stock alerts and system notifications</li>
                    <li><strong>Password:</strong> Leave blank to keep current password</li>
                    <li><strong>Role Changes:</strong> Will take effect immediately</li>
                    <li><strong>Status:</strong> Inactive users cannot log in</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<script>
// Handle role change for email requirement
document.getElementById('role').addEventListener('change', function() {
    var emailField = document.getElementById('email');
    var emailLabel = document.getElementById('email_label');
    var emailHelp = document.getElementById('email_help');
    
    if (this.value === 'admin') {
        emailLabel.innerHTML = 'Email * <i class="fas fa-envelope text-danger"></i>';
        emailField.setAttribute('required', 'required');
        emailHelp.innerHTML = '<strong class="text-danger">Required for admin to receive stock alerts</strong>';
        emailField.style.borderColor = '#dc3545';
    } else {
        emailLabel.innerHTML = 'Email';
        emailField.removeAttribute('required');
        emailHelp.innerHTML = 'Optional';
        emailField.style.borderColor = '';
    }
});

// Trigger role change on page load
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('role').dispatchEvent(new Event('change'));
});

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    var role = document.getElementById('role').value;
    var email = document.getElementById('email').value;
    
    if (role === 'admin' && !email.trim()) {
        e.preventDefault();
        alert('Email is required for Admin role to receive stock notifications.');
        document.getElementById('email').focus();
        return false;
    }
});
</script>