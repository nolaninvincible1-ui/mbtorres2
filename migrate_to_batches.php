<?php
require_once 'config.php';

echo "Starting data migration to the new batch system...\n";

try {
    $db = new Database();
    $db->beginTransaction();

    // Get all specifications with stock in the old system
    $db->query('SELECT * FROM product_specifications WHERE current_stock > 0');
    $specs_to_migrate = $db->resultset();

    if (empty($specs_to_migrate)) {
        echo "No products with stock to migrate. The database is already up to date or empty.\n";
        $db->commit();
        exit;
    }

    echo "Found " . count($specs_to_migrate) . " product specifications to migrate.\n";

    $migrated_count = 0;

    foreach ($specs_to_migrate as $spec) {
        $spec_id = $spec['spec_id'];
        $current_stock = $spec['current_stock'];
        $cost_price = $spec['cost_price'];

        // Use the specification's creation date as a default purchase date
        $purchase_date = date('Y-m-d', strtotime($spec['created_at']));

        // Check if a batch already exists for this spec to prevent duplicate migrations
        $db->query('SELECT COUNT(*) as count FROM product_batches WHERE spec_id = :spec_id');
        $db->bind(':spec_id', $spec_id);
        $batch_exists = $db->single()['count'] > 0;

        if ($batch_exists) {
            echo "Skipping spec #{$spec_id} because batches already exist.\n";
            continue;
        }

        // Create a new batch record
        echo "Migrating spec #{$spec_id} ('{$spec['specification_name']}') with stock: {$current_stock}\n";

        $db->query('
            INSERT INTO product_batches (spec_id, batch_no, quantity_received, quantity_remaining, unit_cost, purchase_date, created_by)
            VALUES (:spec_id, 1, :quantity, :quantity, :unit_cost, :purchase_date, 1)
        ');
        $db->bind(':spec_id', $spec_id);
        $db->bind(':quantity', $current_stock);
        $db->bind(':unit_cost', $cost_price);
        $db->bind(':purchase_date', $purchase_date);
        $db->execute();

        $batch_id = $db->lastInsertId();

        // Create a stock movement record for traceability
        $db->query('
            INSERT INTO stock_movements (product_id, spec_id, batch_id, movement_type, quantity, reason, user_id)
            VALUES (:product_id, :spec_id, :batch_id, "in", :quantity, "Migrated from old system", 1)
        ');
        $db->bind(':product_id', $spec['product_id']);
        $db->bind(':spec_id', $spec_id);
        $db->bind(':batch_id', $batch_id);
        $db->bind(':quantity', $current_stock);
        $db->execute();

        $migrated_count++;
    }

    $db->commit();

    echo "\n----------------------------------------\n";
    echo "Migration complete!\n";
    echo "Successfully migrated {$migrated_count} specifications to the new batch system.\n";
    echo "----------------------------------------\n";

} catch (Exception $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    echo "An error occurred during migration: " . $e->getMessage() . "\n";
    echo "The migration was rolled back. Your database is in its original state.\n";
}
?>