<?php  
session_start();
include("connect.php");

//Use logged-in user that same logic as the flower.php one

if (!isset($_SESSION['user_id'])) {
    header("Location: users.php");
    exit;
}
//from here everything like the prev one so dw :)
$user_id = $_SESSION['user_id'];
$order_placed = false;
$order_id = 0;

// Calculate total price from CART
$total_price = 0;

$result_total = mysqli_query($con, "
    SELECT cart.quantity, flower.price
    FROM cart
    JOIN flower ON cart.flower_id = flower.flower_id
    WHERE cart.user_id='$user_id'
");

if ($result_total) {
    while ($row = mysqli_fetch_assoc($result_total)) {
        $total_price += $row['quantity'] * $row['price'];
    }
} else {
    // Query failed, set total to 0
    $total_price = 0;
}

// Handle order placement
$place_order_error = '';
if (isset($_POST['place_order'])) {
    $address = trim($_POST['address']);
    $date = trim($_POST['date']);

    if ($total_price <= 0) {
        $place_order_error = 'Your cart is empty. Add items before placing an order.';
    } else {
        // Insert into ORDERS
        $insert_order = mysqli_query($con, "INSERT INTO orders(delivery_address, delivery_date, total_price, user_id)
                           VALUES('$address', '$date', '$total_price', '$user_id')");

        if ($insert_order) {
            $order_id = mysqli_insert_id($con);

            // Insert ORDER_ITEM and update stock
            $result_cart = mysqli_query($con, "SELECT * FROM cart WHERE user_id='$user_id'");

            while ($row = mysqli_fetch_assoc($result_cart)) {
                $flower_id = $row['flower_id'];
                $quantity = $row['quantity'];

                $flower = mysqli_fetch_assoc(mysqli_query($con, "SELECT price, stock FROM flower WHERE flower_id='$flower_id'"));
                $price = $flower['price'];
                $stock = $flower['stock'];

                if ($quantity > $stock) {
                    $quantity = $stock;
                }

                mysqli_query($con, "INSERT INTO order_item(quantity, price, order_id, flower_id)
                                   VALUES('$quantity', '$price', '$order_id', '$flower_id')");

                $new_stock = max(0, $stock - $quantity);
                mysqli_query($con, "UPDATE flower SET stock='$new_stock' WHERE flower_id='$flower_id'");
            }

            // Clear CART
            mysqli_query($con, "DELETE FROM cart WHERE user_id='$user_id'");

            $order_placed = true;
            $total_price = 0; // after placing an order, reset displayed total
        } else {
            $place_order_error = 'Unable to place order. Please try again later.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Place Order</title>
    <link rel="stylesheet" href="css/orders.css">
</head>
<body class="order-body">

    <div class="container">
        <a href="cart.php" class="back-link">← Back to Cart</a>
        
        <h1 class="page-title">Order Page</h1>

        <?php if ($order_placed): ?>
            <div class="success-message">
                <b>Order placed successfully!</b>
            </div>
        <?php endif; ?>

        <?php if (!empty($place_order_error)): ?>
            <div class="error-message">
                <b><?php echo htmlspecialchars($place_order_error); ?></b>
            </div>
        <?php endif; ?>

        <div class="order-card">
            <form method="POST">
                <div class="price-display">
                    <span>Total Price:</span>
                    <span class="price-amount"><?php echo number_format($total_price, 2); ?> Tk</span>
                </div>

                <div class="input-group">
                    <label>Delivery Address:</label>
                    <input type="text" name="address" placeholder="Enter your full address" required>
                </div>

                <div class="input-group">
                    <label>Delivery Date:</label>
                    <input type="date" name="date" required>
                </div>

                <div class="button-group">
                    <?php if(!$order_placed): ?>
                        <input type="submit" name="place_order" value="Place Order" class="btn-primary">
                    <?php else: ?>
                        <a href="payment.php?order_id=<?php echo $order_id; ?>" class="btn-payment">
                            Proceed to Payment
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

</body>
</html>