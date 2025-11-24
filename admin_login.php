<?php
session_start();
$conn = new mysqli("localhost","root","","brgy_system");

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    // ✅ Use admin_accounts table (NOT users)
    $result = $conn->query("SELECT * FROM admin_accounts WHERE username='$username'");
    $row = $result->fetch_assoc();

    // If you used password_hash() when registering admin
    if($row && password_verify($password, $row['password'])){
        $_SESSION['admin'] = $row['username'];  // store admin username
        $_SESSION['username'] = $row['username']; // optional
        header("Location: admin_dashboard.php");
        exit;
    } 
    // If passwords are plain text (no hashing)
    elseif($row && $password == $row['password']) {
        $_SESSION['admin'] = $row['username'];
        $_SESSION['username'] = $row['username'];
        header("Location: admin_dashboard.php");
        exit;
    } 
    else {
        echo "<script>alert('Invalid admin login'); window.location='admin_login.php';</script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-box">
  <h2>Admin Login</h2>
  <form method="post">
    <input type="text" name="username" placeholder="Admin username" required>
    <input type="password" name="password" placeholder="Admin password" required>
    <button type="submit" name="login">Login</button>
    <p>Not registered? <a href="admin_register.php">Register here</a></p>
  </form>
</div>

</body>
</html>
