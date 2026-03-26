<?php
session_start();
include("connect.php");
//Again that same logic as the flower.php
//Check if user is logged in 
if (!isset($_SESSION['user_id'])) {
    //We will Redirect to login page if not logged in
    header("Location: users.php");
    exit;
}

$user_id = $_SESSION['user_id'];

//Handle Delete from Cart
if (isset($_GET['delete'])) {
    $cart_id = intval($_GET['delete']);
    mysqli_query($con, "DELETE FROM cart WHERE cart_id='$cart_id' AND user_id='$user_id'");
}

//Get cart items and calculate total
$sql = "SELECT CART.cart_id, FLOWER.name, FLOWER.price, CART.quantity, FLOWER.stock
        FROM cart
        JOIN flower ON cart.flower_id = flower.flower_id
        WHERE cart.user_id='$user_id'";
$result = mysqli_query($con, $sql);

$total = 0;
$cart_items = [];

while ($row = mysqli_fetch_assoc($result)) {
    //Ensure quantity does not exceed stock
    if ($row['quantity'] > $row['stock']) {
        $row['quantity'] = $row['stock'];
    }

    $subtotal = $row['price'] * $row['quantity'];
    $total += $subtotal;

    $cart_items[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - Bloom</title>
    <link rel="stylesheet" href="css/cart.css">
</head>
<body class="cart-page">

    <div class="container">
        <header class="cart-header">
            <h1>Your Cart</h1>
           <a href="flower.php" class="back-link"><span>&#10229;</span> Back to Flowers</a>
        </header>

        <?php if (empty($cart_items)): ?>
            <div class="empty-msg">
                <p>Your cart is currently empty.</p>
                <a href="flower.php" class="btn-primary">Start Shopping</a>
            </div>
        <?php else: ?>
            
            <div class="cart-list">
                <?php foreach ($cart_items as $item): ?>
                    <div class="cart-card">
                        <div class="item-info">
                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p class="price">Price: <?php echo number_format($item['price'], 2); ?> Tk</p>
                            <p class="qty">Quantity: <?php echo $item['quantity']; ?></p>
                        </div>
                        <div class="item-total">
                            <p class="subtotal">
                                <?php echo number_format($item['price'] * $item['quantity'], 2); ?> Tk
                            </p>
                            <a href="cart.php?delete=<?php echo $item['cart_id']; ?>" 
                               class="delete-btn" 
                               onclick="return confirm('Remove this item?');">Delete</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="cart-summary">
                <div class="total-row">
                    <span>Gross Total:</span> <span class="grand-total"><?php echo number_format($total, 2); ?> Tk</span>
                </div>

                <form method="POST" action="orders.php">
                    <input type="hidden" name="total_price" value="<?php echo $total; ?>">
                    <button type="submit" name="checkout" class="checkout-btn">Proceed to Checkout</button>
                </form>
            </div>

        <?php endif; ?>
    </div>

</body>
</html>