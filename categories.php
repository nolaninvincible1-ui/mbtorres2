<?php
require_once 'config.php';
require_once 'includes/header.php';

// Handle category operations
if ($_POST) {
    if (isset($_POST['add_category'])) {
        if (!canAdd()) {
            $_SESSION['error'] = 'Access denied. You do not have permission to add categories.';
            redirect('categories.php');
        }
        
        $category_name = trim($_POST['category_name']);
        $description = trim($_POST['description']);
        
        $errors = array();
        if (empty($category_name)) $errors[] = 'Category name is required';
        
        // Check if category already exists
        if (empty($errors)) {
            try {
                $db = new Database();
                $db->query('SELECT category_id FROM categories WHERE category_name = :category_name AND status = "active"');
                $db->bind(':category_name', $category_name);
                if ($db->single()) {
                    $errors[] = 'Category already exists';
                }
                
                if (empty($errors)) {
                    $db->query('INSERT INTO categories (category_name, description) VALUES (:category_name, :description)');
                    $db->bind(':category_name', $category_name);
                    $db->bind(':description', $description);
                    if ($db->execute()) {
                        $category_id = $db->lastInsertId();
                        
                        // Log the activity
                        logActivity('create', "Added new category: $category_name", 'categories', $category_id, 
                            null, 
                            array(
                                'category_name' => $category_name,
                                'description' => $description
                            )
                        );
                        
                        $_SESSION['success'] = 'Category added successfully!';
                    } else {
                        $_SESSION['error'] = 'Failed to add category!';
                    }
                    redirect('categories.php');
                }
            } catch (Exception $e) {
                $_SESSION['error'] = 'Database error: ' . $e->getMessage();
                redirect('categories.php');
            }
        }
    }
    
    if (isset($_POST['edit_category'])) {
        if (!canEdit()) {
            $_SESSION['error'] = 'Access denied. You do not have permission to edit categories.';
            redirect('categories.php');
        }
        
        $category_id = (int)$_POST['category_id'];
        $category_name = trim($_POST['category_name']);
        $description = trim($_POST['description']);
        
        // Get old data for logging
        $db = new Database();
        $db->query('SELECT * FROM categories WHERE category_id = :category_id');
        $db->bind(':category_id', $category_id);
        $old_data = $db->single();
        
        try {
            $db->query('UPDATE categories SET category_name = :category_name, description = :description WHERE category_id = :category_id');
            $db->bind(':category_name', $category_name);
            $db->bind(':description', $description);
            $db->bind(':category_id', $category_id);
            
            if ($db->execute()) {
                // Log the activity
                logActivity('update', "Updated category: $category_name", 'categories', $category_id, 
                    array(
                        'category_name' => $old_data['category_name'],
                        'description' => $old_data['description']
                    ),
                    array(
                        'category_name' => $category_name,
                        'description' => $description
                    )
                );
                
                $_SESSION['success'] = 'Category updated successfully!';
            } else {
                $_SESSION['error'] = 'Failed to update category!';
            }
        } catch (Exception $e) {
            $_SESSION['error'] = 'Database error: ' . $e->getMessage();
        }
        redirect('categories.php');
    }
}

// Handle delete - FIXED to actually delete from database
if (isset($_GET['delete'])) {
    if (!canDelete()) {
        $_SESSION['error'] = 'Access denied. You do not have permission to delete categories.';
        redirect('categories.php');
    }
    
    $category_id = (int)$_GET['delete'];
    
    try {
        $db = new Database();
        
        // Get category data for logging
        $db->query('SELECT * FROM categories WHERE category_id = :category_id');
        $db->bind(':category_id', $category_id);
        $category_data = $db->single();
        
        // Check if category has products
        $db->query('SELECT COUNT(*) as count FROM products WHERE category_id = :category_id AND status = "active"');
        $db->bind(':category_id', $category_id);
        $result = $db->single();
        
        if ($result['count'] > 0) {
            $_SESSION['error'] = 'Cannot delete category. It has ' . $result['count'] . ' active products.';
        } else {
            // HARD DELETE from database
            $db->query('DELETE FROM categories WHERE category_id = :category_id');
            $db->bind(':category_id', $category_id);
            
            if ($db->execute()) {
                // Log the activity
                logActivity('delete', "Permanently deleted category: " . $category_data['category_name'], 'categories', $category_id, $category_data, null);
                
                $_SESSION['success'] = 'Category permanently deleted from database!';
            } else {
                $_SESSION['error'] = 'Failed to delete category!';
            }
        }
    } catch (Exception $e) {
        $_SESSION['error'] = 'Database error: ' . $e->getMessage();
    }
    
    redirect('categories.php');
}
// Get all categories with product count
$db = new Database();
$db->query('
    SELECT c.*, COUNT(p.product_id) as product_count 
    FROM categories c 
    LEFT JOIN products p ON c.category_id = p.category_id AND p.status = "active"
    WHERE c.status = "active" 
    GROUP BY c.category_id 
    ORDER BY c.category_name
');
$categories = $db->resultset();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-tags"></i> Categories Management</h2>
    <?php if (canAdd()): ?>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
        <i class="fas fa-plus"></i> Add Category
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
        <h5 class="mb-0"><i class="fas fa-list"></i> Categories List</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="categoriesTable" class="table table-hover">
                <thead>
                    <tr>
                        <th>Category Name</th>
                        <th>Description</th>
                        <th>Products Count</th>
                        <th>Created Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><strong><?php echo $category['category_name']; ?></strong></td>
                        <td><?php echo $category['description']; ?></td>
                        <td>
                            <span class="badge bg-info"><?php echo $category['product_count']; ?> products</span>
                        </td>
                        <td><?php echo formatDate($category['created_at']); ?></td>
                        <td>
                            <div class="btn-group" role="group">
                                <?php if (canEdit()): ?>
                                <button class="btn btn-sm btn-outline-primary" 
                                        onclick="editCategory(<?php echo htmlspecialchars(json_encode($category)); ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <?php else: ?>
                                <button class="btn btn-sm btn-outline-secondary" disabled title="Staff cannot edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <?php endif; ?>
                                
                                <?php if (canDelete()): ?>
                                <a href="?delete=<?php echo $category['category_id']; ?>" 
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Are you sure? This will affect <?php echo $category['product_count']; ?> products.')">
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

<!-- Add Category Modal -->
<?php if (canAdd()): ?>
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus"></i> Add New Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Name *</label>
                        <input type="text" class="form-control" name="category_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Edit Category Modal -->
<?php if (canEdit()): ?>
<div class="modal fade" id="editCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="category_id" id="edit_category_id">
                    <div class="mb-3">
                        <label class="form-label">Category Name *</label>
                        <input type="text" class="form-control" name="category_name" id="edit_category_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="edit_description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_category" class="btn btn-primary">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>

<script>
$(document).ready(function() {
    $('#categoriesTable').DataTable({
        responsive: true,
        pageLength: 25
    });
});

<?php if (canEdit()): ?>
function editCategory(category) {
    document.getElementById('edit_category_id').value = category.category_id;
    document.getElementById('edit_category_name').value = category.category_name;
    document.getElementById('edit_description').value = category.description || '';
    
    var modal = new bootstrap.Modal(document.getElementById('editCategoryModal'));
    modal.show();
}
<?php endif; ?>
</script>