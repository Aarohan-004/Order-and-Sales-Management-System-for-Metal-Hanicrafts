<?php

require_once '../includes/functions.php';
requireAdmin();

$conn = getDb();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $orderId = (int)$_POST['order_id'];
    $newStatus = $_POST['status'];
    
    // Get current order status before updating
    $stmt = $conn->prepare("SELECT status FROM orders WHERE id = ?");
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $result = $stmt->get_result();
    $currentOrder = $result->fetch_assoc();
    $oldStatus = $currentOrder['status'];
    
    // Update order status
    $stmt = $conn->prepare("UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?");
    $stmt->bind_param("si", $newStatus, $orderId);
    $stmt->execute();
    
    // If order is being cancelled, restore stock
    if ($newStatus === 'Cancelled' && $oldStatus !== 'Cancelled') {
        // Get all order items
        $stmt = $conn->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $items = $stmt->get_result();
        
        // Restore stock for each item
        $stmtUpdate = $conn->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");
        while ($item = $items->fetch_assoc()) {
            $stmtUpdate->bind_param("ii", $item['quantity'], $item['product_id']);
            $stmtUpdate->execute();
        }
    }
    
    header("Location: orders.php");
    exit;
}

$orders = getAllOrders();

include 'admin_header.php';
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title">Orders Management</h1>
    <div class="header-actions">
        <span class="badge-admin badge-warning"><?php echo count(array_filter($orders, fn($o) => $o['status'] === 'Pending')); ?> Pending</span>
    </div>
</div>

<!-- Search and Filter Bar -->
<div class="search-filter-bar">
    <div class="search-box">
        <i class="bi bi-search"></i>
        <input type="text" id="searchOrders" placeholder="Search by order number or customer..." onkeyup="filterOrders()">
    </div>
    <select id="statusFilter" class="form-control-admin" style="width: 200px;" onchange="filterOrders()">
        <option value="">All Statuses</option>
        <option value="Pending">Pending</option>
        <option value="Confirmed">Confirmed</option>
        <option value="Shipped">Shipped</option>
        <option value="Delivered">Delivered</option>
        <option value="Cancelled">Cancelled</option>
    </select>
</div>

<!-- Orders Table -->
<div class="admin-table-wrapper">
    <table class="admin-table" id="ordersTable">
        <thead>
            <tr>
                <th>Order #</th>
                <th>Customer</th>
                <th>Items</th>
                <th>Total</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($orders)): ?>
            <tr>
                <td colspan="7" class="text-center py-4">
                    <i class="bi bi-inbox" style="font-size: 2rem; opacity: 0.3;"></i>
                    <p class="text-muted-admin mt-2 mb-0">No orders yet</p>
                </td>
            </tr>
            <?php else: ?>
                <?php foreach ($orders as $o): ?>
                <tr>
                    <td>
                        <code><?php echo $o['order_number']; ?></code>
                    </td>
                    <td>
                        <div style="color: var(--admin-text); font-weight: 600;"><?php echo $o['customer_name']; ?></div>
                        <small class="text-muted-admin">
                            <i class="bi bi-geo-alt"></i> <?php echo substr($o['shipping_address'], 0, 30) . (strlen($o['shipping_address']) > 30 ? '...' : ''); ?>
                        </small>
                    </td>
                    <td>
                        <div class="text-muted-admin" style="font-size: 0.875rem;">
                            <?php 
                            $itemCount = count($o['items']);
                            $firstItem = $o['items'][0] ?? null;
                            if ($firstItem) {
                                echo $firstItem['quantity'] . 'x ' . $firstItem['product_name'];
                                if ($itemCount > 1) {
                                    echo '<br><small>+' . ($itemCount - 1) . ' more item' . ($itemCount > 2 ? 's' : '') . '</small>';
                                }
                            }
                            ?>
                        </div>
                    </td>
                    <td style="color: var(--admin-text); font-weight: 600; font-size: 1rem;">
                        <?php echo CURRENCY_SYMBOL . ' ' . number_format($o['total_amount']); ?>
                    </td>
                    <td>
                        <div><?php echo date('M d, Y', strtotime($o['created_at'])); ?></div>
                        <small class="text-muted-admin"><?php echo date('h:i A', strtotime($o['created_at'])); ?></small>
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
                    <td>
                        <form method="POST" class="d-inline-block">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                            <select name="status" class="form-control-admin" style="width: 140px; padding: 0.375rem 0.75rem; font-size: 0.8125rem;" onchange="if(confirm('Update order status?')) this.form.submit();">
                                <option value="Pending" <?php echo $o['status']=='Pending'?'selected':''; ?>>Pending</option>
                                <option value="Confirmed" <?php echo $o['status']=='Confirmed'?'selected':''; ?>>Confirmed</option>
                                <option value="Shipped" <?php echo $o['status']=='Shipped'?'selected':''; ?>>Shipped</option>
                                <option value="Delivered" <?php echo $o['status']=='Delivered'?'selected':''; ?>>Delivered</option>
                                <option value="Cancelled" <?php echo $o['status']=='Cancelled'?'selected':''; ?>>Cancelled</option>
                            </select>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Order Statistics -->
