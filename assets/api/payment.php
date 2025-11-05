<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Check if user is logged in
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'razorpay':
        handleRazorpayPayment();
        break;
    case 'verify':
        verifyRazorpayPayment();
        break;
    case 'webhook':
        handlePaymentWebhook();
        break;
    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

function handleRazorpayPayment() {
    global $pdo;
    
    $order_id = intval($_GET['order_id'] ?? 0);
    
    if (!$order_id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid order ID']);
        return;
    }
    
    // Get order details
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
    $stmt->execute([$order_id, $_SESSION['user_id']]);
    $order = $stmt->fetch();
    
    if (!$order) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Order not found']);
        return;
    }
    
    // Check if Razorpay keys are configured
    if (empty(RAZORPAY_KEY_ID) || empty(RAZORPAY_KEY_SECRET)) {
        // Simulate payment for demo purposes
        simulatePayment($order_id);
        return;
    }
    
    // Create Razorpay order (requires Razorpay PHP SDK)
    try {
        // This would require the Razorpay PHP SDK
        // For now, we'll create a demo payment page
        createDemoPaymentPage($order);
    } catch (Exception $e) {
        error_log('Razorpay error: ' . $e->getMessage());
        simulatePayment($order_id);
    }
}

function simulatePayment($order_id) {
    // Create a demo payment page for testing
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Payment Gateway - HandCraft Woods</title>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card shadow">
                        <div class="card-header bg-primary text-white text-center">
                            <h4 class="mb-0">
                                <i class="fas fa-credit-card me-2"></i>Demo Payment Gateway
                            </h4>
                        </div>
                        <div class="card-body text-center">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Demo Mode:</strong> This is a simulation for testing purposes.
                            </div>
                            
                            <div class="payment-simulation mb-4">
                                <h5>Order ID: <?php echo $order_id; ?></h5>
                                <p class="text-muted">Processing your payment...</p>
                                
                                <div class="progress mb-3">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated" 
                                         role="progressbar" style="width: 0%"></div>
                                </div>
                                
                                <div class="payment-options">
                                    <button class="btn btn-success me-2" onclick="simulateSuccess()">
                                        <i class="fas fa-check me-1"></i>Simulate Success
                                    </button>
                                    <button class="btn btn-danger" onclick="simulateFailure()">
                                        <i class="fas fa-times me-1"></i>Simulate Failure
                                    </button>
                                </div>
                            </div>
                            
                            <div class="security-info">
                                <small class="text-muted">
                                    <i class="fas fa-shield-alt me-1"></i>
                                    Secure payment processing
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <script>
            let progress = 0;
            const progressBar = document.querySelector('.progress-bar');
            
            const interval = setInterval(() => {
                progress += Math.random() * 10;
                if (progress >= 100) {
                    progress = 100;
                    clearInterval(interval);
                }
                progressBar.style.width = progress + '%';
            }, 200);
            
            function simulateSuccess() {
                window.location.href = `verify?order_id=<?php echo $order_id; ?>&status=success&payment_id=demo_${Date.now()}`;
            }
            
            function simulateFailure() {
                window.location.href = `verify?order_id=<?php echo $order_id; ?>&status=failed&error=Payment cancelled by user`;
            }
        </script>
    </body>
    </html>
    <?php
}

function createDemoPaymentPage($order) {
    // This would integrate with actual Razorpay
    simulatePayment($order['id']);
}

function verifyRazorpayPayment() {
    global $pdo;
    
    $order_id = intval($_GET['order_id'] ?? 0);
    $status = $_GET['status'] ?? '';
    $payment_id = $_GET['payment_id'] ?? '';
    $error = $_GET['error'] ?? '';
    
    if (!$order_id) {
        redirect('../?page=checkout');
        return;
    }
    
    try {
        if ($status === 'success' && $payment_id) {
            // Payment successful
            $stmt = $pdo->prepare("
                UPDATE orders 
                SET status = 'completed', payment_status = 'completed', 
                    payment_id = ?, updated_at = NOW() 
                WHERE id = ? AND user_id = ?
            ");
            $stmt->execute([$payment_id, $order_id, $_SESSION['user_id']]);
            
            // Clear cart
            $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            
            // Log activity
            logActivity($_SESSION['user_id'], 'payment_success', "Payment completed for order ID $order_id");
            
            redirect("../?page=payment-success&order_id=$order_id");
            
        } else {
            // Payment failed
            $stmt = $pdo->prepare("
                UPDATE orders 
                SET status = 'failed', payment_status = 'failed', 
                    payment_error = ?, updated_at = NOW() 
                WHERE id = ? AND user_id = ?
            ");
            $stmt->execute([$error, $order_id, $_SESSION['user_id']]);
            
            logActivity($_SESSION['user_id'], 'payment_failed', "Payment failed for order ID $order_id: $error");
            
            redirect("../?page=payment-failed&order_id=$order_id&error=" . urlencode($error));
        }
        
    } catch (Exception $e) {
        error_log('Payment verification error: ' . $e->getMessage());
        redirect("../?page=payment-failed&order_id=$order_id&error=verification_failed");
    }
}

function handlePaymentWebhook() {
    // Handle payment gateway webhooks
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    // Log webhook for debugging
    error_log('Payment webhook received: ' . $input);
    
    // Process webhook based on payment gateway
    // This would contain actual webhook verification logic
    
    http_response_code(200);
    echo json_encode(['success' => true]);
}
?>
