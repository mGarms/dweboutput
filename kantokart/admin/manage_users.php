<?php
session_start();
include '../includes/dbconnect.php';
include '../includes/auth_check.php';

check_admin();

$page_title = "Manage Users";
$css_path = "../assets/css/style.css";
$js_path = "../assets/js/script.js";

// Handle user status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $user_id = (int)$_POST['user_id'];
    $new_status = $_POST['status'];
    
    $update_query = "UPDATE users SET status = ? WHERE user_id = ? AND role != 'admin'";
    $stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($stmt, "si", $new_status, $user_id);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: manage_users.php?success=User status updated");
        exit();
    }
}

// Get filter
$role_filter = isset($_GET['role']) ? $_GET['role'] : '';

// Build query
$query = "SELECT * FROM users WHERE 1=1";
if (!empty($role_filter) && in_array($role_filter, ['admin', 'vendor', 'customer'])) {
    $query .= " AND role = '$role_filter'";
}
$query .= " ORDER BY created_at DESC";

$users_result = mysqli_query($conn, $query);
?>
<?php include '../includes/header.php'; ?>

<div class="container py-5">
    <h2 class="mb-4"><i class="bi bi-people"></i> Manage Users</h2>
    
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo htmlspecialchars($_GET['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <!-- Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Filter by Role:</label>
                    <select class="form-select" onchange="location.href='?role='+this.value">
                        <option value="">All Users</option>
                        <option value="admin" <?php echo $role_filter === 'admin' ? 'selected' : ''; ?>>Admins</option>
                        <option value="vendor" <?php echo $role_filter === 'vendor' ? 'selected' : ''; ?>>Vendors</option>
                        <option value="customer" <?php echo $role_filter === 'customer' ? 'selected' : ''; ?>>Customers</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Users Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($user = mysqli_fetch_assoc($users_result)): ?>
                        <tr>
                            <td><?php echo $user['user_id']; ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['full_name'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td>
                                <span class="badge <?php 
                                    echo $user['role'] === 'admin' ? 'bg-danger' : 
                                        ($user['role'] === 'vendor' ? 'bg-success' : 'bg-primary'); 
                                ?>">
                                    <?php echo ucfirst($user['role']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge <?php echo $user['status'] === 'active' ? 'bg-success' : 'bg-secondary'; ?>">
                                    <?php echo ucfirst($user['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <?php if ($user['role'] !== 'admin'): ?>
                                <form method="POST" action="" class="d-inline">
                                    <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                    <input type="hidden" name="status" value="<?php echo $user['status'] === 'active' ? 'inactive' : 'active'; ?>">
                                    <button type="submit" name="update_status" 
                                            class="btn btn-sm <?php echo $user['status'] === 'active' ? 'btn-warning' : 'btn-success'; ?>"
                                            onclick="return confirm('Change user status?')">
                                        <?php echo $user['status'] === 'active' ? 'Deactivate' : 'Activate'; ?>
                                    </button>
                                </form>
                                <?php else: ?>
                                <span class="text-muted">Protected</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>