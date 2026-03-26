<?php
// Start session with proper configuration
session_start();
include("connect.php");

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: users.php");
    exit;
}

if (!isset($_SESSION['user_id'])) {
    header("Location: users.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

if ($order_id == 0) {
    header("Location: orders.php");
    exit;
}

// Verify order belongs to user
$result = mysqli_query($con, "SELECT * FROM orders WHERE order_id='$order_id' AND user_id='$user_id'");
if (mysqli_num_rows($result) == 0) {
    header("Location: orders.php");
    exit;
}

$order = mysqli_fetch_assoc($result);

$show_receipt_popup = isset($_GET['show_receipt']) && $_GET['show_receipt'] == '1';
$latest_payment = null;
$items_result = null;

// Handle payment submission
if (isset($_POST['submit_payment'])) {
    $payment_method = isset($_POST['payment_method']) ? trim($_POST['payment_method']) : '';
    $bkash_transaction_id = isset($_POST['bkash_transaction_id']) ? trim($_POST['bkash_transaction_id']) : '';
    $nagad_transaction_id = isset($_POST['nagad_transaction_id']) ? trim($_POST['nagad_transaction_id']) : '';

    if (!in_array($payment_method, ['Bkash', 'Nagad', 'Cash on Delivery'])) {
        header("Location: payment.php?order_id=$order_id");
        exit;
    }

    $transaction_id = '';
    if ($payment_method === 'Bkash') {
        if ($bkash_transaction_id === '') {
            header("Location: payment.php?order_id=$order_id");
            exit;
        }
        $transaction_id = $bkash_transaction_id;
    } elseif ($payment_method === 'Nagad') {
        if ($nagad_transaction_id === '') {
            header("Location: payment.php?order_id=$order_id");
            exit;
        }
        $transaction_id = $nagad_transaction_id;
    }

    $payment_status = 'Pending';
    if (in_array($payment_method, ['Bkash', 'Nagad'])) {
        $payment_status = 'Paid';
    }

    $order_status = $payment_status == 'Paid' ? 'Paid' : 'Pending';

    // Insert payment
    mysqli_query($con, "INSERT INTO payment(payment_method, payment_date, payment_status, order_id, transaction_id)
                       VALUES('$payment_method', CURDATE(), '$payment_status', '$order_id', '$transaction_id')");

    // Update order status
    mysqli_query($con, "UPDATE orders SET order_status='$order_status' WHERE order_id='$order_id'");

    // Redirect back with popup trigger
    header("Location: payment.php?order_id=$order_id&show_receipt=1");
    exit;
}

if ($show_receipt_popup) {
    $payment_result = mysqli_query($con, "SELECT * FROM payment WHERE order_id='$order_id' ORDER BY payment_id DESC LIMIT 1");
    $latest_payment = mysqli_fetch_assoc($payment_result);

    $items_result = mysqli_query($con, "
        SELECT oi.quantity, oi.price, f.name
        FROM order_item oi
        JOIN flower f ON oi.flower_id = f.flower_id
        WHERE oi.order_id='$order_id'
    ");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Bloom</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e7d7e1 0%, #76a863 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 40px;
            width: 100%;
            max-width: 500px;
        }

        .back-link {
            color: #76a863;
            text-decoration: none;
            font-weight: 500;
            display: inline-block;
            margin-bottom: 20px;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        h1 {
            color: #333333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 2.5em;
        }

        .order-summary {
            background: #e7d7e1;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .order-summary h3 {
            color: #333333;
            margin-bottom: 10px;
        }

        .order-summary p {
            margin: 5px 0;
            color: #2c2727;
        }

        .payment-methods {
            margin-bottom: 30px;
        }

        .payment-methods h3 {
            color: #333333;
            margin-bottom: 20px;
            text-align: center;
        }

        .payment-option {
            margin-bottom: 15px;
        }

        .payment-option input[type="radio"] {
            display: none;
        }

        .payment-option label {
            display: block;
            background: #e7d7e1;
            border: 2px solid #76a863;
            border-radius: 10px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        .payment-option label:hover {
            border-color: #76a863;
            background: #e7d7e1;
        }

        .payment-option input[type="radio"]:checked ~ label {
            border-color: #76a863;
            background: #e7d7e1;
        }

        .payment-option input[type="radio"]:checked ~ .modal {
            display: flex;
        }

        .payment-name {
            font-weight: bold;
            color: #333333;
            margin-bottom: 5px;
        }

        .payment-desc {
            color: #2c2727;
            font-size: 0.9em;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: #e7d7e1;
            border-radius: 15px;
            padding: 30px;
            max-width: 400px;
            width: 90%;
            position: relative;
        }

        .close {
            position: absolute;
            top: 15px;
            right: 20px;
            text-decoration: none;
            font-size: 24px;
            color: #2c2727;
            font-weight: bold;
        }

        .close:hover {
            color: #333333;
        }

        .modal h3 {
            color: #333333;
            margin-bottom: 20px;
            text-align: center;
        }

        .modal p {
            margin-bottom: 15px;
            color: #2c2727;
            line-height: 1.6;
        }

        .transaction-input {
            margin-top: 20px;
        }

        .transaction-input label {
            display: block;
            margin-bottom: 5px;
            color: #333333;
            font-weight: bold;
        }

        .transaction-input input {
            width: 100%;
            padding: 10px;
            border: 1px solid #76a863;
            border-radius: 5px;
            font-size: 16px;
            color: #2c2727;
            background: #e7d7e1;
        }

        .pay-btn {
            background: linear-gradient(135deg, #76a863 0%, #2c2727 100%);
            color: #e7d7e1;
            border: none;
            padding: 15px 30px;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            margin-top: 20px;
            transition: transform 0.2s ease;
        }

        .pay-btn:hover {
            transform: translateY(-2px);
        }

        .receipt-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            z-index: 2000;
            padding: 16px;
        }

        .receipt-popup {
            width: 100%;
            max-width: 560px;
            background: #e7d7e1;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 16px 32px rgba(0,0,0,0.2);
        }

        .receipt-popup h2 {
            text-align: center;
            color: #333333;
            margin-bottom: 14px;
        }

        .receipt-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 8px;
            color: #2c2727;
            font-size: 15px;
        }

        .receipt-items {
            margin: 16px 0;
            padding-top: 10px;
            border-top: 1px solid #76a863;
        }

        .receipt-item {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 8px;
            color: #2c2727;
        }

        .receipt-total {
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px solid #76a863;
            font-size: 18px;
            font-weight: bold;
            color: #333333;
            text-align: right;
        }

        .logout-form {
            width: 100%;
            max-width: 560px;
        }

        .logout-btn {
            width: 100%;
            border: none;
            border-radius: 999px;
            padding: 14px 20px;
            font-size: 16px;
            font-weight: bold;
            color: #e7d7e1;
            background: linear-gradient(135deg, #76a863 0%, #2c2727 100%);
            cursor: pointer;
        }

        .logout-btn:hover {
            filter: brightness(0.97);
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="orders.php" class="back-link">← Back to Orders</a>

        <h1>Payment</h1>

        <div class="order-summary">
            <h3>Order Summary</h3>
            <p><strong>Order ID:</strong> #<?php echo $order_id; ?></p>
            <p><strong>Total Amount:</strong> <?php echo number_format($order['total_price'], 2); ?> Tk</p>
            <p><strong>Delivery Address:</strong> <?php echo htmlspecialchars($order['delivery_address']); ?></p>
            <p><strong>Delivery Date:</strong> <?php echo $order['delivery_date']; ?></p>
        </div>

        <form method="POST" id="payment-form">
            <input type="radio" id="none" name="payment_method" style="display:none;" checked>
            <div class="payment-methods">
                <h3>Select Payment Method</h3>

                <div class="payment-option">
                    <input type="radio" id="bkash" name="payment_method" value="Bkash">
                    <label for="bkash">
                        <div class="payment-name">Bkash</div>
                        <div class="payment-desc">Pay using Bkash mobile banking</div>
                    </label>
                    <div class="modal">
                        <div class="modal-content">
                            <label for="none" class="close">&times;</label>
                            <h3>Bkash Payment</h3>
                            <p><strong>Instructions:</strong></p>
                            <p>1. Dial <strong>*247#</strong> or open Bkash App</p>
                            <p>2. Select "Send Money"</p>
                            <p>3. Enter Merchant Number: <strong>017XXXXXXXX</strong></p>
                            <p>4. Enter Amount: <strong><?php echo number_format($order['total_price'], 2); ?> Tk</strong></p>
                            <p>5. Enter Reference: <strong>Order #<?php echo $order_id; ?></strong></p>
                            <p>6. Confirm payment</p>

                            <div class="transaction-input">
                                <label for="bkash-tx">Transaction ID:</label>
                                <input type="text" id="bkash-tx" name="bkash_transaction_id" placeholder="Enter Bkash Transaction ID">
                            </div>

                            <button type="submit" name="submit_payment" class="pay-btn">Confirm Payment</button>
                        </div>
                    </div>
                </div>

                <div class="payment-option">
                    <input type="radio" id="nagad" name="payment_method" value="Nagad">
                    <label for="nagad">
                        <div class="payment-name">Nagad</div>
                        <div class="payment-desc">Pay using Nagad mobile banking</div>
                    </label>
                    <div class="modal">
                        <div class="modal-content">
                            <label for="none" class="close">&times;</label>
                            <h3>Nagad Payment</h3>
                            <p><strong>Instructions:</strong></p>
                            <p>1. Dial <strong>*167#</strong> or open Nagad App</p>
                            <p>2. Select "Send Money"</p>
                            <p>3. Enter Merchant Number: <strong>017XXXXXXXX</strong></p>
                            <p>4. Enter Amount: <strong><?php echo number_format($order['total_price'], 2); ?> Tk</strong></p>
                            <p>5. Enter Reference: <strong>Order #<?php echo $order_id; ?></strong></p>
                            <p>6. Confirm payment</p>

                            <div class="transaction-input">
                                <label for="nagad-tx">Transaction ID:</label>
                                <input type="text" id="nagad-tx" name="nagad_transaction_id" placeholder="Enter Nagad Transaction ID">
                            </div>

                            <button type="submit" name="submit_payment" class="pay-btn">Confirm Payment</button>
                        </div>
                    </div>
                </div>

                <div class="payment-option">
                    <input type="radio" id="cod" name="payment_method" value="Cash on Delivery">
                    <label for="cod">
                        <div class="payment-name">Cash on Delivery (COD)</div>
                        <div class="payment-desc">Pay when you receive your order</div>
                    </label>
                    <button type="submit" name="submit_payment" class="pay-btn" style="margin-top: 15px;">Place Order</button>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const methodInputs = document.querySelectorAll('input[name="payment_method"]');
            const bkashTx = document.getElementById('bkash-tx');
            const nagadTx = document.getElementById('nagad-tx');

            function syncTransactionRequirements() {
                const selected = document.querySelector('input[name="payment_method"]:checked');
                const method = selected ? selected.value : '';

                if (bkashTx) {
                    bkashTx.required = method === 'Bkash';
                    if (method !== 'Bkash') {
                        bkashTx.value = '';
                    }
                }

                if (nagadTx) {
                    nagadTx.required = method === 'Nagad';
                    if (method !== 'Nagad') {
                        nagadTx.value = '';
                    }
                }
            }

            methodInputs.forEach(function (input) {
                input.addEventListener('change', syncTransactionRequirements);
            });

            syncTransactionRequirements();
        });
    </script>

    <?php if ($show_receipt_popup && $latest_payment): ?>
        <div class="receipt-overlay">
            <div class="receipt-popup">
                <h2>Payment Receipt</h2>

                <div class="receipt-row">
                    <span>Order ID</span>
                    <strong>#<?php echo $order_id; ?></strong>
                </div>
                <div class="receipt-row">
                    <span>Payment Method</span>
                    <strong><?php echo htmlspecialchars($latest_payment['payment_method']); ?></strong>
                </div>
                <div class="receipt-row">
                    <span>Payment Status</span>
                    <strong><?php echo htmlspecialchars($latest_payment['payment_status']); ?></strong>
                </div>
                <?php if (!empty($latest_payment['transaction_id'])): ?>
                    <div class="receipt-row">
                        <span>Transaction ID</span>
                        <strong><?php echo htmlspecialchars($latest_payment['transaction_id']); ?></strong>
                    </div>
                <?php endif; ?>

                <div class="receipt-items">
                    <?php while ($item = mysqli_fetch_assoc($items_result)): ?>
                        <div class="receipt-item">
                            <span><?php echo htmlspecialchars($item['name']); ?> x<?php echo $item['quantity']; ?></span>
                            <strong><?php echo number_format($item['quantity'] * $item['price'], 2); ?> Tk</strong>
                        </div>
                    <?php endwhile; ?>
                </div>

                <div class="receipt-total">
                    Total: <?php echo number_format($order['total_price'], 2); ?> Tk
                </div>
            </div>

            <form method="POST" class="logout-form">
                <button type="submit" name="logout" class="logout-btn">Logout</button>
            </form>
        </div>
    <?php endif; ?>
</body>
</html>
