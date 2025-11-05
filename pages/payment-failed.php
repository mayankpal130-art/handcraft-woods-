<?php
$page_title = 'Payment Failed';

// Redirect if not logged in
if (!isLoggedIn()) {
    redirect('?page=login');
}

$order_id = intval($_GET['order_id'] ?? 0);
$error = $_GET['error'] ?? 'Payment processing failed';

if (!$order_id) {
    redirect('?page=home');
}

// Get order details
try {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
    $stmt->execute([$order_id, $_SESSION['user_id']]);
    $order = $stmt->fetch();
    
    if (!$order) {
        redirect('?page=orders');
    }
} catch (Exception $e) {
    redirect('?page=home');
}
?>

<div class="container-fluid">
    <!-- Failed Header -->
    <div class="failed-header bg-danger text-white py-5">
        <div class="container text-center">
            <div class="failed-icon mb-3">
                <i class="fas fa-times-circle fa-5x"></i>
            </div>
            <h1 class="display-4 fw-bold mb-3">Payment Failed</h1>
            <p class="lead mb-0">
                We couldn't process your payment. Please try again.
            </p>
        </div>
    </div>

    <!-- Error Details -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Error Information -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h4 class="mb-0">
                            <i class="fas fa-exclamation-triangle me-2"></i>Payment Error
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-danger">
                            <h5 class="alert-heading">
                                <i class="fas fa-exclamation-circle me-2"></i>Transaction Failed
                            </h5>
                            <p class="mb-0">
                                <strong>Error:</strong> <?php echo htmlspecialchars($error); ?>
                            </p>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-primary">Order Information</h6>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Order Number:</strong></td>
                                        <td>#<?php echo htmlspecialchars($order['order_number']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Order Date:</strong></td>
                                        <td><?php echo date('F d, Y', strtotime($order['created_at'])); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Amount:</strong></td>
                                        <td><?php echo formatCurrency($order['total_amount']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Status:</strong></td>
                                        <td>
                                            <span class="badge bg-danger">Failed</span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            
                            <div class="col-md-6">
                                <h6 class="text-primary">What Happened?</h6>
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <i class="fas fa-info-circle text-info me-2"></i>
                                        Your order is still saved
                                    </li>
                                    <li class="mb-2">
                                        <i class="fas fa-shield-alt text-success me-2"></i>
                                        No money was charged
                                    </li>
                                    <li class="mb-2">
                                        <i class="fas fa-redo text-primary me-2"></i>
                                        You can retry the payment
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Common Issues -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="fas fa-lightbulb me-2"></i>Common Issues & Solutions
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Payment Issues:</h6>
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <i class="fas fa-credit-card text-danger me-2"></i>
                                        <strong>Insufficient funds</strong><br>
                                        <small class="text-muted">Check your account balance</small>
                                    </li>
                                    <li class="mb-2">
                                        <i class="fas fa-ban text-danger me-2"></i>
                                        <strong>Card declined</strong><br>
                                        <small class="text-muted">Contact your bank or try another card</small>
                                    </li>
                                    <li class="mb-2">
                                        <i class="fas fa-clock text-warning me-2"></i>
                                        <strong>Session timeout</strong><br>
                                        <small class="text-muted">Payment took too long to complete</small>
                                    </li>
                                </ul>
                            </div>
                            
                            <div class="col-md-6">
                                <h6>Technical Issues:</h6>
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <i class="fas fa-wifi text-danger me-2"></i>
                                        <strong>Network error</strong><br>
                                        <small class="text-muted">Check your internet connection</small>
                                    </li>
                                    <li class="mb-2">
                                        <i class="fas fa-server text-danger me-2"></i>
                                        <strong>Gateway error</strong><br>
                                        <small class="text-muted">Temporary payment gateway issue</small>
                                    </li>
                                    <li class="mb-2">
                                        <i class="fas fa-mobile-alt text-info me-2"></i>
                                        <strong>Browser issues</strong><br>
                                        <small class="text-muted">Try a different browser or device</small>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="text-center mb-4">
                    <a href="?page=checkout" class="btn btn-primary btn-lg me-3">
                        <i class="fas fa-redo me-2"></i>Retry Payment
                    </a>
                    <a href="?page=cart" class="btn btn-outline-secondary btn-lg me-3">
                        <i class="fas fa-shopping-cart me-2"></i>Review Cart
                    </a>
                    <a href="?page=contact" class="btn btn-outline-info btn-lg">
                        <i class="fas fa-headset me-2"></i>Contact Support
                    </a>
                </div>
                
                <!-- Alternative Payment Methods -->
                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-credit-card me-2"></i>Try Alternative Payment Methods
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3 mb-3">
                                <div class="payment-method">
                                    <i class="fas fa-credit-card fa-3x text-primary mb-2"></i>
                                    <h6>Different Card</h6>
                                    <small class="text-muted">Try another credit/debit card</small>
                                </div>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <div class="payment-method">
                                    <i class="fas fa-mobile-alt fa-3x text-success mb-2"></i>
                                    <h6>UPI Payment</h6>
                                    <small class="text-muted">Use UPI apps like GPay, PhonePe</small>
                                </div>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <div class="payment-method">
                                    <i class="fas fa-university fa-3x text-info mb-2"></i>
                                    <h6>Net Banking</h6>
                                    <small class="text-muted">Direct bank transfer</small>
                                </div>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <div class="payment-method">
                                    <i class="fas fa-money-bill-wave fa-3x text-warning mb-2"></i>
                                    <h6>Cash on Delivery</h6>
                                    <small class="text-muted">Pay when you receive</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Support Information -->
                <div class="alert alert-light mt-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h6 class="mb-1">
                                <i class="fas fa-headset me-2"></i>Need Help?
                            </h6>
                            <p class="mb-0 text-muted">
                                Our support team is available 24/7 to help you complete your purchase.
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <a href="?page=contact" class="btn btn-outline-primary">
                                <i class="fas fa-envelope me-2"></i>Contact Support
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.failed-header {
    background: linear-gradient(135deg, #dc3545, #c82333);
}

.failed-icon {
    animation: failedShake 1s ease-in-out;
}

@keyframes failedShake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
}

.payment-method {
    padding: 1rem;
    border-radius: 8px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.payment-method:hover {
    background-color: #f8f9fa;
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.card {
    border: none;
    border-radius: 12px;
}

.card-header {
    border-radius: 12px 12px 0 0 !important;
}

.alert {
    border-radius: 10px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Show error notification
    setTimeout(() => {
        showToast('Payment failed. Please try again.', 'error');
    }, 500);
    
    // Auto-scroll to top
    window.scrollTo(0, 0);
    
    // Add click handlers for payment methods
    document.querySelectorAll('.payment-method').forEach(method => {
        method.addEventListener('click', function() {
            // Redirect to checkout with selected method
            window.location.href = '?page=checkout';
        });
    });
});

// Auto-retry functionality (optional)
function autoRetry() {
    if (confirm('Would you like to automatically retry the payment?')) {
        window.location.href = '?page=checkout';
    }
}

// Show retry option after 10 seconds
setTimeout(() => {
    const retryBanner = document.createElement('div');
    retryBanner.className = 'alert alert-info alert-dismissible fade show position-fixed';
    retryBanner.style.cssText = 'top: 20px; right: 20px; z-index: 9999; max-width: 300px;';
    retryBanner.innerHTML = `
        <i class="fas fa-info-circle me-2"></i>
        <strong>Quick Retry:</strong> Ready to try again?
        <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
        <div class="mt-2">
            <button class="btn btn-sm btn-primary" onclick="autoRetry()">
                <i class="fas fa-redo me-1"></i>Retry Now
            </button>
        </div>
    `;
    document.body.appendChild(retryBanner);
}, 10000);
</script>
