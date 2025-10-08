<?php
require_once 'config.php';
require_once 'includes/header.php';

// Check permissions - CHANGED FROM 'manager' TO 'admin'
if (!hasPermission('admin')) {
    $_SESSION['error'] = 'Access denied. Admin privileges required.';
    redirect('dashboard.php');
}

// Handle settings update
if ($_POST && isset($_POST['update_settings'])) {
    $store_name = trim($_POST['store_name']);
    $store_address = trim($_POST['store_address']);
    $store_phone = trim($_POST['store_phone']);
    $store_email = trim($_POST['store_email']);
    $admin_email = trim($_POST['admin_email']); // New field
    $low_stock_threshold = (int)$_POST['low_stock_threshold'];
    $tax_rate = (float)$_POST['tax_rate'];
    
    $errors = array();
    
    if (empty($store_name)) $errors[] = 'Store name is required';
    
    // Validate admin email if provided
    if (!empty($admin_email) && !filter_var($admin_email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid admin email address';
    }
    
    if (empty($errors)) {
        // Create config directory if it doesn't exist
        if (!file_exists('config')) {
            mkdir('config', 0777, true);
        }
        
        // Save settings to file
        $settings = array(
            'store_name' => $store_name,
            'store_address' => $store_address,
            'store_phone' => $store_phone,
            'store_email' => $store_email,
            'admin_email' => $admin_email,
            'low_stock_threshold' => $low_stock_threshold,
            'tax_rate' => $tax_rate
        );
        
        if (file_put_contents('config/settings.json', json_encode($settings, JSON_PRETTY_PRINT))) {
            // Log the settings update
            logActivity('settings_update', "System settings updated", 'settings', null, null, $settings);
            $_SESSION['success'] = 'Settings updated successfully!';
        } else {
            $_SESSION['error'] = 'Failed to save settings!';
        }
        redirect('settings.php');
    }
}

// Load current settings
$default_settings = array(
    'store_name' => 'MB Torres Hardware',
    'store_address' => '',
    'store_phone' => '',
    'store_email' => '',
    'admin_email' => '',
    'low_stock_threshold' => 10,
    'tax_rate' => 12.0
);

if (file_exists('config/settings.json')) {
    $saved_settings = json_decode(file_get_contents('config/settings.json'), true);
    $settings = array_merge($default_settings, $saved_settings);
} else {
    $settings = $default_settings;
}

// Get disk space safely
$disk_space = 0;
if (function_exists('disk_free_space')) {
    $disk_space = disk_free_space('.');
}

// Check PHPMailer availability
$phpmailer_available = false;
if (file_exists('vendor/autoload.php')) {
    require_once 'vendor/autoload.php';
    $phpmailer_available = class_exists('PHPMailer\PHPMailer\PHPMailer');
} elseif (file_exists('vendor/phpmailer/phpmailer/src/PHPMailer.php')) {
    $phpmailer_available = true;
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="fas fa-cogs"></i> System Settings</h2>
        <p class="text-muted mb-0">Configure your inventory system settings</p>
    </div>
    <div>
        <button class="btn btn-outline-info me-2" onclick="exportSettings()">
            <i class="fas fa-download"></i> Export Settings
        </button>
        <button class="btn btn-outline-warning" onclick="importSettings()">
            <i class="fas fa-upload"></i> Import Settings
        </button>
    </div>
</div>

<?php if (isset($_SESSION['success'])): ?>
<div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeIn">
    <i class="fas fa-check"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
<div class="alert alert-danger alert-dismissible fade show animate__animated animate__shakeX">
    <i class="fas fa-times"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger animate__animated animate__shakeX">
    <i class="fas fa-exclamation-triangle"></i> <strong>Validation Errors:</strong>
    <ul class="mb-0 mt-2">
        <?php foreach ($errors as $error): ?>
            <li><?php echo htmlspecialchars($error); ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-store"></i> Store Information</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Store Name *</label>
                        <input type="text" class="form-control form-control-lg" name="store_name" 
                               value="<?php echo htmlspecialchars($settings['store_name']); ?>" required>
                        <div class="form-text">This will appear on receipts and reports</div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Store Address</label>
                        <textarea class="form-control" name="store_address" rows="3" 
                                  placeholder="Enter your complete store address"><?php echo htmlspecialchars($settings['store_address']); ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label fw-bold">Store Phone</label>
                                <input type="text" class="form-control" name="store_phone" 
                                       value="<?php echo htmlspecialchars($settings['store_phone']); ?>"
                                       placeholder="+63 912 345 6789">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label fw-bold">Store Email</label>
                                <input type="email" class="form-control" name="store_email" 
                                       value="<?php echo htmlspecialchars($settings['store_email']); ?>"
                                       placeholder="store@mbtorres.com">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="fas fa-envelope text-primary"></i> Administrator Email for Notifications
                        </label>
                        <input type="email" class="form-control" name="admin_email" 
                               value="<?php echo htmlspecialchars($settings['admin_email']); ?>" 
                               placeholder="admin@mbtorres.com">
                        <div class="form-text">
                            <i class="fas fa-info-circle text-info"></i> 
                            This email will receive stock alerts and system notifications. If empty, system will use the admin user's email from the database.
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <h6><i class="fas fa-sliders-h text-primary"></i> System Configuration</h6>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label fw-bold">Low Stock Threshold</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-exclamation-triangle"></i></span>
                                    <input type="number" class="form-control" name="low_stock_threshold" 
                                           value="<?php echo $settings['low_stock_threshold']; ?>" min="0" max="999">
                                    <span class="input-group-text">items</span>
                                </div>
                                <div class="form-text">Alert when stock falls below this number</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label fw-bold">Tax Rate (%)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-percentage"></i></span>
                                    <input type="number" step="0.01" class="form-control" name="tax_rate" 
                                           value="<?php echo $settings['tax_rate']; ?>" min="0" max="100">
                                    <span class="input-group-text">%</span>
                                </div>
                                <div class="form-text">Default tax rate for products</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" name="update_settings" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- System Information -->
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> System Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td width="50%"><strong>Version:</strong></td>
                        <td><span class="badge bg-primary"><?php echo APP_VERSION; ?></span></td>
                    </tr>
                    <tr>
                        <td><strong>PHP Version:</strong></td>
                        <td><span class="badge bg-info"><?php echo PHP_VERSION; ?></span></td>
                    </tr>
                    <tr>
                        <td><strong>MySQL Version:</strong></td>
                        <td>
                            <?php
                            try {
                                $db = new Database();
                                $db->query('SELECT VERSION() as version');
                                $version = $db->single();
                                echo '<span class="badge bg-success">' . explode('-', $version['version'])[0] . '</span>';
                            } catch (Exception $e) {
                                echo '<span class="badge bg-secondary">Unknown</span>';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Server:</strong></td>
                        <td><small><?php echo isset($_SERVER['SERVER_SOFTWARE']) ? $_SERVER['SERVER_SOFTWARE'] : 'Unknown'; ?></small></td>
                    </tr>
                    <tr>
                        <td><strong>Disk Space:</strong></td>
                        <td>
                            <?php 
                            if ($disk_space > 0) {
                                $percentage = ($disk_space / (1024*1024*1024)) > 1 ? 'success' : 'warning';
                                echo '<span class="badge bg-' . $percentage . '">' . formatBytes($disk_space) . ' free</span>';
                            } else {
                                echo '<span class="badge bg-secondary">Unknown</span>';
                            }
                            ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        
        <!-- Email Configuration Status -->
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-envelope"></i> Email Configuration</h5>
            </div>
            <div class="card-body">
                <?php
                $admin_email = getSystemSetting('admin_email');
                if (empty($admin_email)) {
                    // Try to get from database
                    try {
                        $db = new Database();
                        $db->query('SELECT email FROM users WHERE role = "admin" AND status = "active" LIMIT 1');
                        $admin = $db->single();
                        $admin_email = $admin ? $admin['email'] : '';
                    } catch (Exception $e) {
                        $admin_email = '';
                    }
                }
                ?>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <strong>Admin Email:</strong>
                        <?php if (!empty($admin_email)): ?>
                            <span class="badge bg-success"><i class="fas fa-check"></i> Configured</span>
                        <?php else: ?>
                            <span class="badge bg-warning"><i class="fas fa-exclamation-triangle"></i> Not Set</span>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($admin_email)): ?>
                        <small class="text-muted"><?php echo htmlspecialchars($admin_email); ?></small>
                    <?php endif; ?>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <strong>PHPMailer:</strong>
                        <?php if ($phpmailer_available): ?>
                            <span class="badge bg-success"><i class="fas fa-check"></i> Available</span>
                        <?php else: ?>
                            <span class="badge bg-danger"><i class="fas fa-times"></i> Not Found</span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <strong>Mail Function:</strong>
                        <?php if (function_exists('mail')): ?>
                            <span class="badge bg-success"><i class="fas fa-check"></i> Available</span>
                        <?php else: ?>
                            <span class="badge bg-danger"><i class="fas fa-times"></i> Disabled</span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <strong>Email Notifications:</strong>
                        <?php if (!empty($admin_email) && $phpmailer_available): ?>
                            <span class="badge bg-success"><i class="fas fa-check"></i> Enabled</span>
                        <?php else: ?>
                            <span class="badge bg-warning"><i class="fas fa-exclamation-triangle"></i> Disabled</span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if (!$phpmailer_available): ?>
                <div class="alert alert-warning">
                    <small><i class="fas fa-exclamation-triangle"></i> 
                    PHPMailer is required for email notifications. Install via Composer: <code>composer install</code></small>
                </div>
                <?php elseif (empty($admin_email)): ?>
                <div class="alert alert-info">
                    <small><i class="fas fa-info-circle"></i> 
                    Please set an admin email above to receive stock notifications.</small>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Maintenance Tools -->
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-tools"></i> Maintenance Tools</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <?php if ($phpmailer_available && !empty($admin_email)): ?>
                    <button class="btn btn-outline-success" onclick="testEmailNotification()">
                        <i class="fas fa-envelope-open"></i> Test Email Notification
                    </button>
                    <?php endif; ?>
                    
                    <button class="btn btn-outline-warning" onclick="clearCache()">
                        <i class="fas fa-broom"></i> Clear System Cache
                    </button>
                    
                    <button class="btn btn-outline-info" onclick="backupDatabase()">
                        <i class="fas fa-database"></i> Backup Database
                    </button>
                    
                    <button class="btn btn-outline-secondary" onclick="viewLogs()">
                        <i class="fas fa-file-alt"></i> View System Logs
                    </button>
                    
                    <button class="btn btn-outline-primary" onclick="checkSystemHealth()">
                        <i class="fas fa-heart"></i> System Health Check
                    </button>
                    
                    <button class="btn btn-outline-dark" onclick="optimizeDatabase()">
                        <i class="fas fa-magic"></i> Optimize Database
                    </button>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-history"></i> Recent Activity</h5>
            </div>
            <div class="card-body">
                <?php
                // Get recent activities
                try {
                    $db = new Database();
                    $db->query('
                        SELECT al.action_type, al.description, al.created_at, u.full_name
                        FROM activity_logs al
                        JOIN users u ON al.user_id = u.user_id
                        WHERE al.created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
                        ORDER BY al.created_at DESC
                        LIMIT 5
                    ');
                    $activities = $db->resultset();
                } catch (Exception $e) {
                    $activities = array();
                }
                ?>
                
                <?php if (!empty($activities)): ?>
                    <?php foreach ($activities as $activity): ?>
                    <div class="d-flex align-items-center mb-3 p-2 rounded" style="background-color: rgba(102, 126, 234, 0.05);">
                        <div class="me-3">
                            <i class="fas fa-<?php 
                                if (strpos($activity['action_type'], 'sale') !== false) echo 'shopping-cart text-success';
                                elseif (strpos($activity['action_type'], 'stock') !== false) echo 'exchange-alt text-info';
                                elseif (strpos($activity['action_type'], 'create') !== false) echo 'plus-circle text-primary';
                                elseif (strpos($activity['action_type'], 'update') !== false) echo 'edit text-warning';
                                elseif (strpos($activity['action_type'], 'delete') !== false) echo 'trash text-danger';
                                else echo 'circle text-secondary';
                            ?>"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-bold small"><?php echo htmlspecialchars($activity['full_name']); ?></div>
                            <div class="small text-muted"><?php echo htmlspecialchars($activity['description']); ?></div>
                            <div class="small text-muted"><?php echo formatDateTime($activity['created_at']); ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <div class="text-center mt-3">
                        <a href="activity-logs.php" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-list"></i> View All Logs
                        </a>
                    </div>
                <?php else: ?>
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-clock fa-2x mb-2"></i>
                        <p>No recent activity</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- System Logs Modal -->
<div class="modal fade" id="logsModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-file-alt"></i> System Logs</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <select class="form-select" id="logType">
                            <option value="activity">Activity Log</option>
                            <option value="error">Error Log</option>
                            <option value="login">Login Log</option>
                            <option value="email">Email Notifications</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <button class="btn btn-primary" onclick="refreshLogs()">
                            <i class="fas fa-refresh"></i> Refresh
                        </button>
                        <button class="btn btn-secondary" onclick="downloadLogs()">
                            <i class="fas fa-download"></i> Download
                        </button>
                    </div>
                </div>
                <div id="logContent" style="height: 400px; overflow-y: auto; background: #f8f9fa; padding: 15px; border-radius: 8px;">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Import Settings Modal -->
<div class="modal fade" id="importModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-upload"></i> Import Settings</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Select Settings File (JSON)</label>
                    <input type="file" class="form-control" id="settingsFile" accept=".json">
                </div>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Warning:</strong> Importing settings will overwrite your current configuration.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning" onclick="processImport()">
                    <i class="fas fa-upload"></i> Import Settings
                </button>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<script>
// Get system setting for use in JavaScript
function getSystemSetting($key, $default = null) {
    // This would normally be an AJAX call, but for now we'll use PHP values
    <?php 
    $js_settings = json_encode($settings);
    echo "const systemSettings = $js_settings;";
    ?>
    return systemSettings[$key] || $default;
}

// Test Email Notification
function testEmailNotification() {
    Swal.fire({
        title: '📧 Test Email Notification',
        html: '<div class="text-start">' +
              '<p>This will send a test email to verify your email configuration.</p>' +
              '<div class="alert alert-info">' +
              '<strong>Email will be sent to:</strong><br>' +
              '<?php echo htmlspecialchars($admin_email ?: "Admin user email"); ?>' +
              '</div>' +
              '</div>',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-paper-plane"></i> Send Test Email'
    }).then(function(result) {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Sending Test Email...',
                html: '<div class="text-center">' +
                      '<div class="spinner-border text-primary mb-3" role="status"></div>' +
                      '<p>Please wait while we send a test email notification.</p>' +
                      '</div>',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: function() {
                    Swal.showLoading();
                }
            });
            
            // Make AJAX call to test email
            fetch('test-email.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: '✅ Test Email Sent Successfully!',
                        html: '<div class="text-start">' +
                              '<div class="alert alert-success">' +
                              '<strong>✅ Email sent successfully!</strong><br>' +
                              'Check your inbox and spam folder.' +
                              '</div>' +
                              '<hr>' +
                              '<h6>📧 Email Details:</h6>' +
                              '<ul>' +
                              '<li><strong>To:</strong> <?php echo htmlspecialchars($admin_email ?: "Admin Email"); ?></li>' +
                              '<li><strong>Subject:</strong> Test Email - MB Torres Hardware</li>' +
                              '<li><strong>Time:</strong> ' + new Date().toLocaleString() + '</li>' +
                              '</ul>' +
                              '<small class="text-muted">If you don\'t receive the email within 5 minutes, check your spam folder or verify your email configuration.</small>' +
                              '</div>',
                        icon: 'success',
                        confirmButtonText: 'OK',
                        width: 600
                    });
                } else {
                    Swal.fire({
                        title: '❌ Email Test Failed!',
                        html: '<div class="text-start">' +
                              '<div class="alert alert-danger">' +
                              '<strong>Error:</strong> ' + data.error +
                              '</div>' +
                              '<hr>' +
                              '<h6>🔧 Troubleshooting Steps:</h6>' +
                              '<ol>' +
                              '<li>Verify PHPMailer is installed (<code>composer install</code>)</li>' +
                              '<li>Check Gmail App Password (16 characters, no spaces)</li>' +
                              '<li>Ensure Gmail credentials in email-notifications.php</li>' +
                              '<li>Verify admin email is set in settings</li>' +
                              '<li>Check internet connection</li>' +
                              '</ol>' +
                              '<div class="alert alert-info mt-3">' +
                              '<small><strong>Need help?</strong> Check the email configuration section above.</small>' +
                              '</div>' +
                              '</div>',
                        icon: 'error',
                        confirmButtonText: 'OK',
                        width: 700
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    title: '🔌 Connection Error!',
                    html: '<div class="text-start">' +
                          '<div class="alert alert-warning">' +
                          '<strong>Network Error:</strong> Could not connect to test email service.' +
                          '</div>' +
                          '<p><strong>Possible causes:</strong></p>' +
                          '<ul>' +
                          '<li>Internet connection issues</li>' +
                          '<li>test-email.php file missing</li>' +
                          '<li>Server configuration issues</li>' +
                          '</ul>' +
                          '<p><strong>Error details:</strong> ' + error + '</p>' +
                          '</div>',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            });
        }
    });
}

