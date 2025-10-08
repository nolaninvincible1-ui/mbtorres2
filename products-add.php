<?php
require_once 'config.php';
require_once 'includes/header.php';

// Check permissions - Staff CAN add products
if (!canAdd()) {
    $_SESSION['error'] = 'Access denied. You do not have permission to add products.';
    redirect('products.php');
}

// Handle form submission
if ($_POST && isset($_POST['add_product'])) {
    $product_code = trim($_POST['product_code']);
    $product_name = trim($_POST['product_name']);
    $description = trim($_POST['description']);
    $category_id = !empty($_POST['category_id']) ? $_POST['category_id'] : null;
    $supplier_id = !empty($_POST['supplier_id']) ? $_POST['supplier_id'] : null;
    $specifications = json_decode($_POST['specifications'], true);

    $errors = array();

    if (empty($product_code)) $errors[] = 'Product code is required';
    if (empty($product_name)) $errors[] = 'Product name is required';
    if (empty($specifications) || count($specifications) == 0) $errors[] = 'At least one specification is required';

    // Validate specifications
    if (!empty($specifications)) {
        foreach ($specifications as $index => $spec) {
            $spec_num = $index + 1;
            if (empty($spec['name'])) $errors[] = "Specification #{$spec_num} name is required";
            if (!is_numeric($spec['cost_price']) || $spec['cost_price'] < 0) $errors[] = "Specification #{$spec_num} cost price must be a non-negative number";
            if (!is_numeric($spec['selling_price']) || $spec['selling_price'] <= 0) $errors[] = "Specification #{$spec_num} selling price must be greater than 0";
            if (!is_numeric($spec['current_stock']) || $spec['current_stock'] < 0) $errors[] = "Specification #{$spec_num} initial stock cannot be negative";
            if (!is_numeric($spec['min_stock_level']) || $spec['min_stock_level'] < 0) $errors[] = "Specification #{$spec_num} minimum stock level cannot be negative";
            if (empty($spec['unit'])) $errors[] = "Specification #{$spec_num} unit is required";
            if ($spec['current_stock'] > 0 && empty($spec['purchase_date'])) $errors[] = "Specification #{$spec_num} purchase date is required when adding initial stock";
        }
    }

    // Check if product code already exists
    if (empty($errors)) {
        $db = new Database();
        $db->query('SELECT product_id FROM products WHERE product_code = :product_code');
        $db->bind(':product_code', $product_code);
        if ($db->single()) {
            $errors[] = 'Product code already exists';
        }
    }

    if (empty($errors)) {
        try {
            $db = new Database();
            $db->beginTransaction();

            // Insert main product
            $db->query('
                INSERT INTO products (product_code, product_name, description, category_id, supplier_id, unit)
                VALUES (:product_code, :product_name, :description, :category_id, :supplier_id, :unit)
            ');
            $db->bind(':product_code', $product_code);
            $db->bind(':product_name', $product_name);
            $db->bind(':description', $description);
            $db->bind(':category_id', $category_id);
            $db->bind(':supplier_id', $supplier_id);
            $db->bind(':unit', $specifications[0]['unit']); // Use first spec's unit as default
            $db->execute();
            $product_id = $db->lastInsertId();

            // Insert specifications and batches
            foreach ($specifications as $spec) {
                // Insert specification (without current_stock)
                $db->query('
                    INSERT INTO product_specifications (product_id, specification_name, cost_price, selling_price, min_stock_level, unit, current_stock)
                    VALUES (:product_id, :specification_name, :cost_price, :selling_price, :min_stock_level, :unit, :current_stock)
                ');
                $db->bind(':product_id', $product_id);
                $db->bind(':specification_name', $spec['name']);
                $db->bind(':cost_price', $spec['cost_price']);
                $db->bind(':selling_price', $spec['selling_price']);
                $db->bind(':min_stock_level', $spec['min_stock_level']);
                $db->bind(':unit', $spec['unit']);
                $db->bind(':current_stock', $spec['current_stock']); // This is the compatibility column
                $db->execute();

                $spec_id = $db->lastInsertId();

                // If initial stock is provided, create the first batch
                if ($spec['current_stock'] > 0) {
                    $db->query('
                        INSERT INTO product_batches (spec_id, batch_no, quantity_received, quantity_remaining, unit_cost, purchase_date, expiration_date, created_by)
                        VALUES (:spec_id, 1, :quantity, :quantity, :unit_cost, :purchase_date, :expiration_date, :user_id)
                    ');
                    $db->bind(':spec_id', $spec_id);
                    $db->bind(':quantity', $spec['current_stock']);
                    $db->bind(':unit_cost', $spec['cost_price']);
                    $db->bind(':purchase_date', $spec['purchase_date']);
                    $db->bind(':expiration_date', !empty($spec['expiration_date']) ? $spec['expiration_date'] : null);
                    $db->bind(':user_id', $_SESSION['user_id']);
                    $db->execute();

                    $batch_id = $db->lastInsertId();

                    // Record initial stock movement linked to the batch
                    $db->query('
                        INSERT INTO stock_movements (product_id, spec_id, batch_id, movement_type, quantity, reason, user_id)
                        VALUES (:product_id, :spec_id, :batch_id, "in", :quantity, "Initial Stock - Batch 1", :user_id)
                    ');
                    $db->bind(':product_id', $product_id);
                    $db->bind(':spec_id', $spec_id);
                    $db->bind(':batch_id', $batch_id);
                    $db->bind(':quantity', $spec['current_stock']);
                    $db->bind(':user_id', $_SESSION['user_id']);
                    $db->execute();
                }
            }

            $db->commit();

            // Log the product addition
            logActivity('create', "Added new product with specifications: $product_name (Code: $product_code)", 'products', $product_id,
                null,
                array(
                    'product_code' => $product_code,
                    'product_name' => $product_name,
                    'specifications_count' => count($specifications)
                )
            );

            $_SESSION['success'] = 'Product with specifications added successfully!';
            redirect('products.php');

        } catch (Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
}

// Get categories and suppliers
$db = new Database();
$db->query('SELECT * FROM categories WHERE status = "active" ORDER BY category_name');
$categories = $db->resultset();

$db->query('SELECT * FROM suppliers WHERE status = "active" ORDER BY supplier_name');
$suppliers = $db->resultset();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-plus"></i> Add New Product</h2>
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
                               value="<?php echo isset($_POST['product_code']) ? htmlspecialchars($_POST['product_code']) : generateProductCode(); ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Product Name *</label>
                        <input type="text" class="form-control" name="product_name"
                               value="<?php echo isset($_POST['product_name']) ? htmlspecialchars($_POST['product_name']) : ''; ?>" required>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description" rows="3"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select class="form-control" name="category_id">
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['category_id']; ?>"
                                        <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $category['category_id']) ? 'selected' : ''; ?>>
                                    <?php echo $category['category_name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Supplier</label>
                        <select class="form-control" name="supplier_id">
                            <option value="">Select Supplier</option>
                            <?php foreach ($suppliers as $supplier): ?>
                                <option value="<?php echo $supplier['supplier_id']; ?>"
                                        <?php echo (isset($_POST['supplier_id']) && $_POST['supplier_id'] == $supplier['supplier_id']) ? 'selected' : ''; ?>>
                                    <?php echo $supplier['supplier_name']; ?>
                                </option>
                            <?php endforeach; ?>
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
                <!-- First specification (always present) -->
                <div class="specification-item card mb-3">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-tag"></i> Specification #1</span>
                        <button type="button" class="btn btn-danger btn-sm remove-spec" onclick="removeSpecification(this)" style="display: none;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Specification Name *</label>
                                    <input type="text" class="form-control spec-name" placeholder="e.g., Small, Medium, Large, 1kg, 5kg, etc." required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Cost Price *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">₱</span>
                                        <input type="number" step="0.01" class="form-control spec-cost-price" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Selling Price *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">₱</span>
                                        <input type="number" step="0.01" class="form-control spec-selling-price" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Unit *</label>
                                    <input type="text" class="form-control spec-unit" placeholder="pcs, kg, etc." value="pcs" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Initial Stock</label>
                                    <input type="number" class="form-control spec-current-stock" value="0" min="0">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Min Stock Level</label>
                                    <input type="number" class="form-control spec-min-stock" value="5" min="0">
                                </div>
                            </div>
                             <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Purchase Date *</label>
                                    <input type="date" class="form-control spec-purchase-date" value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Expiration Date</label>
                                    <input type="date" class="form-control spec-expiration-date">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <input type="hidden" name="specifications" id="specifications-data">

            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="products.php" class="btn btn-secondary me-md-2">Cancel</a>
                <button type="submit" name="add_product" class="btn btn-primary">
                    <i class="fas fa-save"></i> Add Product
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let specificationCount = 1;

function addSpecification() {
    specificationCount++;

    const container = document.getElementById('specifications-container');
    const newSpec = document.createElement('div');
    newSpec.className = 'specification-item card mb-3';
    newSpec.innerHTML = `
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fas fa-tag"></i> Specification #${specificationCount}</span>
            <button type="button" class="btn btn-danger btn-sm remove-spec" onclick="removeSpecification(this)">
                <i class="fas fa-trash"></i>
            </button>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-3">
                        <label class="form-label">Specification Name *</label>
                        <input type="text" class="form-control spec-name" placeholder="e.g., Small, Medium, Large, 1kg, 5kg, etc." required>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Cost Price *</label>
                        <div class="input-group">
                            <span class="input-group-text">₱</span>
                            <input type="number" step="0.01" class="form-control spec-cost-price" required>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Selling Price *</label>
                        <div class="input-group">
                            <span class="input-group-text">₱</span>
                            <input type="number" step="0.01" class="form-control spec-selling-price" required>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Unit *</label>
                        <input type="text" class="form-control spec-unit" placeholder="pcs, kg, etc." value="pcs" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Initial Stock</label>
                        <input type="number" class="form-control spec-current-stock" value="0" min="0">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Min Stock Level</label>
                        <input type="number" class="form-control spec-min-stock" value="5" min="0">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Purchase Date *</label>
                        <input type="date" class="form-control spec-purchase-date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Expiration Date</label>
                        <input type="date" class="form-control spec-expiration-date">
                    </div>
                </div>
            </div>
        </div>
    `;

    container.appendChild(newSpec);

    // Show remove button for first spec if we have more than one
    updateRemoveButtons();
}

function removeSpecification(button) {
    const specItem = button.closest('.specification-item');
    specItem.remove();

    // Renumber specifications
    renumberSpecifications();
    updateRemoveButtons();
}

function renumberSpecifications() {
    const specs = document.querySelectorAll('.specification-item');
    specs.forEach((spec, index) => {
        const header = spec.querySelector('.card-header span');
        header.innerHTML = `<i class="fas fa-tag"></i> Specification #${index + 1}`;
    });
    specificationCount = specs.length;
}

function updateRemoveButtons() {
    const specs = document.querySelectorAll('.specification-item');
    const removeButtons = document.querySelectorAll('.remove-spec');

    if (specs.length > 1) {
        removeButtons.forEach(btn => btn.style.display = 'inline-block');
    } else {
        removeButtons.forEach(btn => btn.style.display = 'none');
    }
}

// Form submission handler
document.getElementById('productForm').addEventListener('submit', function(e) {
    const specifications = [];
    const specItems = document.querySelectorAll('.specification-item');

    specItems.forEach(item => {
        const spec = {
            name: item.querySelector('.spec-name').value,
            cost_price: parseFloat(item.querySelector('.spec-cost-price').value),
            selling_price: parseFloat(item.querySelector('.spec-selling-price').value),
            unit: item.querySelector('.spec-unit').value,
            current_stock: parseInt(item.querySelector('.spec-current-stock').value),
            min_stock_level: parseInt(item.querySelector('.spec-min-stock').value),
            purchase_date: item.querySelector('.spec-purchase-date').value,
            expiration_date: item.querySelector('.spec-expiration-date').value
        };
        specifications.push(spec);
    });

    document.getElementById('specifications-data').value = JSON.stringify(specifications);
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