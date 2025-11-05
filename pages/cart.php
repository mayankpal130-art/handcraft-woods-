<?php
$page_title = 'Shopping Cart';

// Get cart items
$cart_items = getCartItems(
    isLoggedIn() ? $_SESSION['user_id'] : null,
    !isLoggedIn() ? session_id() : null
);

// Calculate totals
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$tax_rate = (float)getSetting('tax_rate', 18) / 100;
$tax_amount = $subtotal * $tax_rate;
$total = $subtotal + $tax_amount;
?>

<div class="container">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">
            <i class="fas fa-shopping-cart me-2"></i>Shopping Cart
        </h1>
        <a href="?page=products" class="btn btn-outline-wood">
            <i class="fas fa-arrow-left me-2"></i>Continue Shopping
        </a>
    </div>
    
    <?php if (empty($cart_items)): ?>
    <!-- Empty Cart -->
    <div class="empty-cart text-center py-5">
        <div class="mb-4">
            <i class="fas fa-shopping-cart fa-5x text-muted"></i>
        </div>
        <h3 class="mb-3">Your cart is empty</h3>
        <p class="text-muted mb-4">Looks like you haven't added any products to your cart yet.</p>
        <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
            <a href="?page=products" class="btn btn-wood btn-lg">
                <i class="fas fa-search me-2"></i>Browse Products
            </a>
            <a href="?page=home" class="btn btn-outline-wood btn-lg">
                <i class="fas fa-home me-2"></i>Go Home
            </a>
        </div>
    </div>
    <?php else: ?>
    <!-- Cart Items -->
    <div class="row">
        <div class="col-lg-8">
            <div class="cart-items">
                <?php foreach ($cart_items as $item): ?>
                <div class="cart-item" data-cart-id="<?php echo $item['cart_id']; ?>">
                    <div class="row align-items-center">
                        <!-- Product Image -->
                        <div class="col-md-2 col-3">
                            <img src="assets/uploads/products/<?php echo $item['featured_image']; ?>" 
                                 class="img-fluid rounded" 
                                 alt="<?php echo htmlspecialchars($item['title']); ?>"
                                 style="height: 80px; object-fit: cover;">
                        </div>
                        
                        <!-- Product Details -->
                        <div class="col-md-4 col-9">
                            <h6 class="mb-1">
                                <a href="?page=product-detail&slug=<?php echo $item['slug']; ?>" 
                                   class="text-decoration-none text-wood">
                                    <?php echo htmlspecialchars($item['title']); ?>
                                </a>
                            </h6>
                            <p class="text-muted small mb-0">
                                <?php echo htmlspecialchars($item['short_description']); ?>
                            </p>
                        </div>
                        
                        <!-- Price -->
                        <div class="col-md-2 col-6 text-center">
                            <div class="price fw-bold text-wood">
                                <?php echo formatCurrency($item['price']); ?>
                            </div>
                        </div>
                        
                        <!-- Quantity -->
                        <div class="col-md-2 col-6">
                            <div class="quantity-controls d-flex align-items-center justify-content-center">
                                <button class="btn btn-outline-secondary btn-sm" 
                                        onclick="updateQuantity(<?php echo $item['cart_id']; ?>, <?php echo $item['quantity'] - 1; ?>)"
                                        <?php echo $item['quantity'] <= 1 ? 'disabled' : ''; ?>>
                                    <i class="fas fa-minus"></i>
                                </button>
                                <span class="mx-3 fw-bold"><?php echo $item['quantity']; ?></span>
                                <button class="btn btn-outline-secondary btn-sm" 
                                        onclick="updateQuantity(<?php echo $item['cart_id']; ?>, <?php echo $item['quantity'] + 1; ?>)">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Total & Remove -->
                        <div class="col-md-2 col-12 text-center">
                            <div class="item-total fw-bold text-wood mb-2">
                                <?php echo formatCurrency($item['price'] * $item['quantity']); ?>
                            </div>
                            <button class="btn btn-outline-danger btn-sm" 
                                    onclick="removeFromCart(<?php echo $item['cart_id']; ?>)"
                                    title="Remove item">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <!-- Cart Actions -->
                <div class="cart-actions mt-4">
                    <div class="row">
                        <div class="col-md-6">
                            <button class="btn btn-outline-secondary" onclick="clearCart()">
                                <i class="fas fa-trash me-2"></i>Clear Cart
                            </button>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <button class="btn btn-outline-wood" onclick="updateCart()">
                                <i class="fas fa-sync me-2"></i>Update Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Cart Summary -->
        <div class="col-lg-4">
            <div class="cart-summary">
                <h5 class="mb-3">Order Summary</h5>
                
                <div class="summary-row">
                    <span>Subtotal (<?php echo count($cart_items); ?> items)</span>
                    <span class="cart-subtotal"><?php echo formatCurrency($subtotal); ?></span>
                </div>
                
                <div class="summary-row">
                    <span>Tax (<?php echo getSetting('tax_rate', 18); ?>%)</span>
                    <span class="cart-tax"><?php echo formatCurrency($tax_amount); ?></span>
                </div>
                
                <div class="summary-row">
                    <span class="fw-bold">Total</span>
                    <span class="fw-bold cart-total"><?php echo formatCurrency($total); ?></span>
                </div>
                
                <!-- Coupon Code -->
                <div class="coupon-section mt-4">
                    <h6 class="mb-2">Have a coupon?</h6>
                    <div class="input-group">
                        <input type="text" class="form-control" id="coupon-code" placeholder="Enter coupon code">
                        <button class="btn btn-outline-wood" type="button" onclick="applyCoupon()">
                            Apply
                        </button>
                    </div>
                    <div id="coupon-message" class="mt-2"></div>
                </div>
                
                <!-- Checkout Button -->
                <div class="d-grid mt-4">
                    <?php if (isLoggedIn()): ?>
                        <a href="?page=checkout" class="btn btn-wood btn-lg">
                            <i class="fas fa-credit-card me-2"></i>Proceed to Checkout
                        </a>
                    <?php else: ?>
                        <a href="?page=login?redirect=<?php echo urlencode('?page=checkout'); ?>" class="btn btn-wood btn-lg">
                            <i class="fas fa-sign-in-alt me-2"></i>Login to Checkout
                        </a>
                        <small class="text-muted text-center mt-2">
                            Or <a href="?page=signup" class="text-wood">create an account</a>
                        </small>
                    <?php endif; ?>
                </div>
                
                <!-- Security Badge -->
                <div class="security-badge text-center mt-4">
                    <div class="d-flex justify-content-center align-items-center gap-2 text-muted">
                        <i class="fas fa-shield-alt"></i>
                        <small>Secure Checkout</small>
                    </div>
                    <div class="payment-methods mt-2">
                        <i class="fab fa-cc-visa text-muted me-1"></i>
                        <i class="fab fa-cc-mastercard text-muted me-1"></i>
                        <i class="fab fa-cc-paypal text-muted me-1"></i>
                        <i class="fab fa-cc-stripe text-muted"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recommended Products -->
    <div class="recommended-products mt-5">
        <h4 class="mb-4">You might also like</h4>
        <div class="row g-4">
            <?php
            // Get some random featured products as recommendations
            $recommended = getProducts(['featured' => true, 'limit' => 4]);
            foreach ($recommended as $product):
            ?>
            <div class="col-lg-3 col-md-6">
                <div class="card product-card h-100 shadow-sm">
                    <img src="assets/uploads/products/<?php echo $product['featured_image']; ?>" 
                         class="card-img-top" 
                         alt="<?php echo htmlspecialchars($product['title']); ?>"
                         style="height: 150px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title"><?php echo htmlspecialchars($product['title']); ?></h6>
                        <p class="card-text text-muted small flex-grow-1">
                            <?php echo htmlspecialchars(substr($product['short_description'], 0, 60)) . '...'; ?>
                        </p>
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold text-wood">
                                    <?php echo formatCurrency($product['price']); ?>
                                </span>
                            </div>
                            <div class="d-grid gap-2">
                                <button class="btn btn-outline-wood btn-sm" 
                                        onclick="addToCart(<?php echo $product['id']; ?>)"
                                        data-product-id="<?php echo $product['id']; ?>">
                                    <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<style>
