<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "brgy_system");

$result = $conn->query("SELECT * FROM clearance_requests ORDER BY id DESC LIMIT 10");

// COUNT TOTAL USERS
$total_users = $conn->query("SELECT COUNT(id) AS total FROM users");
$total_users = $total_users->fetch_assoc()['total'];

?>
<html>
<head>
<title>User Dashboard</title>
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
  <h2>Welcome <?= $_SESSION['username'] ?></h2>

  <div class="stats">
  <div class="box">👨 Users: <?= $total_users ?></div>
</div>


  <div class="table-box">
    <h3>Recent Barangay Clearance Requests</h3>
    <table>
      <tr>
        <th>Name</th>
        <th>Purpose</th>
        <th>Status</th>
      </tr>

      <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['fullname']; ?></td>
          <td><?= $row['purpose']; ?></td>
          <td>
            <?php if($row['status'] == 'Pending'){ ?>
                <span style="color:yellow;"><?= $row['status']; ?></span>
            <?php } elseif($row['status'] == 'Approved'){ ?>
                <span style="color:lightgreen;"><?= $row['status']; ?></span>
            <?php } else { ?>
                <span style="color:red;"><?= $row['status']; ?></span>
            <?php } ?>
          </td>
        </tr>
      <?php endwhile; ?>

    </table>
  </div>
</div>

</body>
</html>
