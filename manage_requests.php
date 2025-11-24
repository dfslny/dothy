
<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

$conn = new mysqli("localhost","root","","brgy_system");

if(isset($_GET['approve'])){
    $id = $_GET['approve'];
    $conn->query("UPDATE clearance_requests SET status='Approved' WHERE id=$id");
    echo "<script>alert('Request Approved'); window.location='manage_requests.php';</script>";
}

if(isset($_GET['reject'])){
    $id = $_GET['reject'];
    $conn->query("UPDATE clearance_requests SET status='Rejected' WHERE id=$id");
    echo "<script>alert('Request Rejected'); window.location='manage_requests.php';</script>";
}

$result = $conn->query("SELECT * FROM clearance_requests");
?>
<html>
<head>
<title>Manage Requests</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
    <h2>ADMIN PANEL</h2>
    <a href="admin_dashboard.php">🏠 Dashboard</a>
    <a href="manage_requests.php">📋 Manage Requests</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<div class="content">
    <h2>Clearance Requests</h2>

    <div class="table-box">
        <table>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Full Name</th>
                <th>Purpose</th>
                <th>Gender</th>
                <th>Age</th>
                <th>Status</th>
                <th>Action</th>
				<th>Method</th>
				<th>Delivery Status</th>

            </tr>

            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['username']; ?></td>
                <td><?= $row['fullname']; ?></td>
                <td><?= $row['purpose']; ?></td>
                <td><?= $row['gender']; ?></td>
                <td><?= $row['age']; ?></td>
                <td><?= $row['status']; ?></td>
				<td><?= $row['method']; ?></td>
				<td><?= $row['delivery_received']; ?></td>

				
                <td>
                    <?php if($row['status'] == 'Pending'): ?>
                        <a href="manage_requests.php?approve=<?= $row['id']; ?>" class="btn-green">Approve</a>
                        <a href="manage_requests.php?reject=<?= $row['id']; ?>" class="btn-red">Reject</a>
                    <?php else: ?>
                        <span style="color:gray;">Done</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>

        </table>
    </div>
</div>
</body>
</html>
