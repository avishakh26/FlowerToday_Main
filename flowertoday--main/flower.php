
<?php
session_start();
include("connect.php");

// Check login
$logged_in = isset($_SESSION['user_id']);

if ($logged_in) {
    $user_id = $_SESSION['user_id'];

    // Get user name
    $result_user = mysqli_query($con, "SELECT name FROM USERS WHERE user_id='$user_id'");
    $user = mysqli_fetch_assoc($result_user);
    $user_name = $user['name'];

    // Handle logout
    if (isset($_POST['logout'])) {
        session_destroy();
        header("Location: flower.php");
        exit;
    }
}

$message = "";

// Handle Add to Cart
if (isset($_POST['add_cart'])) {

    if (!$logged_in) {
        $message = "You need to login first.";
    } else {

        $flower_id = $_POST['flower_id'];
        $quantity = intval($_POST['quantity']);

        if ($quantity <= 0) {
            $message = "Invalid quantity.";
        } else {

            $sql = "SELECT stock, name FROM FLOWER WHERE flower_id='$flower_id'";
            $result = mysqli_query($con, $sql);
            $row = mysqli_fetch_assoc($result);

            $stock = $row['stock'];
            $flower_name = $row['name'];

            if ($stock == 0) {
                $message = "Sorry, '$flower_name' is out of stock.";
            }
            elseif ($quantity > $stock) {
                $message = "Only $stock '$flower_name' available.";
            }
            else {

                // Check if flower already exists in cart
                $check = mysqli_query($con,
                    "SELECT quantity FROM CART 
                     WHERE user_id='$user_id' AND flower_id='$flower_id'"
                );

                if (mysqli_num_rows($check) > 0) {

                    $existing = mysqli_fetch_assoc($check);
                    $existing_quantity = $existing['quantity'];
                    $new_quantity = $existing_quantity + $quantity;

                    // Prevent cart quantity exceeding stock
                    if ($new_quantity > $stock) {
                        $message = "You already have $existing_quantity '$flower_name' in cart. Only $stock available.";
                    } else {

                        mysqli_query($con,
                        "UPDATE CART 
                         SET quantity='$new_quantity'
                         WHERE user_id='$user_id' AND flower_id='$flower_id'"
                        );

                        $message = "'$flower_name' quantity updated in cart.";
                    }

                } else {

                    // Insert into cart
                    mysqli_query($con,
                    "INSERT INTO CART(quantity,user_id,flower_id)
                     VALUES('$quantity','$user_id','$flower_id')"
                    );

                    $message = "'$flower_name' added to cart successfully.";
                }
            }
        }
    }
}

// Get all flowers
$sql = "SELECT * FROM FLOWER";
$result = mysqli_query($con,$sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Flower Shop</title>
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>

<body>

<header class="header">
    <h1>Welcome to Bloom!</h1>
    <p class="slogan">Freshness delivered to your doorstep.</p>

    <div class="nav">
        <?php if($logged_in){ ?>
            <span class="welcome">Welcome, <?php echo htmlspecialchars($user_name); ?>!</span>
            <form method="POST" style="display:inline;">
                <button type="submit" name="logout" class="btn">Logout</button>
            </form>
        <?php } else { ?>
            <a href="users.php"><button class="btn">Login</button></a>
        <?php } ?>

        <a href="<?php echo $logged_in ? 'cart.php' : '#'; ?>"
           onclick="<?php if(!$logged_in) echo 'alert(\'You need to login first\'); return false;'; ?>">
            <button class="btn">View Cart</button>
        </a>
    </div>
</header>

<?php if(!empty($message)){ echo "<p class='message'>$message</p>"; } ?>

<div class="flower-container">

    <?php while($row = mysqli_fetch_assoc($result)){ ?>

    <div class="flower-card">
        <form method="POST">
            <h3><?php echo htmlspecialchars($row['name']); ?></h3>

            <div class="img-wrapper">
                <?php if (!empty($row['image'])): ?>
                    <img src="images/<?php echo htmlspecialchars($row['image']); ?>" 
                         alt="<?php echo htmlspecialchars($row['name']); ?>">
                <?php else: ?>
                    <div class="no-img">No Image</div>
                <?php endif; ?>
            </div>

            <p class="desc"><?php echo htmlspecialchars($row['description']); ?></p>
            <p class="price">Price: <?php echo $row['price']; ?> Tk</p>
            <p class="stock">Stock: <?php echo $row['stock']; ?></p>

            <?php if($row['stock'] == 0){ ?>
                <p class="out">Out of Stock</p>
            <?php } ?>

            <div class="input-group">
                Quantity:
                <input type="number" name="quantity" value="1" min="1" 
                       max="<?php echo $row['stock']; ?>"
                       <?php if(!$logged_in) echo "disabled"; ?>>
            </div>

            <input type="hidden" name="flower_id" value="<?php echo $row['flower_id']; ?>">

            <input type="submit" name="add_cart" value="Add to Cart" class="cart-btn"
                   <?php if($row['stock'] == 0 || !$logged_in) echo "disabled"; ?>>
        </form>
    </div>

    <?php } ?>

</div>

</body>
</html>