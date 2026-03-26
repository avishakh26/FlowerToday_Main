<?php
// Session configuration (only apply before a session starts)
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS
    ini_set('session.gc_maxlifetime', 3600); // 1 hour
    session_set_cookie_params(3600); // 1 hour
    session_start();
}

$con = mysqli_connect('localhost', 'root', '');

if (!$con) {
    die('Database connection failed: ' . mysqli_connect_error());
}

mysqli_set_charset($con, 'utf8mb4');

if (!mysqli_query($con, "CREATE DATABASE IF NOT EXISTS flowershop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
    die('Database creation failed: ' . mysqli_error($con));
}

if (!mysqli_select_db($con, 'flowershop')) {
    die('Database selection failed: ' . mysqli_error($con));
}

$schemaQueries = [
    "CREATE TABLE IF NOT EXISTS users (
        user_id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(150) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        phone VARCHAR(30) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB",

    "CREATE TABLE IF NOT EXISTS flower (
        flower_id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        price DECIMAL(10,2) NOT NULL DEFAULT 0,
        stock INT NOT NULL DEFAULT 0,
        image VARCHAR(255) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB",

    "CREATE TABLE IF NOT EXISTS cart (
        cart_id INT AUTO_INCREMENT PRIMARY KEY,
        quantity INT NOT NULL DEFAULT 1,
        user_id INT NOT NULL,
        flower_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_cart_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
        CONSTRAINT fk_cart_flower FOREIGN KEY (flower_id) REFERENCES flower(flower_id) ON DELETE CASCADE
    ) ENGINE=InnoDB",

    "CREATE TABLE IF NOT EXISTS orders (
        order_id INT AUTO_INCREMENT PRIMARY KEY,
        delivery_address VARCHAR(255) NOT NULL,
        delivery_date DATE NOT NULL,
        total_price DECIMAL(10,2) NOT NULL DEFAULT 0,
        order_status VARCHAR(30) NOT NULL DEFAULT 'Pending',
        user_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
    ) ENGINE=InnoDB",

    "CREATE TABLE IF NOT EXISTS order_item (
        order_item_id INT AUTO_INCREMENT PRIMARY KEY,
        quantity INT NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        order_id INT NOT NULL,
        flower_id INT NOT NULL,
        CONSTRAINT fk_order_item_order FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
        CONSTRAINT fk_order_item_flower FOREIGN KEY (flower_id) REFERENCES flower(flower_id) ON DELETE CASCADE
    ) ENGINE=InnoDB",

    "CREATE TABLE IF NOT EXISTS payment (
        payment_id INT AUTO_INCREMENT PRIMARY KEY,
        payment_method VARCHAR(50) NOT NULL,
        payment_date DATE NOT NULL,
        payment_status VARCHAR(30) NOT NULL DEFAULT 'Pending',
        order_id INT NOT NULL,
        transaction_id VARCHAR(100) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_payment_order FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE
    ) ENGINE=InnoDB"
];

foreach ($schemaQueries as $query) {
    if (!mysqli_query($con, $query)) {
        die('Schema setup failed: ' . mysqli_error($con));
    }
}

// Keep compatibility with older SQL dumps that do not include transaction_id.
mysqli_query($con, "ALTER TABLE payment ADD COLUMN IF NOT EXISTS transaction_id VARCHAR(100) DEFAULT NULL");

$flowerCountResult = mysqli_query($con, "SELECT COUNT(*) AS total FROM flower");
$flowerCount = $flowerCountResult ? (int) mysqli_fetch_assoc($flowerCountResult)['total'] : 0;

if ($flowerCount === 0) {
    mysqli_query($con, "INSERT INTO flower(name, price, stock) VALUES
        ('Red Rose Bouquet', 899.00, 25),
        ('Sunflower Bunch', 699.00, 20),
        ('White Lily Basket', 1199.00, 15),
        ('Orchid Premium Box', 1499.00, 12)");
}
?>