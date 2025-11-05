<?php
$page_title = 'My Profile';

// Redirect if not logged in
if (!isLoggedIn()) {
    redirect('?page=login');
}

$user_data = getUserData($_SESSION['user_id']);
$success_message = '';
$errors = [];

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_profile') {
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $address = sanitize($_POST['address'] ?? '');
        
        // Validation
        if (empty($name)) {
            $errors['name'] = 'Name is required';
        }
        
        if (empty($email)) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address';
        } else {
            // Check if email is taken by another user
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $_SESSION['user_id']]);
            if ($stmt->fetch()) {
                $errors['email'] = 'This email is already taken';
            }
        }
        
        if (empty($errors)) {
            try {
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, phone = ?, address = ? WHERE id = ?");
                if ($stmt->execute([$name, $email, $phone, $address, $_SESSION['user_id']])) {
                    $_SESSION['user_name'] = $name;
                    $_SESSION['user_email'] = $email;
                    
                    logActivity($_SESSION['user_id'], 'profile_update', 'Profile information updated');
                    
                    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
                        header('Content-Type: application/json');
                        echo json_encode([
                            'success' => true,
                            'message' => 'Profile updated successfully!'
                        ]);
                        exit;
                    } else {
                        $success_message = 'Profile updated successfully!';
                        $user_data = getUserData($_SESSION['user_id']); // Refresh user data
                    }
                } else {
                    $errors['general'] = 'Failed to update profile. Please try again.';
                }
            } catch (Exception $e) {
                $errors['general'] = 'An error occurred. Please try again later.';
                error_log('Profile update error: ' . $e->getMessage());
            }
        }
        
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'errors' => $errors]);
            exit;
        }
    }
    
    // Handle password change
    if ($_POST['action'] === 'change_password') {
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        // Validation
        if (empty($current_password)) {
            $errors['current_password'] = 'Current password is required';
        } elseif (!verifyPassword($current_password, $user_data['password'])) {
            $errors['current_password'] = 'Current password is incorrect';
        }
        
        if (empty($new_password)) {
            $errors['new_password'] = 'New password is required';
        } elseif (strlen($new_password) < 8) {
            $errors['new_password'] = 'Password must be at least 8 characters long';
        } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/', $new_password)) {
            $errors['new_password'] = 'Password must contain at least one uppercase letter, one lowercase letter, and one number';
        }
        
        if (empty($confirm_password)) {
            $errors['confirm_password'] = 'Please confirm your new password';
        } elseif ($new_password !== $confirm_password) {
            $errors['confirm_password'] = 'Passwords do not match';
        }
        
        if (empty($errors)) {
            try {
                $hashed_password = hashPassword($new_password);
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                if ($stmt->execute([$hashed_password, $_SESSION['user_id']])) {
                    logActivity($_SESSION['user_id'], 'password_change', 'Password changed');
                    
                    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
                        header('Content-Type: application/json');
                        echo json_encode([
                            'success' => true,
                            'message' => 'Password changed successfully!'
                        ]);
                        exit;
                    } else {
                        $success_message = 'Password changed successfully!';
                    }
                } else {
                    $errors['general'] = 'Failed to change password. Please try again.';
                }
            } catch (Exception $e) {
                $errors['general'] = 'An error occurred. Please try again later.';
                error_log('Password change error: ' . $e->getMessage());
            }
        }
        
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'errors' => $errors]);
            exit;
        }
    }
}

