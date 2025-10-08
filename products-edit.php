<?php
require_once 'config.php';
require_once 'includes/header.php';

// Check permissions
if (!hasPermission('manager')) {
    $_SESSION['error'] = 'Access denied. Manager privileges required.';
    redirect('products.php');
}

// Get product ID
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$product_id) {
    $_SESSION['error'] = 'Invalid product ID';
    redirect('products.php');
}

// Get product details
$db = new Database();
$db->query('SELECT * FROM products WHERE product_id = :product_id');
$db->bind(':product_id', $product_id);
$product = $db->single();

if (!$product) {
    $_SESSION['error'] = 'Product not found';
    redirect('products.php');
}

// Get product specifications
$db->query('SELECT * FROM product_specifications WHERE product_id = :product_id ORDER BY spec_id');
$db->bind(':product_id', $product_id);
$specifications = $db->resultset();

// Handle form submission
if ($_POST && isset($_POST['update_product'])) {
    $product_code = trim($_POST['product_code']);
    $product_name = trim($_POST['product_name']);
    $description = trim($_POST['description']);
    $category_id = !empty($_POST['category_id']) ? $_POST['category_id'] : null;
    $supplier_id = !empty($_POST['supplier_id']) ? $_POST['supplier_id'] : null;
    $status = $_POST['status'];
    $specifications_data = json_decode($_POST['specifications'], true);
    
    $errors = array();
    
    if (empty($product_code)) $errors[] = 'Product code is required';
    if (empty($product_name)) $errors[] = 'Product name is required';
    if (empty($specifications_data) || count($specifications_data) == 0) $errors[] = 'At least one specification is required';
    
    // Validate specifications
    if (!empty($specifications_data)) {
        foreach ($specifications_data as $index => $spec) {
            $spec_num = $index + 1;
            if (empty($spec['name'])) $errors[] = 'Specification ' . $spec_num . ' name is required';
            if (!is_numeric($spec['cost_price']) || $spec['cost_price'] <= 0) $errors[] = 'Specification ' . $spec_num . ' cost price must be greater than 0';
            if (!is_numeric($spec['selling_price']) || $spec['selling_price'] <= 0) $errors[] = 'Specification ' . $spec_num . ' selling price must be greater than 0';
            if (!is_numeric($spec['min_stock_level']) || $spec['min_stock_level'] < 0) $errors[] = 'Specification ' . $spec_num . ' minimum stock level cannot be negative';
            if (empty($spec['unit'])) $errors[] = 'Specification ' . $spec_num . ' unit is required';
        }
    }
    
    // Check if product code already exists (excluding current product)
    if (empty($errors)) {
        $db = new Database();
        $db->query('SELECT product_id FROM products WHERE product_code = :product_code AND product_id != :product_id');
        $db->bind(':product_code', $product_code);
        $db->bind(':product_id', $product_id);
        if ($db->single()) {
            $errors[] = 'Product code already exists';
        }
    }
    
    if (empty($errors)) {
        try {
            // Update main product
            $db->query('
                UPDATE products 
                SET product_code = :product_code, product_name = :product_name, description = :description, 
                    category_id = :category_id, supplier_id = :supplier_id, status = :status, unit = :unit
                WHERE product_id = :product_id
            ');
            $db->bind(':product_code', $product_code);
            $db->bind(':product_name', $product_name);
            $db->bind(':description', $description);
            $db->bind(':category_id', $category_id);
            $db->bind(':supplier_id', $supplier_id);
            $db->bind(':status', $status);
            $db->bind(':unit', $specifications_data[0]['unit']);
            $db->bind(':product_id', $product_id);
            $db->execute();
            
            // Get existing spec IDs
            $existing_spec_ids = array();
            foreach ($specifications as $spec) {
                $existing_spec_ids[] = $spec['spec_id'];
            }
            $updated_spec_ids = array();
            
            // Update/insert specifications
            foreach ($specifications_data as $spec_data) {
                if (isset($spec_data['spec_id']) && !empty($spec_data['spec_id'])) {
                    // Update existing specification
                    $spec_id = $spec_data['spec_id'];
                    $updated_spec_ids[] = $spec_id;
                    
                    // Get old values for price history
                    $db->query('SELECT * FROM product_specifications WHERE spec_id = :spec_id');
                    $db->bind(':spec_id', $spec_id);
                    $old_spec = $db->single();
                    
                    $db->query('
                        UPDATE product_specifications 
                        SET specification_name = :specification_name, cost_price = :cost_price, selling_price = :selling_price, 
                            min_stock_level = :min_stock_level, unit = :unit
                        WHERE spec_id = :spec_id
                    ');
                    $db->bind(':specification_name', $spec_data['name']);
                    $db->bind(':cost_price', $spec_data['cost_price']);
                    $db->bind(':selling_price', $spec_data['selling_price']);
                    $db->bind(':min_stock_level', $spec_data['min_stock_level']);
                    $db->bind(':unit', $spec_data['unit']);
                    $db->bind(':spec_id', $spec_id);
                    $db->execute();
                    
                    // Record price changes if any
                    if ($old_spec['cost_price'] != $spec_data['cost_price'] || $old_spec['selling_price'] != $spec_data['selling_price']) {
                        $price_change_desc = 'Specification price updated: ' . $spec_data['name'] . ' - Cost: ' . $old_spec['cost_price'] . ' -> ' . $spec_data['cost_price'] . ', Selling: ' . $old_spec['selling_price'] . ' -> ' . $spec_data['selling_price'];
                        logActivity('price_change', $price_change_desc, 'product_specifications', $spec_id);
                    }
                } else {
                    // Insert new specification
                    $db->query('
                        INSERT INTO product_specifications (product_id, specification_name, cost_price, selling_price, current_stock, min_stock_level, unit) 
                        VALUES (:product_id, :specification_name, :cost_price, :selling_price, :current_stock, :min_stock_level, :unit)
                    ');
                    $db->bind(':product_id', $product_id);
                    $db->bind(':specification_name', $spec_data['name']);
                    $db->bind(':cost_price', $spec_data['cost_price']);
                    $db->bind(':selling_price', $spec_data['selling_price']);
                    $db->bind(':current_stock', isset($spec_data['current_stock']) ? $spec_data['current_stock'] : 0);
                    $db->bind(':min_stock_level', $spec_data['min_stock_level']);
                    $db->bind(':unit', $spec_data['unit']);
                    $db->execute();
                    
                    $new_spec_id = $db->lastInsertId();
                    $updated_spec_ids[] = $new_spec_id;
                }
            }
            
            // Delete removed specifications
            $specs_to_delete = array_diff($existing_spec_ids, $updated_spec_ids);
            foreach ($specs_to_delete as $spec_id) {
                $db->query('DELETE FROM product_specifications WHERE spec_id = :spec_id');
                $db->bind(':spec_id', $spec_id);
                $db->execute();
            }
            
            logActivity('product_update', 'Updated product with specifications: ' . $product_name . ' (ID: ' . $product_id . ')', $_SESSION['user_id']);
            $_SESSION['success'] = 'Product updated successfully!';
            redirect('products.php');
            
        } catch (Exception $e) {
            handleError($e->getMessage(), __FILE__, __LINE__);
            $errors[] = 'Failed to update product: ' . $e->getMessage();
        }
    }
} else {
    // Load existing data for form
    $_POST = $product;
}

// Get categories and suppliers
$db->query('SELECT * FROM categories WHERE status = "active" ORDER BY category_name');
$categories = $db->resultset();

$db->query('SELECT * FROM suppliers WHERE status = "active" ORDER BY supplier_name');
$suppliers = $db->resultset();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-edit"></i> Edit Product</h2>
    <a href="products.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Products
    </a>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger">
    <ul class="mb-0">
        <?php foreach ($errors as $error): ?>
            <li><?php echo $error; ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-box"></i> Product Information</h5>
    </div>
    <div class="card-body">
        <form method="POST" id="productForm">
            <!-- Basic Product Info -->
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Product Code *</label>
                        <input type="text" class="form-control" name="product_code" 
                               value="<?php echo htmlspecialchars($_POST['product_code']); ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Product Name *</label>
                        <input type="text" class="form-control" name="product_name" 
                               value="<?php echo htmlspecialchars($_POST['product_name']); ?>" required>
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description" rows="3"><?php echo htmlspecialchars($_POST['description']); ?></textarea>
            </div>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select class="form-control" name="category_id">
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['category_id']; ?>"
                                        <?php echo ($_POST['category_id'] == $category['category_id']) ? 'selected' : ''; ?>>
                                    <?php echo $category['category_name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Supplier</label>
                        <select class="form-control" name="supplier_id">
                            <option value="">Select Supplier</option>
                            <?php foreach ($suppliers as $supplier): ?>
                                <option value="<?php echo $supplier['supplier_id']; ?>"
                                        <?php echo ($_POST['supplier_id'] == $supplier['supplier_id']) ? 'selected' : ''; ?>>
                                    <?php echo $supplier['supplier_name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-control" name="status">
                            <option value="active" <?php echo $_POST['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $_POST['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>

            <hr>

            <!-- Specifications Section -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6><i class="fas fa-cog"></i> Product Specifications</h6>
                <button type="button" class="btn btn-success btn-sm" onclick="addSpecification()">
                    <i class="fas fa-plus"></i> Add Another Specification
                </button>
            </div>

            <div id="specifications-container">
                <?php if (!empty($specifications)): ?>
                    <?php foreach ($specifications as $index => $spec): ?>
                    <div class="specification-item card mb-3">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-tag"></i> Specification #<?php echo $index + 1; ?></span>
                            <?php if (count($specifications) > 1): ?>
                            <button type="button" class="btn btn-danger btn-sm remove-spec" onclick="removeSpecification(this)">
                                <i class="fas fa-trash"></i>
                            </button>
                            <?php else: ?>
                            <button type="button" class="btn btn-danger btn-sm remove-spec" onclick="removeSpecification(this)" style="display: none;">
                                <i class="fas fa-trash"></i>
                            </button>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <input type="hidden" class="spec-id" value="<?php echo $spec['spec_id']; ?>">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Specification Name *</label>
                                        <input type="text" class="form-control spec-name" value="<?php echo htmlspecialchars($spec['specification_name']); ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Cost Price *</label>
                                        <div class="input-group">
                                            <span class="input-group-text">₱</span>
                                            <input type="number" step="0.01" class="form-control spec-cost-price" value="<?php echo $spec['cost_price']; ?>" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Selling Price *</label>
                                        <div class="input-group">
                                            <span class="input-group-text">₱</span>
                                            <input type="number" step="0.01" class="form-control spec-selling-price" value="<?php echo $spec['selling_price']; ?>" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <label class="form-label">Unit *</label>
                                        <input type="text" class="form-control spec-unit" value="<?php echo htmlspecialchars($spec['unit']); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <label class="form-label">Current Stock</label>
                                        <input type="number" class="form-control spec-current-stock" value="<?php echo $spec['current_stock']; ?>" readonly>
                                        <small class="text-muted">Use Stock Movement</small>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <label class="form-label">Min Stock Level</label>
                                        <input type="number" class="form-control spec-min-stock" value="<?php echo $spec['min_stock_level']; ?>" min="0">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- If no specifications, show default one -->
                    <div class="specification-item card mb-3">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-tag"></i> Specification #1</span>
                            <button type="button" class="btn btn-danger btn-sm remove-spec" onclick="removeSpecification(this)" style="display: none;">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        <div class="card-body">
                            <input type="hidden" class="spec-id" value="">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Specification Name *</label>
                                        <input type="text" class="form-control spec-name" placeholder="e.g., Default" value="Default" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Cost Price *</label>
                                        <div class="input-group">
                                            <span class="input-group-text">₱</span>
                                            <input type="number" step="0.01" class="form-control spec-cost-price" 
                                                   value="<?php echo isset($product['cost_price']) ? $product['cost_price'] : 0; ?>" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Selling Price *</label>
                                        <div class="input-group">
                                            <span class="input-group-text">₱</span>
                                            <input type="number" step="0.01" class="form-control spec-selling-price" 
                                                   value="<?php echo isset($product['selling_price']) ? $product['selling_price'] : 0; ?>" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <label class="form-label">Unit *</label>
                                        <input type="text" class="form-control spec-unit" 
                                               value="<?php echo htmlspecialchars(isset($product['unit']) ? $product['unit'] : 'pcs'); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <label class="form-label">Current Stock</label>
                                        <input type="number" class="form-control spec-current-stock" 
                                               value="<?php echo isset($product['current_stock']) ? $product['current_stock'] : 0; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <label class="form-label">Min Stock Level</label>
                                        <input type="number" class="form-control spec-min-stock" 
                                               value="<?php echo isset($product['min_stock_level']) ? $product['min_stock_level'] : 5; ?>" min="0">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <input type="hidden" name="specifications" id="specifications-data">
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="products.php" class="btn btn-secondary me-md-2">Cancel</a>
                <button type="submit" name="update_product" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Product
                </button>
            </div>
        </form>
    </div>
</div>

<script>
var specificationCount = <?php echo count($specifications) > 0 ? count($specifications) : 1; ?>;

function addSpecification() {
    specificationCount++;
    
    var container = document.getElementById('specifications-container');
    var newSpec = document.createElement('div');
    newSpec.className = 'specification-item card mb-3';
    newSpec.innerHTML = 
        '<div class="card-header d-flex justify-content-between align-items-center">' +
            '<span><i class="fas fa-tag"></i> Specification #' + specificationCount + '</span>' +
            '<button type="button" class="btn btn-danger btn-sm remove-spec" onclick="removeSpecification(this)">' +
                '<i class="fas fa-trash"></i>' +
            '</button>' +
        '</div>' +
        '<div class="card-body">' +
            '<input type="hidden" class="spec-id" value="">' +
            '<div class="row">' +
                '<div class="col-md-12">' +
                    '<div class="mb-3">' +
                        '<label class="form-label">Specification Name *</label>' +
                        '<input type="text" class="form-control spec-name" placeholder="e.g., Small, Medium, Large, 1kg, 5kg, etc." required>' +
                    '</div>' +
                '</div>' +
            '</div>' +
            '<div class="row">' +
                '<div class="col-md-3">' +
                    '<div class="mb-3">' +
                        '<label class="form-label">Cost Price *</label>' +
                        '<div class="input-group">' +
                            '<span class="input-group-text">₱</span>' +
                            '<input type="number" step="0.01" class="form-control spec-cost-price" required>' +
                        '</div>' +
                    '</div>' +
                '</div>' +
                '<div class="col-md-3">' +
                    '<div class="mb-3">' +
                        '<label class="form-label">Selling Price *</label>' +
                        '<div class="input-group">' +
                            '<span class="input-group-text">₱</span>' +
                            '<input type="number" step="0.01" class="form-control spec-selling-price" required>' +
                        '</div>' +
                    '</div>' +
                '</div>' +
                '<div class="col-md-2">' +
                    '<div class="mb-3">' +
                        '<label class="form-label">Unit *</label>' +
                        '<input type="text" class="form-control spec-unit" placeholder="pcs, kg, etc." value="pcs" required>' +
                    '</div>' +
                '</div>' +
                '<div class="col-md-2">' +
                    '<div class="mb-3">' +
                        '<label class="form-label">Current Stock</label>' +
                        '<input type="number" class="form-control spec-current-stock" value="0" readonly>' +
                        '<small class="text-muted">Use Stock Movement</small>' +
                    '</div>' +
                '</div>' +
                '<div class="col-md-2">' +
                    '<div class="mb-3">' +
                        '<label class="form-label">Min Stock Level</label>' +
                        '<input type="number" class="form-control spec-min-stock" value="5" min="0">' +
                    '</div>' +
                '</div>' +
            '</div>' +
        '</div>';
    
    container.appendChild(newSpec);
    updateRemoveButtons();
}

function removeSpecification(button) {
    var specItem = button.closest('.specification-item');
    specItem.remove();
    
    renumberSpecifications();
    updateRemoveButtons();
}

function renumberSpecifications() {
    var specs = document.querySelectorAll('.specification-item');
    specificationCount = specs.length;
    
    for (var i = 0; i < specs.length; i++) {
        var header = specs[i].querySelector('.card-header span');
        header.innerHTML = '<i class="fas fa-tag"></i> Specification #' + (i + 1);
    }
}

function updateRemoveButtons() {
    var specs = document.querySelectorAll('.specification-item');
    var removeButtons = document.querySelectorAll('.remove-spec');
    
    for (var i = 0; i < removeButtons.length; i++) {
        if (specs.length > 1) {
            removeButtons[i].style.display = 'inline-block';
        } else {
            removeButtons[i].style.display = 'none';
        }
    }
}

// Form submission handler
document.getElementById('productForm').addEventListener('submit', function(e) {
    var specifications = [];
    var specItems = document.querySelectorAll('.specification-item');
    
    for (var i = 0; i < specItems.length; i++) {
        var item = specItems[i];
        var spec_id = item.querySelector('.spec-id').value;
        var spec = {
            name: item.querySelector('.spec-name').value,
            cost_price: parseFloat(item.querySelector('.spec-cost-price').value),
            selling_price: parseFloat(item.querySelector('.spec-selling-price').value),
            unit: item.querySelector('.spec-unit').value,
            current_stock: parseInt(item.querySelector('.spec-current-stock').value),
            min_stock_level: parseInt(item.querySelector('.spec-min-stock').value)
        };
        
        if (spec_id) {
            spec.spec_id = spec_id;
        }
        
        specifications.push(spec);
    }
    
    document.getElementById('specifications-data').value = JSON.stringify(specifications);
});

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    updateRemoveButtons();
});
</script>

<style>
.specification-item {
    border-left: 4px solid #007bff;
    transition: all 0.3s ease;
}

.specification-item:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.card-header {
    background: linear-gradient(135deg, #f8f9ff, #e6e9ff);
}

.remove-spec {
    transition: all 0.3s ease;
}

.remove-spec:hover {
    transform: scale(1.1);
}
</style>

<?php require_once 'includes/footer.php'; ?>