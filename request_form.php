<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "brgy_system");

if(isset($_POST['submit'])){
    $username = $_SESSION['username'];
    $fullname = $_POST['fullname'];
    $address = $_POST['address'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $purpose = $_POST['purpose'];

    $conn->query("INSERT INTO clearance_requests(username, fullname, address, gender, age, purpose)
                  VALUES('$username', '$fullname', '$address', '$gender', '$age', '$purpose')");

    echo "<script>alert('Request submitted successfully!'); window.location='dashboard.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Request Clearance</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
    <h2>BRGY SYSTEM</h2>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="request_form.php">📝 Request Clearance</a>
	<a href="my_requests.php">📄 My Requests</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<div class="content">
    <h2>Clearance Request Form</h2>

    <div class="form-box">
        <form method="post">
            <input type="text" name="fullname" placeholder="Full Name" required>
            <input type="text" name="address" placeholder="Address" required>
            <select name="gender" required>
                <option disabled selected>Gender</option>
                <option>Male</option>
                <option>Female</option>
            </select>
            <input type="number" name="age" placeholder="Age" required>
            <input type="text" name="purpose" placeholder="Purpose" required>

            <button type="submit" name="submit">Submit Request</button>
        </form>
    </div>

</div>
</body>
</html>
