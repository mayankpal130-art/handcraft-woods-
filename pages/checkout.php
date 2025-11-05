<?php
$page_title = 'Checkout';

// Redirect if not logged in
if (!isLoggedIn()) {
    redirect('?page=login&redirect=' . urlencode('?page=checkout'));
}

// Get cart items
$cart_items = getCartItems($_SESSION['user_id']);
if (empty($cart_items)) {
    redirect('?page=cart');
}

// Calculate totals
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$tax_rate = 0.18; // 18% GST
$tax_amount = $subtotal * $tax_rate;
$total_amount = $subtotal + $tax_amount;

// Get user data
$user_data = getUserData($_SESSION['user_id']);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $billing_name = sanitize($_POST['billing_name'] ?? '');
    $billing_email = sanitize($_POST['billing_email'] ?? '');
    $billing_phone = sanitize($_POST['billing_phone'] ?? '');
    $billing_address = sanitize($_POST['billing_address'] ?? '');
    $billing_city = sanitize($_POST['billing_city'] ?? '');
    $billing_state = sanitize($_POST['billing_state'] ?? '');
    $billing_pincode = sanitize($_POST['billing_pincode'] ?? '');
    $payment_method = $_POST['payment_method'] ?? '';
    
    $errors = [];
    
    // Validation
    if (empty($billing_name)) $errors['billing_name'] = 'Name is required';
    if (empty($billing_email)) $errors['billing_email'] = 'Email is required';
    if (empty($billing_phone)) $errors['billing_phone'] = 'Phone is required';
    if (empty($billing_address)) $errors['billing_address'] = 'Address is required';
    if (empty($billing_city)) $errors['billing_city'] = 'City is required';
    if (empty($billing_state)) $errors['billing_state'] = 'State is required';
    if (empty($billing_pincode)) $errors['billing_pincode'] = 'Pincode is required';
    if (empty($payment_method)) $errors['payment_method'] = 'Payment method is required';
    
    if (empty($errors)) {
        // Create order
        try {
            $pdo->beginTransaction();
            
            // Generate order number
            $order_number = generateOrderNumber();
            
            // Insert order
            $stmt = $pdo->prepare("
                INSERT INTO orders (
                    user_id, order_number, subtotal, tax_amount, total_amount, 
                    billing_name, billing_email, billing_phone, billing_address, 
                    billing_city, billing_state, billing_pincode, payment_method,
                    status, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())
            ");
            
            $stmt->execute([
                $_SESSION['user_id'], $order_number, $subtotal, $tax_amount, $total_amount,
                $billing_name, $billing_email, $billing_phone, $billing_address,
                $billing_city, $billing_state, $billing_pincode, $payment_method
            ]);
            
            $order_id = $pdo->lastInsertId();
            
            // Insert order items
            foreach ($cart_items as $item) {
                $stmt = $pdo->prepare("
                    INSERT INTO order_items (order_id, product_id, quantity, price, total)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $order_id, $item['product_id'], $item['quantity'], 
                    $item['price'], $item['price'] * $item['quantity']
                ]);
            }
            
            $pdo->commit();
            
            // Process payment based on method
            if ($payment_method === 'razorpay') {
                // Redirect to Razorpay payment
                redirect("api/payment.php?action=razorpay&order_id=$order_id");
            } elseif ($payment_method === 'cod') {
                // Cash on delivery - mark as confirmed
                $stmt = $pdo->prepare("UPDATE orders SET status = 'confirmed' WHERE id = ?");
                $stmt->execute([$order_id]);
                
                // Clear cart
                $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
                $stmt->execute([$_SESSION['user_id']]);
                
                logActivity($_SESSION['user_id'], 'order_placed', "Order #$order_number placed via COD");
                redirect("?page=payment-success&order_id=$order_id");
            }
            
        } catch (Exception $e) {
            $pdo->rollBack();
            $error_message = 'Failed to create order. Please try again.';
            error_log('Checkout error: ' . $e->getMessage());
        }
    }
}
?>