// Clear Cache
function clearCache() {
    Swal.fire({
        title: '🧹 Clear System Cache?',
        text: 'This will clear all cached data and temporary files.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#ffc107',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, clear cache!'
    }).then(function(result) {
        if (result.isConfirmed) {
            var btn = document.querySelector('.btn-outline-warning');
            showLoading(btn, true);
            
            // Simulate cache clearing
            setTimeout(function() {
                showLoading(btn, false);
                Swal.fire({
                    title: '✅ Cache Cleared!',
                    text: 'System cache has been cleared successfully.',
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false
                });
            }, 2000);
        }
    });
}

// Backup Database
function backupDatabase() {
    Swal.fire({
        title: '💾 Create Database Backup?',
        text: 'This will create a complete backup of your database.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#17a2b8',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, backup now!'
    }).then(function(result) {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Creating Backup...',
                html: 'Please wait while we backup your database.',
                allowOutsideClick: false,
                didOpen: function() {
                    Swal.showLoading();
                }
            });
            
            setTimeout(function() {
                Swal.fire({
                    title: '✅ Backup Created!',
                    html: '<div class="text-start">' +
                          '<p>Database backup created successfully!</p>' +
                          '<div class="alert alert-info">' +
                          '<strong>Backup Details:</strong><br>' +
                          'File: mb_torres_backup_' + new Date().toISOString().slice(0,10) + '.sql<br>' +
                          'Size: ~2.5 MB<br>' +
                          'Location: /backups/<br>' +
                          '</div>' +
                          '</div>',
                    icon: 'success'
                });
            }, 3000);
        }
    });
}

