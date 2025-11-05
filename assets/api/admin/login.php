<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

$page_title = 'Admin Login';

// Handle admin login form submission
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
        // Check admin credentials
        $stmt = $pdo->prepare("SELECT id, name, email, password, role, status FROM users WHERE email = ? AND role IN ('admin', 'super_admin')");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && verifyPassword($password, $user['password'])) {
            if ($user['status'] === 'blocked') {
                $errors['general'] = 'Your admin account has been blocked. Please contact the system administrator.';
            } else {
                // Admin login successful
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                
                // Set remember me cookie if requested
                if ($remember) {
                    $token = generateRandomString(32);
                    setcookie('admin_remember_token', $token, time() + (30 * 24 * 60 * 60), '/admin/'); // 30 days
                }
                
                // Log admin activity
                logActivity($user['id'], 'admin_login', 'Admin logged in to dashboard');
                
                // Redirect to admin dashboard
                $redirect = $_GET['redirect'] ?? 'index.php';
                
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
            $errors['general'] = 'Invalid admin credentials';
        }
    }
    
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
        // AJAX response for errors
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'errors' => $errors]);
        exit;
    }
}

// If admin is already logged in, redirect to dashboard
if (isLoggedIn() && isAdmin()) {
    redirect('index.php');
}
?>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - HandCraft Woods Admin</title>
    <meta name="description" content="Admin Login - HandCraft Woods">
    
    <!-- MDBootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Admin CSS -->
    <link href="assets/css/admin.css" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="../assets/images/favicon-32x32.png">
</head>
<body class="admin-login-body">
    <div class="admin-login-container">
        <div class="container-fluid">
            <div class="row min-vh-100">
                <!-- Left Side - Branding -->
                <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center admin-brand-side">
                    <div class="text-center text-white p-5">
                        <div class="admin-logo mb-4">
                            <i class="fas fa-shield-alt fa-5x opacity-75"></i>
                        </div>
                        <h2 class="mb-3">HandCraft Woods</h2>
                        <h4 class="mb-4">Admin Dashboard</h4>
                        <p class="lead mb-4">
                            Secure access to your administrative control panel. 
                            Manage products, orders, users, and system settings.
                        </p>
                        <div class="row text-center">
                            <div class="col-4">
                                <div class="mb-2">
                                    <i class="fas fa-box fa-2x"></i>
                                </div>
                                <small>Products</small>
                            </div>
                            <div class="col-4">
                                <div class="mb-2">
                                    <i class="fas fa-users fa-2x"></i>
                                </div>
                                <small>Users</small>
                            </div>
                            <div class="col-4">
                                <div class="mb-2">
                                    <i class="fas fa-chart-bar fa-2x"></i>
                                </div>
                                <small>Analytics</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Side - Login Form -->
                <div class="col-lg-6 d-flex align-items-center">
                    <div class="w-100 px-4 px-lg-5">
                        <div class="admin-login-form mx-auto" style="max-width: 400px;">
                            <!-- Logo/Brand -->
                            <div class="text-center mb-4">
                                <div class="admin-form-logo mb-3">
                                    <i class="fas fa-shield-alt fa-3x text-primary"></i>
                                </div>
                                <h3 class="text-primary fw-bold mb-2">Admin Login</h3>
                                <p class="text-muted">Sign in to access the admin dashboard</p>
                            </div>
                            
                            <!-- Error Messages -->
                            <?php if (!empty($errors)): ?>
                                <div class="alert alert-danger" role="alert">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <?php if (isset($errors['general'])): ?>
                                        <?php echo $errors['general']; ?>
                                    <?php else: ?>
                                        Please correct the errors below.
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Login Form -->
                            <form method="POST" action="login.php" id="admin-login-form" data-ajax="true">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Admin Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-user-shield"></i>
                                        </span>
                                        <input type="email" 
                                               class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" 
                                               id="email" 
                                               name="email" 
                                               value="<?php echo htmlspecialchars($email ?? ''); ?>"
                                               placeholder="Enter admin email"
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
                                               placeholder="Enter password"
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
                                        <a href="../?page=reset-password" class="text-decoration-none small">
                                            Forgot password?
                                        </a>
                                    </div>
                                </div>
                                
                                <div class="d-grid mb-3">
                                    <button type="submit" class="btn btn-primary btn-lg" data-original-text="Sign In">
                                        <i class="fas fa-sign-in-alt me-2"></i>Sign In to Dashboard
                                    </button>
                                </div>
                                
                                <div class="text-center">
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Admin access only. Unauthorized access is prohibited.
                                    </small>
                                </div>
                            </form>
                            
                            <!-- Back to Site -->
                            <div class="text-center mt-4">
                                <a href="../" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Back to Website
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Spinner -->
    <div id="loading-spinner" class="d-none">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="toast-container"></div>

    <!-- MDBootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.js"></script>
    <!-- Admin JS -->
    <script src="assets/js/admin.js"></script>
    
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
            
            // Auto-focus email field
            document.getElementById('email').focus();
        });
    </script>
</body>
</html>

<style>
.admin-login-body {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.admin-brand-side {
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    position: relative;
    overflow: hidden;
}

.admin-brand-side::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="admin-pattern" patternUnits="userSpaceOnUse" width="20" height="20"><circle cx="10" cy="10" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23admin-pattern)"/></svg>');
    opacity: 0.5;
}

.admin-login-form {
    background: white;
    border-radius: 15px;
    padding: 2rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border: 1px solid rgba(0,0,0,0.05);
}

.admin-form-logo {
    background: linear-gradient(135deg, #007bff, #0056b3);
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    box-shadow: 0 5px 15px rgba(0,123,255,0.3);
}

.admin-form-logo i {
    color: white !important;
}

.input-group-text {
    background-color: #f8f9fa;
    border-color: #dee2e6;
    color: #6c757d;
}

.form-control:focus {
    box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25);
    border-color: #007bff;
}

.btn-primary {
    background: linear-gradient(135deg, #007bff, #0056b3);
    border: none;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #0056b3, #004085);
    transform: translateY(-1px);
    box-shadow: 0 5px 15px rgba(0,123,255,0.3);
}

#loading-spinner {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 9999;
}

@media (max-width: 991.98px) {
    .admin-login-form {
        margin: 2rem 0;
        padding: 1.5rem;
    }
}
</style>
