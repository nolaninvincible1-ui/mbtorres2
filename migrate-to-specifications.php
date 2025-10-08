<?php
require_once 'config.php';

// Check if user is admin
if (!isLoggedIn() || !hasPermission('admin')) {
    die('Access denied. Admin privileges required.');
}

echo "<h2>Migration Script: Convert Products to Specifications System</h2>";

try {
    $db = new Database();
    
    // Get all existing products that don't have specifications yet
    $db->query('
        SELECT p.* 
        FROM products p 
        LEFT JOIN product_specifications ps ON p.product_id = ps.product_id 
        WHERE ps.product_id IS NULL 
        AND p.cost_price IS NOT NULL 
        AND p.selling_price IS NOT NULL
    ');
    $products_to_migrate = $db->resultset();
    
    echo "<p>Found " . count($products_to_migrate) . " products to migrate...</p>";
    
    foreach ($products_to_migrate as $product) {
        echo "<p>Migrating: " . $product['product_name'] . " (" . $product['product_code'] . ")...</p>";
        
        // Create default specification for this product
        $db->query('
            INSERT INTO product_specifications (product_id, specification_name, cost_price, selling_price, current_stock, min_stock_level, unit) 
            VALUES (:product_id, :specification_name, :cost_price, :selling_price, :current_stock, :min_stock_level, :unit)
        ');
        $db->bind(':product_id', $product['product_id']);
        $db->bind(':specification_name', 'Default');
        $db->bind(':cost_price', $product['cost_price']);
        $db->bind(':selling_price', $product['selling_price']);
        $db->bind(':current_stock', $product['current_stock'] ?: 0);
        $db->bind(':min_stock_level', $product['min_stock_level'] ?: 5);
        $db->bind(':unit', $product['unit'] ?: 'pcs');
        $db->execute();
        
        $spec_id = $db->lastInsertId();
        
        // Update existing sale_items that don't have spec_id
        $db->query('UPDATE sale_items SET spec_id = :spec_id WHERE product_id = :product_id AND spec_id IS NULL');
        $db->bind(':spec_id', $spec_id);
        $db->bind(':product_id', $product['product_id']);
        $db->execute();
        
        // Update existing stock_movements that don't have spec_id
        $db->query('UPDATE stock_movements SET spec_id = :spec_id WHERE product_id = :product_id AND spec_id IS NULL');
        $db->bind(':spec_id', $spec_id);
        $db->bind(':product_id', $product['product_id']);
        $db->execute();
        
        echo "<p style='color: green;'>✓ Successfully migrated: " . $product['product_name'] . "</p>";
    }
    
    echo "<h3 style='color: green;'>Migration Complete!</h3>";
    echo "<p><a href='products.php'>Go to Products</a> | <a href='dashboard.php'>Go to Dashboard</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>