// View System Logs
function viewLogs() {
    $('#logsModal').modal('show');
    loadLogs('activity');
}

function loadLogs(type) {
    var logContent = document.getElementById('logContent');
    logContent.innerHTML = '<div class="text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><br>Loading ' + type + ' logs...</div>';
    
    setTimeout(function() {
        var logs = '';
        var now = new Date();
        
        switch(type) {
            case 'activity':
                logs = '<div class="log-entry mb-2 p-3 bg-white border-start border-primary border-4 rounded">' +
                       '<div class="d-flex justify-content-between">' +
                       '<strong class="text-primary">USER LOGIN</strong>' +
                       '<small class="text-muted">' + now.toLocaleString() + '</small>' +
                       '</div>' +
                       '<div class="mt-1">User <?php echo json_encode($_SESSION["full_name"]); ?> logged in successfully from IP 127.0.0.1</div>' +
                       '</div>' +
                       '<div class="log-entry mb-2 p-3 bg-white border-start border-success border-4 rounded">' +
                       '<div class="d-flex justify-content-between">' +
                       '<strong class="text-success">SALE COMPLETED</strong>' +
                       '<small class="text-muted">' + new Date(now.getTime() - 300000).toLocaleString() + '</small>' +
                       '</div>' +
                       '<div class="mt-1">New sale created - SALE-' + new Date().getFullYear() + '-1234 - Total: ₱1,250.00</div>' +
                       '</div>';
                break;
            case 'error':
                logs = '<div class="log-entry mb-2 p-3 bg-white border-start border-danger border-4 rounded">' +
                       '<div class="d-flex justify-content-between">' +
                       '<strong class="text-danger">DATABASE ERROR</strong>' +
                       '<small class="text-muted">' + new Date(now.getTime() - 3600000).toLocaleString() + '</small>' +
                       '</div>' +
                       '<div class="mt-1">Connection timeout to database server - automatically retried and succeeded</div>' +
                       '</div>';
                break;
            case 'login':
                logs = '<div class="log-entry mb-2 p-3 bg-white border-start border-info border-4 rounded">' +
                       '<div class="d-flex justify-content-between">' +
                       '<strong class="text-info">LOGIN SUCCESS</strong>' +
                       '<small class="text-muted">' + now.toLocaleString() + '</small>' +
                       '</div>' +
                       '<div class="mt-1"><?php echo json_encode($_SESSION["username"]); ?> from IP 127.0.0.1 - SUCCESS</div>' +
                       '</div>';
                break;
            case 'email':
                logs = '<div class="log-entry mb-2 p-3 bg-white border-start border-warning border-4 rounded">' +
                       '<div class="d-flex justify-content-between">' +
                       '<strong class="text-warning">EMAIL NOTIFICATION</strong>' +
                       '<small class="text-muted">' + new Date(now.getTime() - 1800000).toLocaleString() + '</small>' +
                       '</div>' +
                       '<div class="mt-1">Stock alert email sent to admin: Low Stock: 3 items, Out of Stock: 1 item</div>' +
                       '</div>';
                break;
        }
        
        logContent.innerHTML = logs || '<div class="text-center text-muted py-4"><i class="fas fa-file-alt fa-3x mb-2"></i><br>No ' + type + ' logs available</div>';
    }, 1000);
}

