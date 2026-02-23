<?php
require_once 'includes/functions.php';
require_once 'includes/KhaltiService.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}

$orderId = $_SESSION['last_order_id'] ?? null;
if (!$orderId) {
    header("Location: index.php");
    exit;
}

$order = getOrderById($orderId);
if (!$order || $order['user_id'] != $_SESSION['user']['id']) {
    die("Unauthorized or Invalid Order.");
}

$khalti = new KhaltiService(KHALTI_SECRET_KEY, KHALTI_BASE_URL);

$return_url = BASE_URL . "/khalti_verify.php";
$website_url = BASE_URL;

$res = $khalti->initiate(
    $order['order_number'],
    $order['total_amount'] * 100,
    $order['customer_name'],
    $_SESSION['user']['email'],
    $order['phone'] ?? '9800000000',
    $return_url,
    $website_url
);

if (isset($res['payment_url'])) {
    clearCart();
    header("Location: " . $res['payment_url']);
    exit;
} else {
    echo "<div style='color:red; padding:20px; border:1px solid red;'>";
    echo "<h3>Khalti Initiation Failed</h3>";
    echo "<p>Error: " . ($res['detail'] ?? $res['message'] ?? 'Unknown error') . "</p>";
    if (isset($res['status_code'])) echo "<p>Status Code: " . $res['status_code'] . "</p>";
    
    // Diagnostic info
    echo "<hr><p><strong>Diagnostic Info:</strong></p>";
    echo "<ul>";
    echo "<li>Endpoint: <code>" . KHALTI_BASE_URL . "epayment/initiate/</code></li>";
    echo "<li>Secret Key Used: <code>" . substr(KHALTI_SECRET_KEY, 0, 15) . "..." . substr(KHALTI_SECRET_KEY, -4) . "</code></li>";
    echo "<li>Authorization Header: <code>Key " . substr(KHALTI_SECRET_KEY, 0, 5) . "...</code></li>";
    echo "</ul>";
    
    echo "<p>Please check <code>logs/khalti.log</code> for full response details.</p>";
    echo "</div>";
}
?>
