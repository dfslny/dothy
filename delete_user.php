<?php
$conn = new mysqli("localhost","root","","brgy_system");

$id = $_GET['id'];

// Do not allow deleting admin account
$conn->query("DELETE FROM users WHERE id='$id' AND role='user'");

header("Location: admin_dashboard.php");
exit;
?>
