<?php
// Orders Management Page
$page_title = 'Orders Management';

// Handle order actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'update_status':
            $order_id = intval($_POST['order_id'] ?? 0);
            $new_status = $_POST['status'] ?? '';
            
            $stmt = $pdo->prepare("UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?");
            if ($stmt->execute([$new_status, $order_id])) {
                $success_message = 'Order status updated successfully!';
                logActivity($_SESSION['user_id'], 'order_status_change', "Changed order ID $order_id status to $new_status");
            } else {
                $error_message = 'Failed to update order status.';
            }
            break;
    }
}

// Get orders with pagination
$page_num = isset($_GET['p']) ? max(1, intval($_GET['p'])) : 1;
$per_page = 20;
$offset = ($page_num - 1) * $per_page;

// Search and filter
$search = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? '';
$date_filter = $_GET['date'] ?? '';

$where_conditions = [];
$params = [];

if ($search) {
    $where_conditions[] = "(o.order_number LIKE ? OR u.name LIKE ? OR u.email LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($status_filter) {
    $where_conditions[] = "o.status = ?";
    $params[] = $status_filter;
}

if ($date_filter) {
    switch ($date_filter) {
        case 'today':
            $where_conditions[] = "DATE(o.created_at) = CURDATE()";
            break;
        case 'week':
            $where_conditions[] = "o.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
            break;
        case 'month':
            $where_conditions[] = "o.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
            break;
    }
}

$where_clause = $where_conditions ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

try {
    // Get total count
    $count_sql = "SELECT COUNT(*) FROM orders o LEFT JOIN users u ON o.user_id = u.id $where_clause";
    $stmt = $pdo->prepare($count_sql);
    $stmt->execute($params);
    $total_orders = $stmt->fetchColumn();

    // Get orders
    $sql = "SELECT o.*, u.name as user_name, u.email as user_email,
                   COUNT(oi.id) as item_count,
                   GROUP_CONCAT(p.title SEPARATOR ', ') as product_titles
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            LEFT JOIN order_items oi ON o.id = oi.order_id 
            LEFT JOIN products p ON oi.product_id = p.id 
            $where_clause 
            GROUP BY o.id 
            ORDER BY o.created_at DESC 
            LIMIT $per_page OFFSET $offset";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $orders = $stmt->fetchAll();
} catch (Exception $e) {
    // If orders table doesn't exist, show empty state
    $orders = [];
    $total_orders = 0;
}

$total_pages = ceil($total_orders / $per_page);
?>

<div class="admin-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="admin-title">
                <i class="fas fa-shopping-bag me-2"></i>Orders Management
            </h1>
            <p class="text-muted mb-0">Manage customer orders and transactions</p>
        </div>
        <div>
            <button class="btn btn-success" onclick="exportOrders()">
                <i class="fas fa-download me-2"></i>Export Orders
            </button>
        </div>
    </div>
</div>

