<?php
require_once 'config.php';
require_once 'includes/header.php';

// Get filter parameters
$date_from = $_GET['date_from'] ?? date('Y-m-01');
$date_to = $_GET['date_to'] ?? date('Y-m-d');
$cashier_filter = $_GET['cashier'] ?? '';

// Build query
$where_conditions = ["DATE(s.sale_date) BETWEEN :date_from AND :date_to"];
$params = [':date_from' => $date_from, ':date_to' => $date_to];

if (!empty($cashier_filter)) {
    $where_conditions[] = "s.user_id = :user_id";
    $params[':user_id'] = $cashier_filter;
}

$where_clause = implode(' AND ', $where_conditions);

// Get sales data
$db = new Database();
$db->query("
    SELECT s.*, u.full_name
    FROM sales s 
    JOIN users u ON s.user_id = u.user_id 
    WHERE $where_clause
    ORDER BY s.sale_date DESC
");

foreach ($params as $key => $value) {
    $db->bind($key, $value);
}

$sales = $db->resultset();

// Calculate summary
$total_sales = count($sales);
$total_amount = array_sum(array_column($sales, 'final_amount'));
$total_discount = array_sum(array_column($sales, 'discount_amount'));
$avg_sale = $total_sales > 0 ? $total_amount / $total_sales : 0;

// Get daily sales for chart
$db->query("
    SELECT DATE(sale_date) as sale_date, 
           COUNT(*) as transaction_count,
           SUM(final_amount) as daily_total
    FROM sales 
    WHERE DATE(sale_date) BETWEEN :date_from AND :date_to
    GROUP BY DATE(sale_date)
    ORDER BY sale_date
");
$db->bind(':date_from', $date_from);
$db->bind(':date_to', $date_to);
$daily_sales = $db->resultset();

// Get top selling products
$db->query("
    SELECT p.product_name, p.product_code,
           SUM(si.quantity) as total_sold,
           SUM(si.total_price) as total_revenue
    FROM sale_items si
    JOIN products p ON si.product_id = p.product_id
    JOIN sales s ON si.sale_id = s.sale_id
    WHERE DATE(s.sale_date) BETWEEN :date_from AND :date_to
    GROUP BY p.product_id
    ORDER BY total_sold DESC
    LIMIT 10
");
$db->bind(':date_from', $date_from);
$db->bind(':date_to', $date_to);
$top_products = $db->resultset();

// Get users for filter
$db->query('SELECT user_id, full_name FROM users WHERE status = "active" ORDER BY full_name');
$users = $db->resultset();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-chart-line"></i> Sales Report</h2>
    <button class="btn btn-success" onclick="exportToExcel()">
        <i class="fas fa-file-excel"></i> Export Excel
    </button>
</div>

<!-- Filter Section -->
<div class="card mb-4">
    <div class="card-header">
        <h6 class="mb-0"><i class="fas fa-filter"></i> Filters</h6>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Date From</label>
                <input type="date" name="date_from" class="form-control" value="<?php echo $date_from; ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Date To</label>
                <input type="date" name="date_to" class="form-control" value="<?php echo $date_to; ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Cashier</label>
                <select name="cashier" class="form-control">
                    <option value="">All Cashiers</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?php echo $user['user_id']; ?>" 
                                <?php echo $cashier_filter == $user['user_id'] ? 'selected' : ''; ?>>
                            <?php echo $user['full_name']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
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
                        <p class="stat-number text-primary"><?php echo number_format($total_sales); ?></p>
                        <p class="stat-label">Total Transactions</p>
                    </div>
                    <div class="stat-icon text-primary">
                        <i class="fas fa-receipt"></i>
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
                        <p class="stat-number text-success"><?php echo formatCurrency($total_amount); ?></p>
                        <p class="stat-label">Total Sales</p>
                    </div>
                    <div class="stat-icon text-success">
                        <i class="fas fa-peso-sign"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card info">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="stat-number text-info"><?php echo formatCurrency($avg_sale); ?></p>
                        <p class="stat-label">Average Sale</p>
                    </div>
                    <div class="stat-icon text-info">
                        <i class="fas fa-calculator"></i>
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
                        <p class="stat-number text-warning"><?php echo formatCurrency($total_discount); ?></p>
                        <p class="stat-label">Total Discounts</p>
                    </div>
                    <div class="stat-icon text-warning">
                        <i class="fas fa-percentage"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Sales Table -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-list"></i> Sales Transactions</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="salesTable" class="table table-hover">
                        <thead>
                            <tr>
                                <th>Sale #</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Discount</th>
                                <th>Final</th>
                                <th>Payment</th>
                                <th>Cashier</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sales as $sale): ?>
                            <tr>
                                <td><strong><?php echo $sale['sale_number']; ?></strong></td>
                                <td><?php echo $sale['customer_name'] ?: 'Walk-in'; ?></td>
                                <td><?php echo formatCurrency($sale['total_amount']); ?></td>
                                <td><?php echo formatCurrency($sale['discount_amount']); ?></td>
                                <td><strong class="text-success"><?php echo formatCurrency($sale['final_amount']); ?></strong></td>
                                <td>
                                    <span class="badge bg-<?php echo $sale['payment_method'] == 'cash' ? 'success' : 'info'; ?>">
                                        <?php echo ucfirst($sale['payment_method']); ?>
                                    </span>
                                </td>
                                <td><?php echo $sale['full_name']; ?></td>
                                <td><?php echo formatDate($sale['sale_date']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Top Products -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-trophy"></i> Top Selling Products</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($top_products)): ?>
                    <?php foreach ($top_products as $index => $product): ?>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <span class="badge bg-primary me-2"><?php echo $index + 1; ?></span>
                            <strong><?php echo $product['product_name']; ?></strong><br>
                            <small class="text-muted"><?php echo $product['product_code']; ?></small>
                        </div>
                        <div class="text-end">
                            <div><strong><?php echo $product['total_sold']; ?> sold</strong></div>
                            <small class="text-success"><?php echo formatCurrency($product['total_revenue']); ?></small>
                        </div>
                    </div>
                    <?php if ($index < count($top_products) - 1): ?>
                        <hr>
                    <?php endif; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted text-center">No sales data available</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Daily Sales Chart -->
<?php if (!empty($daily_sales)): ?>
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-chart-area"></i> Daily Sales Trend</h5>
    </div>
    <div class="card-body">
        <canvas id="dailySalesChart" height="100"></canvas>
    </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    $('#salesTable').DataTable({
        responsive: true,
        pageLength: 25,
        order: ,
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excel',
                text: '<i class="fas fa-file-excel"></i> Export Excel',
                className: 'btn btn-success btn-sm'
            },
            {
                extend: 'pdf',
                text: '<i class="fas fa-file-pdf"></i> Export PDF',
                className: 'btn btn-danger btn-sm'
            }
        ]
    });
});

<?php if (!empty($daily_sales)): ?>
// Daily Sales Chart
const dailyData = <?php echo json_encode($daily_sales); ?>;
const dates = dailyData.map(d => d.sale_date);
const amounts = dailyData.map(d => parseFloat(d.daily_total));

const ctx = document.getElementById('dailySalesChart').getContext('2d');
const salesChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: dates,
        datasets: [{
            label: 'Daily Sales',
            data: amounts,
            borderColor: 'rgb(13, 110, 253)',
            backgroundColor: 'rgba(13, 110, 253, 0.1)',
            tension: 0.1,
            fill: true
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '₱' + value.toLocaleString();
                    }
                }
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return 'Sales: ₱' + context.parsed.y.toLocaleString();
                    }
                }
            }
        }
    }
});
<?php endif; ?>

function exportToExcel() {
    // Implementation for Excel export
    window.print();
}
</script>