<?php
$conn = new mysqli("localhost","root","","brgy_system");

if(isset($_POST['register'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    // Check if passwords match
    if($password !== $confirm){
        echo "<script>alert('Passwords do not match!');</script>";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        // Check if username already exists
        $check = $conn->query("SELECT * FROM users WHERE username='$username'");
        if($check->num_rows > 0){
            echo "<script>alert('Username already exists!');</script>";
        } else {
            $conn->query("INSERT INTO users(username,password,role) VALUES('$username','$hashed','user')");
            echo "<script>alert('Registration Successful!'); window.location='login.php';</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-box">
  <h2>Register</h2>
  <form method="post">
    <input type="text" name="username" placeholder="Enter username" required>
    <input type="password" name="password" placeholder="Enter password" required>
    <input type="password" name="confirm" placeholder="Confirm password" required>
    <button type="submit" name="register">Register</button>
    <p>Already have an account? <a href="login.php">Login</a></p>
  </form>
</div>

</body>
</html>
