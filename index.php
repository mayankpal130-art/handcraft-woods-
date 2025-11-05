<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Get current page from URL
$page = isset($_GET['page']) ? sanitize($_GET['page']) : 'home';

// Define allowed pages
$allowed_pages = [
    'home', 'products', 'product-detail', 'cart', 'checkout', 
    'login', 'signup', 'profile', 'orders', 'contact', 'faq',
    'admin', 'logout', 'reset-password', 'verify-email'
];

// Validate page
if (!in_array($page, $allowed_pages)) {
    $page = 'home';
}

// Handle logout
if ($page === 'logout') {
    session_destroy();
    redirect('?page=home');
}

// Check admin access
if ($page === 'admin') {
    if (!isLoggedIn()) {
        redirect('admin/login.php');
    } elseif (!isAdmin()) {
        redirect('?page=login&error=access_denied');
    }
}

// Check user access for protected pages
$protected_pages = ['profile', 'orders', 'checkout'];
if (in_array($page, $protected_pages) && !isLoggedIn()) {
    redirect('?page=login');
}

// Include header
include 'includes/header.php';

// Include the requested page
switch($page) {
    case 'home':
        include 'pages/home.php';
        break;
    case 'products':
        include 'pages/products.php';
        break;
    case 'product-detail':
        include 'pages/product-detail.php';
        break;
    case 'cart':
        include 'pages/cart.php';
        break;
    case 'checkout':
        include 'pages/checkout.php';
        break;
    case 'login':
        include 'pages/auth/login.php';
        break;
    case 'signup':
        include 'pages/auth/signup.php';
        break;
    case 'profile':
        include 'pages/profile.php';
        break;
    case 'orders':
        include 'pages/orders.php';
        break;
    case 'admin':
        include 'admin/index.php';
        break;
    case 'contact':
        include 'pages/contact.php';
        break;
    case 'faq':
        include 'pages/faq.php';
        break;
    case 'reset-password':
        include 'pages/auth/reset-password.php';
        break;
    case 'verify-email':
        include 'pages/auth/verify-email.php';
        break;
    case 'payment-success':
        include 'pages/payment-success.php';
        break;
    case 'payment-failed':
        include 'pages/payment-failed.php';
        break;
    default:
        include 'pages/home.php';
}

// Include footer
include 'includes/footer.php';
?>
