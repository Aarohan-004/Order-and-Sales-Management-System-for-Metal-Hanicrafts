<?php
require_once '../includes/functions.php';
requireAdmin();
include 'admin_header.php';

$stats = getDashboardStats();
$allOrders = getAllOrders();
$recentOrders = array_slice($allOrders, 0, 5);

$totalRevenue = 0;
foreach ($allOrders as $order) {
    if ($order['status'] !== 'Cancelled') {
        $totalRevenue += $order['total_amount'];
    }
}
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title">Dashboard</h1>
    <div class="header-actions">
        <span class="text-muted-admin"><i class="bi bi-clock"></i> <?php echo date('F d, Y'); ?></span>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card primary">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="bi bi-cart-check"></i>
                </div>
            </div>
            <div class="stat-label">Total Orders</div>
            <div class="stat-value"><?php echo $stats['total_orders']; ?></div>
            <div class="stat-change positive">
                <i class="bi bi-arrow-up"></i> All time
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stat-card success">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
            <div class="stat-label">Total Products</div>
            <div class="stat-value"><?php echo $stats['total_products']; ?></div>
            <div class="stat-change positive">
                <i class="bi bi-check-circle"></i> In stock
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stat-card warning">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
            <div class="stat-label">Pending Orders</div>
            <div class="stat-value"><?php echo $stats['pending_orders']; ?></div>
            <div class="stat-change">
                <i class="bi bi-exclamation-circle"></i> Needs attention
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stat-card danger">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="bi bi-currency-dollar"></i>
                </div>
            </div>
            <div class="stat-label">Total Revenue</div>
            <div class="stat-value"><?php echo CURRENCY_SYMBOL . number_format($totalRevenue); ?></div>
            <div class="stat-change positive">
                <i class="bi bi-graph-up"></i> All time
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h3 class="admin-card-title"><i class="bi bi-clock-history me-2"></i>Recent Orders</h3>
                <a href="orders.php" class="btn-admin btn-admin-outline btn-admin-sm">View All</a>
            </div>
            <div class="admin-card-body p-0">
                <div class="admin-table-wrapper" style="border: none; box-shadow: none;">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentOrders)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <i class="bi bi-inbox" style="font-size: 2rem; opacity: 0.3;"></i>
                                    <p class="text-muted-admin mt-2 mb-0">No orders yet</p>
                                </td>
                            </tr>
                            <?php else: ?>
                                <?php foreach($recentOrders as $o): ?>
                                <tr>
                                    <td><code><?php echo $o['order_number']; ?></code></td>
                                    <td>
                                        <div style="color: var(--admin-text);"><?php echo $o['customer_name']; ?></div>
                                    </td>
                                    <td style="color: var(--admin-text); font-weight: 600;">
                                        <?php echo CURRENCY_SYMBOL . ' ' . number_format($o['total_amount']); ?>
                                    </td>
                                    <td>
                                        <?php 
                                        $badgeClass = match($o['status']) {
                                            'Pending' => 'badge-warning',
                                            'Confirmed' => 'badge-info',
                                            'Shipped' => 'badge-primary',
                                            'Delivered' => 'badge-success',
                                            'Cancelled' => 'badge-danger',
                                            default => 'badge-primary'
                                        };
                                        ?>
                                        <span class="badge-admin <?php echo $badgeClass; ?>"><?php echo $o['status']; ?></span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($o['created_at'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="col-lg-4">
        <div class="admin-card">
            <div class="admin-card-header">
                <h3 class="admin-card-title"><i class="bi bi-lightning me-2"></i>Quick Actions</h3>
            </div>
            <div class="admin-card-body">
                <div class="d-grid gap-3">
                    <a href="products.php" class="btn-admin btn-admin-primary">
                        <i class="bi bi-plus-circle"></i>
                        Add New Product
                    </a>
                    <a href="orders.php" class="btn-admin btn-admin-outline">
                        <i class="bi bi-list-check"></i>
                        Manage Orders
                    </a>
                    <a href="../index.php" class="btn-admin btn-admin-outline">
                        <i class="bi bi-globe"></i>
                        View Store
                    </a>
                </div>
            </div>
        </div>
        
    </div>
</div>

<?php include '../includes/footer.php'; ?>
