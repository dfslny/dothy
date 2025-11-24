<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost","root","","brgy_system");

$user = $_SESSION['username'];
$result = $conn->query("SELECT * FROM clearance_requests WHERE username='$user'");
?>

<html>
<head>
<title>My Requests</title>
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
  <h2>My Clearance Requests</h2>

  <table>
    <tr>
      <th>ID</th>
      <th>Full Name</th>
      <th>Purpose</th>
      <th>Status</th>
      <th>Method</th>
      <th>Action</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['fullname']; ?></td>
            <td><?= $row['purpose']; ?></td>
            <td><?= $row['status']; ?></td>
            <td><?= $row['method']; ?></td>

            <td>
                <?php 
                // ✅ If approved but no method selected yet
                if($row['status'] == "Approved" && $row['method'] == "Not Selected"){ ?>
                    
                    <form action="select_method.php" method="POST">
                        <input type="hidden" name="id" value="<?= $row['id']; ?>">
                        <select name="method">
                            <option value="Pick-up">Pick-up</option>
                            <option value="Delivery">Delivery</option>
                        </select>
                        <button type="submit">Submit</button>
                    </form>

                <?php 
                }
                // ✅ If delivery and not yet confirmed received
                else if($row['status'] == "Approved" && $row['method'] == "Delivery" && $row['delivery_received'] == "No"){ ?>
                    
                    <form action="mark_received.php" method="POST">
                        <input type="hidden" name="id" value="<?= $row['id']; ?>">
                        <button type="submit">✅ Received Delivery</button>
                    </form>

                <?php 
                }
                // ✅ Already confirmed
                else if($row['delivery_received'] == "Yes"){
                    echo "✔ Delivery Confirmed";
                }
                else {
                    echo "-";
                }
                ?>
            </td>
        </tr>
    <?php endwhile; ?>
  </table>

</div>
</body>
</html>
