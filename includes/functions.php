<?php
// includes/functions.php

require_once 'config.php';

// --- Database Connection ---

function getDb(): mysqli {
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
    }
    return $conn;
}

// --- Product Functions ---

function getProducts() {
    $conn = getDb();
    $result = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
    $products = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            if (isset($row['images'])) {
                $row['images'] = json_decode($row['images'], true);
            }
            $products[] = $row;
        }
    }
    return $products;
}

function getProductById($id) {
    if (!$id) return null;
    $conn = getDb();
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id); // Assuming INT primary key
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    if ($product && isset($product['images'])) {
        $product['images'] = json_decode($product['images'], true);
    }
    return $product;
}

// --- Cart Functions ---

function getCart() {
    return $_SESSION['cart'] ?? [];
}

function addToCart($productId, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Check stock
    $product = getProductById($productId);
    if (!$product || $product['stock'] < $quantity) {
        return false;
    }

    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = $quantity;
    }
    return true;
}

function removeFromCart($productId) {
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
    }
}

function clearCart() {
    $_SESSION['cart'] = [];
}

function getCartTotal() {
    $cart = getCart();
    $total = 0;
    foreach ($cart as $pid => $qty) {
        $p = getProductById($pid);
        if ($p) {
            $total += $p['price'] * $qty;
        }
    }
    return $total;
}

function getCartCount() {
    return array_sum($_SESSION['cart'] ?? []);
}

// --- Auth Functions ---

function login($email, $password) {
    $conn = getDb();
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    // Check password (In production, use password_verify)
    if ($user && $user['password'] === $password) {
        $_SESSION['user'] = $user;
        return true;
    }
    return false;
}

function registerUser($name, $email, $password) {
    $conn = getDb();
    
    // Check if email exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        return "Email already registered.";
    }
    
    // Insert user
    // Note: Password is plain text as per existing pattern. In production, use password_hash.
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'customer')");
    $stmt->bind_param("sss", $name, $email, $password);
    
    if ($stmt->execute()) {
        return true;
    } else {
        return "Registration failed: " . $conn->error;
    }
}

function isLoggedIn() {
    return isset($_SESSION['user']);
}

function isAdmin() {
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
}

function logout() {
    unset($_SESSION['user']);
    session_destroy();
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        die("Access Denied. Admins only.");
    }
}

// --- Admin/Order Helper Functions ---

function getAllOrders() {
    $conn = getDb();
    $sql = "SELECT * FROM orders ORDER BY created_at DESC";
    $result = $conn->query($sql);
    $orders = [];
    while ($row = $result->fetch_assoc()) {
         // Fetch items
         $oid = $row['id'];
         $iResult = $conn->query("SELECT * FROM order_items WHERE order_id = $oid");
         $items = [];
         while ($iRow = $iResult->fetch_assoc()) {
             $items[] = $iRow;
         }
         $row['items'] = $items;
         $orders[] = $row;
    }
    return $orders;
}

function getDashboardStats() {
    $conn = getDb();
    
    $stats = [];
    
    $res = $conn->query("SELECT COUNT(*) as c FROM orders");
    $stats['total_orders'] = $res->fetch_assoc()['c'];
    
    $res = $conn->query("SELECT COUNT(*) as c FROM products");
    $stats['total_products'] = $res->fetch_assoc()['c'];
    
    $res = $conn->query("SELECT COUNT(*) as c FROM orders WHERE status = 'Pending'");
    $stats['pending_orders'] = $res->fetch_assoc()['c'];
    
    return $stats;
}

function createOrder($userId, $customerName, $address, $total, $items) {
    $conn = getDb();
    $conn->begin_transaction();
    
    try {
        $orderNum = 'ORD-' . strtoupper(uniqid());
        $stmt = $conn->prepare("INSERT INTO orders (order_number, user_id, customer_name, shipping_address, total_amount, status, payment_status) VALUES (?, ?, ?, ?, ?, 'Pending', 'Unpaid')");
        $stmt->bind_param("sissd", $orderNum, $userId, $customerName, $address, $total);
        $stmt->execute();
        $orderId = $conn->insert_id;
        
        $stmtItem = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity) VALUES (?, ?, ?, ?, ?)");
        
        $stmtUpdateStock = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
        
        foreach ($items as $item) {
             // 1. Insert Item
             $stmtItem->bind_param("iisdi", $orderId, $item['productId'], $item['productName'], $item['price'], $item['quantity']);
             if (!$stmtItem->execute()) {
                 throw new Exception("Failed to insert order item.");
             }
             
             // 2. Deduct stock safely
             // The query "WHERE ... AND stock >= ?" ensures we don't go negative.
             // If affected_rows is 0, it means either ID invalid or insufficient stock.
             $stmtUpdateStock->bind_param("iii", $item['quantity'], $item['productId'], $item['quantity']);
             $stmtUpdateStock->execute();
             
             if ($stmtUpdateStock->affected_rows === 0) {
                 throw new Exception("Insufficient stock for product ID: " . $item['productId']);
             }
        }
        
        $conn->commit();
        return $orderId;
    } catch (Exception $e) {
        $conn->rollback();
        // error_log($e->getMessage()); // Helpful for debugging
        return false;
    }
}

function getOrdersByUserId($userId) {
    $conn = getDb();
    $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $orders = [];
    while ($row = $result->fetch_assoc()) {
         // Fetch items
         $oid = $row['id'];
         $iResult = $conn->query("SELECT * FROM order_items WHERE order_id = $oid");
         $items = [];
         while ($iRow = $iResult->fetch_assoc()) {
             $items[] = $iRow;
         }
         $row['items'] = $items;
         $orders[] = $row;
    }
    return $orders;
}

function getOrderById($orderId) {
    $conn = getDb();
    $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $result = $stmt->get_result();
    $order = $result->fetch_assoc();
    if ($order) {
        $oid = $order['id'];
        $iResult = $conn->query("SELECT * FROM order_items WHERE order_id = $oid");
        $items = [];
        while ($iRow = $iResult->fetch_assoc()) {
            $items[] = $iRow;
        }
        $order['items'] = $items;
    }
    return $order;
}

function updatePaymentStatus($orderId, $status) {
    $conn = getDb();
    $stmt = $conn->prepare("UPDATE orders SET payment_status = ?, updated_at = NOW() WHERE id = ?");
    $stmt->bind_param("si", $status, $orderId);
    return $stmt->execute();
}

function cancelOrder($orderId, $userId) {
    $conn = getDb();
    
    // 1. Verify ownership and status
    $stmt = $conn->prepare("SELECT status FROM orders WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $orderId, $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        return "Order not found or access denied.";
    }
    
    $order = $result->fetch_assoc();
    if (!in_array($order['status'], ['Pending', 'Confirmed'])) {
        return "Order cannot be cancelled. Current status: " . $order['status'];
    }
    
    $conn->begin_transaction();
    
    try {
        // 2. Update status
        $stmt = $conn->prepare("UPDATE orders SET status = 'Cancelled', updated_at = NOW() WHERE id = ?");
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        
        // 3. Restore stock (reuse existing logic)
        $stmt = $conn->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $items = $stmt->get_result();
        
        $stmtUpdate = $conn->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");
        while ($item = $items->fetch_assoc()) {
            $stmtUpdate->bind_param("ii", $item['quantity'], $item['product_id']);
            $stmtUpdate->execute();
        }
        
        $conn->commit();
        return true;
    } catch (Exception $e) {
        $conn->rollback();
        return "Error cancelling order: " . $e->getMessage();
    }
}
?>
