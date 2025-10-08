<?php
// This script is intended to be run as a daily cron job.
// Example cron job command:
// 0 1 * * * /usr/bin/php /path/to/your/project/check_expirations.php

require_once 'config.php';

echo "Cron Job: Checking for expiring products...\n";

try {
    $db = new Database();

    // --- Get settings for admin email and expiration threshold ---
    $db->query("SELECT admin_email, expiration_threshold_days FROM settings LIMIT 1");
    $settings = $db->single();

    if (!$settings || empty($settings['admin_email'])) {
        echo "Error: Admin email is not configured in settings. Aborting.\n";
        exit;
    }

    $admin_email = $settings['admin_email'];
    $threshold_days = isset($settings['expiration_threshold_days']) ? (int)$settings['expiration_threshold_days'] : 30;

    $threshold_date = date('Y-m-d', strtotime("+$threshold_days days"));
    $today_date = date('Y-m-d');

    // --- Find expired and expiring batches ---
    $db->query("
        SELECT
            p.product_name,
            ps.specification_name,
            pb.batch_no,
            pb.quantity_remaining,
            pb.expiration_date,
            DATEDIFF(pb.expiration_date, CURDATE()) as days_left
        FROM product_batches pb
        JOIN product_specifications ps ON pb.spec_id = ps.spec_id
        JOIN products p ON ps.product_id = p.product_id
        WHERE pb.quantity_remaining > 0
          AND pb.expiration_date IS NOT NULL
          AND pb.expiration_date <= :threshold_date
        ORDER BY pb.expiration_date ASC
    ");
    $db->bind(':threshold_date', $threshold_date);
    $expiring_batches = $db->resultset();

    if (empty($expiring_batches)) {
        echo "No expiring or expired products found within the {$threshold_days}-day threshold.\n";
        exit;
    }

    // --- Separate into expired and expiring soon ---
    $expired = [];
    $expiring_soon = [];

    foreach ($expiring_batches as $batch) {
        if ($batch['days_left'] < 0) {
            $expired[] = $batch;
        } else {
            $expiring_soon[] = $batch;
        }
    }

    // --- Compose Email ---
    $subject = "Inventory Expiration Alert - " . date('Y-m-d');
    $message = "<html><head><title>{$subject}</title>";
    $message .= "<style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { border: 1px solid #ddd; padding: 20px; max-width: 800px; margin: 20px auto; border-radius: 5px; }
        h2 { color: #d9534f; } h3 { color: #f0ad4e; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .expired-row { background-color: #f2dede; }
        .expiring-row { background-color: #fcf8e3; }
    </style>";
    $message .= "</head><body>";
    $message .= "<div class='container'>";
    $message .= "<h1>Inventory Expiration Report</h1>";
    $message .= "<p>This is an automated report for products that have expired or are expiring soon.</p>";

    if (!empty($expired)) {
        $message .= "<h2>Expired Products</h2>";
        $message .= "<table><tr><th>Product</th><th>Specification</th><th>Batch #</th><th>Qty Left</th><th>Expired On</th></tr>";
        foreach ($expired as $batch) {
            $message .= "<tr class='expired-row'>
                <td>" . htmlspecialchars($batch['product_name']) . "</td>
                <td>" . htmlspecialchars($batch['specification_name']) . "</td>
                <td>" . $batch['batch_no'] . "</td>
                <td>" . $batch['quantity_remaining'] . "</td>
                <td>" . $batch['expiration_date'] . "</td>
            </tr>";
        }
        $message .= "</table>";
    }

    if (!empty($expiring_soon)) {
        $message .= "<h3>Products Expiring Soon (within {$threshold_days} days)</h3>";
        $message .= "<table><tr><th>Product</th><th>Specification</th><th>Batch #</th><th>Qty Left</th><th>Expires On</th><th>Days Left</th></tr>";
        foreach ($expiring_soon as $batch) {
            $message .= "<tr class='expiring-row'>
                <td>" . htmlspecialchars($batch['product_name']) . "</td>
                <td>" . htmlspecialchars($batch['specification_name']) . "</td>
                <td>" . $batch['batch_no'] . "</td>
                <td>" . $batch['quantity_remaining'] . "</td>
                <td>" . $batch['expiration_date'] . "</td>
                <td>" . $batch['days_left'] . "</td>
            </tr>";
        }
        $message .= "</table>";
    }

    $message .= "<p>Please review these items in the inventory system and take appropriate action.</p>";
    $message .= "</div></body></html>";

    // --- Send Email ---
    $domain = parse_url(BASE_URL, PHP_URL_HOST) ?: 'localhost';
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= 'From: <no-reply@' . $domain . '>' . "\r\n";

    if (mail($admin_email, $subject, $message, $headers)) {
        echo "Expiration alert email sent successfully to {$admin_email}.\n";
        echo "Expired items found: " . count($expired) . "\n";
        echo "Expiring soon items found: " . count($expiring_soon) . "\n";
        // Optional: Log to activity log
        logActivity('cron_job', 'Expiration check cron job run. Found ' . count($expired) . ' expired and ' . count($expiring_soon) . ' expiring items.', 'cron', null);
    } else {
        echo "Error: Failed to send expiration alert email.\n";
    }

} catch (Exception $e) {
    echo "An error occurred: " . $e->getMessage() . "\n";
}

?>