<?php
// Enhanced Email Notification System - Updated for Product Specifications
// Download PHPMailer from: https://github.com/PHPMailer/PHPMailer

// Try to load PHPMailer - support both Composer and manual installation
if (file_exists('vendor/autoload.php')) {
    require_once 'vendor/autoload.php';
} elseif (file_exists('vendor/phpmailer/phpmailer/src/PHPMailer.php')) {
    require_once 'vendor/phpmailer/phpmailer/src/PHPMailer.php';
    require_once 'vendor/phpmailer/phpmailer/src/SMTP.php';
    require_once 'vendor/phpmailer/phpmailer/src/Exception.php';
} else {
    error_log('PHPMailer not found. Email notifications disabled.');
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Email configuration
class EmailConfig {
    const SMTP_HOST = 'smtp.gmail.com';
    const SMTP_PORT = 587;
    const SMTP_USERNAME = 'mbtorres15sys@gmail.com';
    const SMTP_PASSWORD = 'gkns zupm cdxq cvsq';
    const FROM_EMAIL = 'mbtorres15sys@gmail.com';
    const FROM_NAME = 'MB Torres Hardware System';
    
    public static function getAdminEmail() {
        $admin_email = getSystemSetting('admin_email');
        
        if ($admin_email && filter_var($admin_email, FILTER_VALIDATE_EMAIL)) {
            return $admin_email;
        }
        
        try {
            $db = new Database();
            $db->query('SELECT email FROM users WHERE role = "admin" AND status = "active" ORDER BY user_id ASC LIMIT 1');
            $admin = $db->single();
            
            if ($admin && !empty($admin['email']) && filter_var($admin['email'], FILTER_VALIDATE_EMAIL)) {
                return $admin['email'];
            }
        } catch (Exception $e) {
            error_log("Error getting admin email: " . $e->getMessage());
        }
        
        return self::SMTP_USERNAME;
    }
    
    public static function getAdminName() {
        try {
            $db = new Database();
            $db->query('SELECT full_name FROM users WHERE role = "admin" AND status = "active" ORDER BY user_id ASC LIMIT 1');
            $admin = $db->single();
            
            if ($admin && !empty($admin['full_name'])) {
                return $admin['full_name'];
            }
        } catch (Exception $e) {
            error_log("Error getting admin name: " . $e->getMessage());
        }
        
        return 'Administrator';
    }
}

// UPDATED: Main function for specification-based stock notifications
function checkAndNotifyStockChange($spec_id, $old_stock, $new_stock) {
    try {
        $db = new Database();
        $db->query('
            SELECT ps.*, p.product_name, p.product_code
            FROM product_specifications ps
            JOIN products p ON ps.product_id = p.product_id
            WHERE ps.spec_id = :spec_id
        ');
        $db->bind(':spec_id', $spec_id);
        $specification = $db->single();
        
        if (!$specification) return;
        
        $send_notification = false;
        $reason = '';
        $notification_type = '';
        
        // ONLY send notifications when stock actually changes and crosses thresholds
        
        // 1. Specification goes from having stock to being out of stock
        if ($old_stock > 0 && $new_stock == 0) {
            $send_notification = true;
            $reason = 'Specification went out of stock';
            $notification_type = 'out_of_stock';
        }
        
        // 2. Specification drops from above minimum to at/below minimum threshold
        elseif ($old_stock > $specification['min_stock_level'] && $new_stock <= $specification['min_stock_level'] && $new_stock > 0) {
            $send_notification = true;
            $reason = 'Specification reached low stock level';
            $notification_type = 'low_stock';
        }
        
        // 3. Specification decreases while already at low stock
        elseif ($old_stock <= $specification['min_stock_level'] && $new_stock < $old_stock && $new_stock > 0) {
            $send_notification = true;
            $reason = 'Stock decreased further while already at low stock level';
            $notification_type = 'low_stock';
        }
        
        if ($send_notification) {
            // Check if we sent similar notification very recently (within 2 minutes) to prevent spam
            if (!wasRecentlySentForSpecification($spec_id, $notification_type, 2)) {
                sendImmediateSpecificationNotification($specification, $reason);
                recordSpecificationNotification($spec_id, $notification_type, $new_stock);
                
                error_log("STOCK ALERT SENT: {$specification['product_name']} - {$specification['specification_name']} - $reason (Old: $old_stock, New: $new_stock)");
            } else {
                error_log("STOCK ALERT SKIPPED (recent notification): {$specification['product_name']} - {$specification['specification_name']} - $reason");
            }
        }
        
    } catch (Exception $e) {
        error_log("Error in checkAndNotifyStockChange: " . $e->getMessage());
        
        // Fallback: still try to send basic notification for critical changes
        try {
            if ($old_stock > 0 && $new_stock == 0) {
                sendImmediateSpecificationNotification($specification, 'Specification went out of stock');
            } elseif ($old_stock > $specification['min_stock_level'] && $new_stock <= $specification['min_stock_level']) {
                sendImmediateSpecificationNotification($specification, 'Specification reached low stock level');
            }
        } catch (Exception $e2) {
            error_log("Failed to send fallback notification: " . $e2->getMessage());
        }
    }
}

// UPDATED: Check if notification was recently sent for specification
function wasRecentlySentForSpecification($spec_id, $notification_type, $minutes = 5) {
    try {
        $db = new Database();
        
        $db->query("SHOW TABLES LIKE 'specification_notifications'");
        if (!$db->single()) {
            return false; // Table doesn't exist, so no recent notifications
        }
        
        $db->query('
            SELECT COUNT(*) as count 
            FROM specification_notifications 
            WHERE spec_id = :spec_id 
            AND notification_type = :notification_type 
            AND sent_at > DATE_SUB(NOW(), INTERVAL :minutes MINUTE)
        ');
        $db->bind(':spec_id', $spec_id);
        $db->bind(':notification_type', $notification_type);
        $db->bind(':minutes', $minutes);
        $result = $db->single();
        
        return $result['count'] > 0;
        
    } catch (Exception $e) {
        error_log("Error checking recent notifications: " . $e->getMessage());
        return false;
    }
}

// UPDATED: Record notification to prevent spam
function recordSpecificationNotification($spec_id, $notification_type, $stock_level) {
    try {
        $db = new Database();
        
        $db->query("SHOW TABLES LIKE 'specification_notifications'");
        if (!$db->single()) {
            createSpecificationNotificationsTable();
        }
        
        $db->query('
            INSERT INTO specification_notifications (spec_id, notification_type, stock_level, sent_at) 
            VALUES (:spec_id, :notification_type, :stock_level, NOW())
        ');
        $db->bind(':spec_id', $spec_id);
        $db->bind(':notification_type', $notification_type);
        $db->bind(':stock_level', $stock_level);
        $db->execute();
        
    } catch (Exception $e) {
        error_log("Error recording specification notification: " . $e->getMessage());
    }
}

// UPDATED: Create notification table for specifications
function createSpecificationNotificationsTable() {
    try {
        $db = new Database();
        $db->query("
            CREATE TABLE IF NOT EXISTS specification_notifications (
                id INT AUTO_INCREMENT PRIMARY KEY,
                spec_id INT NOT NULL,
                notification_type ENUM('low_stock', 'out_of_stock') NOT NULL,
                stock_level INT NOT NULL,
                sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_spec_type (spec_id, notification_type),
                INDEX idx_sent_at (sent_at)
            )
        ");
        $db->execute();
        
    } catch (Exception $e) {
        error_log("Error creating specification_notifications table: " . $e->getMessage());
    }
}

// UPDATED: Send immediate notification for specification stock changes
function sendImmediateSpecificationNotification($specification, $reason) {
    if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
        error_log('PHPMailer not available. Immediate notification skipped.');
        return;
    }
    
    try {
        $admin_email = EmailConfig::getAdminEmail();
        $admin_name = EmailConfig::getAdminName();
        
        $mail = new PHPMailer(true);
        
        // Server settings
        $mail->isSMTP();
        $mail->Host       = EmailConfig::SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = EmailConfig::SMTP_USERNAME;
        $mail->Password   = EmailConfig::SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = EmailConfig::SMTP_PORT;
        
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );
        
        $mail->setFrom(EmailConfig::FROM_EMAIL, EmailConfig::FROM_NAME);
        $mail->addAddress($admin_email, $admin_name);
        
        $mail->isHTML(true);
        $mail->Subject = 'URGENT: Stock Alert - ' . $specification['product_name'] . ' (' . $specification['specification_name'] . ')';
        $mail->Body = generateSpecificationStockNotificationEmail($specification, $reason);
        
        $mail->send();
        
        logActivity('immediate_email_notification', "Stock notification sent for product: " . $specification['product_name'] . " (" . $specification['specification_name'] . ") - " . $reason);
        
    } catch (Exception $e) {
        error_log("Email notification failed: " . $e->getMessage());
    }
}

// UPDATED: Generate email content for specification notifications
function generateSpecificationStockNotificationEmail($specification, $reason) {
    $status_color = $specification['current_stock'] == 0 ? '#dc3545' : '#ffc107';
    $status_text = $specification['current_stock'] == 0 ? 'OUT OF STOCK' : 'LOW STOCK ALERT';
    $icon = $specification['current_stock'] == 0 ? '🚨' : '⚠️';
    $admin_name = EmailConfig::getAdminName();
    
    return '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f8f9fa; }
        .header { background: ' . $status_color . '; color: white; padding: 30px 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: white; padding: 30px; border-radius: 0 0 8px 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .product-info { background: #f8f9fa; padding: 25px; border-radius: 8px; margin: 20px 0; border-left: 5px solid ' . $status_color . '; }
        .button { display: inline-block; background: #007bff; color: white; padding: 15px 30px; text-decoration: none; border-radius: 8px; font-weight: bold; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="margin: 0; font-size: 32px;">' . $icon . ' STOCK CHANGE ALERT</h1>
            <h2 style="margin: 10px 0 0 0; font-size: 24px;">' . $status_text . '</h2>
        </div>
        
        <div class="content">
            <div style="background: #fff3cd; border: 2px solid #ffc107; border-radius: 8px; padding: 20px; margin-bottom: 25px;">
                <p style="margin: 0; font-size: 18px;"><strong>Alert Time:</strong> ' . date('F j, Y g:i A') . '</p>
                <p style="margin: 10px 0 0 0; font-size: 18px;"><strong>Trigger:</strong> ' . htmlspecialchars($reason) . '</p>
                <p style="margin: 10px 0 0 0; font-size: 18px;"><strong>Administrator:</strong> ' . htmlspecialchars($admin_name) . '</p>
            </div>
            
            <div class="product-info">
                <h3 style="margin: 0 0 20px 0; color: ' . $status_color . ';">📦 Product & Specification Details</h3>
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 8px 0; font-weight: bold; width: 30%;">Product Name:</td>
                        <td style="padding: 8px 0;">' . htmlspecialchars($specification['product_name']) . '</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; font-weight: bold;">Product Code:</td>
                        <td style="padding: 8px 0;">' . htmlspecialchars($specification['product_code']) . '</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; font-weight: bold; color: #007bff;">Specification:</td>
                        <td style="padding: 8px 0; color: #007bff; font-weight: bold;">' . htmlspecialchars($specification['specification_name']) . '</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; font-weight: bold;">Current Stock:</td>
                        <td style="padding: 8px 0; color: ' . $status_color . '; font-weight: bold; font-size: 18px;">' . $specification['current_stock'] . ' ' . htmlspecialchars($specification['unit']) . '</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; font-weight: bold;">Minimum Level:</td>
                        <td style="padding: 8px 0;">' . $specification['min_stock_level'] . ' ' . htmlspecialchars($specification['unit']) . '</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; font-weight: bold;">Cost Price:</td>
                        <td style="padding: 8px 0;">₱' . number_format($specification['cost_price'], 2) . '</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; font-weight: bold;">Selling Price:</td>
                        <td style="padding: 8px 0;">₱' . number_format($specification['selling_price'], 2) . '</td>
                    </tr>
                </table>
            </div>
            
            <div style="background: #d4edda; border: 2px solid #28a745; border-radius: 8px; padding: 20px; margin: 25px 0;">
                <h3 style="margin: 0 0 15px 0; color: #28a745;">⚡ Immediate Actions Required:</h3>
                <ul style="margin: 0; padding-left: 20px; font-size: 16px;">
                    <li><strong>Contact supplier immediately</strong> for this product specification</li>
                    <li><strong>Check alternative suppliers</strong> if available</li>
                    <li><strong>Notify sales team</strong> about stock status for this specification</li>
                    <li><strong>Update customers</strong> if this affects pending orders</li>
                    <li><strong>Consider promoting other specifications</strong> of the same product</li>
                </ul>
            </div>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="' . BASE_URL . 'dashboard.php" class="button">🚀 VIEW DASHBOARD NOW</a>
            </div>
        </div>
    </div>
</body>
</html>';
}

// UPDATED: Send bulk stock notifications (for scheduled reports)
function sendBulkStockNotifications() {
    if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
        error_log('PHPMailer not available. Bulk notification skipped.');
        return false;
    }
    
    try {
        $db = new Database();
        
        // Get low stock specifications
        $db->query('
            SELECT ps.*, p.product_name, p.product_code
            FROM product_specifications ps
            JOIN products p ON ps.product_id = p.product_id
            WHERE ps.current_stock <= ps.min_stock_level 
            AND ps.current_stock > 0 
            AND ps.status = "active" 
            AND p.status = "active"
            ORDER BY p.product_name, ps.specification_name
        ');
        $low_stock_specs = $db->resultset();
        
        // Get out of stock specifications
        $db->query('
            SELECT ps.*, p.product_name, p.product_code
            FROM product_specifications ps
            JOIN products p ON ps.product_id = p.product_id
            WHERE ps.current_stock = 0 
            AND ps.status = "active" 
            AND p.status = "active"
            ORDER BY p.product_name, ps.specification_name
        ');
        $out_of_stock_specs = $db->resultset();
        
        if (empty($low_stock_specs) && empty($out_of_stock_specs)) {
            return false; // No notifications needed
        }
        
        $admin_email = EmailConfig::getAdminEmail();
        $admin_name = EmailConfig::getAdminName();
        
        $mail = new PHPMailer(true);
        
        // Server settings
        $mail->isSMTP();
        $mail->Host       = EmailConfig::SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = EmailConfig::SMTP_USERNAME;
        $mail->Password   = EmailConfig::SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = EmailConfig::SMTP_PORT;
        
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );
        
        $mail->setFrom(EmailConfig::FROM_EMAIL, EmailConfig::FROM_NAME);
        $mail->addAddress($admin_email, $admin_name);
        
        $mail->isHTML(true);
        $mail->Subject = 'Daily Stock Report - MB Torres Hardware (' . count($low_stock_specs) . ' Low, ' . count($out_of_stock_specs) . ' Out)';
        $mail->Body = generateBulkStockNotificationEmail($low_stock_specs, $out_of_stock_specs);
        
        $mail->send();
        
        // Log the notification
        logActivity('email_notification', 'Stock notification sent to admin (' . $admin_email . '): Low Stock: ' . count($low_stock_specs) . ', Out of Stock: ' . count($out_of_stock_specs));
        
        // Record in email_notifications table
        $db->query('INSERT INTO email_notifications (low_stock_count, out_of_stock_count) VALUES (:low_stock, :out_of_stock)');
        $db->bind(':low_stock', count($low_stock_specs));
        $db->bind(':out_of_stock', count($out_of_stock_specs));
        $db->execute();
        
        return true;
        
    } catch (Exception $e) {
        error_log("Bulk email notification failed: " . $e->getMessage());
        return false;
    }
}

// UPDATED: Generate bulk email content for specifications
function generateBulkStockNotificationEmail($low_stock_specs, $out_of_stock_specs) {
    $admin_name = EmailConfig::getAdminName();
    
    $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .container { max-width: 800px; margin: 0 auto; padding: 20px; background: #f8f9fa; }
        .header { background: linear-gradient(135deg, #007bff, #0056b3); color: white; padding: 30px 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: white; padding: 30px; border-radius: 0 0 8px 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .section { margin: 25px 0; }
        .spec-item { background: #f8f9fa; border-left: 4px solid #007bff; padding: 15px; margin: 10px 0; border-radius: 0 8px 8px 0; }
        .out-of-stock { border-left-color: #dc3545; }
        .low-stock { border-left-color: #ffc107; }
        .button { display: inline-block; background: #007bff; color: white; padding: 15px 30px; text-decoration: none; border-radius: 8px; font-weight: bold; margin: 20px 0; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f8f9fa; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="margin: 0; font-size: 32px;">📊 DAILY STOCK REPORT</h1>
            <p style="margin: 10px 0 0 0; font-size: 18px;">MB Torres Hardware Inventory System</p>
        </div>
        
        <div class="content">
            <div style="background: #e3f2fd; border: 2px solid #2196f3; border-radius: 8px; padding: 20px; margin-bottom: 25px;">
                <p style="margin: 0; font-size: 18px;"><strong>Report Date:</strong> ' . date('F j, Y g:i A') . '</p>
                <p style="margin: 10px 0 0 0; font-size: 18px;"><strong>Administrator:</strong> ' . htmlspecialchars($admin_name) . '</p>
                <p style="margin: 10px 0 0 0; font-size: 18px;"><strong>Summary:</strong> ' . count($low_stock_specs) . ' Low Stock, ' . count($out_of_stock_specs) . ' Out of Stock</p>
            </div>';
    
    // Out of Stock Specifications
    if (!empty($out_of_stock_specs)) {
        $html .= '<div class="section">
                <h2 style="color: #dc3545; margin-bottom: 20px;">🚨 OUT OF STOCK SPECIFICATIONS (' . count($out_of_stock_specs) . ')</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Specification</th>
                            <th>Code</th>
                            <th>Current Stock</th>
                            <th>Min Level</th>
                            <th>Selling Price</th>
                        </tr>
                    </thead>
                    <tbody>';
        
        foreach ($out_of_stock_specs as $spec) {
            $html .= '<tr>
                        <td><strong>' . htmlspecialchars($spec['product_name']) . '</strong></td>
                        <td><span style="background: #dc3545; color: white; padding: 3px 8px; border-radius: 4px; font-size: 12px;">' . htmlspecialchars($spec['specification_name']) . '</span></td>
                        <td>' . htmlspecialchars($spec['product_code']) . '</td>
                        <td style="color: #dc3545; font-weight: bold;">0 ' . htmlspecialchars($spec['unit']) . '</td>
                        <td>' . $spec['min_stock_level'] . ' ' . htmlspecialchars($spec['unit']) . '</td>
                        <td>₱' . number_format($spec['selling_price'], 2) . '</td>
                    </tr>';
        }
        
        $html .= '</tbody></table></div>';
    }
    
    // Low Stock Specifications
    if (!empty($low_stock_specs)) {
        $html .= '<div class="section">
                <h2 style="color: #ffc107; margin-bottom: 20px;">⚠️ LOW STOCK SPECIFICATIONS (' . count($low_stock_specs) . ')</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Specification</th>
                            <th>Code</th>
                            <th>Current Stock</th>
                            <th>Min Level</th>
                            <th>Selling Price</th>
                        </tr>
                    </thead>
                    <tbody>';
        
        foreach ($low_stock_specs as $spec) {
            $html .= '<tr>
                        <td><strong>' . htmlspecialchars($spec['product_name']) . '</strong></td>
                        <td><span style="background: #ffc107; color: #212529; padding: 3px 8px; border-radius: 4px; font-size: 12px;">' . htmlspecialchars($spec['specification_name']) . '</span></td>
                        <td>' . htmlspecialchars($spec['product_code']) . '</td>
                        <td style="color: #ffc107; font-weight: bold;">' . $spec['current_stock'] . ' ' . htmlspecialchars($spec['unit']) . '</td>
                        <td>' . $spec['min_stock_level'] . ' ' . htmlspecialchars($spec['unit']) . '</td>
                        <td>₱' . number_format($spec['selling_price'], 2) . '</td>
                    </tr>';
        }
        
        $html .= '</tbody></table></div>';
    }
    
    $html .= '<div style="background: #d4edda; border: 2px solid #28a745; border-radius: 8px; padding: 20px; margin: 25px 0;">
                <h3 style="margin: 0 0 15px 0; color: #28a745;">⚡ Recommended Actions:</h3>
                <ul style="margin: 0; padding-left: 20px; font-size: 16px;">
                    <li><strong>Review supplier contacts</strong> for affected products</li>
                    <li><strong>Check reorder points</strong> for each specification</li>
                    <li><strong>Notify sales team</strong> about stock limitations</li>
                    <li><strong>Consider promoting</strong> in-stock specifications</li>
                    <li><strong>Update customers</strong> about availability</li>
                </ul>
            </div>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="' . BASE_URL . 'dashboard.php" class="button">🚀 VIEW DASHBOARD NOW</a>
            </div>
        </div>
    </div>
</body>
</html>';
    
    return $html;
}

// Test email function - UPDATED for specifications
function sendTestEmail() {
    if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
        throw new Exception('PHPMailer not available. Please install PHPMailer first.');
    }
    
    try {
        $admin_email = EmailConfig::getAdminEmail();
        $admin_name = EmailConfig::getAdminName();
        
        $mail = new PHPMailer(true);
        
        $mail->isSMTP();
        $mail->Host       = EmailConfig::SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = EmailConfig::SMTP_USERNAME;
        $mail->Password   = EmailConfig::SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = EmailConfig::SMTP_PORT;
        
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );
        
        $mail->setFrom(EmailConfig::FROM_EMAIL, EmailConfig::FROM_NAME);
        $mail->addAddress($admin_email, $admin_name);
        
        $mail->isHTML(true);
        $mail->Subject = '✅ Test Email - MB Torres Hardware System (Specifications Enabled)';
        $mail->Body = '
        <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; background: #f8f9fa;">
            <div style="background: #28a745; color: white; padding: 30px 20px; text-align: center; border-radius: 8px 8px 0 0;">
                <h1 style="margin: 0; font-size: 28px;">✅ Email Test Successful!</h1>
                <p style="margin: 10px 0 0 0; font-size: 16px;">MB Torres Hardware System - Specifications Enabled</p>
            </div>
            <div style="background: white; padding: 30px; border-radius: 0 0 8px 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <h2 style="color: #28a745;">🎉 Email System Working!</h2>
                <p>Your email notification system is properly configured and working with the new product specifications system.</p>
                <div style="background: #e7f3ff; border: 2px solid #007bff; border-radius: 8px; padding: 20px; margin: 20px 0;">
                    <p style="margin: 0;"><strong>Email Configuration:</strong></p>
                    <p><strong>To:</strong> ' . htmlspecialchars($admin_email) . '</p>
                    <p><strong>From:</strong> ' . htmlspecialchars(EmailConfig::FROM_EMAIL) . '</p>
                    <p style="margin: 0;"><strong>Date:</strong> ' . date('F j, Y g:i A') . '</p>
                </div>
                <div style="background: #d4edda; border: 2px solid #28a745; border-radius: 8px; padding: 20px; margin: 20px 0;">
                    <p style="margin: 0; color: #155724;"><strong>✅ NEW: Specification-based stock alerts enabled!</strong></p>
                    <p style="margin: 10px 0 0 0; color: #155724;">Alerts will be sent when individual product specifications reach low stock or go out of stock.</p>
                </div>
                <div style="background: #fff3cd; border: 2px solid #ffc107; border-radius: 8px; padding: 20px; margin: 20px 0;">
                    <p style="margin: 0; color: #856404;"><strong>📋 What\'s New:</strong></p>
                    <ul style="color: #856404; margin: 10px 0 0 0;">
                        <li>Product specifications with individual stock tracking</li>
                        <li>Specification-specific email alerts</li>
                        <li>Enhanced inventory reporting</li>
                        <li>Improved sales process with variant selection</li>
                    </ul>
                </div>
            </div>
        </div>';
        
        $mail->send();
        
        logActivity('test_email', "Test email sent successfully to: $admin_email (Specifications System)");
        
        return true;
        
    } catch (Exception $e) {
        error_log("Test email failed: " . $e->getMessage());
        throw new Exception("Test email failed: " . $e->getMessage());
    }
}

// LEGACY FUNCTION: Keep for manual testing but updated for specifications
function sendStockNotifications($low_stock_count, $out_of_stock_count) {
    // This function is now just a wrapper for the new bulk notification system
    error_log("Legacy sendStockNotifications called - redirecting to specification-based system");
    return sendBulkStockNotifications();
}
?>