<?php

include __DIR__ . '/../includes/dbconnect.php';
include __DIR__ . '/../includes/config.php';

$page_title = "Contact Us - KantoKart";

$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $subject = mysqli_real_escape_string($conn, trim($_POST['subject']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));
    
    // Validation
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = "Please fill in all fields";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address";
    } elseif (strlen($message) < 10) {
        $error = "Message must be at least 10 characters long";
    } else {
        // Create contact_messages table if it doesn't exist
        $create_table = "CREATE TABLE IF NOT EXISTS contact_messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            subject VARCHAR(200) NOT NULL,
            message TEXT NOT NULL,
            status ENUM('new', 'read', 'replied') DEFAULT 'new',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        mysqli_query($conn, $create_table);
        
        // Insert message
        $insert_query = "INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $insert_query);
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $subject, $message);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = "Thank you for contacting us! We'll get back to you within 24-48 hours.";
            // Clear form
            $_POST = array();
        } else {
            $error = "Failed to send message. Please try again or email us directly.";
        }
    }
}
?>
<?php include '../includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section" style="background: linear-gradient(135deg, #3498DB, #2980B9); padding: 80px 0; color: white; text-align: center;">
    <div class="container">
        <h1 class="display-3 fw-bold mb-3">📞 Contact Us</h1>
        <p class="lead fs-4">We're Here to Help!</p>
        <p class="fs-5">Have questions? We'd love to hear from you.</p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row g-4">
            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h3 class="fw-bold mb-4" style="color: #3498DB;">
                            <i class="bi bi-envelope-paper"></i> Send Us a Message
                        </h3>
                        
                        <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="bi bi-check-circle-fill"></i> <?php echo $success; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="bi bi-exclamation-triangle-fill"></i> <?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="" id="contactForm">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Your Name *</label>
                                    <input type="text" class="form-control" id="name" name="name" 
                                           value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Your Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                                </div>
                                
                                <div class="col-12">
                                    <label for="subject" class="form-label">Subject *</label>
                                    <select class="form-select" id="subject" name="subject" required>
                                        <option value="">Select a subject...</option>
                                        <option value="General Inquiry">General Inquiry</option>
                                        <option value="Vendor Support">Vendor Support</option>
                                        <option value="Order Issue">Order Issue</option>
                                        <option value="Technical Problem">Technical Problem</option>
                                        <option value="Partnership">Partnership Opportunity</option>
                                        <option value="Feedback">Feedback & Suggestions</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                
                                <div class="col-12">
                                    <label for="message" class="form-label">Message *</label>
                                    <textarea class="form-control" id="message" name="message" rows="6" 
                                              placeholder="Tell us how we can help you..." required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                                    <small class="text-muted">Minimum 10 characters</small>
                                </div>
                                
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        <i class="bi bi-send"></i> Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Contact Information -->
            <div class="col-lg-5">
                <!-- Contact Details -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4" style="color: #3498DB;">
                            <i class="bi bi-info-circle"></i> Contact Information
                        </h4>
                        
                        <div class="mb-4">
                            <h6 class="fw-bold text-muted small mb-2">EMAIL</h6>
                            <p class="mb-0">
                                <i class="bi bi-envelope me-2 text-primary"></i>
                                <a href="mailto:support@kantokart.com" class="text-decoration-none">support@kantokart.com</a>
                            </p>
                            <p class="mb-0 mt-1">
                                <i class="bi bi-envelope me-2 text-success"></i>
                                <a href="mailto:vendor@kantokart.com" class="text-decoration-none">vendor@kantokart.com</a>
                                <small class="text-muted">(For Vendors)</small>
                            </p>
                        </div>
                        
                        <div class="mb-4">
                            <h6 class="fw-bold text-muted small mb-2">PHONE</h6>
                            <p class="mb-0">
                                <i class="bi bi-telephone me-2 text-primary"></i>
                                <a href="tel:+6321234567" class="text-decoration-none">(02) 123-4567</a>
                            </p>
                            <p class="mb-0 mt-1">
                                <i class="bi bi-phone me-2 text-success"></i>
                                <a href="tel:+639123456789" class="text-decoration-none">+63 912 345 6789</a>
                                <small class="text-muted">(Mobile)</small>
                            </p>
                        </div>
                        
                        <div class="mb-4">
                            <h6 class="fw-bold text-muted small mb-2">ADDRESS</h6>
                            <p class="mb-0">
                                <i class="bi bi-geo-alt me-2 text-primary"></i>
                                123 Barangay Street, Brgy. San Antonio<br>
                                <span class="ms-4">Quezon City, Metro Manila</span><br>
                                <span class="ms-4">Philippines 1100</span>
                            </p>
                        </div>
                        
                        <div class="mb-4">
                            <h6 class="fw-bold text-muted small mb-2">BUSINESS HOURS</h6>
                            <p class="mb-0">
                                <i class="bi bi-clock me-2 text-primary"></i>
                                Monday - Friday: 8:00 AM - 6:00 PM<br>
                                <span class="ms-4">Saturday: 9:00 AM - 3:00 PM</span><br>
                                <span class="ms-4">Sunday: Closed</span>
                            </p>
                        </div>
                        
                        <div>
                            <h6 class="fw-bold text-muted small mb-3">FOLLOW US</h6>
                            <div class="d-flex gap-2">
                                <a href="#" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-facebook"></i>
                                </a>
                                <a href="#" class="btn btn-outline-info btn-sm">
                                    <i class="bi bi-twitter"></i>
                                </a>
                                <a href="#" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-instagram"></i>
                                </a>
                                <a href="#" class="btn btn-outline-success btn-sm">
                                    <i class="bi bi-whatsapp"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Response Time -->
                <div class="alert alert-info border-0 shadow-sm">
                    <h6 class="fw-bold mb-2">
                        <i class="bi bi-clock-history"></i> Response Time
                    </h6>
                    <p class="mb-0 small">
                        We typically respond to inquiries within <strong>24-48 hours</strong> during business days. 
                        For urgent matters, please call our hotline.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Map Section -->
