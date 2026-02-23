<?php
// register.php
require_once 'includes/functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Basic validation
    if (empty($name) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } else {
        $result = registerUser($name, $email, $password);
        if ($result === true) {
            $success = "Registration successful! Please login.";
            // Optional: Redirect after a delay or just show link
            header("refresh:2;url=login.php"); 
        } else {
            $error = $result;
        }
    }
}

include 'includes/header.php';
?>

<style>
    /* Disable animations for Register page */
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
    <div class="card shadow border-0" style="max-width: 450px; width: 100%;">
        <div class="card-body p-5">
            <h3 class="font-heading fw-bold text-center mb-4">Register</h3>
            
            <?php if($error): ?>
                <div class="alert alert-danger py-2"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if($success): ?>
                <div class="alert alert-success py-2"><?php echo $success; ?></div>
                <div class="text-center mb-3">
                    <a href="login.php" class="btn btn-sm btn-outline-primary">Go to Login</a>
                </div>
            <?php else: ?>

            <form action="register.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" required placeholder="Enter full name">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" required placeholder="Enter your email">
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="Enter your password">
                </div>
                <button type="submit" class="btn btn-primary-custom w-100">Register</button>
            </form>
            
            <div class="text-center mt-3 small">
                <p class="text-muted">Already have an account? <a href="login.php" class="text-decoration-none">Login here</a></p>
            </div>

            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
