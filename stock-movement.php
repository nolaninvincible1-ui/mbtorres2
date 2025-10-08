<?php
require_once 'config.php';
require_once 'includes/header.php';

// Handle stock movement
if ($_POST) {
    $spec_id = $_POST['spec_id'];
    $movement_type = $_POST['movement_type'];
    $quantity = $_POST['quantity'];
    $reason = trim($_POST['reason']);
    $reference_number = trim($_POST['reference_number']);
    
    $errors = array();
    
    if (empty($spec_id)) $errors[] = 'Please select a product specification';
    if (empty($movement_type)) $errors[] = 'Please select movement type';
    if (!is_numeric($quantity) || $quantity <= 0) $errors[] = 'Valid quantity is required';
    if (empty($reason)) $errors[] = 'Reason is required';
    
    // Get current stock and product info before changes
    if (empty($errors)) {
        $db = new Database();
        $db->query('
            SELECT ps.current_stock, ps.specification_name, p.product_name, p.product_id
            FROM product_specifications ps
            JOIN products p ON ps.product_id = p.product_id
            WHERE ps.spec_id = :spec_id
        ');
        $db->bind(':spec_id', $spec_id);
        $spec_info = $db->single();
        $old_stock = $spec_info['current_stock'];
        
        // Check if we have enough stock for 'out' movement
        if ($movement_type == 'out' && $quantity > $old_stock) {
            $errors[] = 'Insufficient stock. Current stock: ' . $old_stock;
        }
    }
    
    if (empty($errors)) {
        try {
            // Insert stock movement
            $db->query('
                INSERT INTO stock_movements (product_id, spec_id, movement_type, quantity, reference_number, reason, user_id) 
                VALUES (:product_id, :spec_id, :movement_type, :quantity, :reference_number, :reason, :user_id)
            ');
            $db->bind(':product_id', $spec_info['product_id']);
            $db->bind(':spec_id', $spec_id);
            $db->bind(':movement_type', $movement_type);
            $db->bind(':quantity', $quantity);
            $db->bind(':reference_number', $reference_number);
            $db->bind(':reason', $reason);
            $db->bind(':user_id', $_SESSION['user_id']);
            $db->execute();
            
            // Update specification stock
            $stock_change = ($movement_type == 'in') ? $quantity : -$quantity;
            $new_stock = $old_stock + $stock_change;
            
            $db->query('UPDATE product_specifications SET current_stock = :new_stock WHERE spec_id = :spec_id');
            $db->bind(':new_stock', $new_stock);
            $db->bind(':spec_id', $spec_id);
            $db->execute();
            
            // Log activity
$movement_desc = 'Stock ' . $movement_type . ' for ' . $spec_info['product_name'] . ' - ' . $spec_info['specification_name'] . ': ' . $quantity . ' units - ' . $reason;
logActivity('stock_movement', $movement_desc, 'stock_movements', null, 
    array('old_stock' => $old_stock), 
    array('new_stock' => $new_stock)
);

// ADDED: Check and send email notification for specification stock change
if (file_exists('includes/email-notifications.php')) {
    require_once 'includes/email-notifications.php';
    checkAndNotifyStockChange($spec_id, $old_stock, $new_stock);
}

$_SESSION['success'] = 'Stock movement recorded successfully!';
redirect('stock-movement.php');
            
        } catch (Exception $e) {
            $errors[] = 'Failed to record stock movement: ' . $e->getMessage();
        }
    }
}

// Get products with specifications
$db = new Database();
$db->query('
    SELECT p.product_id, p.product_code, p.product_name, ps.spec_id, ps.specification_name, 
           ps.current_stock, ps.unit,
           CONCAT(p.product_name, " - ", ps.specification_name) as display_name
    FROM products p 
    INNER JOIN product_specifications ps ON p.product_id = ps.product_id
    WHERE p.status = "active" AND ps.status = "active"
    ORDER BY p.product_name, ps.specification_name
');
$products_with_specs = $db->resultset();

// Get recent stock movements
$db->query('
    SELECT sm.*, p.product_name, p.product_code, ps.specification_name, u.full_name 
    FROM stock_movements sm
    JOIN products p ON sm.product_id = p.product_id
    LEFT JOIN product_specifications ps ON sm.spec_id = ps.spec_id
    JOIN users u ON sm.user_id = u.user_id
    ORDER BY sm.movement_date DESC
    LIMIT 20
');
$recent_movements = $db->resultset();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-exchange-alt"></i> Stock Movement</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#stockMovementModal">
        <i class="fas fa-plus"></i> Record Movement
    </button>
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

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-history"></i> Recent Stock Movements</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="movementsTable" class="table table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Product</th>
                        <th>Specification</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Reference</th>
                        <th>Reason</th>
                        <th>User</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_movements as $movement): ?>
                    <tr>
                        <td><?php echo formatDateTime($movement['movement_date']); ?></td>
                        <td>
                            <strong><?php echo $movement['product_name']; ?></strong><br>
                            <small class="text-muted"><?php echo $movement['product_code']; ?></small>
                        </td>
                        <td>
                            <?php if ($movement['specification_name']): ?>
                                <span class="badge bg-info"><?php echo $movement['specification_name']; ?></span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($movement['movement_type'] == 'in'): ?>
                                <span class="badge bg-success">Stock In</span>
                            <?php elseif ($movement['movement_type'] == 'out'): ?>
                                <span class="badge bg-danger">Stock Out</span>
                            <?php else: ?>
                                <span class="badge bg-warning">Adjustment</span>
                            <?php endif; ?>
                        </td>
                        <td><strong><?php echo $movement['quantity']; ?></strong></td>
                        <td><?php echo $movement['reference_number'] ? $movement['reference_number'] : '-'; ?></td>
                        <td><?php echo $movement['reason']; ?></td>
                        <td><?php echo $movement['full_name']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Stock Movement Modal -->
<div class="modal fade" id="stockMovementModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-exchange-alt"></i> Record Stock Movement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Product Specification *</label>
                        <select class="form-control" name="spec_id" id="specSelect" required>
                            <option value="">Select Product Specification</option>
                            <?php foreach ($products_with_specs as $item): ?>
                                <option value="<?php echo $item['spec_id']; ?>" 
                                        data-stock="<?php echo $item['current_stock']; ?>"
                                        data-unit="<?php echo $item['unit']; ?>">
                                    <?php echo $item['display_name']; ?> (<?php echo $item['product_code']; ?>) - Current: <?php echo $item['current_stock']; ?> <?php echo $item['unit']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                   
                    
                    <div class="mb-3">
                        <label class="form-label">Movement Type *</label>
                        <select class="form-control" name="movement_type" required>
                            <option value="">Select Type</option>
                            <option value="in">Stock In</option>
                            <option value="out">Stock Out</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Quantity *</label>
                        <input type="number" class="form-control" name="quantity" min="1" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Reference Number</label>
                        <input type="text" class="form-control" name="reference_number" placeholder="PO #, DO #, etc.">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Reason *</label>
                        <textarea class="form-control" name="reason" rows="3" required placeholder="Reason for stock movement"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Record Movement
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof $ !== 'undefined') {
        $('#movementsTable').DataTable({
            responsive: true,
            pageLength: 25,
            order: 
        });
    }
});

document.getElementById('specSelect').addEventListener('change', function() {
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
</document>

<?php require_once 'includes/footer.php'; ?>