.cart-item {
    background-color: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
}

.cart-item:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.quantity-controls button {
    width: 32px;
    height: 32px;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

.cart-summary {
    background-color: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 1.5rem;
    position: sticky;
    top: calc(var(--desktop-header-height) + 1rem);
}

.summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--border-color);
}

.summary-row:last-child {
    border-bottom: none;
    font-size: 1.1rem;
    color: var(--primary-color);
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 2px solid var(--border-color);
}

.coupon-section {
    padding-top: 1rem;
    border-top: 1px solid var(--border-color);
}

.empty-cart {
    background-color: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    margin: 2rem 0;
}

@media (max-width: 991.98px) {
    .cart-summary {
        position: static;
        margin-top: 2rem;
    }
    
    .cart-item {
        padding: 1rem;
    }
    
    .cart-item .row > div {
        margin-bottom: 0.5rem;
    }
    
    .quantity-controls {
        justify-content: flex-start !important;
    }
}

@media (max-width: 767.98px) {
    .cart-item .col-md-4 {
        order: 1;
    }
    
    .cart-item .col-md-2:first-of-type {
        order: 2;
    }
    
    .cart-item .col-md-2:nth-of-type(2) {
        order: 3;
    }
    
    .cart-item .col-md-2:nth-of-type(3) {
        order: 4;
    }
    
    .cart-item .col-md-2:last-child {
        order: 5;
        text-align: center !important;
        margin-top: 1rem;
    }
}
</style>