<div class="admin-content">
    <!-- Success/Error Messages -->
    <?php if (isset($success_message)): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
            <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if (isset($error_message)): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error_message; ?>
            <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Filters and Search -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <input type="hidden" name="admin_page" value="orders">
                
                <div class="col-md-3">
                    <label for="search" class="form-label">Search Orders</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="<?php echo htmlspecialchars($search); ?>" placeholder="Order number, customer name...">
                </div>
                
                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">All Status</option>
                        <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="processing" <?php echo $status_filter === 'processing' ? 'selected' : ''; ?>>Processing</option>
                        <option value="completed" <?php echo $status_filter === 'completed' ? 'selected' : ''; ?>>Completed</option>
                        <option value="cancelled" <?php echo $status_filter === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label for="date" class="form-label">Date Range</label>
                    <select class="form-select" id="date" name="date">
                        <option value="">All Time</option>
                        <option value="today" <?php echo $date_filter === 'today' ? 'selected' : ''; ?>>Today</option>
                        <option value="week" <?php echo $date_filter === 'week' ? 'selected' : ''; ?>>Last 7 Days</option>
                        <option value="month" <?php echo $date_filter === 'month' ? 'selected' : ''; ?>>Last 30 Days</option>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i>Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Orders Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0"><?php echo $total_orders; ?></h4>
                            <small>Total Orders</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-shopping-bag fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <?php
                            try {
                                $stmt = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'");
                                $pending_count = $stmt->fetchColumn();
                            } catch (Exception $e) {
                                $pending_count = 0;
                            }
                            ?>
                            <h4 class="mb-0"><?php echo $pending_count; ?></h4>
                            <small>Pending Orders</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clock fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <?php
                            try {
                                $stmt = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'completed'");
                                $completed_count = $stmt->fetchColumn();
                            } catch (Exception $e) {
                                $completed_count = 0;
                            }
                            ?>
                            <h4 class="mb-0"><?php echo $completed_count; ?></h4>
                            <small>Completed Orders</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-check-circle fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <?php
                            try {
                                $stmt = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE status = 'completed'");
                                $total_revenue = $stmt->fetchColumn();
                            } catch (Exception $e) {
                                $total_revenue = 0;
                            }
                            ?>
                            <h4 class="mb-0">₹<?php echo number_format($total_revenue); ?></h4>
                            <small>Total Revenue</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-rupee-sign fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Orders List</h5>
        </div>
        <div class="card-body p-0">
            <?php if (empty($orders)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No Orders Found</h4>
                    <p class="text-muted">Orders will appear here when customers make purchases.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Order</th>
                                <th>Customer</th>
                                <th>Items</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td>
                                        <div>
                                            <h6 class="mb-0">#<?php echo htmlspecialchars($order['order_number'] ?? 'ORD-' . $order['id']); ?></h6>
                                            <small class="text-muted">ID: <?php echo $order['id']; ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <h6 class="mb-0"><?php echo htmlspecialchars($order['user_name'] ?? 'Guest'); ?></h6>
                                            <small class="text-muted"><?php echo htmlspecialchars($order['user_email'] ?? 'N/A'); ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <span class="badge bg-secondary"><?php echo $order['item_count'] ?? 0; ?> items</span>
                                            <br>
                                            <small class="text-muted">
                                                <?php 
                                                $titles = $order['product_titles'] ?? 'No products';
                                                echo strlen($titles) > 30 ? substr($titles, 0, 30) . '...' : $titles;
                                                ?>
                                            </small>
                                        </div>
                                    </td>
                                    <td>
                                        <strong><?php echo formatCurrency($order['total_amount'] ?? 0); ?></strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo match($order['status'] ?? 'pending') {
                                                'completed' => 'success',
                                                'processing' => 'info',
                                                'cancelled' => 'danger',
                                                default => 'warning'
                                            };
                                        ?>">
                                            <?php echo ucfirst($order['status'] ?? 'pending'); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <small><?php echo date('M d, Y', strtotime($order['created_at'])); ?></small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-primary" 
                                                    onclick="viewOrderDetails(<?php echo $order['id']; ?>)" 
                                                    title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            
                                            <div class="dropdown">
                                                <button class="btn btn-outline-secondary dropdown-toggle" type="button" 
                                                        data-mdb-toggle="dropdown" title="Change Status">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <form method="POST" class="dropdown-item-form">
                                                            <input type="hidden" name="action" value="update_status">
                                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                            <input type="hidden" name="status" value="pending">
                                                            <button type="submit" class="dropdown-item <?php echo ($order['status'] ?? '') === 'pending' ? 'active' : ''; ?>">
                                                                <i class="fas fa-clock me-2"></i>Pending
                                                            </button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form method="POST" class="dropdown-item-form">
                                                            <input type="hidden" name="action" value="update_status">
                                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                            <input type="hidden" name="status" value="processing">
                                                            <button type="submit" class="dropdown-item <?php echo ($order['status'] ?? '') === 'processing' ? 'active' : ''; ?>">
                                                                <i class="fas fa-spinner me-2"></i>Processing
                                                            </button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form method="POST" class="dropdown-item-form">
                                                            <input type="hidden" name="action" value="update_status">
                                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                            <input type="hidden" name="status" value="completed">
                                                            <button type="submit" class="dropdown-item <?php echo ($order['status'] ?? '') === 'completed' ? 'active' : ''; ?>">
                                                                <i class="fas fa-check me-2"></i>Completed
                                                            </button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form method="POST" class="dropdown-item-form">
                                                            <input type="hidden" name="action" value="update_status">
                                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                            <input type="hidden" name="status" value="cancelled">
                                                            <button type="submit" class="dropdown-item <?php echo ($order['status'] ?? '') === 'cancelled' ? 'active' : ''; ?>">
                                                                <i class="fas fa-times me-2"></i>Cancelled
                                                            </button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <div class="card-footer">
                        <nav aria-label="Orders pagination">
                            <ul class="pagination justify-content-center mb-0">
                                <?php if ($page_num > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?admin_page=orders&p=<?php echo $page_num - 1; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo $status_filter; ?>&date=<?php echo $date_filter; ?>">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    </li>
                                <?php endif; ?>
                                
                                <?php for ($i = max(1, $page_num - 2); $i <= min($total_pages, $page_num + 2); $i++): ?>
                                    <li class="page-item <?php echo $i === $page_num ? 'active' : ''; ?>">
                                        <a class="page-link" href="?admin_page=orders&p=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo $status_filter; ?>&date=<?php echo $date_filter; ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>
                                
                                <?php if ($page_num < $total_pages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?admin_page=orders&p=<?php echo $page_num + 1; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo $status_filter; ?>&date=<?php echo $date_filter; ?>">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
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
.dropdown-item-form {
    margin: 0;
}

.dropdown-item-form .dropdown-item {
    border: none;
    background: none;
    width: 100%;
    text-align: left;
    padding: 0.375rem 1rem;
}

.dropdown-item-form .dropdown-item:hover {
    background-color: var(--mdb-dropdown-link-hover-bg);
}
</style>

<script>
function viewOrderDetails(orderId) {
    const modal = new mdb.Modal(document.getElementById('orderDetailsModal'));
    const content = document.getElementById('orderDetailsContent');
    
    content.innerHTML = `
        <div class="text-center py-3">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `;
    
    modal.show();
    
    // Simulate order details (replace with actual API call)
    setTimeout(() => {
        content.innerHTML = `
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                Order details view will be implemented in the next phase.
            </div>
            <div class="text-center">
                <p><strong>Order ID:</strong> ${orderId}</p>
                <p class="text-muted">Detailed order information will be shown here.</p>
            </div>
        `;
    }, 1000);
}

function exportOrders() {
    alert('Export functionality will be implemented in the next phase.');
}
</script>
