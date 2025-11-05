<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

$page_title = 'Admin Dashboard';
$admin_page = sanitize($_GET['admin_page'] ?? 'dashboard');

// Define allowed admin pages
$allowed_pages = [
    'dashboard', 'products', 'orders', 'users', 'categories', 
    'coupons', 'settings', 'reports', 'support'
];

if (!in_array($admin_page, $allowed_pages)) {
    $admin_page = 'dashboard';
}

// Get dashboard stats
$stats = [];
if ($admin_page === 'dashboard') {
    // Total products
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM products");
    $stmt->execute();
    $stats['total_products'] = $stmt->fetchColumn();
    
    // Active products
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE status = 'active'");
    $stmt->execute();
    $stats['active_products'] = $stmt->fetchColumn();
    
    // Total users
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = 'user'");
    $stmt->execute();
    $stats['total_users'] = $stmt->fetchColumn();
    
    // Total orders
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM orders");
    $stmt->execute();
    $stats['total_orders'] = $stmt->fetchColumn();
    
    // Total revenue
    $stmt = $pdo->prepare("SELECT SUM(final_amount) FROM orders WHERE payment_status = 'completed'");
    $stmt->execute();
    $stats['total_revenue'] = $stmt->fetchColumn() ?: 0;
    
    // Recent orders
    $stmt = $pdo->prepare("
        SELECT o.*, u.name as user_name 
        FROM orders o 
        LEFT JOIN users u ON o.user_id = u.id 
        ORDER BY o.created_at DESC 
        LIMIT 5
    ");
    $stmt->execute();
    $stats['recent_orders'] = $stmt->fetchAll();
    
    // Top products
    $stmt = $pdo->prepare("
        SELECT p.title, p.views, p.downloads 
        FROM products p 
        WHERE p.status = 'active' 
        ORDER BY p.views DESC 
        LIMIT 5
    ");
    $stmt->execute();
    $stats['top_products'] = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - HandCraft Woods Admin</title>
    
    <!-- MDBootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom Admin CSS -->
    <link href="../assets/css/style.css" rel="stylesheet">
    <link href="assets/admin.css" rel="stylesheet">
</head>
<body class="admin-body">
    <!-- Admin Header -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-wood fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="?admin_page=dashboard">
                <i class="fas fa-tree me-2"></i>HandCraft Woods Admin
            </a>
            
            <div class="navbar-nav ms-auto d-flex flex-row align-items-center">
                <!-- Theme Toggle -->
                <button class="btn btn-outline-light btn-sm me-3" id="admin-theme-toggle">
                    <i class="fas fa-moon" id="admin-theme-icon"></i>
                </button>
                
                <!-- Notifications -->
                <div class="dropdown me-3">
                    <button class="btn btn-outline-light position-relative" data-mdb-toggle="dropdown">
                        <i class="fas fa-bell"></i>
                        <span class="badge badge-danger badge-pill position-absolute top-0 start-100 translate-middle">3</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><h6 class="dropdown-header">Notifications</h6></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-shopping-cart me-2"></i>New order received</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>New user registered</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-comment me-2"></i>New support ticket</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-center" href="#">View all notifications</a></li>
                    </ul>
                </div>
                
                <!-- User Menu -->
                <div class="dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-mdb-toggle="dropdown">
                        <i class="fas fa-user-circle me-1"></i>
                        <?php echo sanitize($_SESSION['user_name']); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="../?page=profile"><i class="fas fa-user me-2"></i>My Profile</a></li>
                        <li><a class="dropdown-item" href="?admin_page=settings"><i class="fas fa-cog me-2"></i>Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="../"><i class="fas fa-globe me-2"></i>View Website</a></li>
                        <li><a class="dropdown-item" href="../?page=logout"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="admin-container">
        <!-- Sidebar -->
        <div class="admin-sidebar">
            <div class="sidebar-menu">
                <a href="?admin_page=dashboard" class="admin-nav-link <?php echo $admin_page === 'dashboard' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt me-3"></i>Dashboard
                </a>
                <a href="?admin_page=products" class="admin-nav-link <?php echo $admin_page === 'products' ? 'active' : ''; ?>">
                    <i class="fas fa-box me-3"></i>Products
                </a>
                <a href="?admin_page=orders" class="admin-nav-link <?php echo $admin_page === 'orders' ? 'active' : ''; ?>">
                    <i class="fas fa-shopping-bag me-3"></i>Orders
                </a>
                <a href="?admin_page=users" class="admin-nav-link <?php echo $admin_page === 'users' ? 'active' : ''; ?>">
                    <i class="fas fa-users me-3"></i>Users
                </a>
                <a href="?admin_page=categories" class="admin-nav-link <?php echo $admin_page === 'categories' ? 'active' : ''; ?>">
                    <i class="fas fa-tags me-3"></i>Categories
                </a>
                <a href="?admin_page=coupons" class="admin-nav-link <?php echo $admin_page === 'coupons' ? 'active' : ''; ?>">
                    <i class="fas fa-ticket-alt me-3"></i>Coupons
                </a>
                <a href="?admin_page=reports" class="admin-nav-link <?php echo $admin_page === 'reports' ? 'active' : ''; ?>">
                    <i class="fas fa-chart-bar me-3"></i>Reports
                </a>
                <a href="?admin_page=support" class="admin-nav-link <?php echo $admin_page === 'support' ? 'active' : ''; ?>">
                    <i class="fas fa-headset me-3"></i>Support
                </a>
                <a href="?admin_page=settings" class="admin-nav-link <?php echo $admin_page === 'settings' ? 'active' : ''; ?>">
                    <i class="fas fa-cog me-3"></i>Settings
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="admin-content">
            <?php
            // Include the requested admin page
            switch($admin_page) {
                case 'dashboard':
                    include 'pages/dashboard.php';
                    break;
                case 'products':
                    include 'pages/products.php';
                    break;
                case 'orders':
                    include 'pages/orders.php';
                    break;
                case 'users':
                    include 'pages/users.php';
                    break;
                case 'categories':
                    include 'pages/categories.php';
                    break;
                case 'coupons':
                    include 'pages/coupons.php';
                    break;
                case 'reports':
                    include 'pages/reports.php';
                    break;
                case 'support':
                    include 'pages/support.php';
                    break;
                case 'settings':
                    include 'pages/settings.php';
                    break;
                default:
                    include 'pages/dashboard.php';
            }
            ?>
        </div>
    </div>

    <!-- MDBootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.js"></script>
    <!-- Chart.js for reports -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Custom Admin JS -->
    <script src="../assets/js/app.js"></script>
    <script src="assets/admin.js"></script>

    <script>
        // Admin theme toggle
        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('admin-theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
            updateAdminThemeIcon(savedTheme);
            
            document.getElementById('admin-theme-toggle')?.addEventListener('click', function() {
                const currentTheme = document.documentElement.getAttribute('data-theme');
                const newTheme = currentTheme === 'light' ? 'dark' : 'light';
                
                document.documentElement.setAttribute('data-theme', newTheme);
                localStorage.setItem('admin-theme', newTheme);
                updateAdminThemeIcon(newTheme);
            });
        });

        function updateAdminThemeIcon(theme) {
            const icon = document.getElementById('admin-theme-icon');
            if (icon) {
                icon.className = theme === 'light' ? 'fas fa-moon' : 'fas fa-sun';
            }
        }
    </script>
</body>
</html>
