<?php
// shop.php
require_once 'includes/functions.php';

// Handle Filter
$categoryFilter = $_GET['category'] ?? null;

$products = getProducts();
if ($categoryFilter) {
    $products = array_filter($products, function($p) use ($categoryFilter) {
        return strcasecmp($p['category'], $categoryFilter) === 0;
    });
}

include 'includes/header.php'; 
?>

<div class="bg-light py-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Shop</li>
                <?php if($categoryFilter): ?>
                <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($categoryFilter); ?></li>
                <?php endif; ?>
            </ol>
        </nav>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="card border-0 shadow-sm p-3">
                    <h5 class="fw-bold mb-3 font-heading">Categories</h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item border-0 px-0 py-1">
                            <a href="shop.php" class="text-decoration-none <?php echo !$categoryFilter ? 'text-primary-custom fw-bold' : 'text-dark'; ?>">All Products</a>
                        </li>
                        <li class="list-group-item border-0 px-0 py-1">
                            <a href="shop.php?category=Statues" class="text-decoration-none <?php echo $categoryFilter==='Statues' ? 'text-primary-custom fw-bold' : 'text-dark'; ?>">Statues</a>
                        </li>
                        <li class="list-group-item border-0 px-0 py-1">
                            <a href="shop.php?category=Decorative Items" class="text-decoration-none <?php echo $categoryFilter==='Decorative Items' ? 'text-primary-custom fw-bold' : 'text-dark'; ?>">Decorative Items</a>
                        </li>
                        <li class="list-group-item border-0 px-0 py-1">
                            <a href="shop.php?category=Ritual and Offering" class="text-decoration-none <?php echo $categoryFilter==='Ritual and Offering' ? 'text-primary-custom fw-bold' : 'text-dark'; ?>">Ritual and Offering</a>
                        </li>
                        <li class="list-group-item border-0 px-0 py-1">
                            <a href="shop.php?category=Singha" class="text-decoration-none <?php echo $categoryFilter==='Singha' ? 'text-primary-custom fw-bold' : 'text-dark'; ?>">Singha</a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="col-lg-9">
                <div class="row g-4">
                    <?php if(empty($products)): ?>
                        <div class="col-12 text-center py-5">
                            <p class="text-muted">No products found in this category.</p>
                            <a href="shop.php" class="btn btn-outline-dark">View All Products</a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                        <div class="col-md-4">
                            <div class="card product-card h-100">
                                <a href="product.php?id=<?php echo $product['id']; ?>">
                                    <img src="<?php echo $product['images'][0]; ?>" class="card-img-top product-img" alt="<?php echo $product['name']; ?>">
                                </a>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title"><a href="product.php?id=<?php echo $product['id']; ?>" class="text-decoration-none text-dark"><?php echo $product['name']; ?></a></h5>
                                    <p class="small text-muted mb-2"><?php echo $product['category']; ?></p>
                                    <p class="fw-bold text-primary-custom mb-3"><?php echo CURRENCY_SYMBOL . ' ' . number_format($product['price']); ?></p>
                                    
                                    <div class="mt-auto">
                                        <div class="d-grid gap-2">
                                            <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-dark rounded-0">
                                                View Details
                                            </a>
                                            <form action="cart.php" method="POST">
                                                <input type="hidden" name="action" value="add">
                                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                                <button type="submit" class="btn btn-primary-custom w-100 rounded-0">
                                                    Add to Cart
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
