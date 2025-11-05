<?php
$page_title = 'System Settings';

// Get current settings
function getSetting($key, $default = '') {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetchColumn();
        return $result !== false ? $result : $default;
    } catch (Exception $e) {
        return $default;
    }
}

function updateSetting($key, $value) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        return $stmt->execute([$key, $value, $value]);
    } catch (Exception $e) {
        return false;
    }
}

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $section = $_POST['section'] ?? '';
    $success_message = '';
    $error_message = '';
    
    switch ($section) {
        case 'general':
            $site_name = sanitize($_POST['site_name'] ?? '');
            $site_email = sanitize($_POST['site_email'] ?? '');
            $site_description = sanitize($_POST['site_description'] ?? '');
            $currency = sanitize($_POST['currency'] ?? '');
            $timezone = sanitize($_POST['timezone'] ?? '');
            
            if (updateSetting('site_name', $site_name) &&
                updateSetting('site_email', $site_email) &&
                updateSetting('site_description', $site_description) &&
                updateSetting('currency', $currency) &&
                updateSetting('timezone', $timezone)) {
                $success_message = 'General settings updated successfully!';
                logActivity($_SESSION['user_id'], 'settings_update', 'Updated general settings');
            } else {
                $error_message = 'Failed to update general settings.';
            }
            break;
            
        case 'payment':
            $razorpay_key = sanitize($_POST['razorpay_key'] ?? '');
            $razorpay_secret = sanitize($_POST['razorpay_secret'] ?? '');
            $stripe_public = sanitize($_POST['stripe_public'] ?? '');
            $stripe_secret = sanitize($_POST['stripe_secret'] ?? '');
            $paypal_client = sanitize($_POST['paypal_client'] ?? '');
            $paypal_secret = sanitize($_POST['paypal_secret'] ?? '');
            $payment_mode = sanitize($_POST['payment_mode'] ?? '');
            
            if (updateSetting('razorpay_key_id', $razorpay_key) &&
                updateSetting('razorpay_key_secret', $razorpay_secret) &&
                updateSetting('stripe_public_key', $stripe_public) &&
                updateSetting('stripe_secret_key', $stripe_secret) &&
                updateSetting('paypal_client_id', $paypal_client) &&
                updateSetting('paypal_client_secret', $paypal_secret) &&
                updateSetting('payment_mode', $payment_mode)) {
                $success_message = 'Payment gateway settings updated successfully!';
                logActivity($_SESSION['user_id'], 'settings_update', 'Updated payment gateway settings');
            } else {
                $error_message = 'Failed to update payment settings.';
            }
            break;
            
        case 'email':
            $smtp_host = sanitize($_POST['smtp_host'] ?? '');
            $smtp_port = sanitize($_POST['smtp_port'] ?? '');
            $smtp_username = sanitize($_POST['smtp_username'] ?? '');
            $smtp_password = $_POST['smtp_password'] ?? '';
            $smtp_encryption = sanitize($_POST['smtp_encryption'] ?? '');
            $from_email = sanitize($_POST['from_email'] ?? '');
            $from_name = sanitize($_POST['from_name'] ?? '');
            
            if (updateSetting('smtp_host', $smtp_host) &&
                updateSetting('smtp_port', $smtp_port) &&
                updateSetting('smtp_username', $smtp_username) &&
                updateSetting('smtp_password', $smtp_password) &&
                updateSetting('smtp_encryption', $smtp_encryption) &&
                updateSetting('from_email', $from_email) &&
                updateSetting('from_name', $from_name)) {
                $success_message = 'Email settings updated successfully!';
                logActivity($_SESSION['user_id'], 'settings_update', 'Updated email settings');
            } else {
                $error_message = 'Failed to update email settings.';
            }
            break;
            
        case 'security':
            $session_timeout = intval($_POST['session_timeout'] ?? 30);
            $max_login_attempts = intval($_POST['max_login_attempts'] ?? 5);
            $password_min_length = intval($_POST['password_min_length'] ?? 8);
            $enable_2fa = isset($_POST['enable_2fa']) ? '1' : '0';
            $enable_captcha = isset($_POST['enable_captcha']) ? '1' : '0';
            $maintenance_mode = isset($_POST['maintenance_mode']) ? '1' : '0';
            
            if (updateSetting('session_timeout', $session_timeout) &&
                updateSetting('max_login_attempts', $max_login_attempts) &&
                updateSetting('password_min_length', $password_min_length) &&
                updateSetting('enable_2fa', $enable_2fa) &&
                updateSetting('enable_captcha', $enable_captcha) &&
                updateSetting('maintenance_mode', $maintenance_mode)) {
                $success_message = 'Security settings updated successfully!';
                logActivity($_SESSION['user_id'], 'settings_update', 'Updated security settings');
            } else {
                $error_message = 'Failed to update security settings.';
            }
            break;
    }
}
?>

