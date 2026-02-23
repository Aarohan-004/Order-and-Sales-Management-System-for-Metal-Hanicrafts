<?php
// index.php
require_once 'includes/functions.php';
include 'includes/header.php';

$products = getProducts();
$featuredProducts = array_filter($products, function($p) {
    return isset($p['featured']) && $p['featured'];
});

// Limit to 4 for display
$featuredProducts = array_slice($featuredProducts, 0, 4);
?>

<!-- Hero Section -->
<section class="hero-section d-flex align-items-center justify-content-center" style="background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('assets/images/hero.webp'); background-size: cover; background-position: center; min-height: 100vh;">
    <div>
        <h1 class="display-3 font-heading fw-bold text-gold mb-3">Hand-Carved Statues for Your Home</h1>
        <p class="lead fs-4 mb-5 text-white">Authentic, artisan-made Buddhist and Hindu art delivered from our workshop to your door.</p>
        <a href="shop.php" class="btn btn-primary-custom btn-lg">Explore Collection</a>
    </div>
</section>

<!-- Featured Section -->
<section class="py-5">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h6 class="text-gold text-uppercase letter-spacing-2">Our Best Works</h6>
            <h2 class="display-5 font-heading fw-bold">Featured Masterpieces</h2>
            <div class="d-flex justify-content-center mt-3">
                <div style="width: 60px; height: 3px; background-color: var(--primary-color);"></div>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($featuredProducts as $product): ?>
            <div class="col-md-3">
                <div class="card product-card">
                    <img src="<?php echo $product['images'][0]; ?>" class="card-img-top product-img" alt="<?php echo $product['name']; ?>">
                    <div class="card-body text-center d-flex flex-col flex-column">
                        <h5 class="card-title mb-1"><?php echo $product['name']; ?></h5>
                        <p class="text-muted small mb-3"><?php echo $product['category']; ?></p>
                        <p class="fw-bold text-primary-custom mb-3"><?php echo CURRENCY_SYMBOL . ' ' . number_format($product['price']); ?></p>
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-dark btn-sm mt-auto rounded-0">View Details</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5">
            <a href="shop.php" class="btn btn-outline-gold px-5 py-2">View All Products</a>
        </div>
    </div>
</section>

<!-- Story/About Teaser -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 text-center">
                <img src="assets/images/logo.jpg" alt="Nepal Dhalout Udhyog" class="img-fluid shadow-sm rounded" style="max-height: 400px; w-auto;">
            </div>
            <div class="col-md-6 px-lg-5 mt-4 mt-md-0">
                <h1 class="text-gold text-uppercase letter-spacing-2">About Us</h1>
                <h2 class="font-heading fw-bold mb-4">Preserving the Ancient Art of Lost Wax</h2>
                <p class="text-muted mb-4" style="line-height: 1.8; text-align: justify;">
                    Nepal Dhalout Udhyog (NDU) was established in 1971 A.D. by Late. Ratna Raj Shakya. Ratna Raj comes from a place and family of metal casters who first introduced lost wax technique in the Kathmandu Valley. He learned the technique of lost wax from his father and grandfather, who used to make traditional brass vessels and bells. Then further learned from the community elders to make sculptures of gods and goddesses. Now, the third generation of Ratna Raj continues this ancestral legacy and craftsmanship as tradition and profession.
                </p>
            </div>
        </div>
    </div>
</section>
<!-- Why Choose Us Section -->
<section class="py-5 bg-light">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h1 class="text-gold text-uppercase letter-spacing-2">Why Choose Us</h1>
            <h2 class="font-heading fw-bold">The Nepal Dhalout Udhyog Difference</h2>
            <div class="d-flex justify-content-center mt-3">
                <div style="width: 60px; height: 3px; background-color: var(--primary-color);"></div>
            </div>
        </div>
        
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="feature-box p-4 bg-white shadow-sm h-100">
                    <div class="icon-circle mb-4 mx-auto text-primary-custom">
                        <i class="bi bi-award fs-1"></i>
                    </div>
                    <h5 class="font-heading fw-bold mb-3">Authentic Craftsmanship</h5>
                    <p class="text-muted">Every piece is hand-carved using the traditional lost wax technique passed down through generations of the Shakya family.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box p-4 bg-white shadow-sm h-100">
                    <div class="icon-circle mb-4 mx-auto text-primary-custom">
                        <i class="bi bi-hourglass-split fs-1"></i>
                    </div>
                    <h5 class="font-heading fw-bold mb-3">Timeless Legacy</h5>
                    <p class="text-muted">Every masterpiece reflects generations of devotion, preserving sacred art for future generations.</p>

                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box p-4 bg-white shadow-sm h-100">
                    <div class="icon-circle mb-4 mx-auto text-primary-custom">
                        <i class="bi bi-heart fs-1"></i>
                    </div>
                    <h5 class="font-heading fw-bold mb-3">Made with Devotion</h5>
                    <p class="text-muted">Our statues are not just art; they are created with deep spiritual reverence and attention to iconographic detail.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
