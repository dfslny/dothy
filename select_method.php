<?php
$conn = new mysqli("localhost","root","","brgy_system");

$id = $_POST['id'];
$method = $_POST['method'];

$conn->query("UPDATE clearance_requests SET method='$method' WHERE id='$id'");
header("Location: my_requests.php");
exit;
?>
