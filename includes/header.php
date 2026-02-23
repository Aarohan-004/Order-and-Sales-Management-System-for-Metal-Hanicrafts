<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('getCartCount')) {
    // Fallback or error, but we assume functions.php is included effectively.
}
$cartCount = function_exists('getCartCount') ? getCartCount() : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo defined('APP_NAME') ? APP_NAME : 'Handicraft Store'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
             <?php echo defined('APP_NAME') ? APP_NAME : 'Nepal Dhalout Udhyog'; ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
                <li class="nav-item">
                    <a class="nav-link position-relative" href="cart.php">
                        <i class="bi bi-cart3 fs-5"></i>
                        <?php if($cartCount > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?php echo $cartCount; ?>
                        </span>
                        <?php endif; ?>
                    </a>
                </li>
                <?php if(isset($_SESSION['user'])): ?>
                    <?php if($_SESSION['user']['role'] === 'admin'): ?>
                        <li class="nav-item"><a class="nav-link text-primary-custom" href="admin/index.php">Admin Panel</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="my-orders.php">My Orders</a></li>
                    <?php endif; ?>
                    <li class="nav-item btn btn-sm btn-warning ms-3"><a class="nav-link" href="logout.php" onclick="return confirm('Are you sure you want to logout?');">Logout </a></li>
                <?php else: ?>
                    <li class="nav-item btn btn-sm btn-warning ms-3"><a class="nav-link" href="login.php">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
