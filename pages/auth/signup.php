<?php
$page_title = 'Sign Up';

// Handle signup form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $terms = isset($_POST['terms']);
    
    $errors = [];
    
    // Validation
    if (empty($name)) {
        $errors['name'] = 'Full name is required';
    } elseif (strlen($name) < 2) {
        $errors['name'] = 'Name must be at least 2 characters long';
    }
    
    if (empty($email)) {
        $errors['email'] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address';
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors['email'] = 'An account with this email already exists';
        }
    }
    
    if (empty($password)) {
        $errors['password'] = 'Password is required';
    } elseif (strlen($password) < 8) {
        $errors['password'] = 'Password must be at least 8 characters long';
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/', $password)) {
        $errors['password'] = 'Password must contain at least one uppercase letter, one lowercase letter, and one number';
    }
    
    if (empty($confirm_password)) {
        $errors['confirm_password'] = 'Please confirm your password';
    } elseif ($password !== $confirm_password) {
        $errors['confirm_password'] = 'Passwords do not match';
    }
    
    if (!$terms) {
        $errors['terms'] = 'You must accept the terms and conditions';
    }
    
    if (empty($errors)) {
        try {
            // Create user account
            $hashed_password = hashPassword($password);
            $verification_token = generateRandomString(32);
            
            $stmt = $pdo->prepare("
                INSERT INTO users (name, email, password, verification_token, created_at) 
                VALUES (?, ?, ?, ?, NOW())
            ");
            
            if ($stmt->execute([$name, $email, $hashed_password, $verification_token])) {
                $user_id = $pdo->lastInsertId();
                
                // Send verification email (implement later)
                // sendVerificationEmail($email, $name, $verification_token);
                
                // Log activity
                logActivity($user_id, 'signup', 'User registered');
                
                // Auto-login the user
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_role'] = 'user';
                
                if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
                    // AJAX response
                    header('Content-Type: application/json');
                    echo json_encode([
                        'success' => true, 
                        'message' => 'Account created successfully! Welcome to HandCraft Woods.',
                        'redirect' => '?page=profile'
                    ]);
                    exit;
                } else {
                    $_SESSION['success_message'] = 'Account created successfully! Welcome to HandCraft Woods.';
                    redirect('?page=profile');
                }
            } else {
                $errors['general'] = 'Failed to create account. Please try again.';
            }
        } catch (Exception $e) {
            $errors['general'] = 'An error occurred. Please try again later.';
            error_log('Signup error: ' . $e->getMessage());
        }
    }
    
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
        // AJAX response for errors
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'errors' => $errors]);
        exit;
    }
}

// If user is already logged in, redirect
if (isLoggedIn()) {
    redirect('?page=profile');
}
?>

