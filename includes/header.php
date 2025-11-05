<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>HandCraft Woods</title>
    <meta name="description" content="Premium Digital Wood Craft Products - HandCraft Woods">
    
    <!-- MDBootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
    
    <!-- PWA Meta Tags -->
    <meta name="theme-color" content="#8B4513">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="HandCraft Woods">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon-16x16.png">
</head>
<body>
    <!-- Desktop Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top d-none d-lg-block shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="?page=home">
                <i class="fas fa-tree me-2"></i>HandCraft Woods
            </a>
            
            <div class="navbar-nav ms-auto d-flex flex-row align-items-center">
                <a class="nav-link me-3" href="?page=home">Home</a>
                <a class="nav-link me-3" href="?page=products">Products</a>
                <a class="nav-link me-3" href="?page=contact">Contact</a>
                <a class="nav-link me-3" href="?page=faq">FAQ</a>
                
                <!-- Cart Icon -->
                <a class="nav-link me-3 position-relative" href="?page=cart">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="badge badge-danger badge-pill position-absolute top-0 start-100 translate-middle" id="cart-count">
                        <?php
                        $cart_items = getCartItems(
                            isLoggedIn() ? $_SESSION['user_id'] : null,
                            !isLoggedIn() ? session_id() : null
                        );
                        echo count($cart_items);
                        ?>
                    </span>
                </a>
                
                <!-- Theme Toggle -->
                <button class="btn btn-outline-secondary btn-sm me-3" id="theme-toggle">
                    <i class="fas fa-moon" id="theme-icon"></i>
                </button>
                
                <!-- User Menu -->
                <?php if (isLoggedIn()): ?>
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-mdb-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i>
                            <?php echo sanitize($_SESSION['user_name']); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?page=profile"><i class="fas fa-user me-2"></i>Profile</a></li>
                            <li><a class="dropdown-item" href="?page=orders"><i class="fas fa-shopping-bag me-2"></i>Orders</a></li>
                            <?php if (isAdmin()): ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="?page=admin"><i class="fas fa-cog me-2"></i>Admin Panel</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="?page=logout"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a class="btn btn-outline-primary btn-sm me-2" href="?page=login">Login</a>
                    <a class="btn btn-primary btn-sm" href="?page=signup">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Mobile App Bar -->
    <div class="mobile-appbar d-lg-none bg-primary text-white p-3 fixed-top">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <button class="btn btn-link text-white p-0 me-3" data-mdb-toggle="offcanvas" data-mdb-target="#mobileMenu">
                    <i class="fas fa-bars fa-lg"></i>
                </button>
                <h5 class="mb-0 fw-bold">HandCraft Woods</h5>
            </div>
            <div class="d-flex align-items-center">
                <button class="btn btn-link text-white p-0 me-2" id="mobile-theme-toggle">
                    <i class="fas fa-moon" id="mobile-theme-icon"></i>
                </button>
                <a href="?page=cart" class="btn btn-link text-white p-0 position-relative">
                    <i class="fas fa-shopping-cart fa-lg"></i>
                    <span class="badge badge-danger badge-pill position-absolute top-0 start-100 translate-middle" id="mobile-cart-count">
                        <?php echo count($cart_items); ?>
                    </span>
                </a>
            </div>
        </div>
    </div>

    <!-- Mobile Menu Offcanvas -->
    <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileMenu">
        <div class="offcanvas-header bg-primary text-white">
            <h5 class="offcanvas-title">Menu</h5>
            <button type="button" class="btn-close btn-close-white" data-mdb-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <div class="list-group list-group-flush">
                <a href="?page=home" class="list-group-item list-group-item-action">
                    <i class="fas fa-home me-3"></i>Home
                </a>
                <a href="?page=products" class="list-group-item list-group-item-action">
                    <i class="fas fa-box me-3"></i>Products
                </a>
                <a href="?page=contact" class="list-group-item list-group-item-action">
                    <i class="fas fa-envelope me-3"></i>Contact
                </a>
                <a href="?page=faq" class="list-group-item list-group-item-action">
                    <i class="fas fa-question-circle me-3"></i>FAQ
                </a>
                
                <?php if (isLoggedIn()): ?>
                    <hr>
                    <a href="?page=profile" class="list-group-item list-group-item-action">
                        <i class="fas fa-user me-3"></i>Profile
                    </a>
                    <a href="?page=orders" class="list-group-item list-group-item-action">
                        <i class="fas fa-shopping-bag me-3"></i>Orders
                    </a>
                    <?php if (isAdmin()): ?>
                        <a href="?page=admin" class="list-group-item list-group-item-action">
                            <i class="fas fa-cog me-3"></i>Admin Panel
                        </a>
                    <?php endif; ?>
                    <a href="?page=logout" class="list-group-item list-group-item-action text-danger">
                        <i class="fas fa-sign-out-alt me-3"></i>Logout
                    </a>
                <?php else: ?>
                    <hr>
                    <a href="?page=login" class="list-group-item list-group-item-action">
                        <i class="fas fa-sign-in-alt me-3"></i>Login
                    </a>
                    <a href="?page=signup" class="list-group-item list-group-item-action">
                        <i class="fas fa-user-plus me-3"></i>Sign Up
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Mobile Bottom Navigation -->
    <div class="mobile-bottom-nav d-lg-none fixed-bottom bg-white border-top">
        <div class="row g-0 text-center">
            <div class="col">
                <a href="?page=home" class="d-block p-3 text-decoration-none <?php echo $page === 'home' ? 'text-primary' : 'text-muted'; ?>">
                    <i class="fas fa-home fa-lg d-block"></i>
                    <small>Home</small>
                </a>
            </div>
            <div class="col">
                <a href="?page=products" class="d-block p-3 text-decoration-none <?php echo $page === 'products' ? 'text-primary' : 'text-muted'; ?>">
                    <i class="fas fa-box fa-lg d-block"></i>
                    <small>Products</small>
                </a>
            </div>
            <div class="col">
                <a href="?page=cart" class="d-block p-3 text-decoration-none position-relative <?php echo $page === 'cart' ? 'text-primary' : 'text-muted'; ?>">
                    <i class="fas fa-shopping-cart fa-lg d-block"></i>
                    <small>Cart</small>
                    <span class="badge badge-danger badge-pill position-absolute" style="top: 8px; right: 20px;" id="bottom-nav-cart-count">
                        <?php echo count($cart_items); ?>
                    </span>
                </a>
            </div>
            <div class="col">
                <a href="<?php echo isLoggedIn() ? '?page=profile' : '?page=login'; ?>" class="d-block p-3 text-decoration-none <?php echo in_array($page, ['profile', 'login']) ? 'text-primary' : 'text-muted'; ?>">
                    <i class="fas fa-user fa-lg d-block"></i>
                    <small><?php echo isLoggedIn() ? 'Profile' : 'Login'; ?></small>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <div class="content-wrapper">
