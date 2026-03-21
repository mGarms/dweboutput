<?php
session_start();
include '../includes/dbconnect.php';
include '../includes/auth_check.php';

check_admin();

$page_title = "Manage Categories";

// Handle category update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_category'])) {
    $category_id = (int)$_POST['category_id'];
    $category_name = mysqli_real_escape_string($conn, trim($_POST['category_name']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $image_url = mysqli_real_escape_string($conn, trim($_POST['image_url']));
    
    $update_query = "UPDATE categories SET category_name = ?, description = ?, image_url = ? WHERE category_id = ?";
    $stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($stmt, "sssi", $category_name, $description, $image_url, $category_id);
    
    if (mysqli_stmt_execute($stmt)) {
        $success = "Category updated successfully!";
    } else {
        $error = "Failed to update category";
    }
}

// Handle new category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $category_name = mysqli_real_escape_string($conn, trim($_POST['category_name']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $image_url = mysqli_real_escape_string($conn, trim($_POST['image_url']));
    
    $insert_query = "INSERT INTO categories (category_name, description, image_url) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $insert_query);
    mysqli_stmt_bind_param($stmt, "sss", $category_name, $description, $image_url);
    
    if (mysqli_stmt_execute($stmt)) {
        $success = "Category added successfully!";
    } else {
        $error = "Failed to add category. Name might already exist.";
    }
}

// Get all categories
$categories_query = "SELECT * FROM categories ORDER BY category_name";
$categories_result = mysqli_query($conn, $categories_query);
?>

<?php include '../includes/header.php'; ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-tag-fill"></i> Manage Categories</h2>
                <div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                        <i class="bi bi-plus-circle"></i> Add Category
                    </button>
                    <a href="dashboard.php" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
            </div>

            <?php if (isset($success)): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo htmlspecialchars($success); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <!-- Categories Grid -->
            <div class="row g-4">
                <?php while ($category = mysqli_fetch_assoc($categories_result)): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <div style="height: 200px; overflow: hidden;">
                            <img src="<?php echo htmlspecialchars($category['image_url']); ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo htmlspecialchars($category['category_name']); ?>"
                                 style="height: 100%; object-fit: cover;"
                                 onerror="this.src='https://via.placeholder.com/500x300?text=No+Image'">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($category['category_name']); ?></h5>
                            <p class="card-text text-muted small"><?php echo htmlspecialchars($category['description']); ?></p>
                            <button class="btn btn-sm btn-primary w-100" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editModal<?php echo $category['category_id']; ?>">
                                <i class="bi bi-pencil"></i> Edit Category
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Edit Modal for this category -->
                <div class="modal fade" id="editModal<?php echo $category['category_id']; ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Category</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST">
                                <div class="modal-body">
                                    <input type="hidden" name="category_id" value="<?php echo $category['category_id']; ?>">
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Category Name</label>
                                        <input type="text" class="form-control" name="category_name" 
                                               value="<?php echo htmlspecialchars($category['category_name']); ?>" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control" name="description" rows="2"><?php echo htmlspecialchars($category['description']); ?></textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Image URL</label>
                                        <input type="url" class="form-control" name="image_url" 
                                               value="<?php echo htmlspecialchars($category['image_url']); ?>" 
                                               placeholder="https://example.com/image.jpg" required>
                                        <small class="text-muted">Tip: Use Unsplash.com and add ?w=500 to the URL</small>
                                    </div>
                                    
                                    <!-- Image Preview -->
                                    <div class="mb-3">
                                        <label class="form-label">Current Image Preview</label>
                                        <div style="height: 150px; overflow: hidden; border-radius: 8px;">
                                            <img src="<?php echo htmlspecialchars($category['image_url']); ?>" 
                                                 style="width: 100%; height: 100%; object-fit: cover;"
                                                 onerror="this.src='https://via.placeholder.com/500x300?text=No+Image'">
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" name="update_category" class="btn btn-primary">
                                        <i class="bi bi-check-circle"></i> Update Category
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Category</h5>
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
                        <textarea class="form-control" name="description" rows="2"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Image URL *</label>
                        <input type="url" class="form-control" name="image_url" 
                               placeholder="https://images.unsplash.com/photo-xxxx?w=500" required>
                        <small class="text-muted">
                            <strong>Tip:</strong> Go to <a href="https://unsplash.com" target="_blank">Unsplash.com</a>, 
                            find an image, right-click → Copy Image Address, then add ?w=500 to the end
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_category" class="btn btn-success">
                        <i class="bi bi-plus-circle"></i> Add Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.card:hover {
    transform: translateY(-5px);
    transition: transform 0.3s ease;
}
</style>

<?php include '../includes/footer.php'; ?>
