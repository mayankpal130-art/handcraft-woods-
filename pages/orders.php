<?php
$page_title = 'My Orders';

// Redirect if not logged in
if (!isLoggedIn()) {
    redirect('?page=login');
}

// Pagination
$page_num = isset($_GET['p']) ? max(1, intval($_GET['p'])) : 1;
$per_page = 10;
$offset = ($page_num - 1) * $per_page;

// Get orders
$orders = [];
$total_orders = 0;

try {
    // Get total count
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $total_orders = $stmt->fetchColumn();
    
    // Get orders with pagination
    $stmt = $pdo->prepare("
        SELECT o.*, 
               COUNT(oi.id) as item_count,
               GROUP_CONCAT(p.title SEPARATOR ', ') as product_titles
        FROM orders o 
        LEFT JOIN order_items oi ON o.id = oi.order_id 
        LEFT JOIN products p ON oi.product_id = p.id 
        WHERE o.user_id = ? 
        GROUP BY o.id 
        ORDER BY o.created_at DESC 
        LIMIT ? OFFSET ?
    ");
    $stmt->execute([$_SESSION['user_id'], $per_page, $offset]);
    $orders = $stmt->fetchAll();
} catch (Exception $e) {
    // If orders table doesn't exist, create sample data structure
    error_log('Orders query error: ' . $e->getMessage());
    $orders = [];
    $total_orders = 0;
}

$total_pages = ceil($total_orders / $per_page);
?>

<div class="container-fluid">
    <!-- Orders Header -->
    <div class="orders-header bg-wood text-white py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="mb-2">
                        <i class="fas fa-shopping-bag me-2"></i>My Orders
                    </h1>
                    <p class="mb-0 opacity-75">
                        Track and manage your digital product purchases
                    </p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <div class="orders-stats">
                        <span class="badge bg-light text-dark fs-6">
                            <?php echo $total_orders; ?> Total Orders
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders Content -->
    <div class="container py-4">
        <?php if (empty($orders)): ?>
            <!-- No Orders State -->
            <div class="row justify-content-center">
                <div class="col-md-6 text-center py-5">
                    <div class="empty-state">
                        <i class="fas fa-shopping-bag fa-5x text-muted mb-4"></i>
                        <h3 class="text-muted mb-3">No Orders Yet</h3>
                        <p class="text-muted mb-4">
                            You haven't made any purchases yet. Start exploring our amazing wood craft products!
                        </p>
                        <a href="?page=products" class="btn btn-primary btn-lg">
                            <i class="fas fa-shopping-cart me-2"></i>Browse Products
                        </a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Orders List -->
            <div class="row">
                <div class="col-12">
                    <!-- Orders Filter -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h5 class="mb-0">Order History</h5>
                                    <small class="text-muted">Showing <?php echo count($orders); ?> of <?php echo $total_orders; ?> orders</small>
                                </div>
                                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-outline-secondary btn-sm active">All</button>
                                        <button type="button" class="btn btn-outline-secondary btn-sm">Completed</button>
                                        <button type="button" class="btn btn-outline-secondary btn-sm">Pending</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Orders Cards -->
                    <?php foreach ($orders as $order): ?>
                        <div class="card shadow-sm mb-3 order-card">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-lg-8">
                                        <div class="order-info">
                                            <div class="d-flex align-items-center mb-2">
                                                <h5 class="mb-0 me-3">
                                                    Order #<?php echo htmlspecialchars($order['order_number'] ?? 'ORD-' . $order['id']); ?>
                                                </h5>
                                                <span class="badge bg-<?php 
                                                    echo match($order['status'] ?? 'pending') {
                                                        'completed' => 'success',
                                                        'processing' => 'warning',
                                                        'cancelled' => 'danger',
                                                        default => 'secondary'
                                                    };
                                                ?>">
                                                    <?php echo ucfirst($order['status'] ?? 'pending'); ?>
                                                </span>
                                            </div>
                                            
                                            <div class="order-details text-muted mb-2">
                                                <small>
                                                    <i class="fas fa-calendar me-1"></i>
                                                    <?php echo date('M d, Y', strtotime($order['created_at'])); ?>
                                                    
                                                    <span class="mx-2">•</span>
                                                    
                                                    <i class="fas fa-box me-1"></i>
                                                    <?php echo $order['item_count']; ?> item<?php echo $order['item_count'] != 1 ? 's' : ''; ?>
                                                </small>
                                            </div>
                                            
                                            <div class="order-products">
                                                <small class="text-muted">
                                                    <?php 
                                                    $titles = $order['product_titles'] ?? 'Digital Products';
                                                    echo strlen($titles) > 80 ? substr($titles, 0, 80) . '...' : $titles;
                                                    ?>
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                                        <div class="order-actions">
                                            <div class="order-total mb-2">
                                                <h4 class="text-primary mb-0">
                                                    <?php echo formatCurrency($order['total_amount'] ?? 0); ?>
                                                </h4>
                                            </div>
                                            
                                            <div class="btn-group-vertical btn-group-sm w-100" role="group">
                                                <button type="button" class="btn btn-outline-primary" 
                                                        onclick="viewOrderDetails(<?php echo $order['id']; ?>)">
                                                    <i class="fas fa-eye me-1"></i>View Details
                                                </button>
                                                
                                                <?php if (($order['status'] ?? '') === 'completed'): ?>
                                                    <button type="button" class="btn btn-success" 
                                                            onclick="downloadOrder(<?php echo $order['id']; ?>)">
                                                        <i class="fas fa-download me-1"></i>Download
                                                    </button>
                                                <?php endif; ?>
                                                
                                                <button type="button" class="btn btn-outline-secondary" 
                                                        onclick="reorderItems(<?php echo $order['id']; ?>)">
                                                    <i class="fas fa-redo me-1"></i>Reorder
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <nav aria-label="Orders pagination" class="mt-4">
                            <ul class="pagination justify-content-center">
                                <?php if ($page_num > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=orders&p=<?php echo $page_num - 1; ?>">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    </li>
                                <?php endif; ?>
                                
                                <?php for ($i = max(1, $page_num - 2); $i <= min($total_pages, $page_num + 2); $i++): ?>
                                    <li class="page-item <?php echo $i === $page_num ? 'active' : ''; ?>">
                                        <a class="page-link" href="?page=orders&p=<?php echo $i; ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>
                                
                                <?php if ($page_num < $total_pages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=orders&p=<?php echo $page_num + 1; ?>">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Order Details Modal -->
<div class="modal fade" id="orderDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Order Details</h5>
                <button type="button" class="btn-close" data-mdb-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="orderDetailsContent">
                <div class="text-center py-3">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.orders-header {
    background: linear-gradient(135deg, var(--primary-color), #654321);
    position: relative;
    overflow: hidden;
}

.orders-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" patternUnits="userSpaceOnUse" width="100" height="100"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
    opacity: 0.3;
}

.order-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.order-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
}

.empty-state {
    padding: 3rem 1rem;
}

.btn-group-vertical .btn {
    margin-bottom: 0.25rem;
}

.btn-group-vertical .btn:last-child {
    margin-bottom: 0;
}

@media (max-width: 991.98px) {
    .order-actions {
        text-align: center;
    }
    
    .btn-group-vertical {
        display: flex;
        flex-direction: row;
        flex-wrap: wrap;
        gap: 0.25rem;
    }
    
    .btn-group-vertical .btn {
        flex: 1;
        margin-bottom: 0;
    }
}

@media (max-width: 767.98px) {
    .orders-header .row {
        text-align: center;
    }
    
    .orders-stats {
        margin-top: 1rem;
    }
}
</style>

<script>
function viewOrderDetails(orderId) {
    const modal = new mdb.Modal(document.getElementById('orderDetailsModal'));
    const content = document.getElementById('orderDetailsContent');
    
    // Show loading
    content.innerHTML = `
        <div class="text-center py-3">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `;
    
    modal.show();
    
    // Fetch order details (you'll need to create an API endpoint for this)
    fetch(`api/orders.php?action=details&id=${orderId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                content.innerHTML = data.html;
            } else {
                content.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Failed to load order details. Please try again.
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading order details:', error);
            content.innerHTML = `
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle me-2"></i>
                    Order details are not available at the moment. This feature will be implemented soon.
                </div>
                <div class="text-center">
                    <p><strong>Order ID:</strong> ${orderId}</p>
                    <p class="text-muted">Please contact support for detailed order information.</p>
                </div>
            `;
        });
}

function downloadOrder(orderId) {
    showToast('Download feature will be implemented soon!', 'info');
    // This will be implemented when you have the download system ready
}

function reorderItems(orderId) {
    if (confirm('Add all items from this order to your cart?')) {
        showToast('Reorder feature will be implemented soon!', 'info');
        // This will be implemented when you have the cart system ready
    }
}
</script>
