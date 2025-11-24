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
        $check = $conn->query("SELECT * FROM admin_accounts WHERE username='$username'");
        if($check->num_rows > 0){
            echo "<script>alert('Admin already exists!');</script>";
        } else {
            $conn->query("INSERT INTO admin_accounts(username,password) VALUES('$username','$hashed')");
            echo "<script>alert('Admin registered successfully!'); window.location='admin_login.php';</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Register</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-box">
  <h2>Create Admin Account</h2>
  <form method="post">
    <input type="text" name="username" placeholder="New Admin Username" required>
    <input type="password" name="password" placeholder="New Admin Password" required>
    <input type="password" name="confirm" placeholder="Confirm Admin Password" required>
    <button type="submit" name="register">Register</button>
  </form>
</div>

</body>
</html>
