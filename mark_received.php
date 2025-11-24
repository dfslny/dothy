<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "brgy_system");

$id = $_POST['id'];

// Update as received
$conn->query("UPDATE clearance_requests SET delivery_received='Yes' WHERE id='$id'");

header("Location: my_requests.php");
exit;
?>