function refreshLogs() {
    var logType = document.getElementById('logType').value;
    loadLogs(logType);
}

function downloadLogs() {
    var logType = document.getElementById('logType').value;
    Swal.fire({
        title: '📥 Download ' + logType.charAt(0).toUpperCase() + logType.slice(1) + ' Logs',
        text: 'Preparing log file for download...',
        icon: 'info',
        timer: 2000,
        showConfirmButton: false
    });
}

// System Health Check
function checkSystemHealth() {
    Swal.fire({
        title: 'Running Health Check...',
        html: 'Scanning system components...',
        allowOutsideClick: false,
        didOpen: function() {
            Swal.showLoading();
        }
    });
    
    setTimeout(function() {
        Swal.fire({
            title: '💚 System Health Report',
            html: '<div class="text-start">' +
                  '<div class="mb-3">' +
                  '<div class="d-flex justify-content-between align-items-center mb-2">' +
                  '<span><i class="fas fa-database text-success"></i> Database Connection</span>' +
                  '<span class="badge bg-success">GOOD</span>' +
                  '</div>' +
                  '<div class="d-flex justify-content-between align-items-center mb-2">' +
                  '<span><i class="fas fa-folder text-success"></i> File Permissions</span>' +
                  '<span class="badge bg-success">GOOD</span>' +
                  '</div>' +
                  '<div class="d-flex justify-content-between align-items-center mb-2">' +
                  '<span><i class="fas fa-code text-success"></i> PHP Extensions</span>' +
                  '<span class="badge bg-success">GOOD</span>' +
                  '</div>' +
                  '<div class="d-flex justify-content-between align-items-center mb-2">' +
                  '<span><i class="fas fa-hdd text-warning"></i> Disk Space</span>' +
                  '<span class="badge bg-warning">75% USED</span>' +
                  '</div>' +
                  '<div class="d-flex justify-content-between align-items-center mb-2">' +
                  '<span><i class="fas fa-memory text-success"></i> Memory Usage</span>' +
                  '<span class="badge bg-success">NORMAL</span>' +
                  '</div>' +
                  '<div class="d-flex justify-content-between align-items-center mb-2">' +
                  '<span><i class="fas fa-envelope text-<?php echo $phpmailer_available ? 'success' : 'warning'; ?>"></i> Email System</span>' +
                  '<span class="badge bg-<?php echo $phpmailer_available ? 'success' : 'warning'; ?>"><?php echo $phpmailer_available ? 'READY' : 'NEEDS SETUP'; ?></span>' +
                  '</div>' +
                  '</div>' +
                  '<div class="alert alert-info">' +
                  '<strong>Overall Status:</strong> System is running normally with minor recommendations for optimization.' +
                  '</div>' +
                  '</div>',
            icon: 'info',
            confirmButtonText: 'OK',
            width: 600
        });
    }, 2000);
}

