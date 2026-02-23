<?php
// login.php
require_once 'includes/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (login($email, $password)) {
        if (isAdmin()) {
            header("Location: admin/index.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $error = "Invalid email or password.";
    }
}

include 'includes/header.php';
?>

<style>
    /* Disable animations for Login page */
    .hero-section, .hero-title, .breadcrumb, .container, .row, .alert, footer, .navbar-custom {
        animation: none !important;
        transition: none !important;
        transform: none !important;
    }
    
    /* Ensure elements that depend on animation for visibility are visible */
    .hero-section, .hero-title, .breadcrumb, .container, .row, .alert, footer {
        opacity: 1 !important;
        transform: none !important;
    }
</style>


<div class="container py-5 d-flex justify-content-center align-items-center" style="min-height: 60vh;">
    <div class="card shadow border-0" style="max-width: 400px; width: 100%;">
        <div class="card-body p-5">
            <h3 class="font-heading fw-bold text-center mb-4">Login</h3>
            
            <?php if($error): ?>
                <div class="alert alert-danger py-2"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Email Address*</label>
                    <input type="email" name="email" class="form-control" required placeholder="Enter your email">
                </div>
                <div class="mb-4">
                    <label class="form-label">Password*</label>
                    <input type="password" name="password" class="form-control" required placeholder="Enter your password">
                </div>
                <button type="submit" class="btn btn-primary-custom w-100">Login</button>
            </form>
            
            <div class="text-center mt-3">
                <p class="small text-muted mb-0">Don't have an account?</p>
                <a href="register.php" class="fw-bold text-decoration-none">Create an Account</a>
            </div>
            
            
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
