<?php
// logout.php
require_once 'includes/functions.php';

// Check if user is admin or customer to redirect appropriately
$isAdmin = isAdmin();

logout();

// Redirect to login page
if ($isAdmin) {
    header("Location: login.php");
} else {
    header("Location: login.php");
}
exit;
?>
