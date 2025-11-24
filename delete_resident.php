<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "brgy_system");
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $conn->query("DELETE FROM residents WHERE id='$id'");
    echo "<script>alert('Resident deleted successfully!'); window.location='admin_dashboard.php';</script>";
}
?>
