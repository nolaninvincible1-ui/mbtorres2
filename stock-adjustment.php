<?php
require_once 'config.php';
require_once 'includes/header.php';

// Check permissions - Staff cannot adjust stock
if (!canAdjustStock()) {
    $_SESSION['error'] = 'Access denied. You do not have permission to adjust stock.';
    redirect('dashboard.php');
}

// Handle stock adjustment
if ($_POST && isset($_POST['adjust_stock'])) {
    $product_id = $_POST['product_id'];
    $adjustment_type = $_POST['adjustment_type'];
    $quantity = (int)$_POST['quantity'];
    $reason = trim($_POST['reason']);
    $reference_number = trim($_POST['reference_number']);
    
    $errors = array();
    
    if (empty($product_id)) $errors[] = 'Please select a product';
    if (empty($adjustment_type)) $errors[] = 'Please select adjustment type';
    if (!is_numeric($quantity) || $quantity <= 0) $errors[] = 'Valid quantity is required';
    if (empty($reason)) $errors[] = 'Reason is required';
    
    // Get current stock and product info
    if (empty($errors)) {
        $db = new Database();
        $db->query('SELECT current_stock, product_name FROM products WHERE product_id = :product_id');
        $db->bind(':product_id', $product_id);
        $product = $db->single();
        
        if (!$product) {
            $errors[] = 'Product not found';
        } else {
            $current_stock = $product['current_stock'];
            
            // Calculate new stock
            if ($adjustment_type == 'increase') {
                $new_stock = $current_stock + $quantity;
                $movement_type = 'in';
            } else {
                $new_stock = $current_stock - $quantity;
                $movement_type = 'out';
                
                if ($new_stock < 0) {
                    $errors[] = 'Adjustment would result in negative stock';
                }
            }
        }
    }
    
    if (empty($errors)) {
        try {
            // Update product stock
            $db->query('UPDATE products SET current_stock = :new_stock WHERE product_id = :product_id');
            $db->bind(':new_stock', $new_stock);
            $db->bind(':product_id', $product_id);
            $db->execute();
            
            // Record stock movement
            $db->query('
                INSERT INTO stock_movements (product_id, movement_type, quantity, reference_number, reason, user_id) 
                VALUES (:product_id, :movement_type, :quantity, :reference_number, :reason, :user_id)
            ');
            $db->bind(':product_id', $product_id);
            $db->bind(':movement_type', $movement_type);
            $db->bind(':quantity', $quantity);
            $db->bind(':reference_number', $reference_number);
            $db->bind(':reason', 'Stock Adjustment: ' . $reason);
            $db->bind(':user_id', $_SESSION['user_id']);
            $db->execute();
            
            // Log the activity
            logActivity('stock_adjustment', "Stock adjustment for " . $product['product_name'] . ": " . ucfirst($adjustment_type) . " by $quantity", 'stock_movements', null,
                array(
                    'old_stock' => $current_stock,
                    'product_name' => $product['product_name']
                ),
                array(
                    'new_stock' => $new_stock,
                    'adjustment_type' => $adjustment_type,
                    'quantity' => $quantity,
                    'reason' => $reason
                )
            );
            
            $_SESSION['success'] = 'Stock adjustment completed successfully!';
            redirect('stock-adjustment.php');
            
        } catch (Exception $e) {
            $errors[] = 'Failed to adjust stock: ' . $e->getMessage();
        }
    }
}

// Get products
$db = new Database();
$db->query('SELECT product_id, product_code, product_name, current_stock, unit FROM products WHERE status = "active" ORDER BY product_name');
$products = $db->resultset();

// Get recent adjustments
$db->query('
    SELECT sm.*, p.product_name, p.product_code, u.full_name 
    FROM stock_movements sm
    JOIN products p ON sm.product_id = p.product_id
    JOIN users u ON sm.user_id = u.user_id
    WHERE sm.reason LIKE "Stock Adjustment:%"
    ORDER BY sm.movement_date DESC
    LIMIT 20
');
$recent_adjustments = $db->resultset();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-balance-scale"></i> Stock Adjustment</h2>
    <a href="stock-movement.php" class="btn btn-secondary">
        <i class="fas fa-exchange-alt"></i> View All Movements
    </a>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger">
    <i class="fas fa-exclamation-triangle"></i>
    <ul class="mb-0">
        <?php foreach ($errors as $error): ?>
            <li><?php echo $error; ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<?php if (isset($_SESSION['success'])): ?>
<div class="alert alert-success alert-dismissible fade show">
    <i class="fas fa-check"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row">
    <!-- Adjustment Form -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-edit"></i> Stock Adjustment Form</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Product *</label>
                        <select class="form-control" name="product_id" id="productSelect" required>
                            <option value="">Select Product</option>
                            <?php foreach ($products as $product): ?>
                                <option value="<?php echo $product['product_id']; ?>" 
                                        data-stock="<?php echo $product['current_stock']; ?>"
                                        data-unit="<?php echo $product['unit']; ?>">
                                    <?php echo $product['product_name']; ?> (<?php echo $product['product_code']; ?>) - Current: <?php echo $product['current_stock']; ?> <?php echo $product['unit']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Current Stock</label>
                        <input type="text" class="form-control" id="currentStock" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Adjustment Type *</label>
                        <select class="form-control" name="adjustment_type" required>
                            <option value="">Select Type</option>
                            <option value="increase">Increase Stock</option>
                            <option value="decrease">Decrease Stock</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Quantity *</label>
                        <input type="number" class="form-control" name="quantity" min="1" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Reference Number</label>
                        <input type="text" class="form-control" name="reference_number" placeholder="Memo #, Adjustment #, etc.">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Reason *</label>
                        <textarea class="form-control" name="reason" rows="3" required placeholder="Reason for stock adjustment"></textarea>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" name="adjust_stock" class="btn btn-warning">
                            <i class="fas fa-balance-scale"></i> Adjust Stock
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Recent Adjustments -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-history"></i> Recent Adjustments</h5>
            </div>
            <div class="card-body">
                <?php if (empty($recent_adjustments)): ?>
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-balance-scale fa-3x mb-3"></i>
                        <p>No stock adjustments recorded yet</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Type</th>
                                    <th>Qty</th>
                                    <th>Date</th>
                                    <th>User</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_adjustments as $adjustment): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo $adjustment['product_name']; ?></strong><br>
                                        <small class="text-muted"><?php echo $adjustment['product_code']; ?></small>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo $adjustment['movement_type'] == 'in' ? 'success' : 'danger'; ?>">
                                            <?php echo $adjustment['movement_type'] == 'in' ? 'Increase' : 'Decrease'; ?>
                                        </span>
                                    </td>
                                    <td><?php echo $adjustment['quantity']; ?></td>
                                    <td><?php echo formatDateTime($adjustment['movement_date']); ?></td>
                                    <td><?php echo $adjustment['full_name']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<script>
document.getElementById('productSelect').addEventListener('change', function() {
    var selectedOption = this.options[this.selectedIndex];
    var currentStock = selectedOption.getAttribute('data-stock');
    var unit = selectedOption.getAttribute('data-unit');
    
    if (currentStock && unit) {
        document.getElementById('currentStock').value = currentStock + ' ' + unit;
    } else {
        document.getElementById('currentStock').value = '';
    }
});
</script>