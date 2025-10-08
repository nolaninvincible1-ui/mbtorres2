<?php
require_once 'config.php';
require_once 'includes/header.php';

// Get product ID
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$product_id) {
    $_SESSION['error'] = 'Invalid product ID';
    redirect('products.php');
}

// Get product details
$db = new Database();
$db->query('
    SELECT p.*, c.category_name, s.supplier_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.category_id
    LEFT JOIN suppliers s ON p.supplier_id = s.supplier_id
    WHERE p.product_id = :product_id
');
$db->bind(':product_id', $product_id);
$product = $db->single();

if (!$product) {
    $_SESSION['error'] = 'Product not found';
    redirect('products.php');
}

// Get product specifications
$db->query('SELECT * FROM product_specifications WHERE product_id = :product_id AND status = "active" ORDER BY specification_name');
$db->bind(':product_id', $product_id);
$specifications = $db->resultset();

// Get all batches for all specifications of this product
$db->query('
    SELECT pb.*
    FROM product_batches pb
    JOIN product_specifications ps ON pb.spec_id = ps.spec_id
    WHERE ps.product_id = :product_id
    ORDER BY ps.spec_id, pb.purchase_date ASC
');
$db->bind(':product_id', $product_id);
$all_batches_raw = $db->resultset();

// Group batches by spec_id
$batches_by_spec = [];
foreach ($all_batches_raw as $batch) {
    $batches_by_spec[$batch['spec_id']][] = $batch;
}

// Get recent stock movements
$db->query('
    SELECT sm.*, ps.specification_name, u.full_name
    FROM stock_movements sm
    JOIN users u ON sm.user_id = u.user_id
    LEFT JOIN product_specifications ps ON sm.spec_id = ps.spec_id
    WHERE sm.product_id = :product_id
    ORDER BY sm.movement_date DESC
    LIMIT 20
');
$db->bind(':product_id', $product_id);
$movements = $db->resultset();

// Get tax rate from settings
$tax_rate = getSystemSetting('tax_rate', 12.0);

// Calculate totals from batches
$total_stock = 0;
$total_inventory_value = 0;
$total_potential_revenue = 0;
$low_stock_count = 0;
$out_of_stock_count = 0;

foreach ($specifications as $spec) {
    $spec_stock = 0;
    if (isset($batches_by_spec[$spec['spec_id']])) {
        foreach ($batches_by_spec[$spec['spec_id']] as $batch) {
            $spec_stock += $batch['quantity_remaining'];
            $total_inventory_value += ($batch['quantity_remaining'] * $batch['unit_cost']);
        }
    }

    $total_stock += $spec_stock;
    $total_potential_revenue += ($spec_stock * $spec['selling_price']);

    if ($spec_stock == 0) {
        $out_of_stock_count++;
    } elseif ($spec_stock <= $spec['min_stock_level']) {
        $low_stock_count++;
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-box"></i> Product Details</h2>
    <div>
        <a href="products.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Products
        </a>
        <?php if (hasPermission('manager')): ?>
        <a href="products-edit.php?id=<?php echo $product_id; ?>" class="btn btn-primary">
            <i class="fas fa-edit"></i> Edit Product
        </a>
        <?php endif; ?>
    </div>
</div>

<div class="row">
    <!-- Product Information -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Product Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td width="40%"><strong>Product Code:</strong></td>
                        <td><?php echo $product['product_code']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Product Name:</strong></td>
                        <td><?php echo $product['product_name']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Description:</strong></td>
                        <td><?php echo $product['description'] ? $product['description'] : 'No description'; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Category:</strong></td>
                        <td><?php echo $product['category_name'] ? $product['category_name'] : 'Uncategorized'; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Supplier:</strong></td>
                        <td><?php echo $product['supplier_name'] ? $product['supplier_name'] : 'No supplier'; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Total Specifications:</strong></td>
                        <td><span class="badge bg-info"><?php echo count($specifications); ?> variants</span></td>
                    </tr>
                    <tr>
                        <td><strong>Status:</strong></td>
                        <td>
                            <span class="badge bg-<?php echo $product['status'] == 'active' ? 'success' : 'secondary'; ?>">
                                <?php echo ucfirst($product['status']); ?>
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Stock Summary -->
        <div class="card mt-3">
            <div class="card-header bg-gradient-primary text-white">
                <h5 class="mb-0"><i class="fas fa-warehouse"></i> Stock Summary</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Total Stock:</strong></td>
                                <td class="text-primary fw-bold"><?php echo $total_stock; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Low Stock Specs:</strong></td>
                                <td>
                                    <span class="badge bg-warning"><?php echo $low_stock_count; ?></span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Out of Stock Specs:</strong></td>
                                <td>
                                    <span class="badge bg-danger"><?php echo $out_of_stock_count; ?></span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Inventory Value (Cost):</strong></td>
                                <td class="text-info fw-bold"><?php echo formatCurrency($total_inventory_value); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Potential Revenue (Sell):</strong></td>
                                <td class="text-success fw-bold"><?php echo formatCurrency($total_potential_revenue); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Potential Profit:</strong></td>
                                <td class="text-warning fw-bold"><?php echo formatCurrency($total_potential_revenue - $total_inventory_value); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-bolt"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="stock-movement.php?product_id=<?php echo $product_id; ?>" class="btn btn-info">
                        <i class="fas fa-exchange-alt"></i> Add Stock Movement
                    </a>
                    <a href="sales-new.php?product_id=<?php echo $product_id; ?>" class="btn btn-success">
                        <i class="fas fa-shopping-cart"></i> Add to Sale
                    </a>
                    <?php if (hasPermission('manager')): ?>
                    <a href="products-edit.php?id=<?php echo $product_id; ?>" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit Product
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Product Specifications Details with Batches -->
<?php if (!empty($specifications)): ?>
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-cog"></i> Product Specifications & Batches</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Specification</th>
                        <th>Cost Price</th>
                        <th>Selling Price</th>
                        <th>Profit Margin</th>
                        <th>Current Stock</th>
                        <th>Min Level</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($specifications as $spec): ?>
                    <?php
                        $spec_batches = isset($batches_by_spec[$spec['spec_id']]) ? $batches_by_spec[$spec['spec_id']] : [];
                        $spec_stock = 0;
                        foreach ($spec_batches as $batch) {
                            $spec_stock += $batch['quantity_remaining'];
                        }

                        $profit_margin = 0;
                        if ($spec['cost_price'] > 0) {
                            $profit_margin = (($spec['selling_price'] - $spec['cost_price']) / $spec['cost_price']) * 100;
                        }

                        $stock_class = 'success';
                        $stock_status = 'In Stock';
                        if ($spec_stock == 0) {
                            $stock_class = 'danger';
                            $stock_status = 'Out of Stock';
                        } elseif ($spec_stock <= $spec['min_stock_level']) {
                            $stock_class = 'warning';
                            $stock_status = 'Low Stock';
                        }
                    ?>
                    <tr class="spec-row" data-bs-toggle="collapse" data-bs-target="#batches-for-spec-<?php echo $spec['spec_id']; ?>" aria-expanded="false" aria-controls="batches-for-spec-<?php echo $spec['spec_id']; ?>">
                        <td><strong><?php echo htmlspecialchars($spec['specification_name']); ?></strong></td>
                        <td><?php echo formatCurrency($spec['cost_price']); ?></td>
                        <td><?php echo formatCurrency($spec['selling_price']); ?></td>
                        <td><span class="badge bg-<?php echo $profit_margin > 50 ? 'success' : ($profit_margin > 20 ? 'warning' : 'danger'); ?>"><?php echo number_format($profit_margin, 1); ?>%</span></td>
                        <td><span class="badge bg-<?php echo $stock_class; ?> fs-6"><?php echo $spec_stock; ?> <?php echo $spec['unit']; ?></span></td>
                        <td><?php echo $spec['min_stock_level']; ?> <?php echo $spec['unit']; ?></td>
                        <td><span class="badge bg-<?php echo $stock_class; ?>"><?php echo $stock_status; ?></span></td>
                        <td><i class="fas fa-chevron-down"></i></td>
                    </tr>
                    <tr>
                        <td colspan="8" class="p-0" style="border:0;">
                            <div id="batches-for-spec-<?php echo $spec['spec_id']; ?>" class="collapse">
                                <div class="batch-details-container p-3">
                                    <h6 class="text-primary"><i class="fas fa-boxes"></i> Batches for <?php echo htmlspecialchars($spec['specification_name']); ?></h6>
                                    <?php if (!empty($spec_batches)): ?>
                                    <table class="table table-sm table-bordered">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Batch #</th>
                                                <th>Qty Remaining</th>
                                                <th>Unit Cost</th>
                                                <th>Purchase Date</th>
                                                <th>Expiration Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($spec_batches as $batch): ?>
                                            <tr class="<?php echo ($batch['expiration_date'] && $batch['expiration_date'] < date('Y-m-d')) ? 'table-danger' : ''; ?>">
                                                <td><?php echo $batch['batch_no']; ?></td>
                                                <td><?php echo $batch['quantity_remaining']; ?></td>
                                                <td><?php echo formatCurrency($batch['unit_cost']); ?></td>
                                                <td><?php echo formatDate($batch['purchase_date']); ?></td>
                                                <td><?php echo $batch['expiration_date'] ? formatDate($batch['expiration_date']) : 'N/A'; ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                    <?php else: ?>
                                    <p class="text-center text-muted">No batches with stock found for this specification.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php else: ?>
<div class="card mt-4">
    <div class="card-body text-center">
        <i class="fas fa-cog fa-3x text-muted mb-3"></i>
        <h5 class="text-muted">No Specifications Found</h5>
        <p class="text-muted">This product doesn't have any specifications yet.</p>
        <?php if (hasPermission('manager')): ?>
        <a href="products-edit.php?id=<?php echo $product_id; ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Specifications
        </a>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<!-- Stock Movement History -->
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-history"></i> Recent Stock Movements</h5>
    </div>
    <div class="card-body">
        <?php if (empty($movements)): ?>
            <div class="text-center text-muted py-4">
                <i class="fas fa-exchange-alt fa-3x mb-3"></i>
                <p>No stock movements recorded for this product</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Specification</th>
                            <th>Type</th>
                            <th>Quantity</th>
                            <th>Reference</th>
                            <th>Reason</th>
                            <th>User</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($movements as $movement): ?>
                        <tr>
                            <td><?php echo formatDateTime($movement['movement_date']); ?></td>
                            <td>
                                <?php if ($movement['specification_name']): ?>
                                    <span class="badge bg-info"><?php echo $movement['specification_name']; ?></span>
                                <?php else: ?>
                                    <span class="text-muted">General</span>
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
                            <td><?php echo $movement['quantity']; ?></td>
                            <td><?php echo $movement['reference_number'] ? $movement['reference_number'] : '-'; ?></td>
                            <td><?php echo $movement['reason']; ?></td>
                            <td><?php echo $movement['full_name']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
}
.spec-row {
    cursor: pointer;
}
.spec-row .fa-chevron-down {
    transition: transform 0.3s ease;
}
.spec-row[aria-expanded="true"] .fa-chevron-down {
    transform: rotate(180deg);
}
.batch-details-container {
    background-color: #f8f9fa;
}
</style>