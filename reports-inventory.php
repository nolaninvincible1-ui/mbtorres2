<?php
require_once 'config.php';
require_once 'includes/header.php';

// Get filter parameters
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';
$stock_filter = isset($_GET['stock']) ? $_GET['stock'] : 'all';

// Build query based on filters
$where_conditions = array("p.status = 'active'", "ps.status = 'active'");
$params = array();

if (!empty($category_filter)) {
    $where_conditions[] = "p.category_id = :category_id";
    $params[':category_id'] = $category_filter;
}

switch ($stock_filter) {
    case 'low':
        $where_conditions[] = "ps.current_stock <= ps.min_stock_level AND ps.current_stock > 0";
        break;
    case 'out':
        $where_conditions[] = "ps.current_stock = 0";
        break;
    case 'good':
        $where_conditions[] = "ps.current_stock > ps.min_stock_level";
        break;
}

$where_clause = implode(' AND ', $where_conditions);

// Get inventory data with specifications
$db = new Database();
$db->query("
    SELECT p.*, c.category_name, s.supplier_name, ps.*,
           (ps.current_stock * ps.cost_price) as inventory_value,
           CASE 
               WHEN ps.current_stock = 0 THEN 'Out of Stock'
               WHEN ps.current_stock <= ps.min_stock_level THEN 'Low Stock'
               ELSE 'Good Stock'
           END as stock_status
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.category_id 
    LEFT JOIN suppliers s ON p.supplier_id = s.supplier_id 
    INNER JOIN product_specifications ps ON p.product_id = ps.product_id
    WHERE $where_clause
    ORDER BY p.product_name, ps.specification_name
");

foreach ($params as $key => $value) {
    $db->bind($key, $value);
}

$inventory_items = $db->resultset();

// Calculate summary statistics
$total_items = count($inventory_items);
$total_value = 0;
$low_stock_count = 0;
$out_of_stock_count = 0;

foreach ($inventory_items as $item) {
    $total_value += $item['inventory_value'];
    if ($item['stock_status'] == 'Low Stock') {
        $low_stock_count++;
    }
    if ($item['stock_status'] == 'Out of Stock') {
        $out_of_stock_count++;
    }
}

// Get categories for filter
$db->query('SELECT * FROM categories WHERE status = "active" ORDER BY category_name');
$categories = $db->resultset();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-chart-bar"></i> Inventory Report</h2>
    <button class="btn btn-success" onclick="window.print()">
        <i class="fas fa-print"></i> Print Report
    </button>
</div>

<!-- Filter Section -->
<div class="card mb-4">
    <div class="card-header">
        <h6 class="mb-0"><i class="fas fa-filter"></i> Filters</h6>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Category</label>
                <select name="category" class="form-control">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['category_id']; ?>" 
                                <?php echo $category_filter == $category['category_id'] ? 'selected' : ''; ?>>
                            <?php echo $category['category_name']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Stock Status</label>
                <select name="stock" class="form-control">
                    <option value="all" <?php echo $stock_filter == 'all' ? 'selected' : ''; ?>>All Stock</option>
                    <option value="good" <?php echo $stock_filter == 'good' ? 'selected' : ''; ?>>Good Stock</option>
                    <option value="low" <?php echo $stock_filter == 'low' ? 'selected' : ''; ?>>Low Stock</option>
                    <option value="out" <?php echo $stock_filter == 'out' ? 'selected' : ''; ?>>Out of Stock</option>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="stat-number text-primary"><?php echo number_format($total_items); ?></p>
                        <p class="stat-label">Total Specifications</p>
                    </div>
                    <div class="stat-icon text-primary">
                        <i class="fas fa-cog"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="stat-number text-success"><?php echo formatCurrency($total_value); ?></p>
                        <p class="stat-label">Total Inventory Value</p>
                    </div>
                    <div class="stat-icon text-success">
                        <i class="fas fa-peso-sign"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card warning">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="stat-number text-warning"><?php echo number_format($low_stock_count); ?></p>
                        <p class="stat-label">Low Stock Items</p>
                    </div>
                    <div class="stat-icon text-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card danger">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="stat-number text-danger"><?php echo number_format($out_of_stock_count); ?></p>
                        <p class="stat-label">Out of Stock</p>
                    </div>
                    <div class="stat-icon text-danger">
                        <i class="fas fa-times-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Inventory Table -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-warehouse"></i> Inventory Details</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="inventoryTable" class="table table-hover">
                <thead>
                    <tr>
                        <th>Product Code</th>
                        <th>Product Name</th>
                        <th>Specification</th>
                        <th>Category</th>
                        <th>Supplier</th>
                        <th>Current Stock</th>
                        <th>Min Level</th>
                        <th>Cost Price</th>
                        <th>Selling Price</th>
                        <th>Total Value</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($inventory_items as $item): ?>
                    <tr>
                        <td><strong><?php echo $item['product_code']; ?></strong></td>
                        <td><?php echo $item['product_name']; ?></td>
                        <td>
                            <span class="badge bg-info"><?php echo $item['specification_name']; ?></span>
                        </td>
                        <td><?php echo $item['category_name'] ? $item['category_name'] : 'Uncategorized'; ?></td>
                        <td><?php echo $item['supplier_name'] ? $item['supplier_name'] : 'No Supplier'; ?></td>
                        <td><?php echo $item['current_stock']; ?> <?php echo $item['unit']; ?></td>
                        <td><?php echo $item['min_stock_level']; ?></td>
                        <td><?php echo formatCurrency($item['cost_price']); ?></td>
                        <td><?php echo formatCurrency($item['selling_price']); ?></td>
                        <td><?php echo formatCurrency($item['inventory_value']); ?></td>
                        <td>
                            <?php if ($item['stock_status'] == 'Out of Stock'): ?>
                                <span class="badge bg-danger"><?php echo $item['stock_status']; ?></span>
                            <?php elseif ($item['stock_status'] == 'Low Stock'): ?>
                                <span class="badge bg-warning"><?php echo $item['stock_status']; ?></span>
                            <?php else: ?>
                                <span class="badge bg-success"><?php echo $item['stock_status']; ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof $ !== 'undefined') {
        $('#inventoryTable').DataTable({
            responsive: true,
            pageLength: 25
        });
    }
});
</script>
</document>

<?php require_once 'includes/footer.php'; ?>