<div class="container-fluid">
    <!-- Checkout Header -->
    <div class="checkout-header bg-primary text-white py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="mb-2">
                        <i class="fas fa-credit-card me-2"></i>Secure Checkout
                    </h1>
                    <p class="mb-0 opacity-75">Complete your purchase securely</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="checkout-steps">
                        <small>Step 2 of 3</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Checkout Content -->
    <div class="container py-4">
        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" id="checkout-form">
            <div class="row">
                <!-- Billing Information -->
                <div class="col-lg-8 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-user me-2"></i>Billing Information
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="billing_name" class="form-label">Full Name *</label>
                                    <input type="text" 
                                           class="form-control <?php echo isset($errors['billing_name']) ? 'is-invalid' : ''; ?>" 
                                           id="billing_name" 
                                           name="billing_name" 
                                           value="<?php echo htmlspecialchars($billing_name ?? $user_data['name']); ?>"
                                           required>
                                    <?php if (isset($errors['billing_name'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['billing_name']; ?></div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="billing_email" class="form-label">Email Address *</label>
                                    <input type="email" 
                                           class="form-control <?php echo isset($errors['billing_email']) ? 'is-invalid' : ''; ?>" 
                                           id="billing_email" 
                                           name="billing_email" 
                                           value="<?php echo htmlspecialchars($billing_email ?? $user_data['email']); ?>"
                                           required>
                                    <?php if (isset($errors['billing_email'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['billing_email']; ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="billing_phone" class="form-label">Phone Number *</label>
                                    <input type="tel" 
                                           class="form-control <?php echo isset($errors['billing_phone']) ? 'is-invalid' : ''; ?>" 
                                           id="billing_phone" 
                                           name="billing_phone" 
                                           value="<?php echo htmlspecialchars($billing_phone ?? $user_data['phone'] ?? ''); ?>"
                                           required>
                                    <?php if (isset($errors['billing_phone'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['billing_phone']; ?></div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="billing_pincode" class="form-label">Pincode *</label>
                                    <input type="text" 
                                           class="form-control <?php echo isset($errors['billing_pincode']) ? 'is-invalid' : ''; ?>" 
                                           id="billing_pincode" 
                                           name="billing_pincode" 
                                           value="<?php echo htmlspecialchars($billing_pincode ?? ''); ?>"
                                           required>
                                    <?php if (isset($errors['billing_pincode'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['billing_pincode']; ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="billing_address" class="form-label">Address *</label>
                                <textarea class="form-control <?php echo isset($errors['billing_address']) ? 'is-invalid' : ''; ?>" 
                                          id="billing_address" 
                                          name="billing_address" 
                                          rows="3" 
                                          required><?php echo htmlspecialchars($billing_address ?? $user_data['address'] ?? ''); ?></textarea>
                                <?php if (isset($errors['billing_address'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['billing_address']; ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="billing_city" class="form-label">City *</label>
                                    <input type="text" 
                                           class="form-control <?php echo isset($errors['billing_city']) ? 'is-invalid' : ''; ?>" 
                                           id="billing_city" 
                                           name="billing_city" 
                                           value="<?php echo htmlspecialchars($billing_city ?? ''); ?>"
                                           required>
                                    <?php if (isset($errors['billing_city'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['billing_city']; ?></div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="billing_state" class="form-label">State *</label>
                                    <select class="form-select <?php echo isset($errors['billing_state']) ? 'is-invalid' : ''; ?>" 
                                            id="billing_state" 
                                            name="billing_state" 
                                            required>
                                        <option value="">Select State</option>
                                        <option value="Andhra Pradesh" <?php echo ($billing_state ?? '') === 'Andhra Pradesh' ? 'selected' : ''; ?>>Andhra Pradesh</option>
                                        <option value="Karnataka" <?php echo ($billing_state ?? '') === 'Karnataka' ? 'selected' : ''; ?>>Karnataka</option>
                                        <option value="Maharashtra" <?php echo ($billing_state ?? '') === 'Maharashtra' ? 'selected' : ''; ?>>Maharashtra</option>
                                        <option value="Tamil Nadu" <?php echo ($billing_state ?? '') === 'Tamil Nadu' ? 'selected' : ''; ?>>Tamil Nadu</option>
                                        <option value="Delhi" <?php echo ($billing_state ?? '') === 'Delhi' ? 'selected' : ''; ?>>Delhi</option>
                                        <!-- Add more states as needed -->
                                    </select>
                                    <?php if (isset($errors['billing_state'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['billing_state']; ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Payment Method -->
                    <div class="card shadow-sm mt-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-credit-card me-2"></i>Payment Method
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="payment-methods">
                                <div class="form-check payment-option mb-3">
                                    <input class="form-check-input" type="radio" name="payment_method" id="razorpay" value="razorpay" checked>
                                    <label class="form-check-label" for="razorpay">
                                        <div class="d-flex align-items-center">
                                            <div class="payment-icon me-3">
                                                <i class="fas fa-credit-card fa-2x text-primary"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-1">Credit/Debit Card, UPI, Net Banking</h6>
                                                <small class="text-muted">Secure payment via Razorpay</small>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                
                                <div class="form-check payment-option">
                                    <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod">
                                    <label class="form-check-label" for="cod">
                                        <div class="d-flex align-items-center">
                                            <div class="payment-icon me-3">
                                                <i class="fas fa-money-bill-wave fa-2x text-success"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-1">Cash on Delivery</h6>
                                                <small class="text-muted">Pay when you receive (Digital products only)</small>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            
                            <?php if (isset($errors['payment_method'])): ?>
                                <div class="text-danger mt-2"><?php echo $errors['payment_method']; ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="card shadow-sm sticky-top" style="top: 2rem;">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-shopping-cart me-2"></i>Order Summary
                            </h5>
                        </div>
                        <div class="card-body">
                            <!-- Cart Items -->
                            <div class="order-items mb-3">
                                <?php foreach ($cart_items as $item): ?>
                                    <div class="order-item d-flex justify-content-between align-items-center mb-2">
                                        <div class="item-info">
                                            <h6 class="mb-0"><?php echo htmlspecialchars($item['title']); ?></h6>
                                            <small class="text-muted">Qty: <?php echo $item['quantity']; ?></small>
                                        </div>
                                        <div class="item-price">
                                            <strong><?php echo formatCurrency($item['price'] * $item['quantity']); ?></strong>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <hr>
                            
                            <!-- Order Totals -->
                            <div class="order-totals">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal:</span>
                                    <span><?php echo formatCurrency($subtotal); ?></span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Tax (GST 18%):</span>
                                    <span><?php echo formatCurrency($tax_amount); ?></span>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between mb-3">
                                    <strong>Total:</strong>
                                    <strong class="text-primary"><?php echo formatCurrency($total_amount); ?></strong>
                                </div>
                            </div>
                            
                            <!-- Security Info -->
                            <div class="security-info mb-3">
                                <div class="d-flex align-items-center text-success">
                                    <i class="fas fa-shield-alt me-2"></i>
                                    <small>Secure SSL encrypted payment</small>
                                </div>
                            </div>
                            
                            <!-- Place Order Button -->
                            <button type="submit" class="btn btn-primary btn-lg w-100" id="place-order-btn">
                                <i class="fas fa-lock me-2"></i>Place Order Securely
                            </button>
                            
                            <div class="text-center mt-3">
                                <small class="text-muted">
                                    By placing this order, you agree to our 
                                    <a href="#" class="text-decoration-none">Terms & Conditions</a>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
.checkout-header {
    background: linear-gradient(135deg, var(--primary-color), #0056b3);
}

.payment-option {
    border: 2px solid #e9ecef;
    border-radius: 8px;
    padding: 1rem;
    transition: all 0.3s ease;
}

.payment-option:hover {
    border-color: var(--primary-color);
    background-color: rgba(0, 123, 255, 0.05);
}

.payment-option input[type="radio"]:checked + label {
    color: var(--primary-color);
}

.payment-option input[type="radio"]:checked {
    border-color: var(--primary-color);
}

.order-item {
    padding: 0.5rem 0;
}

.order-item:not(:last-child) {
    border-bottom: 1px solid #f8f9fa;
}

.security-info {
    background-color: #f8f9fa;
    padding: 0.75rem;
    border-radius: 6px;
}

@media (max-width: 991.98px) {
    .sticky-top {
        position: relative !important;
        top: auto !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('checkout-form');
    const placeOrderBtn = document.getElementById('place-order-btn');
    
    form.addEventListener('submit', function(e) {
        placeOrderBtn.disabled = true;
        placeOrderBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
    });
    
    // Payment method selection
    const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
    paymentMethods.forEach(method => {
        method.addEventListener('change', function() {
            // Remove active class from all options
            document.querySelectorAll('.payment-option').forEach(option => {
                option.classList.remove('border-primary', 'bg-light');
            });
            
            // Add active class to selected option
            this.closest('.payment-option').classList.add('border-primary', 'bg-light');
        });
    });
    
    // Set initial active state
    const checkedMethod = document.querySelector('input[name="payment_method"]:checked');
    if (checkedMethod) {
        checkedMethod.closest('.payment-option').classList.add('border-primary', 'bg-light');
    }
});
</script>
