<?php
$page_title = 'Payment Successful';

// Redirect if not logged in
if (!isLoggedIn()) {
    redirect('?page=login');
}

$order_id = intval($_GET['order_id'] ?? 0);

if (!$order_id) {
    redirect('?page=home');
}

// Get order details
try {
    $stmt = $pdo->prepare("
        SELECT o.*, COUNT(oi.id) as item_count,
               GROUP_CONCAT(p.title SEPARATOR ', ') as product_titles
        FROM orders o 
        LEFT JOIN order_items oi ON o.id = oi.order_id 
        LEFT JOIN products p ON oi.product_id = p.id 
        WHERE o.id = ? AND o.user_id = ?
        GROUP BY o.id
    ");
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
    <!-- Success Header -->
    <div class="success-header bg-success text-white py-5">
        <div class="container text-center">
            <div class="success-icon mb-3">
                <i class="fas fa-check-circle fa-5x"></i>
            </div>
            <h1 class="display-4 fw-bold mb-3">Payment Successful!</h1>
            <p class="lead mb-0">
                Thank you for your purchase. Your order has been confirmed.
            </p>
        </div>
    </div>

    <!-- Order Details -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Order Confirmation -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h4 class="mb-0">
                            <i class="fas fa-receipt me-2"></i>Order Confirmation
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="text-primary">Order Details</h5>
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
                                        <td><strong>Payment Method:</strong></td>
                                        <td><?php echo ucfirst($order['payment_method']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Status:</strong></td>
                                        <td>
                                            <span class="badge bg-success">
                                                <?php echo ucfirst($order['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            
                            <div class="col-md-6">
                                <h5 class="text-primary">Billing Information</h5>
                                <address>
                                    <strong><?php echo htmlspecialchars($order['billing_name']); ?></strong><br>
                                    <?php echo htmlspecialchars($order['billing_address']); ?><br>
                                    <?php echo htmlspecialchars($order['billing_city']); ?>, 
                                    <?php echo htmlspecialchars($order['billing_state']); ?> - 
                                    <?php echo htmlspecialchars($order['billing_pincode']); ?><br>
                                    <i class="fas fa-phone me-1"></i><?php echo htmlspecialchars($order['billing_phone']); ?><br>
                                    <i class="fas fa-envelope me-1"></i><?php echo htmlspecialchars($order['billing_email']); ?>
                                </address>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">
                            <i class="fas fa-shopping-cart me-2"></i>Order Summary
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="order-items mb-3">
                            <p><strong>Items (<?php echo $order['item_count']; ?>):</strong></p>
                            <p class="text-muted"><?php echo htmlspecialchars($order['product_titles']); ?></p>
                        </div>
                        
                        <div class="order-totals">
                            <div class="row">
                                <div class="col-6">
                                    <p class="mb-1">Subtotal:</p>
                                    <p class="mb-1">Tax (GST):</p>
                                    <hr>
                                    <h5 class="mb-0">Total Paid:</h5>
                                </div>
                                <div class="col-6 text-end">
                                    <p class="mb-1"><?php echo formatCurrency($order['subtotal']); ?></p>
                                    <p class="mb-1"><?php echo formatCurrency($order['tax_amount']); ?></p>
                                    <hr>
                                    <h5 class="mb-0 text-success"><?php echo formatCurrency($order['total_amount']); ?></h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Next Steps -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-info-circle me-2"></i>What's Next?
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 text-center mb-3">
                                <div class="next-step">
                                    <i class="fas fa-envelope fa-3x text-primary mb-2"></i>
                                    <h6>Email Confirmation</h6>
                                    <p class="text-muted small">
                                        You'll receive an order confirmation email shortly.
                                    </p>
                                </div>
                            </div>
                            
                            <div class="col-md-4 text-center mb-3">
                                <div class="next-step">
                                    <i class="fas fa-download fa-3x text-success mb-2"></i>
                                    <h6>Download Access</h6>
                                    <p class="text-muted small">
                                        Your digital products are ready for download.
                                    </p>
                                </div>
                            </div>
                            
                            <div class="col-md-4 text-center mb-3">
                                <div class="next-step">
                                    <i class="fas fa-headset fa-3x text-info mb-2"></i>
                                    <h6>Support</h6>
                                    <p class="text-muted small">
                                        Need help? Our support team is here for you.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="text-center">
                    <a href="?page=orders" class="btn btn-primary btn-lg me-3">
                        <i class="fas fa-list me-2"></i>View All Orders
                    </a>
                    <a href="?page=products" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-shopping-cart me-2"></i>Continue Shopping
                    </a>
                </div>
                
                <!-- Download Section (if applicable) -->
                <?php if ($order['status'] === 'completed'): ?>
                    <div class="card shadow-sm mt-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-download me-2"></i>Download Your Products
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Download Ready!</strong> Your digital products are available for immediate download.
                            </div>
                            
                            <div class="d-grid">
                                <button class="btn btn-success btn-lg" onclick="startDownload()">
                                    <i class="fas fa-download me-2"></i>Download All Products
                                </button>
                            </div>
                            
                            <div class="text-center mt-3">
                                <small class="text-muted">
                                    Downloads are available for 30 days. You can also access them from your 
                                    <a href="?page=orders" class="text-decoration-none">orders page</a>.
                                </small>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.success-header {
    background: linear-gradient(135deg, #28a745, #20c997);
}

.success-icon {
    animation: successPulse 2s ease-in-out infinite;
}

@keyframes successPulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

.next-step {
    padding: 1rem;
    border-radius: 8px;
    transition: transform 0.3s ease;
}

.next-step:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.card {
    border: none;
    border-radius: 12px;
}

.card-header {
    border-radius: 12px 12px 0 0 !important;
}

address {
    line-height: 1.6;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Show success animation
    setTimeout(() => {
        showToast('Payment completed successfully! 🎉', 'success');
    }, 500);
    
    // Auto-scroll to top
    window.scrollTo(0, 0);
});

function startDownload() {
    // This would trigger the actual download process
    showToast('Download feature will be implemented soon!', 'info');
    
    // In a real implementation, this would:
    // 1. Generate secure download links
    // 2. Create a ZIP file of all products
    // 3. Start the download
}

// Confetti effect (optional)
function createConfetti() {
    // Simple confetti animation
    for (let i = 0; i < 50; i++) {
        setTimeout(() => {
            const confetti = document.createElement('div');
            confetti.style.cssText = `
                position: fixed;
                top: -10px;
                left: ${Math.random() * 100}%;
                width: 10px;
                height: 10px;
                background: ${['#ff6b6b', '#4ecdc4', '#45b7d1', '#96ceb4', '#ffeaa7'][Math.floor(Math.random() * 5)]};
                z-index: 9999;
                animation: fall 3s linear forwards;
            `;
            document.body.appendChild(confetti);
            
            setTimeout(() => confetti.remove(), 3000);
        }, i * 50);
    }
}

// Add CSS for confetti animation
const style = document.createElement('style');
style.textContent = `
    @keyframes fall {
        to {
            transform: translateY(100vh) rotate(360deg);
        }
    }
`;
document.head.appendChild(style);

// Trigger confetti on load
setTimeout(createConfetti, 1000);
</script>
