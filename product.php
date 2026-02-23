<?php
// product.php
require_once 'includes/functions.php';

$id = $_GET['id'] ?? null;
$product = $id ? getProductById($id) : null;

if (!$product) {
    header("Location: shop.php");
    exit;
}

include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row">
        <!-- Image Gallery -->
        <div class="col-md-6 mb-4">
            <div class="card border-0">
                <img src="<?php echo $product['images'][0]; ?>" class="img-fluid rounded shadow-sm" alt="<?php echo $product['name']; ?>">
            </div>
        </div>

        <!-- Details -->
        <div class="col-md-6">
            <h1 class="font-heading fw-bold mb-2"><?php echo $product['name']; ?></h1>
            <p class="text-muted mb-4"><?php echo $product['category']; ?> | <?php echo $product['metal_type']; ?></p>
            
            <h3 class="text-primary-custom fw-bold mb-4"><?php echo CURRENCY_SYMBOL . ' ' . number_format($product['price']); ?></h3>

            <p class="text-secondary mb-4 lh-lg">
                <?php echo nl2br(htmlspecialchars($product['description'])); ?>
            </p>

            <div class="bg-light p-4 rounded mb-4">
                <div class="row text-sm">
                    <div class="col-6 mb-2"><strong>Size:</strong> <?php echo $product['size']; ?></div>
                    <div class="col-6 mb-2"><strong>Weight:</strong> <?php echo $product['weight']; ?></div>
                    <div class="col-6"><strong>Stock:</strong> <?php echo $product['stock'] > 0 ? '<span class="text-success">In Stock</span>' : '<span class="text-danger">Out of Stock</span>'; ?></div>
                </div>
            </div>

            <form action="cart.php" method="POST" class="d-flex gap-3 align-items-center mb-4">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                
                <div class="input-group" style="width: 140px;">
                    <button class="btn btn-outline-secondary" type="button" onclick="decrement()">-</button>
                    <input type="number" id="qty" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" class="form-control text-center" readonly>
                    <button class="btn btn-outline-secondary" type="button" onclick="increment()">+</button>
                </div>

                <div class="flex-grow-1">
                    <button type="submit" class="btn btn-primary-custom w-100 py-2" <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?>>
                        Add to Cart
                    </button>
                   
                </div>
            </form>

            <script>
            function increment() {
                const qtyInput = document.getElementById('qty');
                const currentVal = parseInt(qtyInput.value);
                const maxVal = parseInt(qtyInput.getAttribute('max'));
                
                if (currentVal < maxVal) {
                    qtyInput.value = currentVal + 1;
                }
            }

            function decrement() {
                const qtyInput = document.getElementById('qty');
                const currentVal = parseInt(qtyInput.value);
                
                if (currentVal > 1) {
                    qtyInput.value = currentVal - 1;
                }
            }
            </script>

            <hr>
            <div class="small text-muted">
                <i class="bi bi-shield-check me-2"></i> Authentic Nepalese Product <br>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
