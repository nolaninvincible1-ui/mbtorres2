<?php
require_once 'config.php';
require_once 'includes/header.php';

// Get search and filter parameters
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';

// Build query conditions
$where_conditions = array("p.status = 'active'");
$params = array();

if (!empty($search)) {
    $where_conditions[] = "(p.product_name LIKE :search OR p.product_code LIKE :search OR p.description LIKE :search OR ps.specification_name LIKE :search)";
    $params[':search'] = '%' . $search . '%';
}

if (!empty($category_filter)) {
    $where_conditions[] = "p.category_id = :category_id";
    $params[':category_id'] = $category_filter;
}

$where_clause = implode(' AND ', $where_conditions);

// Get products with specifications
$db = new Database();
$db->query("
    SELECT p.*, c.category_name, s.supplier_name,
           GROUP_CONCAT(DISTINCT CONCAT(ps.specification_name, ' (', ps.current_stock, ' ', ps.unit, ')') SEPARATOR ', ') as specifications,
           COUNT(DISTINCT ps.spec_id) as spec_count,
           MIN(ps.selling_price) as min_price,
           MAX(ps.selling_price) as max_price,
           SUM(ps.current_stock) as total_stock,
           SUM(CASE WHEN ps.current_stock <= ps.min_stock_level THEN 1 ELSE 0 END) as low_stock_specs,
           SUM(CASE WHEN ps.current_stock = 0 THEN 1 ELSE 0 END) as out_of_stock_specs,
           CASE 
               WHEN SUM(ps.current_stock) = 0 THEN 'Out of Stock'
               WHEN SUM(CASE WHEN ps.current_stock <= ps.min_stock_level THEN 1 ELSE 0 END) > 0 THEN 'Low Stock'
               ELSE 'In Stock'
           END as stock_status
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.category_id
    LEFT JOIN suppliers s ON p.supplier_id = s.supplier_id
    LEFT JOIN product_specifications ps ON p.product_id = ps.product_id AND ps.status = 'active'
    WHERE $where_clause
    GROUP BY p.product_id
    ORDER BY p.product_name
");

foreach ($params as $key => $value) {
    $db->bind($key, $value);
}

$products = $db->resultset();

// Apply stock status filter after query
if ($status_filter !== 'all') {
    $filtered_products = array();
    foreach ($products as $product) {
        $include = false;
        switch ($status_filter) {
            case 'low_stock':
                $include = ($product['stock_status'] === 'Low Stock');
                break;
            case 'out_of_stock':
                $include = ($product['stock_status'] === 'Out of Stock');
                break;
            case 'in_stock':
                $include = ($product['stock_status'] === 'In Stock');
                break;
            default:
                $include = true;
        }
        if ($include) {
            $filtered_products[] = $product;
        }
    }
    $products = $filtered_products;
}

// Get categories for filter
$db->query('SELECT * FROM categories WHERE status = "active" ORDER BY category_name');
$categories = $db->resultset();

// Get tax rate from settings
$tax_rate = getSystemSetting('tax_rate', 12.0);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-boxes"></i> Product Management</h2>
    <?php if (canAdd()): ?>
    <a href="products-add.php" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add Product
    </a>
    <?php endif; ?>
</div>

<?php if (isset($_SESSION['success'])): ?>
<div class="alert alert-success alert-dismissible fade show">
    <i class="fas fa-check"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
<div class="alert alert-danger alert-dismissible fade show">
    <i class="fas fa-times"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Search and Filter Section -->
<div class="card mb-4">
    <div class="card-header">
        <h6 class="mb-0"><i class="fas fa-search"></i> Search & Filter</h6>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Search Products</label>
                <input type="text" name="search" class="form-control" value="<?php echo htmlspecialchars($search); ?>" 
                       placeholder="Search by name, code, description, or specification">
            </div>
            <div class="col-md-3">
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
            <div class="col-md-3">
                <label class="form-label">Stock Status</label>
                <select name="status" class="form-control">
                    <option value="all" <?php echo $status_filter == 'all' ? 'selected' : ''; ?>>All Products</option>
                    <option value="in_stock" <?php echo $status_filter == 'in_stock' ? 'selected' : ''; ?>>In Stock</option>
                    <option value="low_stock" <?php echo $status_filter == 'low_stock' ? 'selected' : ''; ?>>Low Stock</option>
                    <option value="out_of_stock" <?php echo $status_filter == 'out_of_stock' ? 'selected' : ''; ?>>Out of Stock</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search"></i> Search
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Products Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-list"></i> Products List (<?php echo count($products); ?> items)</h5>
        <small class="text-muted">Tax Rate: <?php echo number_format($tax_rate, 1); ?>%</small>
    </div>
    <div class="card-body">
        <?php if (empty($products)): ?>
            <div class="text-center py-5">
                <i class="fas fa-box-open fa-5x text-muted mb-3"></i>
                <h4 class="text-muted">No products found</h4>
                <p class="text-muted">
                    <?php if (!empty($search) || !empty($category_filter) || $status_filter != 'all'): ?>
                        Try adjusting your search criteria.
                    <?php else: ?>
                        Start by adding your first product.
                    <?php endif; ?>
                </p>
                <?php if (canAdd()): ?>
                <a href="products-add.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Your First Product
                </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table id="productsTable" class="table table-hover">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Supplier</th>
                            <th>Specifications</th>
                            <th>Price Range</th>
                            <th>Total Stock</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <div>
                                    <strong><?php echo $product['product_name']; ?></strong><br>
                                    <small class="text-muted"><?php echo $product['product_code']; ?></small>
                                </div>
                            </td>
                            <td><?php echo $product['category_name'] ? $product['category_name'] : '<span class="text-muted">No category</span>'; ?></td>
                            <td><?php echo $product['supplier_name'] ? $product['supplier_name'] : '<span class="text-muted">No supplier</span>'; ?></td>
                            <td>
                                <span class="badge bg-info"><?php echo $product['spec_count']; ?> specs</span><br>
                                <small class="text-muted" title="<?php echo htmlspecialchars($product['specifications']); ?>">
                                    <?php 
                                    $specs_display = $product['specifications'];
                                    if (strlen($specs_display) > 50) {
                                        $specs_display = substr($specs_display, 0, 50) . '...';
                                    }
                                    echo $specs_display ?: 'No specifications'; 
                                    ?>
                                </small>
                            </td>
                            <td>
                                <?php if ($product['min_price'] && $product['max_price']): ?>
                                    <?php if ($product['min_price'] == $product['max_price']): ?>
                                        <?php echo formatCurrency($product['min_price']); ?>
                                    <?php else: ?>
                                        <?php echo formatCurrency($product['min_price']); ?> - <?php echo formatCurrency($product['max_price']); ?>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted">No price</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?php echo $product['total_stock'] ? $product['total_stock'] : 0; ?></strong>
                                <?php if ($product['low_stock_specs'] > 0): ?>
                                    <br><small class="text-warning"><?php echo $product['low_stock_specs']; ?> low stock</small>
                                <?php endif; ?>
                                <?php if ($product['out_of_stock_specs'] > 0): ?>
                                    <br><small class="text-danger"><?php echo $product['out_of_stock_specs']; ?> out of stock</small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                $badge_class = 'success';
                                if ($product['stock_status'] == 'Out of Stock') {
                                    $badge_class = 'danger';
                                } elseif ($product['stock_status'] == 'Low Stock') {
                                    $badge_class = 'warning';
                                }
                                ?>
                                <span class="badge bg-<?php echo $badge_class; ?>"><?php echo $product['stock_status']; ?></span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="products-view.php?id=<?php echo $product['product_id']; ?>" class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    <?php if (canEdit()): ?>
                                    <a href="products-edit.php?id=<?php echo $product['product_id']; ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?php else: ?>
                                    <button class="btn btn-sm btn-outline-secondary" disabled title="Staff cannot edit">
                                        <i class="fas fa-lock"></i>
                                    </button>
                                    <?php endif; ?>
                                    
                                    <?php if (canDelete()): ?>
                                    <a href="products-delete.php?id=<?php echo $product['product_id']; ?>" 
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Are you sure you want to delete this product and all its specifications?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                    <?php else: ?>
                                    <button class="btn btn-sm btn-outline-secondary" disabled title="Staff cannot delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof $ !== 'undefined') {
        $('#productsTable').DataTable({
            responsive: true,
            pageLength: 25,
            order: ,
            columnDefs: [
                { orderable: false, targets: -1 }
            ]
        });
    }
});
</script>

<style>
.badge {
    font-size: 0.75em;
    padding: 0.4em 0.6em;
    border-radius: 6px;
}

.table tbody tr:hover {
    background-color: rgba(102, 126, 234, 0.05);
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.text-success { color: #28a745 !important; }
.text-warning { color: #ffc107 !important; }
.text-danger { color: #dc3545 !important; }
.text-info { color: #17a2b8 !important; }

.bg-success { background-color: #28a745 !important; }
.bg-warning { background-color: #ffc107 !important; }
.bg-danger { background-color: #dc3545 !important; }
.bg-info { background-color: #17a2b8 !important; }
</style>
</document>

<?php require_once 'includes/footer.php'; ?>