<script>
function updateQuantity(cartId, newQuantity) {
    if (newQuantity < 1) {
        removeFromCart(cartId);
        return;
    }
    
    updateCartQuantity(cartId, newQuantity);
}

function clearCart() {
    if (!confirm('Are you sure you want to clear your entire cart?')) {
        return;
    }
    
    showLoading();
    
    fetch('api/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=clear'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            showToast(data.message || 'Failed to clear cart', 'error');
        }
    })
    .catch(error => {
        console.error('Error clearing cart:', error);
        showToast('An error occurred. Please try again.', 'error');
    })
    .finally(() => {
        hideLoading();
    });
}

function updateCart() {
    // Refresh cart totals
    fetch('api/cart.php?action=total')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.querySelector('.cart-total').textContent = data.total;
                showToast('Cart updated successfully', 'success');
            }
        })
        .catch(error => {
            console.error('Error updating cart:', error);
        });
}

function applyCoupon() {
    const couponCode = document.getElementById('coupon-code').value.trim();
    const messageDiv = document.getElementById('coupon-message');
    
    if (!couponCode) {
        messageDiv.innerHTML = '<small class="text-danger">Please enter a coupon code</small>';
        return;
    }
    
    showLoading();
    
    fetch('api/coupon.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=validate&code=${encodeURIComponent(couponCode)}&total=${<?php echo $subtotal; ?>}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            messageDiv.innerHTML = `<small class="text-success">Coupon applied! You save ${data.discount}</small>`;
            // Update cart totals (you'd implement this)
            updateCartTotals(data);
        } else {
            messageDiv.innerHTML = `<small class="text-danger">${data.message}</small>`;
        }
    })
    .catch(error => {
        console.error('Error applying coupon:', error);
        messageDiv.innerHTML = '<small class="text-danger">Failed to apply coupon</small>';
    })
    .finally(() => {
        hideLoading();
    });
}

function updateCartTotals(data) {
    // Update the displayed totals with coupon discount
    const subtotalElement = document.querySelector('.cart-subtotal');
    const totalElement = document.querySelector('.cart-total');
    
    if (data.new_total) {
        totalElement.textContent = data.new_total;
    }
    
    // Add discount row if not exists
    if (data.discount_amount && !document.querySelector('.discount-row')) {
        const discountRow = document.createElement('div');
        discountRow.className = 'summary-row discount-row';
        discountRow.innerHTML = `
            <span class="text-success">Discount (${data.coupon_code})</span>
            <span class="text-success">-${data.discount}</span>
        `;
        
        const totalRow = document.querySelector('.summary-row:last-child');
        totalRow.parentNode.insertBefore(discountRow, totalRow);
    }
}

// Auto-update cart count in header
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
});
</script>
