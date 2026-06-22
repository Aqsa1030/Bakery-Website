<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>About Us - SweetBite</title>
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
        <div class="about-card">
            <h2>About SweetBite</h2>
            <div style="display:flex; gap:20px; flex-wrap:wrap; align-items:flex-start;">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTaZRMdq_FljjaE_xLIyrVkwlcF6kgDNi2R0Q&s" alt="SweetBite Bakery" width="300" height="200" style="border-radius:10px;">
                <p>
                    Welcome to <strong>SweetBite Bakery</strong> — where every bite brings happiness!<br><br>
                    We specialize in freshly baked cakes, pastries, and breads made with love and care. 
                    Our bakers use the finest ingredients to make sure each product tastes as good as it looks.
                    Visit us to enjoy our sweet creations or order online for a delightful experience!
                </p>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>