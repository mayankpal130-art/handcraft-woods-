<?php
$page_title = 'Login';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);
    
    $errors = [];
    
    // Validation
    if (empty($email)) {
        $errors['email'] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address';
    }
    
    if (empty($password)) {
        $errors['password'] = 'Password is required';
    }
    
    if (empty($errors)) {
        // Check user credentials
        $stmt = $pdo->prepare("SELECT id, name, email, password, role, status FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && verifyPassword($password, $user['password'])) {
            if ($user['status'] === 'blocked') {
                $errors['general'] = 'Your account has been blocked. Please contact support.';
            } else {
                // Login successful
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                
                // Set remember me cookie if requested
                if ($remember) {
                    $token = generateRandomString(32);
                    setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/'); // 30 days
                    
                    // Store token in database (you'd need to add a remember_tokens table)
                    // For now, we'll skip this implementation
                }
                
                // Log activity
                logActivity($user['id'], 'login', 'User logged in');
                
                // Redirect to intended page or dashboard
                $redirect = $_GET['redirect'] ?? ($_SESSION['user_role'] === 'admin' || $_SESSION['user_role'] === 'super_admin' ? '?page=admin' : '?page=profile');
                
                if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
                    // AJAX response
                    header('Content-Type: application/json');
                    echo json_encode(['success' => true, 'redirect' => $redirect]);
                    exit;
                } else {
                    redirect($redirect);
                }
            }
        } else {
            $errors['general'] = 'Invalid email or password';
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
        <!-- Left Side - Login Form -->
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
                        <p class="text-muted">Welcome back! Please sign in to your account.</p>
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
                    
                    <!-- Login Form -->
                    <form method="POST" action="?page=login" id="login-form" data-ajax="true">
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
                                       placeholder="Enter your password"
                                       required>
                                <button class="btn btn-outline-secondary" type="button" id="toggle-password">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <?php if (isset($errors['password'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['password']; ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                    <label class="form-check-label" for="remember">
                                        Remember me
                                    </label>
                                </div>
                            </div>
                            <div class="col-6 text-end">
                                <a href="?page=reset-password" class="text-decoration-none">
                                    Forgot password?
                                </a>
                            </div>
                        </div>
                        
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-wood btn-lg" data-original-text="Sign In">
                                <i class="fas fa-sign-in-alt me-2"></i>Sign In
                            </button>
                        </div>
                        
                        <div class="text-center">
                            <p class="mb-0">
                                Don't have an account? 
                                <a href="?page=signup" class="text-wood text-decoration-none fw-bold">
                                    Sign up here
                                </a>
                            </p>
                        </div>
                    </form>
                    
                    <!-- Social Login (Optional) -->
                    <div class="mt-4">
                        <div class="text-center mb-3">
                            <span class="text-muted">or continue with</span>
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
        
        <!-- Right Side - Image/Info -->
        <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center bg-wood text-white">
            <div class="text-center p-5">
                <div class="mb-4">
                    <i class="fas fa-tools fa-5x opacity-75"></i>
                </div>
                <h3 class="mb-3">Welcome to HandCraft Woods</h3>
                <p class="lead mb-4">
                    Access your account to download premium wood craft products, 
                    manage your orders, and explore our extensive collection.
                </p>
                <div class="row text-center">
                    <div class="col-4">
                        <div class="mb-2">
                            <i class="fas fa-download fa-2x"></i>
                        </div>
                        <small>Instant Downloads</small>
                    </div>
                    <div class="col-4">
                        <div class="mb-2">
                            <i class="fas fa-shield-alt fa-2x"></i>
                        </div>
                        <small>Secure Payments</small>
                    </div>
                    <div class="col-4">
                        <div class="mb-2">
                            <i class="fas fa-headset fa-2x"></i>
                        </div>
                        <small>24/7 Support</small>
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
    // Password toggle
    const togglePassword = document.getElementById('toggle-password');
    const passwordInput = document.getElementById('password');
    
    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            const icon = this.querySelector('i');
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        });
    }
    
    // Form validation
    const form = document.getElementById('login-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            
            let isValid = true;
            
            // Clear previous errors
            document.querySelectorAll('.is-invalid').forEach(el => {
                el.classList.remove('is-invalid');
            });
            document.querySelectorAll('.invalid-feedback').forEach(el => {
                el.remove();
            });
            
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
