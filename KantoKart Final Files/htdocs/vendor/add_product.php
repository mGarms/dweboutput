<?php
session_start();
include '../includes/dbconnect.php';
include '../includes/auth_check.php';

check_vendor();

$page_title = "Add Product";

$vendor_id = $_SESSION['user_id'];
$error = '';
$success = '';

// DEBUG: Check if categories exist
$cat_check = mysqli_query($conn, "SELECT COUNT(*) as count FROM categories");
$cat_count = mysqli_fetch_assoc($cat_check);
if ($cat_count['count'] == 0) {
    $error = "No categories found in database. Please contact admin.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $category_id = (int)$_POST['category_id'];
    $photo = mysqli_real_escape_string($conn, trim($_POST['photo']));
    
    if (empty($name) || $price <= 0 || $stock < 0) {
        $error = "Please fill in all required fields correctly";
    } elseif ($category_id == 0) {
        $error = "Please select a category";
    } else {
        // Insert product with 'active' status by default
        $status = 'active';
        $query = "INSERT INTO products (vendor_id, name, description, price, stock, category_id, photo, status) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        
        if (!$stmt) {
            $error = "Database error: " . mysqli_error($conn);
        } else {
            mysqli_stmt_bind_param($stmt, "issdiiss", $vendor_id, $name, $description, $price, $stock, $category_id, $photo, $status);
            
            if (mysqli_stmt_execute($stmt)) {
                $product_id = mysqli_insert_id($conn);
                
                // Verify the product was inserted with active status
                $verify_query = "SELECT status FROM products WHERE product_id = ?";
                $verify_stmt = mysqli_prepare($conn, $verify_query);
                mysqli_stmt_bind_param($verify_stmt, "i", $product_id);
                mysqli_stmt_execute($verify_stmt);
                $verify_result = mysqli_stmt_get_result($verify_stmt);
                $verify_row = mysqli_fetch_assoc($verify_result);
                
                if ($verify_row && $verify_row['status'] === 'active') {
                    $success = "Product added successfully and is now ACTIVE!";
                } else {
                    $success = "Product added but status may not be set correctly. Please check.";
                }
                
                header("Location: /vendor/dashboard.php?success=" . urlencode($success));
                exit();
            } else {
                $error = "Failed to add product. Error: " . mysqli_stmt_error($stmt);
            }
        }
    }
}

// Get categories
$categories_query = "SELECT * FROM categories ORDER BY category_name";
$categories_result = mysqli_query($conn, $categories_query);
?>
<?php include '../includes/header.php'; ?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Add New Product</h4>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="name" class="form-label">Product Name *</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="price" class="form-label">Price (₱) *</label>
                                <input type="number" class="form-control" id="price" name="price" 
                                       step="0.01" min="0" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="stock" class="form-label">Stock Quantity *</label>
                                <input type="number" class="form-control" id="stock" name="stock" 
                                       min="0" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Category *</label>
                            <select class="form-select" id="category_id" name="category_id" required>
                                <option value="">Select Category...</option>
                                <?php while ($category = mysqli_fetch_assoc($categories_result)): ?>
                                <option value="<?php echo $category['category_id']; ?>">
                                    <?php echo htmlspecialchars($category['category_name']); ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="photo" class="form-label">Photo URL</label>
                            <input type="url" class="form-control" id="photo" name="photo" 
                                   placeholder="https://example.com/image.jpg">
                            <small class="text-muted">Enter the URL of your product image</small>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-plus-circle"></i> Add Product
                            </button>
                            <a href="/vendor/dashboard.php" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>