<section class="py-5" style="background: #f8f9fa;">
    <div class="container">
        <h3 class="text-center fw-bold mb-4" style="color: #3498DB;">
            <i class="bi bi-map"></i> Find Us Here
        </h3>
        
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <!-- Google Maps Embed -->
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3851.2040181632797!2d120.58223177611185!3d15.147136285406653!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3396f24345555555%3A0x142f1263800699ab!2sPampang%20Public%20Market!5e0!3m2!1sen!2sph!4v1772260178061!5m2!1sen!2sph"
                    width="100%" 
                    height="400" 
                    style="border:0; border-radius: 8px;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <a href="https://maps.app.goo.gl/FjcnVHb2YoGRXx746" 
               target="_blank" 
               class="btn btn-outline-primary">
                <i class="bi bi-pin-map"></i> Get Directions
            </a>
        </div>
    </div>
</section>
<!-- FAQ Quick Links -->
<section class="py-5 bg-white">
    <div class="container">
        <h3 class="text-center fw-bold mb-4" style="color: #3498DB;">Quick Help</h3>
        
        <div class="row g-3 justify-content-center">
            <div class="col-md-4">
                <a href="<?php echo url('seller_guide.php'); ?>" class="text-decoration-none">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-book" style="font-size: 2.5rem; color: #F39C12;"></i>
                            <h5 class="mt-3 mb-2">Seller Guide</h5>
                            <p class="text-muted small mb-0">Learn how to sell on KantoKart</p>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-md-4">
                <a href="<?php echo url('about.php'); ?>" class="text-decoration-none">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-info-circle" style="font-size: 2.5rem; color: #3498DB;"></i>
                            <h5 class="mt-3 mb-2">About Us</h5>
                            <p class="text-muted small mb-0">Learn more about KantoKart</p>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-md-4">
                <a href="<?php echo url('../catalog.php'); ?>" class="text-decoration-none">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-basket" style="font-size: 2.5rem; color: #27AE60;"></i>
                            <h5 class="mt-3 mb-2">Shop Now</h5>
                            <p class="text-muted small mb-0">Browse our products</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<script>
// Form validation
document.getElementById('contactForm').addEventListener('submit', function(e) {
    const message = document.getElementById('message').value;
    
    if (message.length < 10) {
        e.preventDefault();
        alert('Please enter a message with at least 10 characters.');
        document.getElementById('message').focus();
    }
});
</script>

<?php include 'includes/footer.php'; ?>