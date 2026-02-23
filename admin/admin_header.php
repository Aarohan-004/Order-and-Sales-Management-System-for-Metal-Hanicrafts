<?php

$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - <?php echo defined('APP_NAME') ? APP_NAME : 'Nepal Dhalout Udhyog'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
    <style>
        *:not(.modal):not(.modal-dialog):not(.modal-content):not(.modal-backdrop):not(.fade),
        *:not(.modal):not(.modal-dialog):not(.modal-content):not(.modal-backdrop):not(.fade)::before,
        *:not(.modal):not(.modal-dialog):not(.modal-content):not(.modal-backdrop):not(.fade)::after {
            animation: none !important;
            transition: none !important;
        }
    </style>
</head>
<body class="admin-body">

<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-header">
        <span class="sidebar-brand">Admin Panel</span>
        <button class="sidebar-toggle" id="sidebarToggle">
            <i class="bi bi-list"></i>
        </button>
    </div>
    
    <nav class="sidebar-nav">
        <div class="nav-item">
            <a href="index.php" class="nav-link-admin <?php echo $current_page === 'index' ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="products.php" class="nav-link-admin <?php echo $current_page === 'products' ? 'active' : ''; ?>">
                <i class="bi bi-box-seam"></i>
                <span>Products</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="orders.php" class="nav-link-admin <?php echo $current_page === 'orders' ? 'active' : ''; ?>">
                <i class="bi bi-cart-check"></i>
                <span>Orders</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="../index.php" class="nav-link-admin">
                <i class="bi bi-globe"></i>
                <span>View Site</span>
            </a>
        </div>
    </nav>
    
    <div class="sidebar-footer">
        <div class="user-profile">
            <div class="user-avatar">A</div>
            <div class="user-info">
                <div class="user-name">Admin</div>
                <div class="user-role">Administrator</div>
            </div>
        </div>
        <a href="../logout.php" class="nav-link-admin mt-2" style="color: #ef4444;" onclick="return confirm('Are you sure you want to logout?');">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </a>
    </div>
</aside>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<button class="mobile-menu-btn" id="mobileMenuBtn">
    <i class="bi bi-list"></i>
</button>

<main class="admin-main" id="adminMain">
    <div class="admin-content">