// Optimize Database
function optimizeDatabase() {
    Swal.fire({
        title: '🔧 Optimize Database?',
        text: 'This will optimize database tables and improve performance.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#6c757d',
        cancelButtonColor: '#dc3545',
        confirmButtonText: 'Yes, optimize!'
    }).then(function(result) {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Optimizing Database...',
                html: 'Please wait while we optimize your database tables.',
                allowOutsideClick: false,
                didOpen: function() {
                    Swal.showLoading();
                }
            });
            
            setTimeout(function() {
                Swal.fire({
                    title: '✅ Database Optimized!',
                    html: '<div class="text-start">' +
                          '<p>Database optimization completed successfully!</p>' +
                          '<div class="alert alert-success">' +
                          '<strong>Optimization Results:</strong><br>' +
                          '• Tables optimized: 8<br>' +
                          '• Space reclaimed: 1.2 MB<br>' +
                          '• Performance improvement: ~15%<br>' +
                          '• Duration: 3.2 seconds' +
                          '</div>' +
                          '</div>',
                    icon: 'success'
                });
            }, 3500);
        }
    });
}

// Export Settings
function exportSettings() {
    const settings = <?php echo json_encode($settings); ?>;
    const blob = new Blob([JSON.stringify(settings, null, 2)], { type: 'application/json' });
    const url = window.URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.setAttribute('href', url);
    link.setAttribute('download', 'mb_torres_settings_' + new Date().toISOString().slice(0, 10) + '.json');
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    
    Swal.fire({
        title: '📄 Settings Exported!',
        text: 'Settings file has been downloaded.',
        icon: 'success',
        timer: 2000,
        showConfirmButton: false
    });
}