<div class="container-fluid">
    <div class="row min-vh-100">
        <!-- Left Side - Image/Info -->
        <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center bg-wood text-white">
            <div class="text-center p-5">
                <div class="mb-4">
                    <i class="fas fa-user-plus fa-5x opacity-75"></i>
                </div>
                <h3 class="mb-3">Join HandCraft Woods</h3>
                <p class="lead mb-4">
                    Create your account to access premium wood craft products, 
                    exclusive designs, and join our community of craftsmen.
                </p>
                <div class="row text-center">
                    <div class="col-4">
                        <div class="mb-2">
                            <i class="fas fa-gift fa-2x"></i>
                        </div>
                        <small>Free Account</small>
                    </div>
                    <div class="col-4">
                        <div class="mb-2">
                            <i class="fas fa-crown fa-2x"></i>
                        </div>
                        <small>Premium Content</small>
                    </div>
                    <div class="col-4">
                        <div class="mb-2">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                        <small>Community</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Side - Signup Form -->
        <div class="col-lg-6 d-flex align-items-center">
            <div class="w-100 px-4 px-lg-5">
                <div class="auth-form-container mx-auto" style="max-width: 400px;">
                    <!-- Logo/Brand -->
                    <div class="text-center mb-4">
                        <a href="?page=home" class="text-decoration-none">
                            <h2 class="text-wood fw-bold">
                                <i class="fas fa-tree me-2"></i>HandCraft Woods
                            </h2>
                        </a>
                        <p class="text-muted">Create your account to get started.</p>
                    </div>
                    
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
                    
                    <!-- Signup Form -->
                    <form method="POST" action="?page=signup" id="signup-form" data-ajax="true">
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input type="text" 
                                       class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" 
                                       id="name" 
                                       name="name" 
                                       value="<?php echo htmlspecialchars($name ?? ''); ?>"
                                       placeholder="Enter your full name"
                                       required>
                                <?php if (isset($errors['name'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['name']; ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input type="email" 
                                       class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" 
                                       id="email" 
                                       name="email" 
                                       value="<?php echo htmlspecialchars($email ?? ''); ?>"
                                       placeholder="Enter your email"
                                       required>
                                <?php if (isset($errors['email'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" 
                                       class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>" 
                                       id="password" 
                                       name="password" 
                                       placeholder="Create a strong password"
                                       required>
                                <button class="btn btn-outline-secondary" type="button" id="toggle-password">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <?php if (isset($errors['password'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['password']; ?></div>
                                <?php endif; ?>
                            </div>
                            <div id="password-strength" class="mt-2"></div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="confirm-password" class="form-label">Confirm Password</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" 
                                       class="form-control <?php echo isset($errors['confirm_password']) ? 'is-invalid' : ''; ?>" 
                                       id="confirm-password" 
                                       name="confirm_password" 
                                       placeholder="Confirm your password"
                                       required>
                                <button class="btn btn-outline-secondary" type="button" id="toggle-confirm-password">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <?php if (isset($errors['confirm_password'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['confirm_password']; ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input <?php echo isset($errors['terms']) ? 'is-invalid' : ''; ?>" 
                                       type="checkbox" 
                                       id="terms" 
                                       name="terms" 
                                       required>
                                <label class="form-check-label" for="terms">
                                    I agree to the <a href="#" class="text-wood">Terms of Service</a> 
                                    and <a href="#" class="text-wood">Privacy Policy</a>
                                </label>
                                <?php if (isset($errors['terms'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['terms']; ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-wood btn-lg" data-original-text="Create Account">
                                <i class="fas fa-user-plus me-2"></i>Create Account
                            </button>
                        </div>
                        
                        <div class="text-center">
                            <p class="mb-0">
                                Already have an account? 
                                <a href="?page=login" class="text-wood text-decoration-none fw-bold">
                                    Sign in here
                                </a>
                            </p>
                        </div>
                    </form>
                    
                    <!-- Social Signup (Optional) -->
                    <div class="mt-4">
                        <div class="text-center mb-3">
                            <span class="text-muted">or sign up with</span>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <button class="btn btn-outline-secondary w-100" type="button">
                                    <i class="fab fa-google me-2"></i>Google
                                </button>
                            </div>
                            <div class="col-6">
                                <button class="btn btn-outline-secondary w-100" type="button">
                                    <i class="fab fa-facebook-f me-2"></i>Facebook
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.auth-form-container {
    padding: 2rem 0;
}

.input-group-text {
    background-color: var(--bg-secondary);
    border-color: var(--border-color);
    color: var(--text-secondary);
}

.form-control:focus {
    box-shadow: 0 0 0 0.2rem rgba(139, 69, 19, 0.25);
    border-color: var(--primary-color);
}

@media (max-width: 991.98px) {
    .min-vh-100 {
        min-height: calc(100vh - var(--mobile-header-height) - var(--mobile-bottom-nav-height));
    }
    
    .auth-form-container {
        padding: 1rem 0;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Password toggles
    const togglePassword = document.getElementById('toggle-password');
    const passwordInput = document.getElementById('password');
    const toggleConfirmPassword = document.getElementById('toggle-confirm-password');
    const confirmPasswordInput = document.getElementById('confirm-password');
    
    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            const icon = this.querySelector('i');
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        });
    }
    
    if (toggleConfirmPassword && confirmPasswordInput) {
        toggleConfirmPassword.addEventListener('click', function() {
            const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPasswordInput.setAttribute('type', type);
            
            const icon = this.querySelector('i');
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        });
    }
    
    // Form validation
    const form = document.getElementById('signup-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm-password').value;
            const terms = document.getElementById('terms').checked;
            
            let isValid = true;
            
            // Clear previous errors
            document.querySelectorAll('.is-invalid').forEach(el => {
                el.classList.remove('is-invalid');
            });
            document.querySelectorAll('.invalid-feedback').forEach(el => {
                el.remove();
            });
            
            // Name validation
            if (!name) {
                showFieldError('name', 'Full name is required');
                isValid = false;
            } else if (name.length < 2) {
                showFieldError('name', 'Name must be at least 2 characters long');
                isValid = false;
            }
            
            // Email validation
            if (!email) {
                showFieldError('email', 'Email is required');
                isValid = false;
            } else if (!isValidEmail(email)) {
                showFieldError('email', 'Please enter a valid email address');
                isValid = false;
            }
            
            // Password validation
            if (!password) {
                showFieldError('password', 'Password is required');
                isValid = false;
            } else if (password.length < 8) {
                showFieldError('password', 'Password must be at least 8 characters long');
                isValid = false;
            } else if (!isStrongPassword(password)) {
                showFieldError('password', 'Password must contain at least one uppercase letter, one lowercase letter, and one number');
                isValid = false;
            }
            
            // Confirm password validation
            if (!confirmPassword) {
                showFieldError('confirm-password', 'Please confirm your password');
                isValid = false;
            } else if (password !== confirmPassword) {
                showFieldError('confirm-password', 'Passwords do not match');
                isValid = false;
            }
            
            // Terms validation
            if (!terms) {
                showFieldError('terms', 'You must accept the terms and conditions');
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
            }
        });
    }
});

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function isStrongPassword(password) {
    return /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/.test(password);
}

function showFieldError(fieldName, message) {
    const field = document.getElementById(fieldName);
    if (field) {
        field.classList.add('is-invalid');
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'invalid-feedback';
        errorDiv.textContent = message;
        field.parentNode.appendChild(errorDiv);
    }
}
</script>
