<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact Us - SweetBite</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <h1>SweetBite Bakery</h1>
        <div class="nav">
            <a href="home.php">Home</a>
            <a href="aboutus.php">About Us</a>
            <a href="contactus.php">Contact Us</a>
            <a href="products.php">Products</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="cart.php">Cart</a>
                <a href="orders.php">Orders</a>
                <a href="logout.php">Logout (<?php echo $_SESSION['user_name']; ?>)</a>
            <?php else: ?>
                <a href="index.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="container">
        <div class="contact-card">
            <h2>Contact Us</h2>
            <p>If you have questions or want to place a custom order, reach out to us:</p>
            <p><strong>Email:</strong> info@sweetbite.example</p>
            <p><strong>Phone:</strong> +92 300 0000000</p>

            <h3>Send a message</h3>
            
            <?php
            $success = '';
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $n = $conn->real_escape_string($_POST['name']);
                $e = $conn->real_escape_string($_POST['email']);
                $m = $conn->real_escape_string($_POST['message']);
                $entry = $n . " | " . $e . " | " . $m . "\n";
                file_put_contents(__DIR__ . '/contact_messages.txt', $entry, FILE_APPEND | LOCK_EX);
                $success = "Message sent. Thank you!";
            }
            ?>
            
            <?php if(!empty($success)): ?>
                <p style='color:green;'><?php echo $success; ?></p>
            <?php endif; ?>
            
            <form method="POST">
                <input type="text" name="name" placeholder="Your name" required style="width:100%;margin:5px 0;">
                <input type="email" name="email" placeholder="Your email" required style="width:100%;margin:5px 0;">
                <textarea name="message" placeholder="Your message" required style="width:100%;height:120px;margin:5px 0;"></textarea>
                <button type="submit" class="button">Send</button>
            </form>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>