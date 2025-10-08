<?php
require_once 'config.php';
require_once 'includes/header.php';

// Get dashboard statistics from specifications
$db = new Database();

// Total products
$db->query('SELECT COUNT(*) as total FROM products WHERE status = "active"');
$total_products = $db->single();
$total_products = $total_products['total'];

// Total categories
$db->query('SELECT COUNT(*) as total FROM categories WHERE status = "active"');
$total_categories = $db->single();
$total_categories = $total_categories['total'];

// Low stock specifications (changed from products to specifications)
$db->query('
    SELECT COUNT(*) as total 
    FROM product_specifications ps
    JOIN products p ON ps.product_id = p.product_id
    WHERE ps.current_stock <= ps.min_stock_level AND ps.current_stock > 0 
    AND ps.status = "active" AND p.status = "active"
');
$low_stock_count = $db->single();
$low_stock_count = $low_stock_count['total'];

// Out of stock specifications
$db->query('
    SELECT COUNT(*) as total 
    FROM product_specifications ps
    JOIN products p ON ps.product_id = p.product_id
    WHERE ps.current_stock = 0 
    AND ps.status = "active" AND p.status = "active"
');
$out_of_stock_count = $db->single();
$out_of_stock_count = $out_of_stock_count['total'];

// Total sales today
$db->query('SELECT COALESCE(SUM(final_amount), 0) as total FROM sales WHERE DATE(sale_date) = CURDATE()');
$today_sales = $db->single();
$today_sales = $today_sales['total'];

// Recent sales
$db->query('SELECT s.*, u.full_name FROM sales s JOIN users u ON s.user_id = u.user_id ORDER BY s.sale_date DESC LIMIT 5');
$recent_sales = $db->resultset();

// Low stock products with specifications
$db->query('
    SELECT p.product_name, p.product_code, ps.specification_name, ps.current_stock, ps.unit, ps.min_stock_level
    FROM products p
    JOIN product_specifications ps ON p.product_id = ps.product_id
    WHERE ps.current_stock <= ps.min_stock_level AND p.status = "active" AND ps.status = "active"
    ORDER BY ps.current_stock ASC 
    LIMIT 10
');
$low_stock_products = $db->resultset();

// Top selling product specifications (last 30 days)
$db->query('
    SELECT p.product_name, ps.specification_name, SUM(si.quantity) as total_sold, SUM(si.total_price) as total_revenue
    FROM sale_items si 
    JOIN products p ON si.product_id = p.product_id 
    LEFT JOIN product_specifications ps ON si.spec_id = ps.spec_id
    JOIN sales s ON si.sale_id = s.sale_id 
    WHERE s.sale_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
    GROUP BY p.product_id, si.spec_id
    ORDER BY total_sold DESC 
    LIMIT 5
');
$top_products = $db->resultset();
?>

<div class="dashboard-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
            <p>Welcome back, <?php echo $_SESSION['full_name']; ?>!</p>
        </div>
        <div class="text-end">
            <h5 class="mb-0"><?php echo formatDate(date('Y-m-d')); ?></h5>
            <small><?php echo date('l'); ?></small>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card clickable-card" onclick="window.location.href='reports-inventory.php'">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="stat-number text-primary"><?php echo number_format($total_products); ?></p>
                        <p class="stat-label">Total Products</p>
                        <small class="text-muted">Click to view report</small>
                    </div>
                    <div class="stat-icon text-primary">
                        <i class="fas fa-boxes"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card warning clickable-card" onclick="window.location.href='reports-inventory.php?stock=low'">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="stat-number text-warning"><?php echo number_format($low_stock_count); ?></p>
                        <p class="stat-label">Low Stock Specifications</p>
                        <?php if ($low_stock_count > 0): ?>
                        <small class="text-danger">⚠️ Needs attention!</small>
                        <?php else: ?>
                        <small class="text-muted">All specs well stocked</small>
                        <?php endif; ?>
                    </div>
                    <div class="stat-icon text-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card danger clickable-card" onclick="window.location.href='reports-inventory.php?stock=out'">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="stat-number text-danger"><?php echo number_format($out_of_stock_count); ?></p>
                        <p class="stat-label">Out of Stock Specs</p>
                        <?php if ($out_of_stock_count > 0): ?>
                        <small class="text-danger">🚨 Urgent action needed!</small>
                        <?php else: ?>
                        <small class="text-muted">No specs out of stock</small>
                        <?php endif; ?>
                    </div>
                    <div class="stat-icon text-danger">
                        <i class="fas fa-times-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card success clickable-card" onclick="window.location.href='reports-sales.php'">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="stat-number text-success"><?php echo formatCurrency($today_sales); ?></p>
                        <p class="stat-label">Today's Sales</p>
                        <small class="text-muted">Click for sales report</small>
                    </div>
                    <div class="stat-icon text-success">
                        <i class="fas fa-peso-sign"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Sales -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-receipt"></i> Recent Sales</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Sale #</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Cashier</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_sales as $sale): ?>
                            <tr>
                                <td><strong><?php echo $sale['sale_number']; ?></strong></td>
                                <td><?php echo $sale['customer_name'] ? $sale['customer_name'] : 'Walk-in Customer'; ?></td>
                                <td><strong class="text-success"><?php echo formatCurrency($sale['final_amount']); ?></strong></td>
                                <td><?php echo $sale['full_name']; ?></td>
                                <td><?php echo formatDateTime($sale['sale_date']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recent_sales)): ?>
                            <tr>
                                <td colspan="5" class="text-center">No sales recorded yet</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-bolt"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="sales-new.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> New Sale
                    </a>
                    <a href="products-add.php" class="btn btn-success">
                        <i class="fas fa-box"></i> Add Product
                    </a>
                    <a href="stock-movement.php" class="btn btn-info">
                        <i class="fas fa-exchange-alt"></i> Stock Movement
                    </a>
                    <a href="reports-inventory.php" class="btn btn-warning">
                        <i class="fas fa-chart-bar"></i> View Reports
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Low Stock Alert -->
        <?php if (!empty($low_stock_products)): ?>
        <div class="card mt-4">
            <div class="card-header bg-warning text-dark">
                <h6 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Low Stock Alert</h6>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php 
                    $display_products = array_slice($low_stock_products, 0, 5);
                    foreach ($display_products as $product): 
                    ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong><?php echo $product['product_name']; ?></strong>
                            <br><small class="text-info"><?php echo $product['specification_name']; ?></small>
                            <br><small class="text-muted"><?php echo $product['product_code']; ?></small>
                        </div>
                        <span class="badge bg-warning text-dark">
                            <?php echo $product['current_stock']; ?> left
                        </span>
                    </div>
                    <?php endforeach; ?>
                    
                    <?php if (count($low_stock_products) > 5): ?>
                    <div class="list-group-item text-center">
                        <a href="reports-inventory.php?stock=low" class="btn btn-sm btn-warning">
                            View All <?php echo count($low_stock_products); ?> Low Stock Items
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Top Products Chart -->
<?php if (!empty($top_products)): ?>
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-line"></i> Top Selling Product Specifications (Last 30 Days)</h5>
            </div>
            <div class="card-body">
                <canvas id="topProductsChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
<?php if (!empty($top_products)): ?>
// Top Products Chart with specifications
var ctx = document.getElementById('topProductsChart').getContext('2d');
var chartLabels = [];
var chartData = [];

<?php foreach ($top_products as $product): ?>
chartLabels.push('<?php echo addslashes($product['product_name'] . ' - ' . ($product['specification_name'] ?: 'Default')); ?>');
chartData.push(<?php echo $product['total_sold']; ?>);
<?php endforeach; ?>

var topProductsChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: chartLabels,
        datasets: [{
            label: 'Quantity Sold',
            data: chartData,
            backgroundColor: [
                'rgba(13, 110, 253, 0.8)',
                'rgba(25, 135, 84, 0.8)',
                'rgba(255, 193, 7, 0.8)',
                'rgba(220, 53, 69, 0.8)',
                'rgba(13, 202, 240, 0.8)'
            ],
            borderColor: [
                'rgb(13, 110, 253)',
                'rgb(25, 135, 84)',
                'rgb(255, 193, 7)',
                'rgb(220, 53, 69)',
                'rgb(13, 202, 240)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
<?php endif; ?>

// Auto refresh dashboard every 5 minutes
setTimeout(function() {
    location.reload();
}, 300000);

// Add click sound effect
document.querySelectorAll('.clickable-card').forEach(function(card) {
    card.addEventListener('click', function() {
        this.style.transform = 'scale(0.98)';
        setTimeout(function() {
            card.style.transform = '';
        }, 150);
    });
});
</script>

<style>
.clickable-card {
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.clickable-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: all 0.5s;
}

.clickable-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15) !important;
}

.clickable-card:hover::before {
    left: 100%;
}

.clickable-card:active {
    transform: translateY(-4px) scale(0.98);
}

.stat-card.danger .stat-number,
.stat-card.warning .stat-number {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.btn {
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}
</style>

<?php require_once 'includes/footer.php'; ?>