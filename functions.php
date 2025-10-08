<?php
// Session management
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('index.php');
    }
}

function hasPermission($required_role) {
    if (!isLoggedIn()) {
        return false;
    }
    
    $user_role = $_SESSION['role'];
    
    // Staff can only add, not edit or delete
    if ($user_role == 'staff') {
        return in_array($required_role, array('staff', 'add_only'));
    }
    
    $hierarchy = array('staff' => 1, 'manager' => 2, 'admin' => 3);
    
    $user_level = isset($hierarchy[$user_role]) ? $hierarchy[$user_role] : 0;
    $required_level = isset($hierarchy[$required_role]) ? $hierarchy[$required_role] : 999;
    
    return $user_level >= $required_level;
}

// Staff can add products, categories, suppliers
function canAdd() {
    return isset($_SESSION['role']) && in_array($_SESSION['role'], array('staff', 'manager', 'admin'));
}

// ONLY managers and admins can edit (NOT staff)
function canEdit() {
    return isset($_SESSION['role']) && in_array($_SESSION['role'], array('manager', 'admin'));
}

// ONLY managers and admins can delete (NOT staff)
function canDelete() {
    return isset($_SESSION['role']) && in_array($_SESSION['role'], array('manager', 'admin'));
}

// Only managers and admins can adjust stock (NOT staff)
function canAdjustStock() {
    return isset($_SESSION['role']) && in_array($_SESSION['role'], array('manager', 'admin'));
}

// Utility functions
function redirect($url) {
    if (!headers_sent()) {
        header("Location: $url");
        exit();
    } else {
        echo "<script>window.location.href='$url';</script>";
        exit();
    }
}

function formatCurrency($amount) {
    return '₱' . number_format((float)$amount, 2, '.', ',');
}

function formatDate($date) {
    return date('M d, Y', strtotime($date));
}

function formatDateTime($datetime) {
    return date('M d, Y g:i A', strtotime($datetime));
}

function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function generateProductCode($category_prefix = 'PRD') {
    return $category_prefix . '-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
}

// Format bytes function for file sizes - PHP 5.6 Compatible
function formatBytes($size, $precision = 2) {
    if ($size == 0) {
        return '0 B';
    }
    
    $base = log($size, 1024);
    $suffixes = array('B', 'KB', 'MB', 'GB', 'TB');
    
    return round(pow(1024, $base - floor($base)), $precision) . ' ' . $suffixes[floor($base)];
}

// ADDED: System settings function - PHP 5.6 Compatible
function getSystemSetting($key, $default = null) {
    $settings_file = 'config/settings.json';
    
    // Check if settings file exists
    if (!file_exists($settings_file)) {
        return $default;
    }
    
    // Read settings file
    $settings_content = file_get_contents($settings_file);
    if ($settings_content === false) {
        return $default;
    }
    
    // Decode JSON
    $settings = json_decode($settings_content, true);
    if ($settings === null) {
        return $default;
    }
    
    // Return the requested setting or default
    return isset($settings[$key]) ? $settings[$key] : $default;
}

// Flash message functions
function setFlash($key, $message) {
    $_SESSION[$key] = $message;
}

function getFlash($key) {
    if (isset($_SESSION[$key])) {
        $message = $_SESSION[$key];
        unset($_SESSION[$key]);
        return $message;
    }
    return null;
}

function hasFlash($key) {
    return isset($_SESSION[$key]);
}