// Get user statistics
$stats = [];
try {
    // Get total orders
    $stmt = $pdo->prepare("SELECT COUNT(*) as total_orders FROM orders WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $stats['total_orders'] = $stmt->fetchColumn();
    
    // Get total spent
    $stmt = $pdo->prepare("SELECT COALESCE(SUM(total_amount), 0) as total_spent FROM orders WHERE user_id = ? AND status = 'completed'");
    $stmt->execute([$_SESSION['user_id']]);
    $stats['total_spent'] = $stmt->fetchColumn();
    
    // Get downloads count
    $stmt = $pdo->prepare("SELECT COUNT(*) as total_downloads FROM downloads WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $stats['total_downloads'] = $stmt->fetchColumn();
} catch (Exception $e) {
    // If tables don't exist, set default values
    $stats = ['total_orders' => 0, 'total_spent' => 0, 'total_downloads' => 0];
}
?>

<div class="container-fluid">
    <!-- Profile Header -->
    <div class="profile-header bg-wood text-white py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-flex align-items-center">
                        <div class="profile-avatar me-3">
                            <i class="fas fa-user-circle fa-4x"></i>
                        </div>
                        <div>
                            <h2 class="mb-1">Welcome, <?php echo htmlspecialchars($user_data['name']); ?>!</h2>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-envelope me-2"></i><?php echo htmlspecialchars($user_data['email']); ?>
                            </p>
                            <small class="opacity-75">
                                Member since <?php echo date('F Y', strtotime($user_data['created_at'])); ?>
                            </small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <span class="badge bg-success fs-6">
                        <i class="fas fa-check-circle me-1"></i>
                        <?php echo ucfirst($user_data['status']); ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Content -->
    <div class="container py-4">
        <!-- Success Message -->
        <?php if ($success_message): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
                <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Error Messages -->
        <?php if (!empty($errors) && isset($errors['general'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $errors['general']; ?>
                <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Profile Stats -->
            <div class="col-lg-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-chart-bar me-2"></i>Account Statistics
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-4">
                                <div class="stat-item">
                                    <i class="fas fa-shopping-bag fa-2x text-primary mb-2"></i>
                                    <h4 class="mb-0"><?php echo $stats['total_orders']; ?></h4>
                                    <small class="text-muted">Orders</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="stat-item">
                                    <i class="fas fa-rupee-sign fa-2x text-success mb-2"></i>
                                    <h4 class="mb-0"><?php echo number_format($stats['total_spent']); ?></h4>
                                    <small class="text-muted">Spent</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="stat-item">
                                    <i class="fas fa-download fa-2x text-info mb-2"></i>
                                    <h4 class="mb-0"><?php echo $stats['total_downloads']; ?></h4>
                                    <small class="text-muted">Downloads</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="card shadow-sm mt-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-bolt me-2"></i>Quick Actions
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="?page=orders" class="btn btn-outline-primary">
                                <i class="fas fa-list me-2"></i>View Orders
                            </a>
                            <a href="?page=products" class="btn btn-outline-success">
                                <i class="fas fa-shopping-cart me-2"></i>Browse Products
                            </a>
                            <a href="?page=contact" class="btn btn-outline-info">
                                <i class="fas fa-envelope me-2"></i>Contact Support
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Profile Forms -->
            <div class="col-lg-8">
                <!-- Profile Information -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-user me-2"></i>Profile Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="?page=profile" id="profile-form" data-ajax="true">
                            <input type="hidden" name="action" value="update_profile">
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Full Name</label>
                                    <input type="text" 
                                           class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" 
                                           id="name" 
                                           name="name" 
                                           value="<?php echo htmlspecialchars($user_data['name']); ?>"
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
                                           value="<?php echo htmlspecialchars($user_data['email']); ?>"
                                           required>
                                    <?php if (isset($errors['email'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" 
                                           class="form-control" 
                                           id="phone" 
                                           name="phone" 
                                           value="<?php echo htmlspecialchars($user_data['phone'] ?? ''); ?>">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="address" class="form-label">Address</label>
                                    <textarea class="form-control" 
                                              id="address" 
                                              name="address" 
                                              rows="3"><?php echo htmlspecialchars($user_data['address'] ?? ''); ?></textarea>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary" data-original-text="Update Profile">
                                <i class="fas fa-save me-2"></i>Update Profile
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Change Password -->
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-lock me-2"></i>Change Password
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="?page=profile" id="password-form" data-ajax="true">
                            <input type="hidden" name="action" value="change_password">
                            
                            <div class="mb-3">
                                <label for="current_password" class="form-label">Current Password</label>
                                <input type="password" 
                                       class="form-control <?php echo isset($errors['current_password']) ? 'is-invalid' : ''; ?>" 
                                       id="current_password" 
                                       name="current_password" 
                                       required>
                                <?php if (isset($errors['current_password'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['current_password']; ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="new_password" class="form-label">New Password</label>
                                    <input type="password" 
                                           class="form-control <?php echo isset($errors['new_password']) ? 'is-invalid' : ''; ?>" 
                                           id="new_password" 
                                           name="new_password" 
                                           required>
                                    <?php if (isset($errors['new_password'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['new_password']; ?></div>
                                    <?php endif; ?>
                                    <div id="password-strength" class="mt-2"></div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="confirm_password" class="form-label">Confirm New Password</label>
                                    <input type="password" 
                                           class="form-control <?php echo isset($errors['confirm_password']) ? 'is-invalid' : ''; ?>" 
                                           id="confirm_password" 
                                           name="confirm_password" 
                                           required>
                                    <?php if (isset($errors['confirm_password'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['confirm_password']; ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-warning" data-original-text="Change Password">
                                <i class="fas fa-key me-2"></i>Change Password
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.profile-header {
    background: linear-gradient(135deg, var(--primary-color), #654321);
    position: relative;
    overflow: hidden;
}

.profile-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" patternUnits="userSpaceOnUse" width="100" height="100"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
    opacity: 0.3;
}

.profile-avatar {
    position: relative;
    z-index: 1;
}

.stat-item {
    padding: 1rem 0;
}

.stat-item i {
    display: block;
}

@media (max-width: 767.98px) {
    .profile-header .d-flex {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-avatar {
        margin-bottom: 1rem;
    }
}
</style>