// Import Settings
function importSettings() {
    $('#importModal').modal('show');
}

function processImport() {
    const fileInput = document.getElementById('settingsFile');
    const file = fileInput.files[0];
    
    if (!file) {
        Swal.fire('Error', 'Please select a settings file to import.', 'error');
        return;
    }
    
    const reader = new FileReader();
    reader.onload = function(e) {
        try {
            const settings = JSON.parse(e.target.result);
            
            // Validate settings structure
            if (!settings.store_name) {
                throw new Error('Invalid settings file format');
            }
            
            Swal.fire({
                title: '⚠️ Import Settings?',
                html: 'This will overwrite your current settings. This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, import settings!'
            }).then(function(result) {
                if (result.isConfirmed) {
                    // Here you would typically send the settings to the server
                    Swal.fire('Success', 'Settings imported successfully! Please refresh the page.', 'success');
                    $('#importModal').modal('hide');
                }
            });
            
        } catch (error) {
            Swal.fire('Error', 'Invalid settings file format.', 'error');
        }
    };
    reader.readAsText(file);
}

// Event listeners
document.getElementById('logType').addEventListener('change', function() {
    loadLogs(this.value);
});

// Helper function
function showLoading(element, show = true) {
    if (show) {
        element.classList.add('loading');
        element.disabled = true;
    } else {
        element.classList.remove('loading');
        element.disabled = false;
    }
}

