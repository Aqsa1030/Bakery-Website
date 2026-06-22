<?php 
include 'db.php'; 
if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_GET['product_id'])){
    $product_id = $conn->real_escape_string($_GET['product_id']);

    $check = $conn->query("SELECT * FROM cart WHERE user_id='$user_id' AND product_id='$product_id'");
    if($check->num_rows > 0){
        $conn->query("UPDATE cart SET quantity = quantity + 1 WHERE user_id='$user_id' AND product_id='$product_id'");
    } else {
        $conn->query("INSERT INTO cart (user_id, product_id, quantity) VALUES ('$user_id', '$product_id', 1)");
    }
    header("Location: cart.php");
    exit();
}

if(isset($_GET['remove'])){
    $cart_id = $conn->real_escape_string($_GET['remove']);
    $conn->query("DELETE FROM cart WHERE cart_id='$cart_id' AND user_id='$user_id'");
    header("Location: cart.php");
    exit();
}

$result = $conn->query("SELECT c.*, p.name, p.price, p.image FROM cart c JOIN products p ON c.product_id=p.product_id WHERE c.user_id='$user_id'");
$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cart - SweetBite</title>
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
        <h2>Shopping Cart</h2>

        <?php if($result->num_rows > 0): ?>
            <table>
                <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Total</th><th>Action</th></tr>
                <?php while($item = $result->fetch_assoc()): 
                    $item_total = $item['price'] * $item['quantity'];
                    $total += $item_total;
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td>Rs <?php echo number_format($item['price']); ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td>Rs <?php echo number_format($item_total); ?></td>
                    <td><a href="cart.php?remove=<?php echo $item['cart_id']; ?>">Remove</a></td>
                </tr>
                <?php endwhile; ?>
                <tr><td colspan="3"><strong>Total</strong></td><td><strong>Rs <?php echo number_format($total); ?></strong></td><td></td></tr>
            </table>
            <form method="POST" action="orders.php">
                <input type="hidden" name="total" value="<?php echo $total; ?>">
                <button type="submit" class="button">Checkout</button>
            </form>
        <?php else: ?>
            <p>Cart is empty. <a href="products.php">Add products</a></p>
        <?php endif; ?>
    </div>
</body>
</html>
<?php $conn->close(); ?>