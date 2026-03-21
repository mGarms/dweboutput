<?php
session_start();
include '../includes/dbconnect.php';
include '../includes/auth_check.php';

check_admin();

$page_title = "Vendor Approvals";

// Handle approval/rejection
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vendor_id = (int)$_POST['vendor_id'];
    $action = $_POST['action'];
    
    if ($action === 'approve') {
        $update_query = "UPDATE users SET status = 'active' WHERE user_id = ? AND role = 'vendor'";
        $stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($stmt, "i", $vendor_id);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = "Vendor approved successfully!";
        } else {
            $error = "Failed to approve vendor";
        }
    } elseif ($action === 'reject') {
        $update_query = "UPDATE users SET status = 'inactive' WHERE user_id = ? AND role = 'vendor'";
        $stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($stmt, "i", $vendor_id);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = "Vendor rejected";
        } else {
            $error = "Failed to reject vendor";
        }
    }
}

// Get pending vendors
$pending_query = "SELECT * FROM users WHERE role = 'vendor' AND status = 'inactive' ORDER BY created_at DESC";
$pending_result = mysqli_query($conn, $pending_query);

// Get approved vendors
$approved_query = "SELECT * FROM users WHERE role = 'vendor' AND status = 'active' ORDER BY created_at DESC";
$approved_result = mysqli_query($conn, $approved_query);
?>

<?php include '../includes/header.php'; ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-shop"></i> Vendor Approval Management</h2>
                <a href="dashboard.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Dashboard
                </a>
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

            <!-- Pending Vendors -->
            <div class="card mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-hourglass-split"></i> Pending Vendor Approvals</h5>
                </div>
                <div class="card-body">
                    <?php if (mysqli_num_rows($pending_result) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Username</th>
                                    <th>Full Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Address</th>
                                    <th>Registered</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($vendor = mysqli_fetch_assoc($pending_result)): ?>
                                <tr>
                                    <td><?php echo $vendor['user_id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($vendor['username']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($vendor['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($vendor['email']); ?></td>
                                    <td><?php echo htmlspecialchars($vendor['phone']); ?></td>
                                    <td><?php echo htmlspecialchars($vendor['address']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($vendor['created_at'])); ?></td>
                                    <td>
                                        <form method="POST" class="d-inline" onsubmit="return confirm('Approve this vendor?');">
                                            <input type="hidden" name="vendor_id" value="<?php echo $vendor['user_id']; ?>">
                                            <input type="hidden" name="action" value="approve">
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="bi bi-check-circle"></i> Approve
                                            </button>
                                        </form>
                                        <form method="POST" class="d-inline" onsubmit="return confirm('Reject this vendor?');">
                                            <input type="hidden" name="vendor_id" value="<?php echo $vendor['user_id']; ?>">
                                            <input type="hidden" name="action" value="reject">
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-x-circle"></i> Reject
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <p class="text-muted text-center py-3">No pending vendor approvals</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Approved Vendors -->
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-check-circle"></i> Approved Vendors</h5>
                </div>
                <div class="card-body">
                    <?php if (mysqli_num_rows($approved_result) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Username</th>
                                    <th>Full Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($vendor = mysqli_fetch_assoc($approved_result)): ?>
                                <tr>
                                    <td><?php echo $vendor['user_id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($vendor['username']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($vendor['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($vendor['email']); ?></td>
                                    <td><?php echo htmlspecialchars($vendor['phone']); ?></td>
                                    <td><span class="badge bg-success">Active</span></td>
                                    <td>
                                        <form method="POST" class="d-inline" onsubmit="return confirm('Deactivate this vendor?');">
                                            <input type="hidden" name="vendor_id" value="<?php echo $vendor['user_id']; ?>">
                                            <input type="hidden" name="action" value="reject">
                                            <button type="submit" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pause-circle"></i> Deactivate
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <p class="text-muted text-center py-3">No approved vendors yet</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
