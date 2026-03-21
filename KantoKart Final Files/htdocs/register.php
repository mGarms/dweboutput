<?php
session_start();
include 'includes/dbconnect.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: /kantokart/");
    exit();
}

$error = '';
$success = '';

// Preserve selected role from POST or default from GET parameter
if (isset($_POST['role'])) {
    $registration_type = $_POST['role'];
} else {
    $registration_type = isset($_GET['type']) && $_GET['type'] === 'vendor' ? 'vendor' : 'customer';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $full_name = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $address = mysqli_real_escape_string($conn, trim($_POST['address']));
    $role = $_POST['role'];
    
    // Validation
    if (empty($username) || empty($password) || empty($email) || empty($full_name)) {
        $error = "Please fill in all required fields";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match";
    } elseif (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}$/", $password)) {
        $error = "Password must be at least 8 characters long and include one uppercase letter, one lowercase letter, and one special character";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    } else {
        // Check if username exists
        $check_query = "SELECT user_id FROM users WHERE username = ?";
        $stmt = mysqli_prepare($conn, $check_query);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $check_result = mysqli_stmt_get_result($stmt);
        
        if (mysqli_num_rows($check_result) > 0) {
            $error = "Username already exists";
        } else {
            // Check if email exists
            $check_email_query = "SELECT user_id FROM users WHERE email = ?";
            $stmt = mysqli_prepare($conn, $check_email_query);
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $check_email_result = mysqli_stmt_get_result($stmt);
            
            if (mysqli_num_rows($check_email_result) > 0) {
                $error = "Email already registered";
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Set status based on role - vendors need approval
                $status = ($role === 'vendor') ? 'inactive' : 'active';
                
                // Insert user
                $insert_query = "INSERT INTO users (username, password, role, email, full_name, phone, address, status) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($conn, $insert_query);
                mysqli_stmt_bind_param($stmt, "ssssssss", $username, $hashed_password, $role, $email, $full_name, $phone, $address, $status);
                
                if (mysqli_stmt_execute($stmt)) {
                    if ($role === 'vendor') {
                        $success = "Registration successful! Your vendor account is pending admin approval.";
                    } else {
                        $success = "Registration successful! Please login.";
                    }
                    header("Location: /login.php?success=" . urlencode($success));
                    exit();
                } else {
                    $error = "Registration failed. Please try again.";
                }
            }
        }
    }
}

$page_title = "Register";
?>
<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card auth-card">
                <div class="card-header text-center">
                    <h4 class="mb-0"><i class="bi bi-person-plus"></i> Register for KantoKart</h4>
                </div>
                <div class="card-body p-4">
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label class="form-label">I want to register as:</label>
                                <div class="btn-group w-100" role="group">
                                    <input type="radio" class="btn-check" name="role" id="role_customer" value="customer" 
                                           <?php echo $registration_type === 'customer' ? 'checked' : ''; ?> required>
                                    <label class="btn btn-outline-primary" for="role_customer">
                                        <i class="bi bi-person"></i> Customer
                                    </label>
                                    
                                    <input type="radio" class="btn-check" name="role" id="role_vendor" value="vendor"
                                           <?php echo $registration_type === 'vendor' ? 'checked' : ''; ?>>
                                    <label class="btn btn-outline-success" for="role_vendor">
                                        <i class="bi bi-shop"></i> Vendor
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="username" class="form-label">Username *</label>
                                <input type="text" class="form-control" id="username" name="username" 
                                       value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="full_name" class="form-label">Full Name *</label>
                                <input type="text" class="form-control" id="full_name" name="full_name" 
                                       value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="text" class="form-control" id="phone" name="phone" 
                                       value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" 
                                       placeholder="09XXXXXXXXX">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control" id="address" name="address" rows="2"><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">Password *</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="password" name="password" required>
                                    <button type="button" class="btn btn-outline-secondary" 
                                            style="cursor: pointer !important; z-index: 999;"
                                            onclick="togglePass(this, 'password')">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <small id="passwordHelp" class="form-text text-muted">
                                    Must be 8+ characters with uppercase, lowercase, and special character
                                </small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="confirm_password" class="form-label">Confirm Password *</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                    <button type="button" class="btn btn-outline-secondary"
                                            style="cursor: pointer !important; z-index: 999;"
                                            onclick="togglePass(this, 'confirm_password')">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-person-plus"></i> Register
                        </button>
                    </form>
                    
                    <hr class="my-4">
                    
                    <div class="text-center">
                        <p class="mb-0">Already have an account? <a href="login.php">Login here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Password toggle function - MUST be defined before onclick can use it
function togglePass(button, inputId) {
    var input = document.getElementById(inputId);
    var icon = button.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash-fill';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}

// Wait for DOM to be fully loaded for validation
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm_password');
    const passwordHelp = document.getElementById('passwordHelp');
    const form = document.querySelector('form');
    
    if (!passwordInput || !confirmPasswordInput || !form) {
        return;
    }
    
    // Real-time password strength validation
    passwordInput.addEventListener('input', function() {
        const password = this.value;
        const pattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}$/;
        
        if (pattern.test(password)) {
            passwordHelp.style.color = '#27AE60';
            passwordHelp.innerHTML = '<i class="bi bi-check-circle-fill"></i> Strong password ✓';
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
        } else {
            passwordHelp.style.color = '#E74C3C';
            passwordHelp.textContent = 'Must be 8+ chars with uppercase, lowercase, and special character';
            this.classList.remove('is-valid');
            this.classList.add('is-invalid');
        }
    });
    
    // Password confirmation match check
    confirmPasswordInput.addEventListener('input', function() {
        const password = passwordInput.value;
        const confirm = this.value;
        
        if (confirm && password === confirm) {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
        } else if (confirm) {
            this.classList.remove('is-valid');
            this.classList.add('is-invalid');
        }
    });
    
    // Prevent form submission if password validation fails
    form.addEventListener('submit', function(e) {
        const password = passwordInput.value;
        const confirmPassword = confirmPasswordInput.value;
        const pattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}$/;
        
        let errors = [];
        
        // Check password strength
        if (!pattern.test(password)) {
            errors.push('Password must be at least 8 characters long and include one uppercase letter, one lowercase letter, and one special character.');
            passwordInput.classList.add('is-invalid');
        }
        
        // Check password confirmation
        if (password !== confirmPassword) {
            errors.push('Passwords do not match.');
            confirmPasswordInput.classList.add('is-invalid');
        }
        
        // If there are errors, prevent submission and show alert
        if (errors.length > 0) {
            e.preventDefault();
            
            // Create alert message
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-danger alert-dismissible fade show';
            alertDiv.innerHTML = `
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0 mt-2">
                    ${errors.map(error => `<li>${error}</li>`).join('')}
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            // Insert alert at the top of the form
            const cardBody = form.closest('.card-body');
            const existingAlert = cardBody.querySelector('.alert');
            if (existingAlert) {
                existingAlert.remove();
            }
            cardBody.insertBefore(alertDiv, cardBody.firstChild);
            
            // Scroll to top of form to see error
            alertDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            return false;
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>
