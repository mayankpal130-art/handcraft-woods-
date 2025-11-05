<?php
// Common functions for HandCraft Woods

// Sanitize input data
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Generate secure random string
function generateRandomString($length = 32) {
    return bin2hex(random_bytes($length / 2));
}

// Hash password
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Verify password
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['user_role']) && in_array($_SESSION['user_role'], ['admin', 'super_admin']);
}

// Redirect function
function redirect($url) {
    header("Location: " . $url);
    exit();
}

// Get user data
function getUserData($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}

// Get setting value
function getSetting($key, $default = '') {
    global $pdo;
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $result = $stmt->fetch();
    return $result ? $result['setting_value'] : $default;
}

// Update setting
function updateSetting($key, $value) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
    return $stmt->execute([$key, $value, $value]);
}

// Format currency
function formatCurrency($amount, $currency = 'INR') {
    $symbols = [
        'INR' => '₹',
        'USD' => '$',
        'EUR' => '€',
        'GBP' => '£'
    ];
    $symbol = isset($symbols[$currency]) ? $symbols[$currency] : $currency;
    return $symbol . number_format($amount, 2);
}

// Generate order number
function generateOrderNumber() {
    return 'HCW' . date('Y') . date('m') . date('d') . rand(1000, 9999);
}

// Get cart items
function getCartItems($user_id = null, $session_id = null) {
    global $pdo;
    
    if ($user_id) {
        $stmt = $pdo->prepare("
            SELECT c.*, p.title, p.price, p.featured_image, p.slug 
            FROM cart c 
            JOIN products p ON c.product_id = p.id 
            WHERE c.user_id = ? AND p.status = 'active'
        ");
        $stmt->execute([$user_id]);
    } else {
        $stmt = $pdo->prepare("
            SELECT c.*, p.title, p.price, p.featured_image, p.slug 
            FROM cart c 
            JOIN products p ON c.product_id = p.id 
            WHERE c.session_id = ? AND p.status = 'active'
        ");
        $stmt->execute([$session_id]);
    }
    
    return $stmt->fetchAll();
}

// Add to cart
function addToCart($product_id, $quantity = 1, $user_id = null, $session_id = null) {
    global $pdo;
    
    // Check if product exists and is active
    $stmt = $pdo->prepare("SELECT id FROM products WHERE id = ? AND status = 'active'");
    $stmt->execute([$product_id]);
    if (!$stmt->fetch()) {
        return false;
    }
    
    // Check if item already in cart
    if ($user_id) {
        $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$user_id, $product_id]);
    } else {
        $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE session_id = ? AND product_id = ?");
        $stmt->execute([$session_id, $product_id]);
    }
    
    $existing = $stmt->fetch();
    
    if ($existing) {
        // Update quantity
        $new_quantity = $existing['quantity'] + $quantity;
        $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        return $stmt->execute([$new_quantity, $existing['id']]);
    } else {
        // Add new item
        $stmt = $pdo->prepare("INSERT INTO cart (user_id, session_id, product_id, quantity) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$user_id, $session_id, $product_id, $quantity]);
    }
}

// Remove from cart
function removeFromCart($cart_id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ?");
    return $stmt->execute([$cart_id]);
}

// Get cart total
function getCartTotal($user_id = null, $session_id = null) {
    $items = getCartItems($user_id, $session_id);
    $total = 0;
    foreach ($items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

// Send email
function sendEmail($to, $subject, $message, $isHTML = true) {
    // Basic email function - you can integrate with PHPMailer or other email libraries
    $headers = "From: " . SMTP_FROM_NAME . " <" . SMTP_FROM_EMAIL . ">\r\n";
    $headers .= "Reply-To: " . SMTP_FROM_EMAIL . "\r\n";
    if ($isHTML) {
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    }
    
    return mail($to, $subject, $message, $headers);
}

// Log activity
function logActivity($user_id, $action, $details = '') {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details, ip_address, user_agent) VALUES (?, ?, ?, ?, ?)");
    return $stmt->execute([
        $user_id,
        $action,
        $details,
        $_SERVER['REMOTE_ADDR'] ?? '',
        $_SERVER['HTTP_USER_AGENT'] ?? ''
    ]);
}

// Validate coupon
function validateCoupon($code, $total_amount) {
    global $pdo;
    
    $stmt = $pdo->prepare("
        SELECT * FROM coupons 
        WHERE code = ? AND status = 'active' 
        AND (expires_at IS NULL OR expires_at > NOW())
        AND (usage_limit IS NULL OR used_count < usage_limit)
        AND minimum_amount <= ?
    ");
    $stmt->execute([$code, $total_amount]);
    
    return $stmt->fetch();
}

// Apply coupon discount
function applyCouponDiscount($coupon, $amount) {
    if ($coupon['type'] === 'percentage') {
        return ($amount * $coupon['value']) / 100;
    } else {
        return min($coupon['value'], $amount);
    }
}

// Upload file
function uploadFile($file, $directory, $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'zip']) {
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        return ['success' => false, 'message' => 'No file uploaded'];
    }
    
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($file_extension, $allowed_types)) {
        return ['success' => false, 'message' => 'File type not allowed'];
    }
    
    $filename = uniqid() . '.' . $file_extension;
    $filepath = $directory . $filename;
    
    if (!is_dir($directory)) {
        mkdir($directory, 0755, true);
    }
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'filename' => $filename, 'filepath' => $filepath];
    } else {
        return ['success' => false, 'message' => 'Failed to upload file'];
    }
}

// Get products with filters
function getProducts($filters = []) {
    global $pdo;
    
    $sql = "SELECT p.*, c.name as category_name FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.status = 'active'";
    $params = [];
    
    if (!empty($filters['category'])) {
        $sql .= " AND p.category_id = ?";
        $params[] = $filters['category'];
    }
    
    if (!empty($filters['search'])) {
        $sql .= " AND (p.title LIKE ? OR p.description LIKE ?)";
        $search_term = '%' . $filters['search'] . '%';
        $params[] = $search_term;
        $params[] = $search_term;
    }
    
    if (!empty($filters['min_price'])) {
        $sql .= " AND p.price >= ?";
        $params[] = $filters['min_price'];
    }
    
    if (!empty($filters['max_price'])) {
        $sql .= " AND p.price <= ?";
        $params[] = $filters['max_price'];
    }
    
    if (!empty($filters['featured'])) {
        $sql .= " AND p.featured = 1";
    }
    
    // Sorting
    $sort_by = $filters['sort'] ?? 'created_at';
    $sort_order = $filters['order'] ?? 'DESC';
    
    switch ($sort_by) {
        case 'price_low':
            $sql .= " ORDER BY p.price ASC";
            break;
        case 'price_high':
            $sql .= " ORDER BY p.price DESC";
            break;
        case 'popular':
            $sql .= " ORDER BY p.views DESC";
            break;
        case 'name':
            $sql .= " ORDER BY p.title ASC";
            break;
        default:
            $sql .= " ORDER BY p.created_at DESC";
    }
    
    // Pagination
    if (!empty($filters['limit'])) {
        $sql .= " LIMIT " . (int)$filters['limit'];
        if (!empty($filters['offset'])) {
            $sql .= " OFFSET " . (int)$filters['offset'];
        }
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    
    return $stmt->fetchAll();
}

// Get single product
function getProduct($slug) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.slug = ? AND p.status = 'active'
    ");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

// Increment product views
function incrementProductViews($product_id) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE products SET views = views + 1 WHERE id = ?");
    return $stmt->execute([$product_id]);
}
?>