<div class="row g-4 mt-4">
    <div class="col-md-3">
        <div class="admin-card text-center">
            <div class="admin-card-body">
                <i class="bi bi-hourglass-split" style="font-size: 2rem; color: var(--admin-warning);"></i>
                <h3 class="mt-2 mb-0" style="color: var(--admin-text);">
                    <?php echo count(array_filter($orders, fn($o) => $o['status'] === 'Pending')); ?>
                </h3>
                <p class="text-muted-admin mb-0">Pending</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="admin-card text-center">
            <div class="admin-card-body">
                <i class="bi bi-check-circle" style="font-size: 2rem; color: var(--admin-info);"></i>
                <h3 class="mt-2 mb-0" style="color: var(--admin-text);">
                    <?php echo count(array_filter($orders, fn($o) => $o['status'] === 'Confirmed')); ?>
                </h3>
                <p class="text-muted-admin mb-0">Confirmed</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="admin-card text-center">
            <div class="admin-card-body">
                <i class="bi bi-truck" style="font-size: 2rem; color: var(--admin-primary);"></i>
                <h3 class="mt-2 mb-0" style="color: var(--admin-text);">
                    <?php echo count(array_filter($orders, fn($o) => $o['status'] === 'Shipped')); ?>
                </h3>
                <p class="text-muted-admin mb-0">Shipped</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="admin-card text-center">
            <div class="admin-card-body">
                <i class="bi bi-box-seam" style="font-size: 2rem; color: var(--admin-success);"></i>
                <h3 class="mt-2 mb-0" style="color: var(--admin-text);">
                    <?php echo count(array_filter($orders, fn($o) => $o['status'] === 'Delivered')); ?>
                </h3>
                <p class="text-muted-admin mb-0">Delivered</p>
            </div>
        </div>
    </div>
</div>

<script>
function filterOrders() {
    const searchValue = document.getElementById('searchOrders').value.toLowerCase();
    const statusValue = document.getElementById('statusFilter').value.toLowerCase();
    const table = document.getElementById('ordersTable');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
    
    for (let i = 0; i < rows.length; i++) {
        const row = rows[i];
        
        // Skip empty state row
        if (row.cells.length === 1) continue;
        
        const orderNumber = row.cells[0].textContent.toLowerCase();
        const customer = row.cells[1].textContent.toLowerCase();
        const status = row.cells[5].textContent.toLowerCase().trim();
        
        const matchesSearch = orderNumber.includes(searchValue) || customer.includes(searchValue);
        const matchesStatus = statusValue === '' || status === statusValue;
        
        if (matchesSearch && matchesStatus) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    }
}
</script>

<?php include '../includes/footer.php'; ?>
