<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>SweetBite - Home</title>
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
        <h2>Welcome to SweetBite Bakery</h2>
        <p>Fresh baked goods made with love</p>
        <a href="products.php" class="button">Shop Now</a>

        <h3>Featured Products</h3>
        <div class="products">
            <?php
            $result = $conn->query("SELECT * FROM products LIMIT 3");
            if ($result) {
                while($product = $result->fetch_assoc()):
                    $image_path = "images/products/" . $product['image'];
                    $has_image = $product['image'] && file_exists($image_path);
            ?>
            <div class="product">
                <?php if($has_image): ?>
                    <img src="<?php echo $image_path; ?>" alt="<?php echo $product['name']; ?>" class="product-img">
                <?php else: ?>
                    <div class="no-image">No Image</div>
                <?php endif; ?>
                <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                <p>Rs <?php echo number_format($product['price']); ?></p>
                <p><?php echo htmlspecialchars($product['category']); ?></p>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="cart.php?product_id=<?php echo $product['product_id']; ?>" class="button">Add to Cart</a>
                <?php else: ?>
                    <a href="index.php" class="button">Login to Buy</a>
                <?php endif; ?>
            </div>
            <?php
                endwhile;
            }
            ?>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>