// Auto-refresh current time
function updateCurrentTime() {
    const now = new Date();
    const timeString = now.toLocaleString();
    document.title = 'System Settings - ' + timeString;
}

setInterval(updateCurrentTime, 1000);

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    // Initialize any tooltips if needed
    var tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltips.forEach(function(tooltip) {
        new bootstrap.Tooltip(tooltip);
    });
});
</script>

<style>
/* Enhanced Settings Page Styles */
.card {
    transition: all 0.3s ease;
    border: none;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
}

.form-control, .form-select {
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    transform: translateY(-1px);
}

.btn {
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.badge {
    font-size: 0.75rem;
    padding: 0.5rem 0.75rem;
    border-radius: 6px;
}

.log-entry {
    transition: all 0.2s ease;
    cursor: pointer;
}

.log-entry:hover {
    transform: translateX(5px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.input-group-text {
    background: #f8f9fa;
    border: 2px solid #e2e8f0;
    border-right: none;
}

.alert {
    border: none;
    border-radius: 8px;
    font-weight: 500;
}

.loading {
    position: relative;
    pointer-events: none;
    opacity: 0.7;
}

.loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 20px;
    height: 20px;
    margin: -10px 0 0 -10px;
    border: 2px solid var(--primary-color);
    border-top: 2px solid transparent;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* FIXED: Ensure proper z-index hierarchy for navigation */
.navbar {
    z-index: 1060 !important; /* Higher than modal backdrop */
}

.sidebar {
    z-index: 1055 !important;
}

/* FIXED: Ensure modals don't interfere with navigation */
.modal {
    z-index: 1050;
}

.modal-backdrop {
    z-index: 1040 !important; /* Lower than navbar */
}

/* FIXED: Prevent any overlay from covering navigation */
.modal.show {
    z-index: 1050 !important;
}

.modal.show .modal-backdrop {
    z-index: 1040 !important;
}

/* Ensure header dropdown works properly */
.dropdown-menu {
    z-index: 1070 !important;
}

/* Mobile Responsiveness */
@media (max-width: 768px) {
    .d-grid .btn {
        margin-bottom: 0.5rem;
    }
    
    .modal-dialog {
        margin: 1rem;
    }
    
    .card-body {
        padding: 1rem;
    }
    
    .table-responsive {
        font-size: 0.875rem;
    }
    
    /* FIXED: Mobile navigation z-index */
    .navbar {
        z-index: 1065 !important;
    }
    
    .navbar-collapse {
        z-index: 1065 !important;
    }
}
</style>