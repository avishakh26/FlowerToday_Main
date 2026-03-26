<?php
session_start();
include("connect.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: users.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

if ($order_id == 0) {
    header("Location: flower.php");
    exit;
}

// Verify order belongs to user
$result = mysqli_query($con, "SELECT * FROM orders WHERE order_id='$order_id' AND user_id='$user_id'");
if (mysqli_num_rows($result) == 0) {
    header("Location: flower.php");
    exit;
}

$order = mysqli_fetch_assoc($result);

// Get payment info
$payment_result = mysqli_query($con, "SELECT * FROM payment WHERE order_id='$order_id'");
$payment = mysqli_fetch_assoc($payment_result);

// Get order items
$items_result = mysqli_query($con, "
    SELECT oi.quantity, oi.price, f.name
    FROM order_item oi
    JOIN flower f ON oi.flower_id = f.flower_id
    WHERE oi.order_id='$order_id'
");

// Handle logout
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: flower.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Receipt - Bloom</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 1.1em;
            opacity: 0.9;
        }

        .receipt-content {
            padding: 40px;
        }

        .order-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        .info-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
        }

        .info-section h3 {
            color: #333;
            margin-bottom: 15px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 5px;
        }

        .info-section p {
            margin: 8px 0;
            color: #666;
        }

        .info-section p strong {
            color: #333;
        }

        .order-items {
            margin-bottom: 30px;
        }

        .order-items h3 {
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }

        .item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        .item:last-child {
            border-bottom: none;
        }

        .item-name {
            font-weight: bold;
            color: #333;
        }

        .item-details {
            color: #666;
        }

        .item-total {
            font-weight: bold;
            color: #667eea;
        }

        .total-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 30px;
        }

        .total-section h3 {
            color: #333;
            margin-bottom: 10px;
        }

        .grand-total {
            font-size: 1.5em;
            color: #667eea;
            font-weight: bold;
        }

        .payment-status {
            text-align: center;
            margin-bottom: 30px;
        }

        .status-badge {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 0.9em;
        }

        .status-paid {
            background: #d4edda;
            color: #155724;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .actions {
            text-align: center;
            padding: 30px;
            background: #f8f9fa;
        }

        .logout-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
        }

        .thank-you {
            text-align: center;
            margin-bottom: 20px;
            color: #666;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Order Receipt</h1>
            <p>Thank you for your order!</p>
        </div>

        <div class="receipt-content">
            <div class="order-info">
                <div class="info-section">
                    <h3>Order Details</h3>
                    <p><strong>Order ID:</strong> #<?php echo $order_id; ?></p>
                    <p><strong>Order Date:</strong> <?php echo date('F j, Y'); ?></p>
                    <p><strong>Delivery Date:</strong> <?php echo date('F j, Y', strtotime($order['delivery_date'])); ?></p>
                    <p><strong>Delivery Address:</strong> <?php echo htmlspecialchars($order['delivery_address']); ?></p>
                </div>

                <div class="info-section">
                    <h3>Payment Information</h3>
                    <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($payment['payment_method']); ?></p>
                    <p><strong>Payment Status:</strong> <?php echo htmlspecialchars($payment['payment_status']); ?></p>
                    <?php if (!empty($payment['transaction_id'])): ?>
                        <p><strong>Transaction ID:</strong> <?php echo htmlspecialchars($payment['transaction_id']); ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="order-items">
                <h3>Order Items</h3>
                <?php while ($item = mysqli_fetch_assoc($items_result)): ?>
                    <div class="item">
                        <div>
                            <div class="item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                            <div class="item-details">Quantity: <?php echo $item['quantity']; ?> × <?php echo number_format($item['price'], 2); ?> Tk</div>
                        </div>
                        <div class="item-total"><?php echo number_format($item['quantity'] * $item['price'], 2); ?> Tk</div>
                    </div>
                <?php endwhile; ?>
            </div>

            <div class="total-section">
                <h3>Total Amount</h3>
                <div class="grand-total"><?php echo number_format($order['total_price'], 2); ?> Tk</div>
            </div>

            <div class="payment-status">
                <span class="status-badge <?php echo $payment['payment_status'] == 'Paid' ? 'status-paid' : 'status-pending'; ?>">
                    <?php echo $payment['payment_status']; ?>
                </span>
            </div>

            <div class="actions">
                <p class="thank-you">Thank you for shopping with Bloom! Your order will be delivered on the specified date.</p>
                <form method="POST" style="display: inline;">
                    <button type="submit" name="logout" class="logout-btn">Logout & Return to Home</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>