<?php
require_once 'config.php';
require_once 'includes/header.php';

// Handle supplier operations
if ($_POST) {
    if (isset($_POST['add_supplier'])) {
        if (!canAdd()) {
            $_SESSION['error'] = 'Access denied. You do not have permission to add suppliers.';
            redirect('suppliers.php');
        }
        
        $supplier_name = trim($_POST['supplier_name']);
        $contact_person = trim($_POST['contact_person']);
        $phone = trim($_POST['phone']);
        $email = trim($_POST['email']);
        $address = trim($_POST['address']);
        
        $errors = [];
        if (empty($supplier_name)) $errors[] = 'Supplier name is required';
        
        if (empty($errors)) {
            try {
                $db = new Database();
                $db->query('
                    INSERT INTO suppliers (supplier_name, contact_person, phone, email, address) 
                    VALUES (:supplier_name, :contact_person, :phone, :email, :address)
                ');
                $db->bind(':supplier_name', $supplier_name);
                $db->bind(':contact_person', $contact_person);
                $db->bind(':phone', $phone);
                $db->bind(':email', $email);
                $db->bind(':address', $address);
                
                if ($db->execute()) {
                    $supplier_id = $db->lastInsertId();
                    // Log action
                    logActivity('create', "Added new supplier: $supplier_name", 'suppliers', $supplier_id, null, array('supplier_name' => $supplier_name));
                
                    $_SESSION['success'] = 'Supplier added successfully!';
                } else {
                    $_SESSION['error'] = 'Failed to add supplier!';
                }
            } catch (Exception $e) {
                $_SESSION['error'] = 'Database error: ' . $e->getMessage();
            }
            redirect('suppliers.php');
        }
    }
    
    if (isset($_POST['edit_supplier'])) {
        if (!canEdit()) {
            $_SESSION['error'] = 'Access denied. You do not have permission to edit suppliers.';
            redirect('suppliers.php');
        }
        
        $supplier_id = (int)$_POST['supplier_id'];
        $supplier_name = trim($_POST['supplier_name']);
        $contact_person = trim($_POST['contact_person']);
        $phone = trim($_POST['phone']);
        $email = trim($_POST['email']);
        $address = trim($_POST['address']);
        
        // Get old data for logging
        $db = new Database();
        $db->query('SELECT * FROM suppliers WHERE supplier_id = :supplier_id');
        $db->bind(':supplier_id', $supplier_id);
        $old_data = $db->single();
        
        try {
            $db->query('
                UPDATE suppliers 
                SET supplier_name = :supplier_name, contact_person = :contact_person, 
                    phone = :phone, email = :email, address = :address 
                WHERE supplier_id = :supplier_id
            ');
            $db->bind(':supplier_name', $supplier_name);
            $db->bind(':contact_person', $contact_person);
            $db->bind(':phone', $phone);
            $db->bind(':email', $email);
            $db->bind(':address', $address);
            $db->bind(':supplier_id', $supplier_id);
            
            if ($db->execute()) {
                // Log activity
                logActivity('update', "Updated supplier: $supplier_name", 'suppliers', $supplier_id, $old_data, array('supplier_name' => $supplier_name));
                
                $_SESSION['success'] = 'Supplier updated successfully!';
            } else {
                $_SESSION['error'] = 'Failed to update supplier!';
            }
        } catch (Exception $e) {
            $_SESSION['error'] = 'Database error: ' . $e->getMessage();
        }
        redirect('suppliers.php');
    }
}

// Handle delete - FIXED to actually delete from database
if (isset($_GET['delete'])) {
    if (!canDelete()) {
        $_SESSION['error'] = 'Access denied. You do not have permission to delete suppliers.';
        redirect('suppliers.php');
    }
    
    $supplier_id = (int)$_GET['delete'];
    
    try {
        $db = new Database();
        
        // Get the supplier data for logging BEFORE deleting
        $db->query('SELECT * FROM suppliers WHERE supplier_id = :supplier_id');
        $db->bind(':supplier_id', $supplier_id);
        $supplierData = $db->single();
        
        // Check if supplier has products
        $db->query('SELECT COUNT(*) as count FROM products WHERE supplier_id = :supplier_id AND status = "active"');
        $db->bind(':supplier_id', $supplier_id);
        $result = $db->single();
        
        if ($result['count'] > 0) {
            $_SESSION['error'] = 'Cannot delete supplier. It has ' . $result['count'] . ' active products.';
        } else {
            // HARD DELETE from database
            $db->query('DELETE FROM suppliers WHERE supplier_id = :supplier_id');
            $db->bind(':supplier_id', $supplier_id);
            
            if ($db->execute()) {
                // Log activity
                logActivity('delete', "Permanently deleted supplier: " . $supplierData['supplier_name'], 'suppliers', $supplier_id, $supplierData, null);
                
                $_SESSION['success'] = 'Supplier permanently deleted from database!';
            } else {
                $_SESSION['error'] = 'Failed to delete supplier!';
            }
        }
    } catch (Exception $e) {
        $_SESSION['error'] = 'Database error: ' . $e->getMessage();
    }
    
    redirect('suppliers.php');
}

// Get all suppliers with product count
$db = new Database();
$db->query('
    SELECT s.*, COUNT(p.product_id) as product_count 
    FROM suppliers s 
    LEFT JOIN products p ON s.supplier_id = p.supplier_id AND p.status = "active"
    WHERE s.status = "active" 
    GROUP BY s.supplier_id 
    ORDER BY s.supplier_name
');
$suppliers = $db->resultset();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-truck"></i> Suppliers Management</h2>
     <?php if (canAdd()): ?>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSupplierModal">
        <i class="fas fa-plus"></i> Add Supplier
    </button>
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

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-list"></i> Suppliers List</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="suppliersTable" class="table table-hover">
                <thead>
                    <tr>
                        <th>Supplier Name</th>
                        <th>Contact Person</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Products Count</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($suppliers as $supplier): ?>
                    <tr>
                        <td><strong><?php echo $supplier['supplier_name']; ?></strong></td>
                        <td><?php echo $supplier['contact_person']; ?></td>
                        <td><?php echo $supplier['phone']; ?></td>
                        <td><?php echo $supplier['email']; ?></td>
                        <td>
                            <span class="badge bg-info"><?php echo $supplier['product_count']; ?> products</span>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <button class="btn btn-sm btn-outline-info" 
                                        onclick="viewSupplier(<?php echo htmlspecialchars(json_encode($supplier)); ?>)">
                                    <i class="fas fa-eye"></i>
                                </button>
                                
                                <?php if (canEdit()): ?>
                                <button class="btn btn-sm btn-outline-primary" 
                                        onclick="editSupplier(<?php echo htmlspecialchars(json_encode($supplier)); ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-outline-secondary" disabled title="Staff cannot edit">
                                        <i class="fas fa-lock"></i>
                                    </button>
                                <?php endif; ?>
                                
                                <?php if (canDelete()): ?>
                                <a href="?delete=<?php echo $supplier['supplier_id']; ?>" 
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Are you sure? This supplier has <?php echo $supplier['product_count']; ?> products.')">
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
    </div>
</div>

<!-- Add Supplier Modal -->
<?php if (canAdd()): ?>
<div class="modal fade" id="addSupplierModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus"></i> Add New Supplier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Supplier Name *</label>
                                <input type="text" class="form-control" name="supplier_name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Contact Person</label>
                                <input type="text" class="form-control" name="contact_person">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="phone">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" name="address" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_supplier" class="btn btn-primary">Add Supplier</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Edit Supplier Modal -->
<?php if (canEdit()): ?>
<div class="modal fade" id="editSupplierModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Supplier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="supplier_id" id="edit_supplier_id">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Supplier Name *</label>
                                <input type="text" class="form-control" name="supplier_name" id="edit_supplier_name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Contact Person</label>
                                <input type="text" class="form-control" name="contact_person" id="edit_contact_person">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="phone" id="edit_phone">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="edit_email">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" name="address" id="edit_address" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_supplier" class="btn btn-primary">Update Supplier</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- View Supplier Modal -->
<div class="modal fade" id="viewSupplierModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-eye"></i> Supplier Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="supplierDetails">
                <!-- Supplier details will be loaded here -->
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<script>
$(document).ready(function() {
    $('#suppliersTable').DataTable({
        responsive: true,
        pageLength: 25
    });
});

<?php if (canEdit()): ?>
function editSupplier(supplier) {
    document.getElementById('edit_supplier_id').value = supplier.supplier_id;
    document.getElementById('edit_supplier_name').value = supplier.supplier_name;
    document.getElementById('edit_contact_person').value = supplier.contact_person || '';
    document.getElementById('edit_phone').value = supplier.phone || '';
    document.getElementById('edit_email').value = supplier.email || '';
    document.getElementById('edit_address').value = supplier.address || '';
    
    var modal = new bootstrap.Modal(document.getElementById('editSupplierModal'));
    modal.show();
}
<?php endif; ?>

function viewSupplier(supplier) {
    const detailsHtml = `
        <div class="row">
            <div class="col-sm-4"><strong>Supplier Name:</strong></div>
            <div class="col-sm-8">${supplier.supplier_name}</div>
        </div>
        <hr>
        <div class="row">
            <div class="col-sm-4"><strong>Contact Person:</strong></div>
            <div class="col-sm-8">${supplier.contact_person || 'N/A'}</div>
        </div>
        <hr>
        <div class="row">
            <div class="col-sm-4"><strong>Phone:</strong></div>
            <div class="col-sm-8">${supplier.phone || 'N/A'}</div>
        </div>
        <hr>
        <div class="row">
            <div class="col-sm-4"><strong>Email:</strong></div>
            <div class="col-sm-8">${supplier.email || 'N/A'}</div>
        </div>
        <hr>
        <div class="row">
            <div class="col-sm-4"><strong>Address:</strong></div>
            <div class="col-sm-8">${supplier.address || 'N/A'}</div>
        </div>
        <hr>
        <div class="row">
            <div class="col-sm-4"><strong>Products Count:</strong></div>
            <div class="col-sm-8"><span class="badge bg-info">${supplier.product_count} products</span></div>
        </div>
    `;
    
    document.getElementById('supplierDetails').innerHTML = detailsHtml;
    
    var modal = new bootstrap.Modal(document.getElementById('viewSupplierModal'));
    modal.show();
}
</script>