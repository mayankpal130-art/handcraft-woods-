<!-- Dashboard Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 mb-1">Dashboard</h2>
        <p class="text-muted mb-0">Welcome back, <?php echo sanitize($_SESSION['user_name']); ?>!</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-wood btn-sm" onclick="refreshDashboard()">
            <i class="fas fa-sync-alt me-1"></i>Refresh
        </button>
        <div class="dropdown">
            <button class="btn btn-wood btn-sm dropdown-toggle" data-mdb-toggle="dropdown">
                <i class="fas fa-calendar me-1"></i>Last 30 Days
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#" onclick="changeDateRange('7')">Last 7 Days</a></li>
                <li><a class="dropdown-item" href="#" onclick="changeDateRange('30')">Last 30 Days</a></li>
                <li><a class="dropdown-item" href="#" onclick="changeDateRange('90')">Last 90 Days</a></li>
                <li><a class="dropdown-item" href="#" onclick="changeDateRange('365')">Last Year</a></li>
            </ul>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-box"></i>
        </div>
        <div class="stat-number"><?php echo number_format($stats['total_products']); ?></div>
        <div class="stat-label">Total Products</div>
        <div class="stat-change">
            <small><i class="fas fa-arrow-up text-success"></i> <?php echo $stats['active_products']; ?> Active</small>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-number"><?php echo number_format($stats['total_users']); ?></div>
        <div class="stat-label">Total Users</div>
        <div class="stat-change">
            <small><i class="fas fa-arrow-up text-success"></i> +12 This month</small>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-shopping-bag"></i>
        </div>
        <div class="stat-number"><?php echo number_format($stats['total_orders']); ?></div>
        <div class="stat-label">Total Orders</div>
        <div class="stat-change">
            <small><i class="fas fa-arrow-up text-success"></i> +5 Today</small>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-rupee-sign"></i>
        </div>
        <div class="stat-number"><?php echo formatCurrency($stats['total_revenue']); ?></div>
        <div class="stat-label">Total Revenue</div>
        <div class="stat-change">
            <small><i class="fas fa-arrow-up text-success"></i> +8.5% vs last month</small>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="quick-actions">
    <a href="?admin_page=products&action=add" class="quick-action-btn">
        <i class="fas fa-plus"></i>
        <span>Add Product</span>
    </a>
    <a href="?admin_page=orders" class="quick-action-btn">
        <i class="fas fa-eye"></i>
        <span>View Orders</span>
    </a>
    <a href="?admin_page=users" class="quick-action-btn">
        <i class="fas fa-users"></i>
        <span>Manage Users</span>
    </a>
    <a href="?admin_page=reports" class="quick-action-btn">
        <i class="fas fa-chart-line"></i>
        <span>View Reports</span>
    </a>
</div>

<div class="row">
    <!-- Recent Orders -->
    <div class="col-lg-8 mb-4">
        <div class="admin-table">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                <h5 class="mb-0">Recent Orders</h5>
                <a href="?admin_page=orders" class="btn btn-outline-wood btn-sm">View All</a>
            </div>
            
            <?php if (empty($stats['recent_orders'])): ?>
            <div class="text-center py-4">
                <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
                <h6 class="text-muted">No orders yet</h6>
                <p class="text-muted">Orders will appear here once customers start purchasing.</p>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stats['recent_orders'] as $order): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($order['order_number']); ?></strong>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($order['user_name'] ?? 'Guest'); ?>
                            </td>
                            <td>
                                <strong><?php echo formatCurrency($order['final_amount']); ?></strong>
                            </td>
                            <td>
                                <span class="status-badge status-<?php echo $order['payment_status']; ?>">
                                    <?php echo ucfirst($order['payment_status']); ?>
                                </span>
                            </td>
                            <td>
                                <?php echo date('M j, Y', strtotime($order['created_at'])); ?>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view" onclick="viewOrder(<?php echo $order['id']; ?>)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Top Products & Recent Activity -->
    <div class="col-lg-4">
        <!-- Top Products -->
        <div class="admin-table mb-4">
            <div class="p-3 border-bottom">
                <h5 class="mb-0">Top Products</h5>
            </div>
            
            <?php if (empty($stats['top_products'])): ?>
            <div class="text-center py-4">
                <i class="fas fa-star fa-2x text-muted mb-2"></i>
                <h6 class="text-muted">No data available</h6>
            </div>
            <?php else: ?>
            <div class="p-3">
                <?php foreach ($stats['top_products'] as $index => $product): ?>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <div class="fw-bold"><?php echo htmlspecialchars($product['title']); ?></div>
                        <small class="text-muted">
                            <?php echo number_format($product['views']); ?> views • 
                            <?php echo number_format($product['downloads']); ?> downloads
                        </small>
                    </div>
                    <div class="badge bg-wood">#<?php echo $index + 1; ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Recent Activity -->
        <div class="admin-table">
            <div class="p-3 border-bottom">
                <h5 class="mb-0">Recent Activity</h5>
            </div>
            <div class="activity-list">
                <div class="activity-item">
                    <div class="activity-icon order">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">New order received</div>
                        <div class="activity-time">2 minutes ago</div>
                    </div>
                </div>
                
                <div class="activity-item">
                    <div class="activity-icon user">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">New user registered</div>
                        <div class="activity-time">1 hour ago</div>
                    </div>
                </div>
                
                <div class="activity-item">
                    <div class="activity-icon product">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">Product updated</div>
                        <div class="activity-time">3 hours ago</div>
                    </div>
                </div>
                
                <div class="activity-item">
                    <div class="activity-icon order">
                        <i class="fas fa-download"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">Product downloaded</div>
                        <div class="activity-time">5 hours ago</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mt-4">
    <div class="col-lg-8">
        <div class="chart-container">
            <h5>Sales Overview</h5>
            <canvas id="salesChart" height="100"></canvas>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="chart-container">
            <h5>Product Categories</h5>
            <canvas id="categoriesChart" height="200"></canvas>
        </div>
    </div>
</div>

<script>
// Dashboard Charts
document.addEventListener('DOMContentLoaded', function() {
    // Sales Chart
    const salesCtx = document.getElementById('salesChart');
    if (salesCtx) {
        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Sales',
                    data: [12, 19, 3, 5, 2, 3],
                    borderColor: '#8B4513',
                    backgroundColor: 'rgba(139, 69, 19, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
    
    // Categories Chart
    const categoriesCtx = document.getElementById('categoriesChart');
    if (categoriesCtx) {
        new Chart(categoriesCtx, {
            type: 'doughnut',
            data: {
                labels: ['Wood Crafts', 'Furniture', 'Decorative', 'Tools'],
                datasets: [{
                    data: [30, 25, 25, 20],
                    backgroundColor: [
                        '#8B4513',
                        '#D2691E',
                        '#CD853F',
                        '#A0522D'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }
});

function refreshDashboard() {
    showLoading();
    setTimeout(() => {
        location.reload();
    }, 1000);
}

function changeDateRange(days) {
    showToast(`Showing data for last ${days} days`, 'info');
    // Implement date range filtering
}

function viewOrder(orderId) {
    window.location.href = `?admin_page=orders&action=view&id=${orderId}`;
}
</script>
