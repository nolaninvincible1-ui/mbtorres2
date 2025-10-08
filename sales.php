<?php
require_once 'config.php';
require_once 'includes/header.php';

// Get all sales
$db = new Database();
$db->query('
    SELECT s.*, u.full_name 
    FROM sales s 
    JOIN users u ON s.user_id = u.user_id 
    ORDER BY s.sale_date DESC
');
$sales = $db->resultset();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-cash-register"></i> Sales Management</h2>
    <a href="sales-new.php" class="btn btn-primary">
        <i class="fas fa-plus"></i> New Sale
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-list"></i> Sales History</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="salesTable" class="table table-hover">
                <thead>
                    <tr>
                        <th>Sale #</th>
                        <th>Customer</th>
                        <th>Total Amount</th>
                        <th>Discount</th>
                        <th>Final Amount</th>
                        <th>Payment Method</th>
                        <th>Cashier</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sales as $sale): ?>
                    <tr>
                        <td><strong><?php echo $sale['sale_number']; ?></strong></td>
                        <td><?php echo $sale['customer_name'] ?: 'Walk-in Customer'; ?></td>
                        <td><?php echo formatCurrency($sale['total_amount']); ?></td>
                        <td><?php echo formatCurrency($sale['discount_amount']); ?></td>
                        <td><strong class="text-success"><?php echo formatCurrency($sale['final_amount']); ?></strong></td>
                        <td>
                            <span class="badge bg-<?php echo $sale['payment_method'] == 'cash' ? 'success' : 'info'; ?>">
                                <?php echo ucfirst($sale['payment_method']); ?>
                            </span>
                        </td>
                        <td><?php echo $sale['full_name']; ?></td>
                        <td><?php echo formatDateTime($sale['sale_date']); ?></td>
                        <td>
                            <a href="sales-view.php?id=<?php echo $sale['sale_id']; ?>" class="btn btn-sm btn-outline-info">
                                <i class="fas fa-eye"></i> View
                            </a>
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
</script>