<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'count':
            $count = 0;
            if (isLoggedIn()) {
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM cart WHERE user_id = ?");
                $stmt->execute([$_SESSION['user_id']]);
                $count = $stmt->fetchColumn();
            } else {
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM cart WHERE session_id = ?");
                $stmt->execute([session_id()]);
                $count = $stmt->fetchColumn();
            }
            
            echo json_encode(['success' => true, 'count' => (int)$count]);
            break;
            
        case 'add':
            $product_id = (int)($_POST['product_id'] ?? 0);
            $quantity = (int)($_POST['quantity'] ?? 1);
            
            if ($product_id <= 0) {
                throw new Exception('Invalid product ID');
            }
            
            if ($quantity <= 0) {
                $quantity = 1;
            }
            
            // Check if product exists and is active
            $stmt = $pdo->prepare("SELECT id, title FROM products WHERE id = ? AND status = 'active'");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();
            
            if (!$product) {
                throw new Exception('Product not found or unavailable');
            }
            
            $user_id = isLoggedIn() ? $_SESSION['user_id'] : null;
            $session_id = !isLoggedIn() ? session_id() : null;
            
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
                $stmt = $pdo->prepare("UPDATE cart SET quantity = ?, created_at = NOW() WHERE id = ?");
                $stmt->execute([$new_quantity, $existing['id']]);
            } else {
                // Add new item
                $stmt = $pdo->prepare("INSERT INTO cart (user_id, session_id, product_id, quantity, created_at) VALUES (?, ?, ?, ?, NOW())");
                $stmt->execute([$user_id, $session_id, $product_id, $quantity]);
            }
            
            echo json_encode([
                'success' => true, 
                'message' => 'Product added to cart successfully!',
                'product_title' => $product['title']
            ]);
            break;
            
        case 'remove':
            $cart_id = (int)($_POST['cart_id'] ?? 0);
            
            if ($cart_id <= 0) {
                throw new Exception('Invalid cart item ID');
            }
            
            // Verify ownership
            if (isLoggedIn()) {
                $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
                $stmt->execute([$cart_id, $_SESSION['user_id']]);
            } else {
                $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND session_id = ?");
                $stmt->execute([$cart_id, session_id()]);
            }
            
            if ($stmt->rowCount() > 0) {
                echo json_encode(['success' => true, 'message' => 'Item removed from cart']);
            } else {
                throw new Exception('Cart item not found');
            }
            break;
            
        case 'update':
            $cart_id = (int)($_POST['cart_id'] ?? 0);
            $quantity = (int)($_POST['quantity'] ?? 1);
            
            if ($cart_id <= 0) {
                throw new Exception('Invalid cart item ID');
            }
            
            if ($quantity <= 0) {
                throw new Exception('Quantity must be greater than 0');
            }
            
            // Verify ownership and update
            if (isLoggedIn()) {
                $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
                $stmt->execute([$quantity, $cart_id, $_SESSION['user_id']]);
            } else {
                $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND session_id = ?");
                $stmt->execute([$quantity, $cart_id, session_id()]);
            }
            
            if ($stmt->rowCount() > 0) {
                echo json_encode(['success' => true, 'message' => 'Cart updated successfully']);
            } else {
                throw new Exception('Cart item not found');
            }
            break;
            
        case 'total':
            $total = 0;
            
            if (isLoggedIn()) {
                $stmt = $pdo->prepare("
                    SELECT SUM(c.quantity * p.price) as total 
                    FROM cart c 
                    JOIN products p ON c.product_id = p.id 
                    WHERE c.user_id = ? AND p.status = 'active'
                ");
                $stmt->execute([$_SESSION['user_id']]);
            } else {
                $stmt = $pdo->prepare("
                    SELECT SUM(c.quantity * p.price) as total 
                    FROM cart c 
                    JOIN products p ON c.product_id = p.id 
                    WHERE c.session_id = ? AND p.status = 'active'
                ");
                $stmt->execute([session_id()]);
            }
            
            $result = $stmt->fetch();
            $total = $result['total'] ?? 0;
            
            echo json_encode([
                'success' => true, 
                'total' => formatCurrency($total),
                'total_amount' => (float)$total
            ]);
            break;
            
        case 'items':
            $items = [];
            
            if (isLoggedIn()) {
                $stmt = $pdo->prepare("
                    SELECT c.id as cart_id, c.quantity, c.created_at,
                           p.id, p.title, p.slug, p.price, p.featured_image, p.short_description
                    FROM cart c 
                    JOIN products p ON c.product_id = p.id 
                    WHERE c.user_id = ? AND p.status = 'active'
                    ORDER BY c.created_at DESC
                ");
                $stmt->execute([$_SESSION['user_id']]);
            } else {
                $stmt = $pdo->prepare("
                    SELECT c.id as cart_id, c.quantity, c.created_at,
                           p.id, p.title, p.slug, p.price, p.featured_image, p.short_description
                    FROM cart c 
                    JOIN products p ON c.product_id = p.id 
                    WHERE c.session_id = ? AND p.status = 'active'
                    ORDER BY c.created_at DESC
                ");
                $stmt->execute([session_id()]);
            }
            
            $items = $stmt->fetchAll();
            
            // Calculate totals
            $subtotal = 0;
            foreach ($items as &$item) {
                $item['total_price'] = $item['quantity'] * $item['price'];
                $subtotal += $item['total_price'];
                $item['formatted_price'] = formatCurrency($item['price']);
                $item['formatted_total'] = formatCurrency($item['total_price']);
            }
            
            echo json_encode([
                'success' => true,
                'items' => $items,
                'subtotal' => $subtotal,
                'formatted_subtotal' => formatCurrency($subtotal),
                'count' => count($items)
            ]);
            break;
            
        case 'clear':
            if (isLoggedIn()) {
                $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
                $stmt->execute([$_SESSION['user_id']]);
            } else {
                $stmt = $pdo->prepare("DELETE FROM cart WHERE session_id = ?");
                $stmt->execute([session_id()]);
            }
            
            echo json_encode(['success' => true, 'message' => 'Cart cleared successfully']);
            break;
            
        case 'merge':
            // Merge guest cart with user cart after login
            if (!isLoggedIn()) {
                throw new Exception('User must be logged in');
            }
            
            $guest_session = $_POST['guest_session'] ?? '';
            if (empty($guest_session)) {
                throw new Exception('Guest session ID required');
            }
            
            // Get guest cart items
            $stmt = $pdo->prepare("SELECT product_id, quantity FROM cart WHERE session_id = ?");
            $stmt->execute([$guest_session]);
            $guest_items = $stmt->fetchAll();
            
            foreach ($guest_items as $item) {
                // Check if item already exists in user cart
                $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
                $stmt->execute([$_SESSION['user_id'], $item['product_id']]);
                $existing = $stmt->fetch();
                
                if ($existing) {
                    // Update quantity
                    $new_quantity = $existing['quantity'] + $item['quantity'];
                    $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
                    $stmt->execute([$new_quantity, $existing['id']]);
                } else {
                    // Add new item
                    $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity, created_at) VALUES (?, ?, ?, NOW())");
                    $stmt->execute([$_SESSION['user_id'], $item['product_id'], $item['quantity']]);
                }
            }
            
            // Clear guest cart
            $stmt = $pdo->prepare("DELETE FROM cart WHERE session_id = ?");
            $stmt->execute([$guest_session]);
            
            echo json_encode(['success' => true, 'message' => 'Cart merged successfully']);
            break;
            
        default:
            throw new Exception('Invalid action');
    }
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