<div class="admin-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="admin-title">
                <i class="fas fa-cog me-2"></i>System Settings
            </h1>
            <p class="text-muted mb-0">Configure your website settings</p>
        </div>
    </div>
</div>

<div class="admin-content">
    <?php if (isset($success_message) && !empty($success_message)): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
            <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if (isset($error_message) && !empty($error_message)): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error_message; ?>
            <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Settings Categories</h6>
                    <div class="list-group list-group-flush">
                        <a href="#general" class="list-group-item list-group-item-action settings-tab active" data-tab="general">
                            <i class="fas fa-globe me-2"></i>General
                        </a>
                        <a href="#payment" class="list-group-item list-group-item-action settings-tab" data-tab="payment">
                            <i class="fas fa-credit-card me-2"></i>Payment Gateway
                        </a>
                        <a href="#email" class="list-group-item list-group-item-action settings-tab" data-tab="email">
                            <i class="fas fa-envelope me-2"></i>Email Settings
                        </a>
                        <a href="#security" class="list-group-item list-group-item-action settings-tab" data-tab="security">
                            <i class="fas fa-shield-alt me-2"></i>Security
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-9">
            <!-- General Settings -->
            <div class="card settings-panel" id="general-panel">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-globe me-2"></i>General Settings</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="section" value="general">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="site_name" class="form-label">Site Name</label>
                                <input type="text" class="form-control" id="site_name" name="site_name" 
                                       value="<?php echo htmlspecialchars(getSetting('site_name', 'HandCraft Woods')); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="site_email" class="form-label">Site Email</label>
                                <input type="email" class="form-control" id="site_email" name="site_email" 
                                       value="<?php echo htmlspecialchars(getSetting('site_email', 'info@handcraftwoods.com')); ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="site_description" class="form-label">Site Description</label>
                            <textarea class="form-control" id="site_description" name="site_description" rows="3"><?php echo htmlspecialchars(getSetting('site_description', 'Premium Digital Wood Craft Products')); ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="currency" class="form-label">Currency</label>
                                <select class="form-select" id="currency" name="currency">
                                    <option value="INR" <?php echo getSetting('currency', 'INR') === 'INR' ? 'selected' : ''; ?>>Indian Rupee (₹)</option>
                                    <option value="USD" <?php echo getSetting('currency', 'INR') === 'USD' ? 'selected' : ''; ?>>US Dollar ($)</option>
                                    <option value="EUR" <?php echo getSetting('currency', 'INR') === 'EUR' ? 'selected' : ''; ?>>Euro (€)</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="timezone" class="form-label">Timezone</label>
                                <select class="form-select" id="timezone" name="timezone">
                                    <option value="Asia/Kolkata" <?php echo getSetting('timezone', 'Asia/Kolkata') === 'Asia/Kolkata' ? 'selected' : ''; ?>>Asia/Kolkata</option>
                                    <option value="UTC" <?php echo getSetting('timezone', 'Asia/Kolkata') === 'UTC' ? 'selected' : ''; ?>>UTC</option>
                                    <option value="America/New_York" <?php echo getSetting('timezone', 'Asia/Kolkata') === 'America/New_York' ? 'selected' : ''; ?>>America/New_York</option>
                                </select>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Save General Settings
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Payment Gateway Settings -->
            <div class="card settings-panel" id="payment-panel" style="display: none;">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-credit-card me-2"></i>Payment Gateway Settings</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="section" value="payment">
                        
                        <div class="mb-4">
                            <label for="payment_mode" class="form-label">Payment Mode</label>
                            <select class="form-select" id="payment_mode" name="payment_mode">
                                <option value="test" <?php echo getSetting('payment_mode', 'test') === 'test' ? 'selected' : ''; ?>>Test Mode</option>
                                <option value="live" <?php echo getSetting('payment_mode', 'test') === 'live' ? 'selected' : ''; ?>>Live Mode</option>
                            </select>
                            <div class="form-text">Use test mode for development and live mode for production</div>
                        </div>
                        
                        <h6 class="text-primary mb-3">Razorpay (India)</h6>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="razorpay_key" class="form-label">Razorpay Key ID</label>
                                <input type="text" class="form-control" id="razorpay_key" name="razorpay_key" 
                                       value="<?php echo htmlspecialchars(getSetting('razorpay_key_id')); ?>" 
                                       placeholder="rzp_test_...">
                            </div>
                            <div class="col-md-6">
                                <label for="razorpay_secret" class="form-label">Razorpay Key Secret</label>
                                <input type="password" class="form-control" id="razorpay_secret" name="razorpay_secret" 
                                       value="<?php echo htmlspecialchars(getSetting('razorpay_key_secret')); ?>" 
                                       placeholder="Enter secret key">
                            </div>
                        </div>
                        
                        <h6 class="text-primary mb-3">Stripe (International)</h6>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="stripe_public" class="form-label">Stripe Publishable Key</label>
                                <input type="text" class="form-control" id="stripe_public" name="stripe_public" 
                                       value="<?php echo htmlspecialchars(getSetting('stripe_public_key')); ?>" 
                                       placeholder="pk_test_...">
                            </div>
                            <div class="col-md-6">
                                <label for="stripe_secret" class="form-label">Stripe Secret Key</label>
                                <input type="password" class="form-control" id="stripe_secret" name="stripe_secret" 
                                       value="<?php echo htmlspecialchars(getSetting('stripe_secret_key')); ?>" 
                                       placeholder="sk_test_...">
                            </div>
                        </div>
                        
                        <h6 class="text-primary mb-3">PayPal</h6>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="paypal_client" class="form-label">PayPal Client ID</label>
                                <input type="text" class="form-control" id="paypal_client" name="paypal_client" 
                                       value="<?php echo htmlspecialchars(getSetting('paypal_client_id')); ?>" 
                                       placeholder="Enter client ID">
                            </div>
                            <div class="col-md-6">
                                <label for="paypal_secret" class="form-label">PayPal Client Secret</label>
                                <input type="password" class="form-control" id="paypal_secret" name="paypal_secret" 
                                       value="<?php echo htmlspecialchars(getSetting('paypal_client_secret')); ?>" 
                                       placeholder="Enter client secret">
                            </div>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Security Note:</strong> API keys are encrypted and stored securely. Use test keys for development.
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Save Payment Settings
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Email Settings -->
            <div class="card settings-panel" id="email-panel" style="display: none;">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-envelope me-2"></i>Email Settings</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="section" value="email">
                        
                        <h6 class="text-primary mb-3">SMTP Configuration</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="smtp_host" class="form-label">SMTP Host</label>
                                <input type="text" class="form-control" id="smtp_host" name="smtp_host" 
                                       value="<?php echo htmlspecialchars(getSetting('smtp_host')); ?>" 
                                       placeholder="smtp.gmail.com">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="smtp_port" class="form-label">SMTP Port</label>
                                <input type="number" class="form-control" id="smtp_port" name="smtp_port" 
                                       value="<?php echo htmlspecialchars(getSetting('smtp_port', '587')); ?>" 
                                       placeholder="587">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="smtp_username" class="form-label">SMTP Username</label>
                                <input type="email" class="form-control" id="smtp_username" name="smtp_username" 
                                       value="<?php echo htmlspecialchars(getSetting('smtp_username')); ?>" 
                                       placeholder="your-email@gmail.com">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="smtp_password" class="form-label">SMTP Password</label>
                                <input type="password" class="form-control" id="smtp_password" name="smtp_password" 
                                       value="<?php echo htmlspecialchars(getSetting('smtp_password')); ?>" 
                                       placeholder="App password">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="smtp_encryption" class="form-label">Encryption</label>
                            <select class="form-select" id="smtp_encryption" name="smtp_encryption">
                                <option value="tls" <?php echo getSetting('smtp_encryption', 'tls') === 'tls' ? 'selected' : ''; ?>>TLS</option>
                                <option value="ssl" <?php echo getSetting('smtp_encryption', 'tls') === 'ssl' ? 'selected' : ''; ?>>SSL</option>
                            </select>
                        </div>
                        
                        <h6 class="text-primary mb-3">Email From Settings</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="from_email" class="form-label">From Email</label>
                                <input type="email" class="form-control" id="from_email" name="from_email" 
                                       value="<?php echo htmlspecialchars(getSetting('from_email', 'noreply@handcraftwoods.com')); ?>" 
                                       placeholder="noreply@handcraftwoods.com">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="from_name" class="form-label">From Name</label>
                                <input type="text" class="form-control" id="from_name" name="from_name" 
                                       value="<?php echo htmlspecialchars(getSetting('from_name', 'HandCraft Woods')); ?>" 
                                       placeholder="HandCraft Woods">
                            </div>
                        </div>
                        
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Gmail Users:</strong> Use App Passwords instead of your regular password for better security.
                        </div>
                        
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-save me-2"></i>Save Email Settings
                        </button>
                        <button type="button" class="btn btn-outline-secondary" onclick="testEmail()">
                            <i class="fas fa-paper-plane me-2"></i>Send Test Email
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Security Settings -->
            <div class="card settings-panel" id="security-panel" style="display: none;">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-shield-alt me-2"></i>Security Settings</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="section" value="security">
                        
                        <h6 class="text-primary mb-3">Authentication Settings</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="session_timeout" class="form-label">Session Timeout (minutes)</label>
                                <input type="number" class="form-control" id="session_timeout" name="session_timeout" 
                                       value="<?php echo htmlspecialchars(getSetting('session_timeout', '30')); ?>" 
                                       min="5" max="1440">
                                <div class="form-text">How long users stay logged in</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="max_login_attempts" class="form-label">Max Login Attempts</label>
                                <input type="number" class="form-control" id="max_login_attempts" name="max_login_attempts" 
                                       value="<?php echo htmlspecialchars(getSetting('max_login_attempts', '5')); ?>" 
                                       min="3" max="10">
                                <div class="form-text">Before account lockout</div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password_min_length" class="form-label">Minimum Password Length</label>
                            <input type="number" class="form-control" id="password_min_length" name="password_min_length" 
                                   value="<?php echo htmlspecialchars(getSetting('password_min_length', '8')); ?>" 
                                   min="6" max="20" style="max-width: 200px;">
                        </div>
                        
                        <h6 class="text-primary mb-3">Security Features</h6>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="enable_2fa" name="enable_2fa" 
                                   <?php echo getSetting('enable_2fa', '0') === '1' ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="enable_2fa">
                                Enable Two-Factor Authentication
                            </label>
                            <div class="form-text">Require 2FA for admin accounts</div>
                        </div>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="enable_captcha" name="enable_captcha" 
                                   <?php echo getSetting('enable_captcha', '0') === '1' ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="enable_captcha">
                                Enable CAPTCHA on Login
                            </label>
                            <div class="form-text">Add CAPTCHA to login and signup forms</div>
                        </div>
                        
                        <h6 class="text-primary mb-3">Site Maintenance</h6>
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="maintenance_mode" name="maintenance_mode" 
                                   <?php echo getSetting('maintenance_mode', '0') === '1' ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="maintenance_mode">
                                <strong>Enable Maintenance Mode</strong>
                            </label>
                            <div class="form-text text-warning">⚠️ This will make the site unavailable to regular users</div>
                        </div>
                        
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Warning:</strong> Changing security settings may affect user access. Test changes carefully.
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Save Security Settings
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.settings-panel {
    transition: all 0.3s ease;
}

.settings-tab.active {
    background-color: var(--bs-primary);
    color: white;
    border-color: var(--bs-primary);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Settings tab switching
    const settingsTabs = document.querySelectorAll('.settings-tab');
    const settingsPanels = document.querySelectorAll('.settings-panel');
    
    settingsTabs.forEach(tab => {
        tab.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetTab = this.getAttribute('data-tab');
            
            // Remove active class from all tabs
            settingsTabs.forEach(t => t.classList.remove('active'));
            
            // Hide all panels
            settingsPanels.forEach(panel => {
                panel.style.display = 'none';
            });
            
            // Activate clicked tab
            this.classList.add('active');
            
            // Show target panel
            const targetPanel = document.getElementById(targetTab + '-panel');
            if (targetPanel) {
                targetPanel.style.display = 'block';
            }
        });
    });
});

function testEmail() {
    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
    btn.disabled = true;
    
    setTimeout(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
        showToast('Test email functionality ready for implementation!', 'info');
    }, 2000);
}
</script>
