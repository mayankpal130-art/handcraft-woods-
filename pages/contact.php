<?php
$page_title = 'Contact Us';

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    
    $errors = [];
    
    // Validation
    if (empty($name)) {
        $errors['name'] = 'Name is required';
    }
    
    if (empty($email)) {
        $errors['email'] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address';
    }
    
    if (empty($subject)) {
        $errors['subject'] = 'Subject is required';
    }
    
    if (empty($message)) {
        $errors['message'] = 'Message is required';
    } elseif (strlen($message) < 10) {
        $errors['message'] = 'Message must be at least 10 characters long';
    }
    
    if (empty($errors)) {
        try {
            // Store contact message in database (you can create a contact_messages table)
            // For now, we'll just log it
            error_log("Contact form submission: Name: $name, Email: $email, Subject: $subject");
            
            // In a real application, you would send an email here
            // sendEmail(SITE_EMAIL, "Contact Form: $subject", $message, true);
            
            if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'message' => 'Thank you for your message! We will get back to you soon.'
                ]);
                exit;
            } else {
                $_SESSION['success_message'] = 'Thank you for your message! We will get back to you soon.';
                redirect('?page=contact');
            }
        } catch (Exception $e) {
            $errors['general'] = 'An error occurred. Please try again later.';
            error_log('Contact form error: ' . $e->getMessage());
        }
    }
    
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'errors' => $errors]);
        exit;
    }
}
?>

<div class="container-fluid">
    <!-- Hero Section -->
    <div class="hero-section bg-wood text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-3">Get in Touch</h1>
                    <p class="lead mb-4">
                        Have questions about our wood craft products? Need support? 
                        We're here to help you create amazing projects.
                    </p>
                </div>
                <div class="col-lg-6 text-center">
                    <i class="fas fa-envelope fa-5x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Content -->
    <div class="container py-5">
        <div class="row">
            <!-- Contact Form -->
            <div class="col-lg-8 mb-5">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">
                            <i class="fas fa-paper-plane me-2"></i>Send us a Message
                        </h3>
                    </div>
                    <div class="card-body">
                        
                        <!-- Success Message -->
                        <?php if (isset($_SESSION['success_message'])): ?>
                            <div class="alert alert-success" role="alert">
                                <?php 
                                echo $_SESSION['success_message']; 
                                unset($_SESSION['success_message']);
                                ?>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Error Messages -->
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php if (isset($errors['general'])): ?>
                                    <?php echo $errors['general']; ?>
                                <?php else: ?>
                                    Please correct the errors below.
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="?page=contact" id="contact-form" data-ajax="true">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Full Name</label>
                                    <input type="text" 
                                           class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" 
                                           id="name" 
                                           name="name" 
                                           value="<?php echo htmlspecialchars($name ?? ''); ?>"
                                           required>
                                    <?php if (isset($errors['name'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['name']; ?></div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" 
                                           class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" 
                                           id="email" 
                                           name="email" 
                                           value="<?php echo htmlspecialchars($email ?? ''); ?>"
                                           required>
                                    <?php if (isset($errors['email'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="subject" class="form-label">Subject</label>
                                <select class="form-select <?php echo isset($errors['subject']) ? 'is-invalid' : ''; ?>" 
                                        id="subject" 
                                        name="subject" 
                                        required>
                                    <option value="">Choose a subject...</option>
                                    <option value="General Inquiry" <?php echo (($subject ?? '') === 'General Inquiry') ? 'selected' : ''; ?>>General Inquiry</option>
                                    <option value="Product Support" <?php echo (($subject ?? '') === 'Product Support') ? 'selected' : ''; ?>>Product Support</option>
                                    <option value="Technical Issue" <?php echo (($subject ?? '') === 'Technical Issue') ? 'selected' : ''; ?>>Technical Issue</option>
                                    <option value="Billing Question" <?php echo (($subject ?? '') === 'Billing Question') ? 'selected' : ''; ?>>Billing Question</option>
                                    <option value="Partnership" <?php echo (($subject ?? '') === 'Partnership') ? 'selected' : ''; ?>>Partnership</option>
                                    <option value="Other" <?php echo (($subject ?? '') === 'Other') ? 'selected' : ''; ?>>Other</option>
                                </select>
                                <?php if (isset($errors['subject'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['subject']; ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mb-3">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control <?php echo isset($errors['message']) ? 'is-invalid' : ''; ?>" 
                                          id="message" 
                                          name="message" 
                                          rows="5" 
                                          placeholder="Tell us how we can help you..."
                                          required><?php echo htmlspecialchars($message ?? ''); ?></textarea>
                                <?php if (isset($errors['message'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['message']; ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg" data-original-text="Send Message">
                                <i class="fas fa-paper-plane me-2"></i>Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Contact Information -->
            <div class="col-lg-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h4 class="mb-0">
                            <i class="fas fa-info-circle me-2"></i>Contact Information
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="contact-info">
                            <div class="contact-item mb-3">
                                <i class="fas fa-envelope text-primary me-3"></i>
                                <div>
                                    <strong>Email</strong><br>
                                    <a href="mailto:info@handcraftwoods.com">info@handcraftwoods.com</a>
                                </div>
                            </div>
                            
                            <div class="contact-item mb-3">
                                <i class="fas fa-phone text-primary me-3"></i>
                                <div>
                                    <strong>Phone</strong><br>
                                    <a href="tel:+1234567890">+1 (234) 567-8900</a>
                                </div>
                            </div>
                            
                            <div class="contact-item mb-3">
                                <i class="fas fa-map-marker-alt text-primary me-3"></i>
                                <div>
                                    <strong>Address</strong><br>
                                    123 Craft Street<br>
                                    Woodwork City, WC 12345
                                </div>
                            </div>
                            
                            <div class="contact-item">
                                <i class="fas fa-clock text-primary me-3"></i>
                                <div>
                                    <strong>Business Hours</strong><br>
                                    Monday - Friday: 9:00 AM - 6:00 PM<br>
                                    Saturday: 10:00 AM - 4:00 PM<br>
                                    Sunday: Closed
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- FAQ Link -->
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-question-circle fa-3x text-primary mb-3"></i>
                        <h5>Frequently Asked Questions</h5>
                        <p class="text-muted">Find quick answers to common questions.</p>
                        <a href="?page=faq" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-right me-1"></i>View FAQ
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hero-section {
    background: linear-gradient(135deg, var(--primary-color), #654321);
    position: relative;
    overflow: hidden;
}

.hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" patternUnits="userSpaceOnUse" width="100" height="100"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
    opacity: 0.3;
}

.contact-item {
    display: flex;
    align-items: flex-start;
}

.contact-item i {
    margin-top: 2px;
    width: 20px;
}

@media (max-width: 991.98px) {
    .hero-section {
        text-align: center;
    }
    
    .hero-section .col-lg-6:last-child {
        margin-top: 2rem;
    }
}
</style>
