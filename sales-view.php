<?php
require_once 'config.php';
require_once 'includes/header.php';

// Get sale ID
$sale_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$sale_id) {
    $_SESSION['error'] = 'Invalid sale ID';
    redirect('sales.php');
}

// Get sale details
$db = new Database();
$db->query('
    SELECT s.*, u.full_name 
    FROM sales s 
    JOIN users u ON s.user_id = u.user_id 
    WHERE s.sale_id = :sale_id
');
$db->bind(':sale_id', $sale_id);
$sale = $db->single();

if (!$sale) {
    $_SESSION['error'] = 'Sale not found';
    redirect('sales.php');
}

// Get sale items with specifications
$db->query('
    SELECT si.*, p.product_name, p.product_code, p.unit, ps.specification_name
    FROM sale_items si 
    JOIN products p ON si.product_id = p.product_id 
    LEFT JOIN product_specifications ps ON si.spec_id = ps.spec_id
    WHERE si.sale_id = :sale_id
');
$db->bind(':sale_id', $sale_id);
$sale_items = $db->resultset();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-receipt"></i> Sale Details</h2>
    <div>
        <a href="sales.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Sales
        </a>
       
    </div>
</div>

<div class="row">
    <!-- Sale Information -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Sale Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Sale Number:</strong></td>
                        <td><?php echo $sale['sale_number']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Customer:</strong></td>
                        <td><?php echo $sale['customer_name'] ? $sale['customer_name'] : 'Walk-in Customer'; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Cashier:</strong></td>
                        <td><?php echo $sale['full_name']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Date:</strong></td>
                        <td><?php echo formatDateTime($sale['sale_date']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Payment Method:</strong></td>
                        <td>
                            <span class="badge bg-<?php echo $sale['payment_method'] == 'cash' ? 'success' : 'info'; ?>">
                                <?php echo ucfirst($sale['payment_method']); ?>
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Payment Summary -->
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-calculator"></i> Payment Summary</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td>Subtotal:</td>
                        <td class="text-end"><?php echo formatCurrency($sale['total_amount']); ?></td>
                    </tr>
                    <tr>
                        <td>Discount:</td>
                        <td class="text-end text-danger">-<?php echo formatCurrency($sale['discount_amount']); ?></td>
                    </tr>
                    <tr class="table-success">
                        <td><strong>Total:</strong></td>
                        <td class="text-end"><strong><?php echo formatCurrency($sale['final_amount']); ?></strong></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Sale Items -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-shopping-cart"></i> Items Sold</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Specification</th>
                                <th>Code</th>
                                <th>Unit Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sale_items as $item): ?>
                            <tr>
                                <td>
                                    <strong><?php echo $item['product_name']; ?></strong>
                                </td>
                                <td>
                                    <?php if ($item['specification_name']): ?>
                                        <span class="badge bg-info"><?php echo $item['specification_name']; ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">No specification</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $item['product_code']; ?></td>
                                <td><?php echo formatCurrency($item['unit_price']); ?></td>
                                <td><?php echo $item['quantity']; ?> <?php echo $item['unit']; ?></td>
                                <td><strong><?php echo formatCurrency($item['total_price']); ?></strong></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="5" class="text-end">Subtotal:</th>
                                <th><?php echo formatCurrency($sale['total_amount']); ?></th>
                            </tr>
                            <tr>
                                <th colspan="5" class="text-end">Discount:</th>
                                <th class="text-danger">-<?php echo formatCurrency($sale['discount_amount']); ?></th>
                            </tr>
                            <tr>
                                <th colspan="5" class="text-end">Final Total:</th>
                                <th class="text-success"><?php echo formatCurrency($sale['final_amount']); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Print Receipt Template -->
<div id="receiptTemplate" style="display: none;">
    <div style="width: 300px; margin: 0 auto; font-family: monospace; padding: 20px;">
        <div style="text-align: center; margin-bottom: 20px;">
            <h2 style="margin: 0;">MB TORRES HARDWARE</h2>
            <p style="margin: 5px 0;">Hardware & Construction Supplies</p>
            <p style="margin: 0; font-size: 12px;">================================</p>
        </div>
        
        <div style="margin-bottom: 15px;">
            <p style="margin: 2px 0;"><strong>Receipt #:</strong> <?php echo $sale['sale_number']; ?></p>
            <p style="margin: 2px 0;"><strong>Date:</strong> <?php echo formatDateTime($sale['sale_date']); ?></p>
            <p style="margin: 2px 0;"><strong>Cashier:</strong> <?php echo $sale['full_name']; ?></p>
            <?php if ($sale['customer_name']): ?>
            <p style="margin: 2px 0;"><strong>Customer:</strong> <?php echo $sale['customer_name']; ?></p>
            <?php endif; ?>
        </div>
        
        <p style="margin: 0; font-size: 12px;">================================</p>
        
        <div style="margin: 10px 0;">
            <?php foreach ($sale_items as $item): ?>
            <div style="margin-bottom: 8px;">
                <p style="margin: 0; font-weight: bold;"><?php echo $item['product_name']; ?></p>
                <?php if ($item['specification_name']): ?>
                <p style="margin: 0; font-size: 11px; color: #666;"><?php echo $item['specification_name']; ?></p>
                <?php endif; ?>
                <p style="margin: 0; font-size: 12px;">
                    <?php echo $item['quantity']; ?> x <?php echo formatCurrency($item['unit_price']); ?> = 
                    <span style="float: right;"><?php echo formatCurrency($item['total_price']); ?></span>
                </p>
            </div>
            <?php endforeach; ?>
        </div>
        
        <p style="margin: 10px 0; font-size: 12px;">================================</p>
        
        <div style="margin: 10px 0;">
            <p style="margin: 2px 0;">
                Subtotal: <span style="float: right;"><?php echo formatCurrency($sale['total_amount']); ?></span>
            </p>
            <p style="margin: 2px 0;">
                Discount: <span style="float: right;">-<?php echo formatCurrency($sale['discount_amount']); ?></span>
            </p>
            <p style="margin: 2px 0; font-weight: bold; font-size: 16px;">
                TOTAL: <span style="float: right;"><?php echo formatCurrency($sale['final_amount']); ?></span>
            </p>
            <p style="margin: 2px 0;">
                Payment: <span style="float: right;"><?php echo ucfirst($sale['payment_method']); ?></span>
            </p>
        </div>
        
        <p style="margin: 15px 0; font-size: 12px;">================================</p>
        
        <div style="text-align: center; font-size: 12px;">
            <p style="margin: 5px 0;">Thank you for your business!</p>
            <p style="margin: 5px 0;">Please come again</p>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    #receiptTemplate, #receiptTemplate * {
        visibility: visible;
        display: block !important;
    }
    #receiptTemplate {
        position: absolute;
        left: 0;
        top: 0;
    }
}
</style>

<script>
window.addEventListener('beforeprint', function() {
    document.getElementById('receiptTemplate').style.display = 'block';
});

window.addEventListener('afterprint', function() {
    document.getElementById('receiptTemplate').style.display = 'none';
});
</script>
</document>

<?php require_once 'includes/footer.php'; ?>