<?php
// checkout.php
require_once 'includes/functions.php';

$cart = getCart();
if (empty($cart)) {
    header("Location: cart.php");
    exit;
}

$user = $_SESSION['user'] ?? null;
if (!isLoggedIn()) {
    header("Location: login.php");
    exit; 
}

// Prevent admin from placing orders
if (isAdmin()) {
    echo "<script>alert('Admins cannot place orders. You can only view the website.'); window.location='index.php';</script>";
    exit;
}

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = $_POST['address'] ?? '';
    $city = $_POST['city'] ?? '';
    $phone = $_POST['phone'] ?? '';
    
    if (!$address || !$city || !$phone) {
        $error = "All fields are required.";
    } else {
        $payment_method = $_POST['payment_method'] ?? 'COD';
        
        $orderItems = [];
        $total = 0;
        foreach ($cart as $pid => $qty) {
            $p = getProductById($pid);
            if ($p) {
                $orderItems[] = [
                    'productId' => $pid,
                    'productName' => $p['name'],
                    'price' => $p['price'],
                    'quantity' => $qty
                ];
                $total += $p['price'] * $qty;
            }
        }
        
        $fullAddress = "$address, $city, $phone";
        
        // Pass order details to createOrder
        $result = createOrder($user['id'], $user['name'], $fullAddress, $total, $orderItems);
        
        if ($result) {
            if ($payment_method === 'Khalti') {
                $_SESSION['last_order_id'] = $result; 
                header("Location: khalti_initiate.php");
                exit;
            } else {
                clearCart();
                $success = true;
            }
        } else {
            $error = "Failed to place order. Please try again.";
        }
    }
}

include 'includes/header.php';
?>

<div class="container py-5">
    <?php if ($success): ?>
        <div class="text-center py-5">
            <h1 class="text-success mb-3"><i class="bi bi-check-circle"></i></h1>
            <h2 class="font-heading fw-bold">Order Placed Successfully!</h2>
            <p class="lead">Thank you for your order. We will contact you shortly.</p>
            <a href="index.php" class="btn btn-primary-custom mt-4">Return Home</a>
        </div>

        <!-- Toast Notification -->
        <div class="toast-container position-fixed top-0 end-0 p-3">
            <div id="orderToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="bi bi-check-circle-fill me-2"></i> Order placed successfully!
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        </div>
        
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var toastEl = document.getElementById('orderToast');
                var toast = new bootstrap.Toast(toastEl, { delay: 5000 });
                toast.show();
            });
        </script>
    <?php else: ?>
        <h1 class="font-heading fw-bold mb-4">Checkout</h1>
        <div class="row">
            <div class="col-md-7">
                <form method="POST" class="card shadow-sm border-0 p-4">
                    <h4 class="mb-3">Shipping Details</h4>
                    <?php if($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" value="<?php echo $user['name'] ?? ''; ?>" disabled>
                    </div>
                     <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="text" class="form-control" value="<?php echo $user['email'] ?? ''; ?>" disabled>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control" required placeholder="Kathmandu">
                        </div>
                        <div class="col-md-6 mb-3">
                             <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" required placeholder="98XXXXXXXX">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" required placeholder="Street Address, Area">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Payment Method</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="payCOD" value="COD" checked>
                                <label class="form-check-label" for="payCOD">Cash on Delivery</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="payKhalti" value="Khalti">
                                <label class="form-check-label" for="payKhalti">Khalti (Online Payment)</label>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary-custom w-100 py-3 mt-3">Confirm Order (<?php echo CURRENCY_SYMBOL . ' ' . number_format(getCartTotal()); ?>)</button>
                    <small class="text-muted d-block mt-2 text-center">Safe & secure checkout.</small>
                </form>
            </div>
            
            <div class="col-md-5 mt-4 mt-md-0">
                <div class="card bg-light border-0 p-4">
                    <h4 class="mb-3">Order Summary</h4>
                    <ul class="list-group list-group-flush bg-transparent">
                        <?php foreach($cart as $pid => $qty): 
                             $p = getProductById($pid);
                             if(!$p) continue;
                        ?>
                        <li class="list-group-item bg-transparent d-flex justify-content-between px-0">
                            <div>
                                <span class="fw-bold"><?php echo $p['name']; ?></span> <span class="text-muted">x <?php echo $qty; ?></span>
                            </div>
                            <span><?php echo CURRENCY_SYMBOL . ' ' . number_format($p['price'] * $qty); ?></span>
                        </li>
                        <?php endforeach; ?>
                        <li class="list-group-item bg-transparent d-flex justify-content-between px-0 fw-bold border-top mt-2 pt-2">
                            <span>Total</span>
                            <span><?php echo CURRENCY_SYMBOL . ' ' . number_format(getCartTotal()); ?></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
