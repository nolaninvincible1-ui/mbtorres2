<?php
require_once 'config.php';
require_once 'includes/header.php';

// Check permissions
if (!canDelete()) {
    $_SESSION['error'] = 'Access denied. You do not have permission to delete products.';
    redirect('products.php');
}

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$product_id) {
    $_SESSION['error'] = 'Invalid product ID';
    redirect('products.php');
}

// Get product details
$db = new Database();
$db->query('SELECT * FROM products WHERE product_id = :product_id');
$db->bind(':product_id', $product_id);
$product = $db->single();

if (!$product) {
    $_SESSION['error'] = 'Product not found';
    redirect('products.php');
}

// Handle delete confirmation
if (isset($_POST['confirm_delete'])) {
    try {
        // Check if product has sales
        $db->query('SELECT COUNT(*) as count FROM sale_items WHERE product_id = :product_id');
        $db->bind(':product_id', $product_id);
        $sales_result = $db->single();
        
        if ($sales_result['count'] > 0) {
            // If product has sales, just mark as inactive
            $db->query('UPDATE products SET status = "inactive" WHERE product_id = :product_id');
            $db->bind(':product_id', $product_id);
            $db->execute();
            
            logActivity('delete', "Product marked as inactive: " . $product['product_name'] . " (has sales history)", 'products', $product_id, $product, null);
            
            $_SESSION['success'] = 'Product marked as inactive (has sales history)';
        } else {
            // No sales history - safe to delete completely
            
            // Delete stock movements first
            $db->query('DELETE FROM stock_movements WHERE product_id = :product_id');
            $db->bind(':product_id', $product_id);
            $db->execute();
            
            // Delete price history
            $db->query('DELETE FROM price_history WHERE product_id = :product_id');
            $db->bind(':product_id', $product_id);
            $db->execute();
            
            // Delete the product
            $db->query('DELETE FROM products WHERE product_id = :product_id');
            $db->bind(':product_id', $product_id);
            $db->execute();
            
            logActivity('delete', "Permanently deleted product: " . $product['product_name'], 'products', $product_id, $product, null);
            
            $_SESSION['success'] = 'Product permanently deleted from database!';
        }
        
        redirect('products.php');
        
    } catch (Exception $e) {
        $_SESSION['error'] = 'Failed to delete product: ' . $e->getMessage();
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-trash text-danger"></i> Delete Product</h2>
    <a href="products.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Products
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Confirm Product Deletion</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <h6><i class="fas fa-exclamation-triangle"></i> Warning!</h6>
                    <p>You are about to delete the following product:</p>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Product Name:</th>
                                <td><?php echo htmlspecialchars($product['product_name']); ?></td>
                            </tr>
                            <tr>
                                <th>Product Code:</th>
                                <td><?php echo htmlspecialchars($product['product_code']); ?></td>
                            </tr>
                            <tr>
                                <th>Current Stock:</th>
                                <td><?php echo $product['current_stock']; ?> <?php echo $product['unit']; ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Cost Price:</th>
                                <td><?php echo formatCurrency($product['cost_price']); ?></td>
                            </tr>
                            <tr>
                                <th>Selling Price:</th>
                                <td><?php echo formatCurrency($product['selling_price']); ?></td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    <span class="badge bg-<?php echo $product['status'] == 'active' ? 'success' : 'secondary'; ?>">
                                        <?php echo ucfirst($product['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="alert alert-info">
                    <h6><i class="fas fa-info-circle"></i> What happens when you delete:</h6>
                    <ul class="mb-0">
                        <li>If this product has <strong>no sales history</strong>, it will be <strong>permanently deleted</strong> from the database</li>
                        <li>If this product has sales history, it will be marked as <strong>inactive</strong> to preserve data integrity</li>
                        <li>All related stock movements and price history will also be removed (if permanently deleted)</li>
                    </ul>
                </div>
                
                <form method="POST">
                    <div class="d-flex gap-3 justify-content-end">
                        <a href="products.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <button type="submit" name="confirm_delete" class="btn btn-danger" 
                                onclick="return confirm('Are you absolutely sure you want to delete this product? This action may be irreversible.')">
                            <i class="fas fa-trash"></i> Yes, Delete Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>