// Enhanced logging function - PHP 5.6 Compatible
function logActivity($action_type, $description, $table_name = null, $record_id = null, $old_values = null, $new_values = null, $user_id = null) {
    if (!$user_id && isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
    }
    
    if (!$user_id) {
        error_log('Activity logging failed: No user ID available');
        return false;
    }
    
    try {
        $db = new Database();
        
        // Check if activity_logs table exists, create if not
        $db->query("SHOW TABLES LIKE 'activity_logs'");
        if (!$db->single()) {
            // Create table if it doesn't exist
            $create_table = "
                CREATE TABLE `activity_logs` (
                  `log_id` int(11) NOT NULL AUTO_INCREMENT,
                  `user_id` int(11) NOT NULL,
                  `action_type` varchar(50) NOT NULL,
                  `table_name` varchar(50) DEFAULT NULL,
                  `record_id` int(11) DEFAULT NULL,
                  `old_values` text DEFAULT NULL,
                  `new_values` text DEFAULT NULL,
                  `description` text NOT NULL,
                  `ip_address` varchar(45) DEFAULT NULL,
                  `user_agent` text DEFAULT NULL,
                  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
                  PRIMARY KEY (`log_id`),
                  KEY `idx_user_id` (`user_id`),
                  KEY `idx_action_type` (`action_type`),
                  KEY `idx_table_name` (`table_name`),
                  KEY `idx_created_at` (`created_at`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8
            ";
            $db->query($create_table);
            $db->execute();
        }
        
        $db->query('
            INSERT INTO activity_logs (user_id, action_type, table_name, record_id, old_values, new_values, description, ip_address, user_agent) 
            VALUES (:user_id, :action_type, :table_name, :record_id, :old_values, :new_values, :description, :ip_address, :user_agent)
        ');
        $db->bind(':user_id', $user_id);
        $db->bind(':action_type', $action_type);
        $db->bind(':table_name', $table_name);
        $db->bind(':record_id', $record_id);
        $db->bind(':old_values', $old_values ? json_encode($old_values) : null);
        $db->bind(':new_values', $new_values ? json_encode($new_values) : null);
        $db->bind(':description', $description);
        $db->bind(':ip_address', isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'unknown');
        $db->bind(':user_agent', isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : 'unknown');
        $result = $db->execute();
        
        if (!$result) {
            error_log('Activity logging failed: Database execute failed');
        }
        
        return $result;
    } catch (Exception $e) {
        error_log('Activity logging error: ' . $e->getMessage());
        return false;
    }
}

// Enhanced stock movement logging with email notifications
function logStockMovement($product_id, $old_stock, $new_stock, $movement_type, $description) {
    // Log the activity
    logActivity($movement_type, $description, 'stock_movements', null, 
        array('old_stock' => $old_stock), 
        array('new_stock' => $new_stock)
    );
    
    // Check if we need to send stock notifications
    if (file_exists('includes/email-notifications.php')) {
        require_once 'includes/email-notifications.php';
        checkAndNotifyStockChange($product_id, $old_stock, $new_stock);
    }
}

// Price history tracking - PHP 5.6 Compatible
function recordPriceChange($product_id, $old_price, $new_price, $price_type, $reason = 'Price Update', $user_id = null) {
    if (!$user_id && isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
    }
    
    try {
        $db = new Database();
        $db->query('
            INSERT INTO price_history (product_id, old_price, new_price, price_type, reason, user_id) 
            VALUES (:product_id, :old_price, :new_price, :price_type, :reason, :user_id)
        ');
        $db->bind(':product_id', $product_id);
        $db->bind(':old_price', $old_price);
        $db->bind(':new_price', $new_price);
        $db->bind(':price_type', $price_type);
        $db->bind(':reason', $reason);
        $db->bind(':user_id', $user_id);
        $db->execute();
        
        // Log the price change
        logActivity('price_change', "Product ID: $product_id, Type: $price_type, Old: $old_price, New: $new_price", 'price_history', null, 
            array('price' => $old_price), array('price' => $new_price), $user_id);
        
        return true;
    } catch (Exception $e) {
        error_log('Price history error: ' . $e->getMessage());
        return false;
    }
}

// Enhanced error handling - PHP 5.6 Compatible
function handleError($message, $file = '', $line = '') {
    $error_entry = array(
        'timestamp' => date('Y-m-d H:i:s'),
        'message' => $message,
        'file' => $file,
        'line' => $line,
        'user_id' => isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null,
        'ip_address' => isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'unknown'
    );
    
    if (!file_exists('logs')) {
        mkdir('logs', 0777, true);
    }
    
    $log_file = 'logs/error_' . date('Y-m-d') . '.log';
    file_put_contents($log_file, json_encode($error_entry) . "\n", FILE_APPEND | LOCK_EX);
    
    // Also log to activity logs
    logActivity('system_error', $message . " (File: $file, Line: $line)");
}

// System health check - PHP 5.6 Compatible
function checkSystemHealth() {
    $health = array(
        'database' => false,
        'file_permissions' => false,
        'php_extensions' => false,
        'disk_space' => false,
        'memory' => false
    );
    
    // Check database connection
    try {
        $db = new Database();
        $db->query('SELECT 1');
        $health['database'] = true;
    } catch (Exception $e) {
        $health['database'] = false;
    }
    
    // Check file permissions
    $health['file_permissions'] = is_writable('config') || mkdir('config', 0777, true);
    
    // Check PHP extensions
    $required_extensions = array('pdo', 'pdo_mysql', 'json');
    $health['php_extensions'] = true;
    foreach ($required_extensions as $ext) {
        if (!extension_loaded($ext)) {
            $health['php_extensions'] = false;
            break;
        }
    }
    
    // Check disk space (at least 100MB free)
    if (function_exists('disk_free_space')) {
        $free_space = disk_free_space('.');
        $health['disk_space'] = $free_space > (100 * 1024 * 1024);
    } else {
        $health['disk_space'] = true;
    }
    
    // Check memory usage
    $memory_limit = ini_get('memory_limit');
    $memory_usage = memory_get_usage(true);
    $health['memory'] = $memory_usage < (0.8 * return_bytes($memory_limit));
    
    return $health;
}
// NEW: Enhanced stock movement logging with specification support and email notifications
function logSpecificationStockMovement($spec_id, $old_stock, $new_stock, $movement_type, $description) {
    // Log the activity
    logActivity($movement_type, $description, 'stock_movements', null, 
        array('old_stock' => $old_stock), 
        array('new_stock' => $new_stock)
    );
    
    // Check if we need to send stock notifications
    if (file_exists('includes/email-notifications.php')) {
        require_once 'includes/email-notifications.php';
        checkAndNotifyStockChange($spec_id, $old_stock, $new_stock);
    }
}
function return_bytes($val) {
    $val = trim($val);
    $last = strtolower($val[strlen($val)-1]);
    $val = (int) $val;
    switch($last) {
        case 'g':
            $val *= 1024;
        case 'm':
            $val *= 1024;
        case 'k':
            $val *= 1024;
    }
    return $val;
}
?>