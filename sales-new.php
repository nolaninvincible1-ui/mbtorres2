<?php
require_once 'config.php';
require_once 'includes/header.php';

// Generate sale number
$sale_number = 'SALE-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

// Get products with specifications for sale
$db = new Database();
$db->query('
    SELECT p.product_id, p.product_code, p.product_name, ps.spec_id, ps.specification_name, 
           ps.selling_price, ps.current_stock, ps.unit,
           CONCAT(p.product_name, " - ", ps.specification_name) as display_name
    FROM products p 
    INNER JOIN product_specifications ps ON p.product_id = ps.product_id
    WHERE p.status = "active" AND ps.status = "active" AND ps.current_stock > 0 
    ORDER BY p.product_name, ps.specification_name
');
$products_with_specs = $db->resultset();

if ($_POST && isset($_POST['complete_sale'])) {
    $customer_name = trim($_POST['customer_name']);
    $payment_method = $_POST['payment_method'];
    $discount_amount = floatval($_POST['discount_amount']);
    $sale_items = json_decode($_POST['sale_items'], true);
    
    $errors = array();
    
    if (empty($sale_items)) {
        $errors[] = 'No items in cart';
    }
    
    $total_amount = 0;
    foreach ($sale_items as $item) {
        $total_amount += $item['total'];
    }
    
    $final_amount = $total_amount - $discount_amount;
    
    if (empty($errors)) {
        try {
            // Insert sale
            $db->query('
                INSERT INTO sales (sale_number, customer_name, total_amount, discount_amount, final_amount, payment_method, user_id) 
                VALUES (:sale_number, :customer_name, :total_amount, :discount_amount, :final_amount, :payment_method, :user_id)
            ');
            $db->bind(':sale_number', $sale_number);
            $db->bind(':customer_name', $customer_name);
            $db->bind(':total_amount', $total_amount);
            $db->bind(':discount_amount', $discount_amount);
            $db->bind(':final_amount', $final_amount);
            $db->bind(':payment_method', $payment_method);
            $db->bind(':user_id', $_SESSION['user_id']);
            $db->execute();
            
            $sale_id = $db->lastInsertId();
            
            // Insert sale items and update specification stock
            foreach ($sale_items as $item) {
                // Get current specification stock and info
                $db->query('
                    SELECT ps.current_stock, ps.specification_name, p.product_name
                    FROM product_specifications ps
                    JOIN products p ON ps.product_id = p.product_id
                    WHERE ps.spec_id = :spec_id
                ');
                $db->bind(':spec_id', $item['spec_id']);
                $spec_info = $db->single();
                $old_stock = $spec_info['current_stock'];
                
                // Insert sale item with specification
                $db->query('
                    INSERT INTO sale_items (sale_id, product_id, spec_id, quantity, unit_price, total_price) 
                    VALUES (:sale_id, :product_id, :spec_id, :quantity, :unit_price, :total_price)
                ');
                $db->bind(':sale_id', $sale_id);
                $db->bind(':product_id', $item['product_id']);
                $db->bind(':spec_id', $item['spec_id']);
                $db->bind(':quantity', $item['quantity']);
                $db->bind(':unit_price', $item['price']);
                $db->bind(':total_price', $item['total']);
                $db->execute();
                
                // Update specification stock
                $new_stock = $old_stock - $item['quantity'];
                $db->query('UPDATE product_specifications SET current_stock = :new_stock WHERE spec_id = :spec_id');
                $db->bind(':new_stock', $new_stock);
                $db->bind(':spec_id', $item['spec_id']);
                $db->execute();
                
               // Log with notification check
$sale_desc = 'Sale #' . $sale_number . ' - ' . $spec_info['product_name'] . ' (' . $spec_info['specification_name'] . ') - ' . $item['quantity'] . ' units sold';
logActivity('sale', $sale_desc, 'stock_movements', null, 
    array('old_stock' => $old_stock), 
    array('new_stock' => $new_stock)
);

// ADDED: Check and send email notification for specification stock change
if (file_exists('includes/email-notifications.php')) {
    require_once 'includes/email-notifications.php';
    checkAndNotifyStockChange($item['spec_id'], $old_stock, $new_stock);
}

// Record stock movement for specification
                $db->query('
                    INSERT INTO stock_movements (product_id, spec_id, movement_type, quantity, reason, user_id) 
                    VALUES (:product_id, :spec_id, "out", :quantity, :reason, :user_id)
                ');
                $db->bind(':product_id', $item['product_id']);
                $db->bind(':spec_id', $item['spec_id']);
                $db->bind(':quantity', $item['quantity']);
                $db->bind(':reason', 'Sale #' . $sale_number);
                $db->bind(':user_id', $_SESSION['user_id']);
                $db->execute();
            }
            
            // Log the sale completion
            logActivity('sale_completed', 'Sale completed: ' . $sale_number . ' - Total: ' . formatCurrency($final_amount), 'sales', $sale_id,
                null,
                array(
                    'sale_number' => $sale_number,
                    'total_amount' => $total_amount,
                    'final_amount' => $final_amount,
                    'items_count' => count($sale_items)
                )
            );
            
            $_SESSION['success'] = 'Sale completed successfully!';
            redirect('sales-view.php?id=' . $sale_id);
            
        } catch (Exception $e) {
            $errors[] = 'Failed to process sale: ' . $e->getMessage();
        }
    }
}
?>

<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="fas fa-plus-circle text-primary"></i> New Sale</h2>
        <p class="text-muted mb-0">Process a new sale transaction with product specifications</p>
    </div>
    <a href="sales.php" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Back to Sales
    </a>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger alert-dismissible fade show animate__animated animate__shakeX">
    <i class="fas fa-exclamation-triangle"></i>
    <strong>Error!</strong>
    <ul class="mb-0 mt-2">
        <?php foreach ($errors as $error): ?>
            <li><?php echo $error; ?></li>
        <?php endforeach; ?>
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row g-4">
    <!-- Product Selection -->
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-search"></i> Product Search & Selection</h5>
            </div>
            <div class="card-body">
                <!-- Search Bar -->
                <div class="row mb-4">
                    <div class="col-md-8">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" id="productSearch" class="form-control form-control-lg" 
                                   placeholder="Search products by name, code, or specification...">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <button class="btn btn-outline-primary btn-lg w-100" onclick="clearSearch()">
                            <i class="fas fa-times"></i> Clear
                        </button>
                    </div>
                </div>
                
                <!-- Products Grid with Specifications -->
                <div class="row g-3" id="productGrid">
                    <?php foreach ($products_with_specs as $item): ?>
                    <div class="col-lg-4 col-md-6 product-item" 
                         data-name="<?php echo strtolower($item['display_name']); ?>" 
                         data-code="<?php echo strtolower($item['product_code']); ?>">
                        <div class="card product-card h-100" 
                             onclick="addToCart(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                            <div class="card-body text-center">
                                <div class="product-icon mb-3">
                                    <i class="fas fa-box text-primary" style="font-size: 2rem;"></i>
                                </div>
                                <h6 class="card-title text-truncate"><?php echo $item['product_name']; ?></h6>
                                <p class="text-info small mb-2 fw-bold"><?php echo $item['specification_name']; ?></p>
                                <p class="text-muted small mb-2"><?php echo $item['product_code']; ?></p>
                                <div class="price-badge">
                                    <span class="badge bg-success fs-6"><?php echo formatCurrency($item['selling_price']); ?></span>
                                </div>
                                <div class="mt-2">
                                    <small class="text-info">
                                        <i class="fas fa-boxes"></i> 
                                        <?php echo $item['current_stock']; ?> <?php echo $item['unit']; ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if (empty($products_with_specs)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No products with specifications available</h5>
                    <p class="text-muted">All products are out of stock or no products with specifications have been added yet.</p>
                    <a href="products-add.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Products with Specifications
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Shopping Cart -->
    <div class="col-lg-4">
        <div class="card shadow-sm position-sticky" style="top: 90px;">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-shopping-cart"></i> Sale Items</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <!-- Sale Info -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Sale Number</label>
                        <input type="text" class="form-control" value="<?php echo $sale_number; ?>" readonly>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Customer Name</label>
                        <input type="text" class="form-control" name="customer_name" placeholder="Optional - Walk-in customer">
                    </div>
                    
                    <!-- Cart Items -->
                    <div class="cart-section">
                        <h6 class="fw-bold mb-3">Items in Cart</h6>
                        <div id="cartItems" class="mb-3">
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-shopping-cart fa-3x opacity-25 mb-3"></i>
                                <p>No items in cart</p>
                                <small>Click on products to add them</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Totals -->
                    <div class="totals-section border-top pt-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-semibold">Subtotal:</span>
                            <span id="subtotal" class="fw-bold">₱0.00</span>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Discount</label>
                            <div class="input-group">
                                <span class="input-group-text">₱</span>
                                <input type="number" step="0.01" class="form-control" 
                                       name="discount_amount" id="discount" value="0" min="0">
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-3 p-3 bg-light rounded">
                            <span class="fw-bold fs-5" style="color:rgb(0, 128, 64);">Total:</span>
                            <span id="total" class="fw-bold fs-5 text-success">₱0.00</span>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Payment Method</label>
                            <select class="form-select" name="payment_method" required>
                                <option value="cash">Cash</option>
                                <option value="credit">Credit Card</option>
                                <option value="debit">Debit Card</option>
                            </select>
                        </div>
                        
                        <input type="hidden" name="sale_items" id="saleItemsJson">
                        <button type="submit" name="complete_sale" 
                                class="btn btn-success btn-lg w-100" id="completeSaleBtn" disabled>
                            <i class="fas fa-check"></i> Complete Sale
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
var cart = [];

// Enhanced product search for specifications
document.getElementById('productSearch').addEventListener('input', function() {
    var searchTerm = this.value.toLowerCase().trim();
    var productItems = document.querySelectorAll('.product-item');
    var visibleCount = 0;
    
    for (var i = 0; i < productItems.length; i++) {
        var item = productItems[i];
        var name = item.getAttribute('data-name');
        var code = item.getAttribute('data-code');
        
        if (searchTerm === '' || name.indexOf(searchTerm) !== -1 || code.indexOf(searchTerm) !== -1) {
            item.style.display = 'block';
            item.classList.add('animate__animated', 'animate__fadeIn');
            visibleCount++;
        } else {
            item.style.display = 'none';
            item.classList.remove('animate__animated', 'animate__fadeIn');
        }
    }
    
    // Show "No products found" message if needed
    var grid = document.getElementById('productGrid');
    var noResultsMsg = document.getElementById('noResultsMsg');
    
    if (visibleCount === 0 && searchTerm !== '') {
        if (!noResultsMsg) {
            noResultsMsg = document.createElement('div');
            noResultsMsg.id = 'noResultsMsg';
            noResultsMsg.className = 'col-12 text-center text-muted py-5';
            noResultsMsg.innerHTML = 
                '<i class="fas fa-search fa-3x mb-3 opacity-25"></i>' +
                '<h5>No products found</h5>' +
                '<p>Try searching with different keywords</p>';
            grid.appendChild(noResultsMsg);
        }
    } else if (noResultsMsg) {
        noResultsMsg.remove();
    }
});

function clearSearch() {
    document.getElementById('productSearch').value = '';
    document.getElementById('productSearch').dispatchEvent(new Event('input'));
}

function addToCart(product) {
    console.log('Adding product with specification to cart:', product);
    
    // Check if same specification already exists in cart
    var existingItem = null;
    for (var i = 0; i < cart.length; i++) {
        if (cart[i].spec_id === product.spec_id) {
            existingItem = cart[i];
            break;
        }
    }
    
    if (existingItem) {
        if (existingItem.quantity < product.current_stock) {
            existingItem.quantity++;
            existingItem.total = existingItem.quantity * existingItem.price;
            showNotification('Item quantity updated!', 'success');
        } else {
            showNotification('Cannot add more items. Stock limit reached.', 'warning');
            return;
        }
    } else {
        var newItem = {
            product_id: product.product_id,
            spec_id: product.spec_id,
            name: product.product_name,
            specification: product.specification_name,
            display_name: product.display_name,
            code: product.product_code,
            price: parseFloat(product.selling_price),
            quantity: 1,
            max_stock: parseInt(product.current_stock),
            total: parseFloat(product.selling_price)
        };
        cart.push(newItem);
        showNotification('Item added to cart!', 'success');
    }
    
    updateCartDisplay();
    
    // Add visual feedback to clicked product
    if (event && event.currentTarget) {
        var productCard = event.currentTarget;
        productCard.style.transform = 'scale(0.95)';
        setTimeout(function() {
            productCard.style.transform = '';
        }, 150);
    }
}

function removeFromCart(specId) {
    console.log('Removing product specification from cart:', specId);
    var itemIndex = -1;
    for (var i = 0; i < cart.length; i++) {
        if (cart[i].spec_id == specId) {
            itemIndex = i;
            break;
        }
    }
    
    if (itemIndex > -1) {
        var item = cart[itemIndex];
        cart.splice(itemIndex, 1);
        showNotification(item.display_name + ' removed from cart', 'info');
        updateCartDisplay();
    }
}

function updateQuantity(specId, change) {
    console.log('Updating quantity for specification:', specId, 'change:', change);
    
    var item = null;
    for (var i = 0; i < cart.length; i++) {
        if (cart[i].spec_id == specId) {
            item = cart[i];
            break;
        }
    }
    
    if (item) {
        var newQuantity = item.quantity + change;
        console.log('Current quantity:', item.quantity, 'New quantity:', newQuantity, 'Max stock:', item.max_stock);
        
        if (newQuantity <= 0) {
            removeFromCart(specId);
            return;
        }
        
        if (newQuantity <= item.max_stock) {
            item.quantity = newQuantity;
            item.total = item.quantity * item.price;
            updateCartDisplay();
            console.log('Quantity updated successfully');
        } else {
            showNotification('Cannot exceed stock limit of ' + item.max_stock, 'warning');
        }
    } else {
        console.error('Item not found in cart:', specId);
    }
}

function updateCartDisplay() {
    var cartItemsDiv = document.getElementById('cartItems');
    
    if (cart.length === 0) {
        cartItemsDiv.innerHTML = 
            '<div class="empty-cart">' +
                '<i class="fas fa-shopping-cart fa-3x opacity-25 mb-3"></i>' +
                '<p class="mb-1">No items in cart</p>' +
                '<small>Click on products to add them</small>' +
            '</div>';
        document.getElementById('completeSaleBtn').disabled = true;
    } else {
        var cartHtml = '';
        for (var i = 0; i < cart.length; i++) {
            var item = cart[i];
            cartHtml += 
                '<div class="cart-item">' +
                    '<div class="d-flex justify-content-between align-items-start mb-2">' +
                        '<div class="flex-grow-1">' +
                            '<h6 class="mb-1 fw-bold cart-product-name">' + item.name + '</h6>' +
                            '<small class="text-info fw-semibold">' + item.specification + '</small><br>' +
                            '<small class="cart-product-code">' + item.code + '</small>' +
                        '</div>' +
                        '<button type="button" class="remove-btn" onclick="removeFromCart(' + item.spec_id + ')" title="Remove item">' +
                            '<i class="fas fa-times"></i>' +
                        '</button>' +
                    '</div>' +
                    '<div class="d-flex justify-content-between align-items-center">' +
                        '<div class="quantity-controls">' +
                            '<button type="button" class="quantity-btn" onclick="updateQuantity(' + item.spec_id + ', -1)" title="Decrease quantity">' +
                                '<i class="fas fa-minus"></i>' +
                            '</button>' +
                            '<span class="quantity-input">' + item.quantity + '</span>' +
                            '<button type="button" class="quantity-btn" onclick="updateQuantity(' + item.spec_id + ', 1)" title="Increase quantity">' +
                                '<i class="fas fa-plus"></i>' +
                            '</button>' +
                        '</div>' +
                        '<div class="text-end">' +
                            '<div class="small cart-price-text">' + formatCurrency(item.price) + ' × ' + item.quantity + '</div>' +
                            '<div class="fw-bold text-success">' + formatCurrency(item.total) + '</div>' +
                        '</div>' +
                    '</div>' +
                '</div>';
        }
        cartItemsDiv.innerHTML = cartHtml;
        document.getElementById('completeSaleBtn').disabled = false;
    }
    
    updateTotals();
    document.getElementById('saleItemsJson').value = JSON.stringify(cart);
    
    console.log('Cart updated, current cart:', cart);
}

function updateTotals() {
    var subtotal = 0;
    for (var i = 0; i < cart.length; i++) {
        subtotal += cart[i].total;
    }
    
    var discount = parseFloat(document.getElementById('discount').value) || 0;
    var total = Math.max(0, subtotal - discount);
    
    document.getElementById('subtotal').textContent = formatCurrency(subtotal);
    document.getElementById('total').textContent = formatCurrency(total);
}

function formatCurrency(amount) {
    return '₱' + parseFloat(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
}

function showNotification(message, type) {
    if (typeof type === 'undefined') type = 'info';
    
    // Create notification element
    var notification = document.createElement('div');
    notification.className = 'alert alert-' + type + ' alert-dismissible fade show position-fixed animate__animated animate__slideInRight';
    notification.style.cssText = 
        'top: 100px; ' +
        'right: 20px; ' +
        'z-index: 1060; ' +
        'min-width: 300px; ' +
        'color: #fff;' +
        'border: none;' +
        'backdrop-filter: blur(4px);';

    var bgColor;
    switch (type) {
        case 'success': bgColor = 'rgba(25, 135, 84, 0.9)'; break;
        case 'danger': bgColor = 'rgba(220, 53, 69, 0.9)'; break;
        case 'warning': bgColor = 'rgba(255, 193, 7, 0.9)'; break;
        case 'info': 
        default: bgColor = 'rgba(13, 110, 253, 0.9)'; break;
    }

    notification.style.backgroundColor = bgColor;

    notification.innerHTML = 
        message +
        '<button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>';
    
    document.body.appendChild(notification);
    
    setTimeout(function() {
        if (notification && notification.parentNode) {
            notification.classList.add('animate__slideOutRight');
            setTimeout(function() {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 300);
        }
    }, 3000);
}

// Update totals when discount changes
document.getElementById('discount').addEventListener('input', function() {
    var subtotal = 0;
    for (var i = 0; i < cart.length; i++) {
        subtotal += cart[i].total;
    }
    var maxDiscount = subtotal;
    
    if (parseFloat(this.value) > maxDiscount) {
        this.value = maxDiscount.toFixed(2);
        showNotification('Discount cannot exceed subtotal amount', 'warning');
    }
    
    updateTotals();
});

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded - Initializing cart with specifications');
    updateCartDisplay();
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            clearSearch();
        }
        if (e.ctrlKey && e.key === 'Enter' && cart.length > 0) {
            document.getElementById('completeSaleBtn').click();
        }
    });
    
    console.log('Sales page with specifications initialized successfully');
});
</script>

<style>
.product-card {
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: 2px solid transparent;
    background: linear-gradient(100deg,rgb(90, 103, 216),rgba(118, 75, 162, 0.53));
}

.product-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    border-color: var(--primary-color);
}

.product-card:active {
    transform: translateY(-4px) scale(0.98);
}

.cart-item {
    background: #ffffff;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    padding: 1rem;
    margin-bottom: 0.75rem;
    transition: all 0.3s ease;
    color: #2d3748;
}

.cart-item:hover {
    border-color: var(--primary-color);
    box-shadow: 0 4px 15px rgba(37, 99, 235, 0.1);
}

.cart-item h6 {
    color: #2d3748 !important;
    margin-bottom: 0.5rem;
    font-weight: bold;
}

.cart-item small {
    color: #718096 !important;
}

.text-info.fw-<?php
require_once 'config.php';
require_once 'includes/header.php';

// Generate sale number
$sale_number = 'SALE-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

// Get products with specifications for sale
$db = new Database();
$db->query('
    SELECT p.product_id, p.product_code, p.product_name, ps.spec_id, ps.specification_name, 
           ps.selling_price, ps.current_stock, ps.unit,
           CONCAT(p.product_name, " - ", ps.specification_name) as display_name
    FROM products p 
    INNER JOIN product_specifications ps ON p.product_id = ps.product_id
    WHERE p.status = "active" AND ps.status = "active" AND ps.current_stock > 0 
    ORDER BY p.product_name, ps.specification_name
');
$products_with_specs = $db->resultset();

if ($_POST && isset($_POST['complete_sale'])) {
    $customer_name = trim($_POST['customer_name']);
    $payment_method = $_POST['payment_method'];
    $discount_amount = floatval($_POST['discount_amount']);
    $sale_items = json_decode($_POST['sale_items'], true);
    
    $errors = array();
    
    if (empty($sale_items)) {
        $errors[] = 'No items in cart';
    }
    
    $total_amount = 0;
    foreach ($sale_items as $item) {
        $total_amount += $item['total'];
    }
    
    $final_amount = $total_amount - $discount_amount;
    
    if (empty($errors)) {
        try {
            // Insert sale
            $db->query('
                INSERT INTO sales (sale_number, customer_name, total_amount, discount_amount, final_amount, payment_method, user_id) 
                VALUES (:sale_number, :customer_name, :total_amount, :discount_amount, :final_amount, :payment_method, :user_id)
            ');
            $db->bind(':sale_number', $sale_number);
            $db->bind(':customer_name', $customer_name);
            $db->bind(':total_amount', $total_amount);
            $db->bind(':discount_amount', $discount_amount);
            $db->bind(':final_amount', $final_amount);
            $db->bind(':payment_method', $payment_method);
            $db->bind(':user_id', $_SESSION['user_id']);
            $db->execute();
            
            $sale_id = $db->lastInsertId();
            
            // Insert sale items and update specification stock
            foreach ($sale_items as $item) {
                // Get current specification stock and info
                $db->query('
                    SELECT ps.current_stock, ps.specification_name, p.product_name
                    FROM product_specifications ps
                    JOIN products p ON ps.product_id = p.product_id
                    WHERE ps.spec_id = :spec_id
                ');
                $db->bind(':spec_id', $item['spec_id']);
                $spec_info = $db->single();
                $old_stock = $spec_info['current_stock'];
                
                // Insert sale item with specification
                $db->query('
                    INSERT INTO sale_items (sale_id, product_id, spec_id, quantity, unit_price, total_price) 
                    VALUES (:sale_id, :product_id, :spec_id, :quantity, :unit_price, :total_price)
                ');
                $db->bind(':sale_id', $sale_id);
                $db->bind(':product_id', $item['product_id']);
                $db->bind(':spec_id', $item['spec_id']);
                $db->bind(':quantity', $item['quantity']);
                $db->bind(':unit_price', $item['price']);
                $db->bind(':total_price', $item['total']);
                $db->execute();
                
                // Update specification stock
                $new_stock = $old_stock - $item['quantity'];
                $db->query('UPDATE product_specifications SET current_stock = :new_stock WHERE spec_id = :spec_id');
                $db->bind(':new_stock', $new_stock);
                $db->bind(':spec_id', $item['spec_id']);
                $db->execute();
                
                // Log with notification check
                $sale_desc = 'Sale #' . $sale_number . ' - ' . $spec_info['product_name'] . ' (' . $spec_info['specification_name'] . ') - ' . $item['quantity'] . ' units sold';
                logActivity('sale', $sale_desc, 'stock_movements', null, 
                    array('old_stock' => $old_stock), 
                    array('new_stock' => $new_stock)
                );
                
                // Record stock movement for specification
                $db->query('
                    INSERT INTO stock_movements (product_id, spec_id, movement_type, quantity, reason, user_id) 
                    VALUES (:product_id, :spec_id, "out", :quantity, :reason, :user_id)
                ');
                $db->bind(':product_id', $item['product_id']);
                $db->bind(':spec_id', $item['spec_id']);
                $db->bind(':quantity', $item['quantity']);
                $db->bind(':reason', 'Sale #' . $sale_number);
                $db->bind(':user_id', $_SESSION['user_id']);
                $db->execute();
            }
            
            // Log the sale completion
            logActivity('sale_completed', 'Sale completed: ' . $sale_number . ' - Total: ' . formatCurrency($final_amount), 'sales', $sale_id,
                null,
                array(
                    'sale_number' => $sale_number,
                    'total_amount' => $total_amount,
                    'final_amount' => $final_amount,
                    'items_count' => count($sale_items)
                )
            );
            
            $_SESSION['success'] = 'Sale completed successfully!';
            redirect('sales-view.php?id=' . $sale_id);
            
        } catch (Exception $e) {
            $errors[] = 'Failed to process sale: ' . $e->getMessage();
        }
    }
}
?>

<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="fas fa-plus-circle text-primary"></i> New Sale</h2>
        <p class="text-muted mb-0">Process a new sale transaction with product specifications</p>
    </div>
    <a href="sales.php" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Back to Sales
    </a>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger alert-dismissible fade show animate__animated animate__shakeX">
    <i class="fas fa-exclamation-triangle"></i>
    <strong>Error!</strong>
    <ul class="mb-0 mt-2">
        <?php foreach ($errors as $error): ?>
            <li><?php echo $error; ?></li>
        <?php endforeach; ?>
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row g-4">
    <!-- Product Selection -->
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-search"></i> Product Search & Selection</h5>
            </div>
            <div class="card-body">
                <!-- Search Bar -->
                <div class="row mb-4">
                    <div class="col-md-8">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" id="productSearch" class="form-control form-control-lg" 
                                   placeholder="Search products by name, code, or specification...">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <button class="btn btn-outline-primary btn-lg w-100" onclick="clearSearch()">
                            <i class="fas fa-times"></i> Clear
                        </button>
                    </div>
                </div>
                
                <!-- Products Grid with Specifications -->
                <div class="row g-3" id="productGrid">
                    <?php foreach ($products_with_specs as $item): ?>
                    <div class="col-lg-4 col-md-6 product-item" 
                         data-name="<?php echo strtolower($item['display_name']); ?>" 
                         data-code="<?php echo strtolower($item['product_code']); ?>">
                        <div class="card product-card h-100" 
                             onclick="addToCart(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                            <div class="card-body text-center">
                                <div class="product-icon mb-3">
                                    <i class="fas fa-box text-primary" style="font-size: 2rem;"></i>
                                </div>
                                <h6 class="card-title text-truncate"><?php echo $item['product_name']; ?></h6>
                                <p class="text-info small mb-2 fw-bold"><?php echo $item['specification_name']; ?></p>
                                <p class="text-muted small mb-2"><?php echo $item['product_code']; ?></p>
                                <div class="price-badge">
                                    <span class="badge bg-success fs-6"><?php echo formatCurrency($item['selling_price']); ?></span>
                                </div>
                                <div class="mt-2">
                                    <small class="text-info">
                                        <i class="fas fa-boxes"></i> 
                                        <?php echo $item['current_stock']; ?> <?php echo $item['unit']; ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if (empty($products_with_specs)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No products with specifications available</h5>
                    <p class="text-muted">All products are out of stock or no products with specifications have been added yet.</p>
                    <a href="products-add.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Products with Specifications
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Shopping Cart -->
    <div class="col-lg-4">
        <div class="card shadow-sm position-sticky" style="top: 90px;">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-shopping-cart"></i> Sale Items</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <!-- Sale Info -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Sale Number</label>
                        <input type="text" class="form-control" value="<?php echo $sale_number; ?>" readonly>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Customer Name</label>
                        <input type="text" class="form-control" name="customer_name" placeholder="Optional - Walk-in customer">
                    </div>
                    
                    <!-- Cart Items -->
                    <div class="cart-section">
                        <h6 class="fw-bold mb-3">Items in Cart</h6>
                        <div id="cartItems" class="mb-3">
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-shopping-cart fa-3x opacity-25 mb-3"></i>
                                <p>No items in cart</p>
                                <small>Click on products to add them</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Totals -->
                    <div class="totals-section border-top pt-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-semibold">Subtotal:</span>
                            <span id="subtotal" class="fw-bold">₱0.00</span>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Discount</label>
                            <div class="input-group">
                                <span class="input-group-text">₱</span>
                                <input type="number" step="0.01" class="form-control" 
                                       name="discount_amount" id="discount" value="0" min="0">
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-3 p-3 bg-light rounded">
                            <span class="fw-bold fs-5" style="color:rgb(0, 128, 64);">Total:</span>
                            <span id="total" class="fw-bold fs-5 text-success">₱0.00</span>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Payment Method</label>
                            <select class="form-select" name="payment_method" required>
                                <option value="cash">Cash</option>
                                <option value="credit">Credit Card</option>
                                <option value="debit">Debit Card</option>
                            </select>
                        </div>
                        
                        <input type="hidden" name="sale_items" id="saleItemsJson">
                        <button type="submit" name="complete_sale" 
                                class="btn btn-success btn-lg w-100" id="completeSaleBtn" disabled>
                            <i class="fas fa-check"></i> Complete Sale
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
var cart = [];

// Enhanced product search for specifications
document.getElementById('productSearch').addEventListener('input', function() {
    var searchTerm = this.value.toLowerCase().trim();
    var productItems = document.querySelectorAll('.product-item');
    var visibleCount = 0;
    
    for (var i = 0; i < productItems.length; i++) {
        var item = productItems[i];
        var name = item.getAttribute('data-name');
        var code = item.getAttribute('data-code');
        
        if (searchTerm === '' || name.indexOf(searchTerm) !== -1 || code.indexOf(searchTerm) !== -1) {
            item.style.display = 'block';
            item.classList.add('animate__animated', 'animate__fadeIn');
            visibleCount++;
        } else {
            item.style.display = 'none';
            item.classList.remove('animate__animated', 'animate__fadeIn');
        }
    }
    
    // Show "No products found" message if needed
    var grid = document.getElementById('productGrid');
    var noResultsMsg = document.getElementById('noResultsMsg');
    
    if (visibleCount === 0 && searchTerm !== '') {
        if (!noResultsMsg) {
            noResultsMsg = document.createElement('div');
            noResultsMsg.id = 'noResultsMsg';
            noResultsMsg.className = 'col-12 text-center text-muted py-5';
            noResultsMsg.innerHTML = 
                '<i class="fas fa-search fa-3x mb-3 opacity-25"></i>' +
                '<h5>No products found</h5>' +
                '<p>Try searching with different keywords</p>';
            grid.appendChild(noResultsMsg);
        }
    } else if (noResultsMsg) {
        noResultsMsg.remove();
    }
});

function clearSearch() {
    document.getElementById('productSearch').value = '';
    document.getElementById('productSearch').dispatchEvent(new Event('input'));
}

function addToCart(product) {
    console.log('Adding product with specification to cart:', product);
    
    // Check if same specification already exists in cart
    var existingItem = null;
    for (var i = 0; i < cart.length; i++) {
        if (cart[i].spec_id === product.spec_id) {
            existingItem = cart[i];
            break;
        }
    }
    
    if (existingItem) {
        if (existingItem.quantity < product.current_stock) {
            existingItem.quantity++;
            existingItem.total = existingItem.quantity * existingItem.price;
            showNotification('Item quantity updated!', 'success');
        } else {
            showNotification('Cannot add more items. Stock limit reached.', 'warning');
            return;
        }
    } else {
        var newItem = {
            product_id: product.product_id,
            spec_id: product.spec_id,
            name: product.product_name,
            specification: product.specification_name,
            display_name: product.display_name,
            code: product.product_code,
            price: parseFloat(product.selling_price),
            quantity: 1,
            max_stock: parseInt(product.current_stock),
            total: parseFloat(product.selling_price)
        };
        cart.push(newItem);
        showNotification('Item added to cart!', 'success');
    }
    
    updateCartDisplay();
    
    // Add visual feedback to clicked product
    if (event && event.currentTarget) {
        var productCard = event.currentTarget;
        productCard.style.transform = 'scale(0.95)';
        setTimeout(function() {
            productCard.style.transform = '';
        }, 150);
    }
}

function removeFromCart(specId) {
    console.log('Removing product specification from cart:', specId);
    var itemIndex = -1;
    for (var i = 0; i < cart.length; i++) {
        if (cart[i].spec_id == specId) {
            itemIndex = i;
            break;
        }
    }
    
    if (itemIndex > -1) {
        var item = cart[itemIndex];
        cart.splice(itemIndex, 1);
        showNotification(item.display_name + ' removed from cart', 'info');
        updateCartDisplay();
    }
}

function updateQuantity(specId, change) {
    console.log('Updating quantity for specification:', specId, 'change:', change);
    
    var item = null;
    for (var i = 0; i < cart.length; i++) {
        if (cart[i].spec_id == specId) {
            item = cart[i];
            break;
        }
    }
    
    if (item) {
        var newQuantity = item.quantity + change;
        console.log('Current quantity:', item.quantity, 'New quantity:', newQuantity, 'Max stock:', item.max_stock);
        
        if (newQuantity <= 0) {
            removeFromCart(specId);
            return;
        }
        
        if (newQuantity <= item.max_stock) {
            item.quantity = newQuantity;
            item.total = item.quantity * item.price;
            updateCartDisplay();
            console.log('Quantity updated successfully');
        } else {
            showNotification('Cannot exceed stock limit of ' + item.max_stock, 'warning');
        }
    } else {
        console.error('Item not found in cart:', specId);
    }
}

function updateCartDisplay() {
    var cartItemsDiv = document.getElementById('cartItems');
    
    if (cart.length === 0) {
        cartItemsDiv.innerHTML = 
            '<div class="empty-cart">' +
                '<i class="fas fa-shopping-cart fa-3x opacity-25 mb-3"></i>' +
                '<p class="mb-1">No items in cart</p>' +
                '<small>Click on products to add them</small>' +
            '</div>';
        document.getElementById('completeSaleBtn').disabled = true;
    } else {
        var cartHtml = '';
        for (var i = 0; i < cart.length; i++) {
            var item = cart[i];
            cartHtml += 
                '<div class="cart-item">' +
                    '<div class="d-flex justify-content-between align-items-start mb-2">' +
                        '<div class="flex-grow-1">' +
                            '<h6 class="mb-1 fw-bold cart-product-name">' + item.name + '</h6>' +
                            '<small class="text-info fw-semibold">' + item.specification + '</small><br>' +
                            '<small class="cart-product-code">' + item.code + '</small>' +
                        '</div>' +
                        '<button type="button" class="remove-btn" onclick="removeFromCart(' + item.spec_id + ')" title="Remove item">' +
                            '<i class="fas fa-times"></i>' +
                        '</button>' +
                    '</div>' +
                    '<div class="d-flex justify-content-between align-items-center">' +
                        '<div class="quantity-controls">' +
                            '<button type="button" class="quantity-btn" onclick="updateQuantity(' + item.spec_id + ', -1)" title="Decrease quantity">' +
                                '<i class="fas fa-minus"></i>' +
                            '</button>' +
                            '<span class="quantity-input">' + item.quantity + '</span>' +
                            '<button type="button" class="quantity-btn" onclick="updateQuantity(' + item.spec_id + ', 1)" title="Increase quantity">' +
                                '<i class="fas fa-plus"></i>' +
                            '</button>' +
                        '</div>' +
                        '<div class="text-end">' +
                            '<div class="small cart-price-text">' + formatCurrency(item.price) + ' × ' + item.quantity + '</div>' +
                            '<div class="fw-bold text-success">' + formatCurrency(item.total) + '</div>' +
                        '</div>' +
                    '</div>' +
                '</div>';
        }
        cartItemsDiv.innerHTML = cartHtml;
        document.getElementById('completeSaleBtn').disabled = false;
    }
    
    updateTotals();
    document.getElementById('saleItemsJson').value = JSON.stringify(cart);
    
    console.log('Cart updated, current cart:', cart);
}

function updateTotals() {
    var subtotal = 0;
    for (var i = 0; i < cart.length; i++) {
        subtotal += cart[i].total;
    }
    
    var discount = parseFloat(document.getElementById('discount').value) || 0;
    var total = Math.max(0, subtotal - discount);
    
    document.getElementById('subtotal').textContent = formatCurrency(subtotal);
    document.getElementById('total').textContent = formatCurrency(total);
}

function formatCurrency(amount) {
    return '₱' + parseFloat(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
}

function showNotification(message, type) {
    if (typeof type === 'undefined') type = 'info';
    
    // Create notification element
    var notification = document.createElement('div');
    notification.className = 'alert alert-' + type + ' alert-dismissible fade show position-fixed animate__animated animate__slideInRight';
    notification.style.cssText = 
        'top: 100px; ' +
        'right: 20px; ' +
        'z-index: 1060; ' +
        'min-width: 300px; ' +
        'color: #fff;' +
        'border: none;' +
        'backdrop-filter: blur(4px);';

    var bgColor;
    switch (type) {
        case 'success': bgColor = 'rgba(25, 135, 84, 0.9)'; break;
        case 'danger': bgColor = 'rgba(220, 53, 69, 0.9)'; break;
        case 'warning': bgColor = 'rgba(255, 193, 7, 0.9)'; break;
        case 'info': 
        default: bgColor = 'rgba(13, 110, 253, 0.9)'; break;
    }

    notification.style.backgroundColor = bgColor;

    notification.innerHTML = 
        message +
        '<button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>';
    
    document.body.appendChild(notification);
    
    setTimeout(function() {
        if (notification && notification.parentNode) {
            notification.classList.add('animate__slideOutRight');
            setTimeout(function() {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 300);
        }
    }, 3000);
}

// Update totals when discount changes
document.getElementById('discount').addEventListener('input', function() {
    var subtotal = 0;
    for (var i = 0; i < cart.length; i++) {
        subtotal += cart[i].total;
    }
    var maxDiscount = subtotal;
    
    if (parseFloat(this.value) > maxDiscount) {
        this.value = maxDiscount.toFixed(2);
        showNotification('Discount cannot exceed subtotal amount', 'warning');
    }
    
    updateTotals();
});

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded - Initializing cart with specifications');
    updateCartDisplay();
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            clearSearch();
        }
        if (e.ctrlKey && e.key === 'Enter' && cart.length > 0) {
            document.getElementById('completeSaleBtn').click();
        }
    });
    
    console.log('Sales page with specifications initialized successfully');
});
</script>

<style>
.product-card {
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: 2px solid transparent;
    background: linear-gradient(100deg,rgb(90, 103, 216),rgba(118, 75, 162, 0.53));
}

.product-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    border-color: var(--primary-color);
}

.product-card:active {
    transform: translateY(-4px) scale(0.98);
}

.cart-item {
    background: #ffffff;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    padding: 1rem;
    margin-bottom: 0.75rem;
    transition: all 0.3s ease;
    color: #2d3748;
}

.cart-item:hover {
    border-color: var(--primary-color);
    box-shadow: 0 4px 15px rgba(37, 99, 235, 0.1);
}

.cart-item h6 {
    color: #2d3748 !important;
    margin-bottom: 0.5rem;
    font-weight: bold;
}

.cart-item small {
    color: #718096 !important;
}

.text-info.fw-