<?php 
include 'db.php';

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    if(!empty($email) && !empty($password)){
        $result = $conn->query("SELECT * FROM users WHERE email='$email'");
        if($result && $result->num_rows > 0){
            $user = $result->fetch_assoc();
            if(password_verify($password, $user['password'])){
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['user_name'] = $user['name'];
                header("Location: cart.php");
                exit();
            } else {
                $error = "Wrong password!";
            }
        } else {
            $error = "User not found!";
        }
    } else {
        $error = "Please fill in all fields!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - SweetBite</title>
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
            <a href="index.php">Login</a>
            <a href="register.php">Register</a>
        </div>
    </div>

    <div class="form-container">
        <h2>Login</h2>
        <?php if(!empty($error)): ?>
            <p style='color:red;'><?php echo $error; ?></p>
        <?php endif; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="button">Login</button>
        </form>
        <p>Don't have an account? <a href="register.php">Register here</a></p>
    </div>
</body>
</html>