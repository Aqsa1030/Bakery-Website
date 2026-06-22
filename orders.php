<?php include 'db.php'; 
if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Orders - SweetBite</title>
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
        <h2>Your Orders</h2>

        <?php
        if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['total'])){
            $user_id = $_SESSION['user_id'];
            $total = $conn->real_escape_string($_POST['total']);
            $conn->query("INSERT INTO orders (user_id, total_amount) VALUES ('$user_id', '$total')");
            $conn->query("DELETE FROM cart WHERE user_id='$user_id'");
            header("Location: orders.php");
            exit();
        }

        $user_id = $_SESSION['user_id'];
        $result = $conn->query("SELECT * FROM orders WHERE user_id='$user_id' ORDER BY order_id DESC");
        ?>

        <?php if($result && $result->num_rows > 0): ?>
            <table>
                <tr><th>Order ID</th><th>Total Amount</th><th>Date</th></tr>
                <?php while($order = $result->fetch_assoc()): ?>
                <tr>
                    <td>#<?php echo $order['order_id']; ?></td>
                    <td>Rs <?php echo number_format($order['total_amount']); ?></td>
                    <td><?php echo date('M j, Y', strtotime($order['order_date'])); ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p>No orders yet. <a href="products.php">Start shopping</a></p>
        <?php endif; ?>
    </div>
</body>
</html>
<?php $conn->close(); ?>