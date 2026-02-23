<?php
// cart.php
require_once 'includes/functions.php';

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $productId = $_POST['product_id'] ?? '';
    
    if ($action === 'add') {
        if (!isLoggedIn()) {
            echo "<script>alert('Please login to start shopping'); window.location='login.php';</script>";
            exit;
        }
        
        // Prevent admin from ordering
        if (isAdmin()) {
            echo "<script>alert('Admins cannot place orders. You can only view the website.'); window.location='shop.php';</script>";
            exit;
        }
        
        $qty = (int)($_POST['quantity'] ?? 1);
        addToCart($productId, $qty);
        // Redirect to avoid resubmission
        header("Location: cart.php");
        exit;
    }
    
    if ($action === 'remove') {
        removeFromCart($productId);
        header("Location: cart.php");
        exit;
    }
}

// Display Cart
include 'includes/header.php';
?>
<style>
    /* Remove animations for this page */
    *, *::before, *::after {
        animation: none !important;
        transition: none !important;
    }
</style>
<?php

$cart = getCart();
$total = 0;
?>

<div class="container py-5">
    <h1 class="font-heading fw-bold mb-4">Shopping Cart</h1>
    
    <?php if (empty($cart)): ?>
        <div class="text-center py-5 bg-light rounded">
            <i class="bi bi-cart-x display-1 text-muted"></i>
            <h3 class="mt-3">Your cart is empty</h3>
            <p class="text-muted">Looks like you haven't added anything yet.</p>
            <a href="shop.php" class="btn btn-primary-custom mt-3">Start Shopping</a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cart as $id => $qty): 
                                        $product = getProductById($id);
                                        if (!$product) continue;
                                        $lineTotal = $product['price'] * $qty;
                                        $total += $lineTotal;
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo $product['images'][0]; ?>" class="rounded me-3" width="60" alt="">
                                                <div>
                                                    <h6 class="mb-0"><?php echo $product['name']; ?></h6>
                                                    <small class="text-muted"><?php echo $product['category']; ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?php echo CURRENCY_SYMBOL . ' ' . number_format($product['price']); ?></td>
                                        <td>
                                            <span class="badge bg-light text-dark border"><?php echo $qty; ?></span>
                                        </td>
                                        <td class="fw-bold"><?php echo CURRENCY_SYMBOL . ' ' . number_format($lineTotal); ?></td>
                                        <td>
                                            <form action="cart.php" method="POST" class="d-inline">
                                                <input type="hidden" name="action" value="remove">
                                                <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                                                <button type="submit" class="btn btn-sm text-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 mt-4 mt-lg-0">
                <div class="card border-0 shadow-sm bg-light">
                    <div class="card-body">
                        <h5 class="fw-bold mb-4 font-heading">Cart Summary</h5>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Subtotal</span>
                            <span><?php echo CURRENCY_SYMBOL . ' ' . number_format($total); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 text-success">
                            <span>Shipping</span>
                            <span>Free</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4 fw-bold fs-5">
                            <span>Total</span>
                            <span><?php echo CURRENCY_SYMBOL . ' ' . number_format($total); ?></span>
                        </div>
                        <a href="checkout.php" class="btn btn-primary-custom w-100 py-2">Proceed to Checkout</a>
                        <a href="shop.php" class="btn btn-link text-secondary w-100 mt-2 text-decoration-none small">Continue Shopping</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
