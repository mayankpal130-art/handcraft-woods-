<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'handcraft_woods');
define('DB_USER', 'root');
define('DB_PASS', '');

// Create database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Site configuration
define('SITE_URL', 'http://localhost/HandCraft%20Woods/');
define('SITE_NAME', 'HandCraft Woods');
define('SITE_EMAIL', 'info@handcraftwoods.com');

// Upload directories
define('UPLOAD_DIR', 'assets/uploads/');
define('PRODUCT_IMAGE_DIR', UPLOAD_DIR . 'products/');
define('DIGITAL_FILE_DIR', UPLOAD_DIR . 'files/');

// Security
define('ENCRYPTION_KEY', 'your-secret-encryption-key-here');
define('JWT_SECRET', 'your-jwt-secret-key-here');

// Payment gateways
define('RAZORPAY_KEY_ID', '');
define('RAZORPAY_KEY_SECRET', '');
define('STRIPE_PUBLIC_KEY', '');
define('STRIPE_SECRET_KEY', '');
define('PAYPAL_CLIENT_ID', '');
define('PAYPAL_CLIENT_SECRET', '');

// Email configuration
define('SMTP_HOST', '');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', '');
define('SMTP_PASSWORD', '');
define('SMTP_FROM_EMAIL', 'noreply@handcraftwoods.com');
define('SMTP_FROM_NAME', 'HandCraft Woods');
?>
