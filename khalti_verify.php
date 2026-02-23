
<?php

require_once 'includes/functions.php';
require_once 'includes/KhaltiService.php';
if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}

$pidx = $_GET['pidx'] ?? null;
if (!$pidx) {
    die("Invalid request. No pidx found.");
}

$khalti = new KhaltiService(KHALTI_SECRET_KEY, KHALTI_BASE_URL);
$res = $khalti->verify($pidx);

include 'includes/header.php';
?>

<div class="container py-5 text-center">
    <?php
    if (isset($res['error']) && $res['error']) {
        $errorMessage = $res['message'] ?? 'Unknown error';
        echo "<div class='alert alert-danger'>Verification Error: $errorMessage</div>";
    } else {
        // $res is already an array from KhaltiService::verify()
        
        if (isset($res['status']) && $res['status'] === 'Completed') {
            // Success! Update database
            // We need to find the order ID by order_number
            $conn = getDb();
            $stmt = $conn->prepare("SELECT id FROM orders WHERE order_number = ?");
            $stmt->bind_param("s", $res['purchase_order_id']);
            $stmt->execute();
            $order = $stmt->get_result()->fetch_assoc();
            
            if ($order) {
                updatePaymentStatus($order['id'], 'Paid');
                ?>
                <h1 class="text-success mb-3"><i class="bi bi-check-circle-fill"></i></h1>
                <h2 class="font-heading fw-bold">Payment Successful!</h2>
                <p class="lead">Your payment has been verified. Transaction ID: <?php echo $res['transaction_id']; ?></p>
                <a href="my-orders.php" class="btn btn-primary-custom mt-4">View My Orders</a>
                <?php
            } else {
                echo "<div class='alert alert-warning'>Payment successful, but order not found. Please contact support.</div>";
            }
        } else {
            // Failure or Cancelled
            ?>
            <h1 class="text-danger mb-3"><i class="bi bi-x-circle-fill"></i></h1>
            <h2 class="font-heading fw-bold">Payment Failed</h2>
            <p class="lead">Status: <?php echo $res['status'] ?? 'Error'; ?></p>
            <p>If amount was deducted, please contact our support.</p>
            <a href="checkout.php" class="btn btn-primary-custom mt-4">Try Again</a>
            <?php
        }
    }
    ?>
</div>

<?php include 'includes/footer.php'; ?>
