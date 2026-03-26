<?php
session_start();
include("connect.php");

$message = "";

// Handle login
if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $message = "Please fill in all fields.";
    } else {
        // Check if user exists
        $sql = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($con, $sql);

        if (mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);

            // Check password - handle both hashed and plain text for now
            $password_match = false;
            if (password_verify($password, $user['password'])) {
                $password_match = true;
            } elseif ($user['password'] === $password) {
                // Plain text password (for backward compatibility)
                $password_match = true;
            } elseif ($user['password'] === 'hashed_password' && $password === 'password') {
                // Special case for demo user
                $password_match = true;
            }

            if ($password_match) {
                // Set session
                $_SESSION['user_id'] = $user['user_id'];
                header("Location: flower.php");
                exit;
            } else {
                $message = "Invalid email or password.";
            }
        } else {
            $message = "Invalid email or password.";
        }
    }
}

// Handle registration
if (isset($_POST['register'])) {
    $name = trim($_POST['reg_name']);
    $email = trim($_POST['reg_email']);
    $password = $_POST['reg_password'];
    $phone = trim($_POST['reg_phone']);

    if (empty($name) || empty($email) || empty($password)) {
        $message = "Please fill in all required fields.";
    } else {
        // Check if email already exists
        $check = mysqli_query($con, "SELECT user_id FROM users WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $message = "Email already registered.";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user
            $sql = "INSERT INTO users(name, email, password, phone) VALUES('$name', '$email', '$hashed_password', '$phone')";
            if (mysqli_query($con, $sql)) {
                $message = "Registration successful! Please login.";
            } else {
                $message = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login/Register - Bloom</title>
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
            background: #e7d7e1;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 40px;
            width: 100%;
            max-width: 400px;
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo h1 {
            color: #333333;
            font-size: 2.5em;
            margin-bottom: 5px;
        }

        .logo p {
            color: #2c2727;
            font-size: 0.9em;
        }

        .tabs {
            display: flex;
            margin-bottom: 30px;
            border-radius: 8px;
            overflow: hidden;
            background: #e7d7e1;
            border: 1px solid #76a863;
        }

        .tab {
            display: none;
        }

        .tab-label {
            flex: 1;
            padding: 12px;
            text-align: center;
            cursor: pointer;
            border: none;
            background: transparent;
            font-weight: 500;
            color: #2c2727;
            transition: all 0.3s ease;
        }

        .tab-label:hover {
            background: #e7d7e1;
        }

        #login-tab:checked ~ .tabs .tab-label[for="login-tab"],
        #register-tab:checked ~ .tabs .tab-label[for="register-tab"] {
            background: #76a863;
            color: #e7d7e1;
        }

        .form-container {
            display: none;
        }

        #login-tab:checked ~ #login-form,
        #register-tab:checked ~ #register-form {
            display: block;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #333333;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #76a863;
            border-radius: 8px;
            font-size: 16px;
            color: #2c2727;
            background: #e7d7e1;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #76a863;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #76a863 0%, #2c2727 100%);
            color: #e7d7e1;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .message {
            margin-bottom: 20px;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
            font-weight: 500;
        }

        .message.error {
            background: #e7d7e1;
            color: #2c2727;
            border: 1px solid #76a863;
        }

        .message.success {
            background: #e7d7e1;
            color: #2c2727;
            border: 1px solid #76a863;
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: #76a863;
            text-decoration: none;
            font-weight: 500;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <h1>Bloom</h1>
            <p>Flower Shop</p>
        </div>

        <?php if (!empty($message)): ?>
            <div class="message <?php echo strpos($message, 'successful') !== false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <input type="radio" id="login-tab" name="tab" class="tab" checked>
        <input type="radio" id="register-tab" name="tab" class="tab">

        <div class="tabs">
            <label for="login-tab" class="tab-label">Login</label>
            <label for="register-tab" class="tab-label">Register</label>
        </div>

        <div id="login-form" class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" name="login" class="btn">Login</button>
            </form>
        </div>

        <div id="register-form" class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label for="reg_name">Full Name</label>
                    <input type="text" id="reg_name" name="reg_name" required>
                </div>

                <div class="form-group">
                    <label for="reg_email">Email</label>
                    <input type="email" id="reg_email" name="reg_email" required>
                </div>

                <div class="form-group">
                    <label for="reg_phone">Phone (Optional)</label>
                    <input type="tel" id="reg_phone" name="reg_phone">
                </div>

                <div class="form-group">
                    <label for="reg_password">Password</label>
                    <input type="password" id="reg_password" name="reg_password" required>
                </div>

                <button type="submit" name="register" class="btn">Register</button>
            </form>
        </div>

        <div class="back-link">
            <a href="flower.php">← Back to Home</a>
        </div>

        <div style="margin-top: 20px; padding: 15px; background: #e7d7e1; border-radius: 8px; border: 1px solid #76a863; font-size: 0.9em; color: #2c2727;">
            <strong>Demo Accounts:</strong><br>
            Email: maham.rahman@gmail.com | Password: password<br>
            Email: mahin@gmail.com | Password: M123
        </div>
    </div>
</body>
</html>
