<?php 
include 'db.php';

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    if(!empty($name) && !empty($email) && !empty($password)){
        if(strlen($password) >= 6){
            $check = $conn->query("SELECT * FROM users WHERE email='$email'");
            if($check && $check->num_rows > 0){
                $error = "Email already registered!";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                if($conn->query("INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hashed_password')")){
                    header("Location: index.php");
                    exit();
                } else {
                    $error = "Registration failed!";
                }
            }
        } else {
            $error = "Password must be at least 6 characters long!";
        }
    } else {
        $error = "Please fill in all fields!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - SweetBite</title>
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
        <h2>Register</h2>
        <?php if(!empty($error)): ?>
            <p style='color:red;'><?php echo $error; ?></p>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required minlength="6">
            <button type="submit" class="button">Register</button>
        </form>
        <p>Already have an account? <a href="index.php">Login here</a></p>
    </div>
</body>
</html>