<?php
// my-orders.php
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}


$user = $_SESSION['user'];

// Handle Cancellation
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'cancel') {
    $cancelOrderId = (int)$_POST['order_id'];
    $result = cancelOrder($cancelOrderId, $user['id']);
    
    if ($result === true) {
        $message = "Order cancelled successfully.";
    } else {
        $error = $result;
    }
}

$orders = getOrdersByUserId($user['id']);

include 'includes/header.php';
?>

<style>
    /* Disable animation for badges on this page */
    .badge {
        animation: none !important;
        transform: none !important;
    }
</style>


<?php if ($message): ?>
<div class="alert alert-success alert-dismissible fade show container mt-4" role="alert">
    <i class="bi bi-check-circle me-2"></i> <?php echo $message; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if ($error): ?>
<div class="alert alert-danger alert-dismissible fade show container mt-4" role="alert">
    <i class="bi bi-exclamation-triangle me-2"></i> <?php echo $error; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="container py-5">
    <h2 class="font-heading fw-bold mb-4">My Orders</h2>

    <?php if (empty($orders)): ?>
        <div class="alert alert-info">
            You haven't placed any orders yet. <a href="shop.php">Start Shopping</a>
        </div>
    <?php else: ?>
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Order #</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Total</th>
                                <th>Items</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $o): ?>
                            <tr>
                                <td class="ps-4 fw-bold">
                                    <?php echo $o['order_number']; ?>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($o['created_at'])); ?></td>
                                <td>
                                    <?php 
                                    $badge = match($o['status']) {
                                        'Pending' => 'bg-warning text-dark',
                                        'Confirmed' => 'bg-info text-dark',
                                        'Shipped' => 'bg-primary',
                                        'Delivered' => 'bg-success',
                                        'Cancelled' => 'bg-danger',
                                        default => 'bg-secondary'
                                    };
                                    ?>
                                    <span class="badge <?php echo $badge; ?>"><?php echo $o['status']; ?></span>
                                </td>
                                <td class="fw-bold"><?php echo CURRENCY_SYMBOL . ' ' . number_format($o['total_amount']); ?></td>
                                <td>
                                    <ul class="list-unstyled mb-0 small text-muted">
                                        <?php foreach($o['items'] as $item): ?>
                                            <li><?php echo $item['quantity']; ?>x <?php echo $item['product_name']; ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="generate_bill.php?order_id=<?php echo $o['id']; ?>" class="btn btn-sm btn-outline-dark" target="_blank">
                                            <i class="bi bi-file-earmark-text"></i> Bill
                                        </a>
                                        
                                        <?php if (in_array($o['status'], ['Pending', 'Confirmed'])): ?>
                                        <form method="POST" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                                            <input type="hidden" name="action" value="cancel">
                                            <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-x-circle"></i> Cancel
                                            </button>
                                        </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
