<?php
// generate_bill.php
require_once 'includes/functions.php';

// Auth check
if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}

$orderId = (int)$_GET['order_id'] ?? 0;
if (!$orderId) {
    die("Invalid Order ID");
}

$conn = getDb();

// Fetch order details
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $orderId);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    die("Order not found");
}

// Check authorization
if (!isAdmin() && $order['user_id'] != $_SESSION['user']['id']) {
    die("Access Denied");
}

// Fetch order items
$stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->bind_param("i", $orderId);
$stmt->execute();
$items = $stmt->get_result();
$orderItems = [];
while ($row = $items->fetch_assoc()) {
    $orderItems[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?php echo $order['order_number']; ?></title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; color: #333; }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            border: 1px solid #eee;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
        }
        .header { display: flex; justify-content: space-between; margin-bottom: 40px; }
        .logo { font-size: 24px; font-weight: bold; color: #8B0000; }
        .invoice-details { text-align: right; }
        .invoice-details h2 { margin: 0; color: #555; }
        .section-title { font-weight: bold; margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 5px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 40px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 40px; }
        th { text-align: left; padding: 10px; background: #f9f9f9; border-bottom: 2px solid #eee; }
        td { padding: 10px; border-bottom: 1px solid #eee; }
        .total-section { text-align: right; margin-top: 20px; }
        .total-row { font-size: 18px; font-weight: bold; margin-top: 10px; }
        .actions { margin-top: 40px; text-align: center; }
        .btn { padding: 10px 20px; text-decoration: none; border-radius: 5px; cursor: pointer; border: none; font-size: 14px; margin: 0 5px; }
        .btn-print { background: #333; color: white; }
        .btn-download { background: #8B0000; color: white; }
        
        @media print {
            .actions { display: none; }
            .invoice-box { border: none; box-shadow: none; padding: 0; }
        }
    </style>
</head>
<body>

<div class="invoice-box">
    <div class="header">
        <div class="logo">Handicraft Store</div>
        <div class="invoice-details">
            <h2>INVOICE</h2>
            <p><strong>Order #:</strong> <?php echo $order['order_number']; ?><br>
            <strong>Date:</strong> <?php echo date('M d, Y', strtotime($order['created_at'])); ?><br>
            <strong>Status:</strong> <?php echo $order['status']; ?></p>
        </div>
    </div>
    
    <div class="info-grid">
        <div>
            <div class="section-title">Bill To:</div>
            <p><?php echo $order['customer_name']; ?><br>
            <?php echo str_replace(',', '<br>', $order['shipping_address']); ?></p>
        </div>
        <div>
            <div class="section-title">Payment Method:</div>
            <p>Cash on Delivery<br>
            Status: <?php echo $order['payment_status']; ?></p>
        </div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Price</th>
                <th>Quantity</th>
                <th style="text-align: right;">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orderItems as $item): ?>
            <tr>
                <td><?php echo $item['product_name']; ?></td>
                <td><?php echo CURRENCY_SYMBOL . number_format($item['price']); ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td style="text-align: right;"><?php echo CURRENCY_SYMBOL . number_format($item['price'] * $item['quantity']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <div class="total-section">
        <p>Subtotal: <strong><?php echo CURRENCY_SYMBOL . number_format($order['total_amount']); ?></strong></p>
        <p>Shipping: <strong>Free</strong></p>
        <div class="total-row">Total: <?php echo CURRENCY_SYMBOL . number_format($order['total_amount']); ?></div>
    </div>
</div>

<div class="actions">
    <button onclick="window.print()" class="btn btn-print">Print Invoice</button>
    <button onclick="downloadPDF()" class="btn btn-download">Download PDF</button>
    <a href="my-orders.php" class="btn" style="background: #eee; color: #333;">Back to Orders</a>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function downloadPDF() {
    const element = document.querySelector('.invoice-box');
    const opt = {
        margin:       10,
        filename:     'Invoice_<?php echo $order['order_number']; ?>.pdf',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2 },
        jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
    };

    // New Promise-based usage:
    html2pdf().set(opt).from(element).save();
}
</script>

</body>
</html>
