<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

// DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "brgy_system");
if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}

// ADD NEW RESIDENT
if(isset($_POST['add_resident'])){
    $name = $conn->real_escape_string($_POST['name']);
    $address = $conn->real_escape_string($_POST['address']);
    $contact = $conn->real_escape_string($_POST['contact']);
    $age = $conn->real_escape_string($_POST['age']);
    $gender = $conn->real_escape_string($_POST['gender']);

    if(!empty($name) && !empty($address)){
        $conn->query("INSERT INTO residents (name, address, contact, age, gender) 
                      VALUES ('$name', '$address', '$contact', '$age', '$gender')");
        echo "<script>alert('Resident added successfully!'); window.location='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Please fill out all required fields.');</script>";
    }
}

// EDIT RESIDENT
if(isset($_POST['update_resident'])){
    $id = intval($_POST['id']);
    $name = $conn->real_escape_string($_POST['name']);
    $address = $conn->real_escape_string($_POST['address']);
    $contact = $conn->real_escape_string($_POST['contact']);
    $age = intval($_POST['age']);
    $gender = $conn->real_escape_string($_POST['gender']);

    $conn->query("UPDATE residents SET name='$name', address='$address', contact='$contact', age='$age', gender='$gender' WHERE id='$id'");
    echo "<script>alert('Resident updated successfully!'); window.location='admin_dashboard.php?resident_id=$id';</script>";
}

// FETCH TOTAL USERS
$total_users = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];

// PENDING REQUESTS
$pending = $conn->query("SELECT COUNT(*) AS p FROM clearance_requests WHERE status='Pending'")->fetch_assoc()['p'];

// APPROVED REQUESTS
$approved = $conn->query("SELECT COUNT(*) AS a FROM clearance_requests WHERE status='Approved'")->fetch_assoc()['a'];

// FETCH ALL USERS
$users = $conn->query("SELECT * FROM users");

// FETCH ALL RESIDENTS
$residents = $conn->query("SELECT * FROM residents ORDER BY id DESC");

// FETCH SELECTED RESIDENT FOR PROFILE/EDIT
$selected_resident = null;
if(isset($_GET['resident_id'])){
    $rid = intval($_GET['resident_id']);
    $selected_resident = $conn->query("SELECT * FROM residents WHERE id='$rid'")->fetch_assoc();
}
?>

<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css">
<style>
body {
    font-family: Arial, sans-serif;
    background: #f9f9f9;
    color: black;
    margin: 0;
}
.sidebar {
    float: left;
    width: 20%;
    background: #333;
    color: white;
    height: 100vh;
    padding: 20px;
    box-sizing: border-box;
}
.sidebar a {
    color: white;
    display: block;
    padding: 8px;
    text-decoration: none;
    margin-top: 10px;
}
.sidebar a:hover {
    background: #575757;
}
.content {
    margin-left: 22%;
    padding: 20px;
    color: black;
}
.stats .box {
    background: #fff;
    border: 1px solid #ddd;
    padding: 15px;
    border-radius: 10px;
    display: inline-block;
    margin-right: 10px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    color: black;
}
.form-box, .profile-box, .table-box {
    margin-top: 30px;
    background: #ffffff;
    padding: 20px;
    border-radius: 10px;
    border: 1px solid #ddd;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    color: black;
}
.form-box input, .form-box select, .form-box button,
.profile-box input, .profile-box select, .profile-box button {
    padding: 8px;
    margin: 5px 0;
    border-radius: 5px;
    border: 1px solid #ccc;
    font-size: 14px;
    color: black;
    width: 100%;
}
.form-box button, .profile-box button {
    background: #333;
    color: white;
    border: none;
    cursor: pointer;
}
.form-box button:hover, .profile-box button:hover {
    background: #575757;
}
table {
    border-collapse: collapse;
    width: 100%;
    color: black;
}
table, th, td {
    border: 1px solid #ccc;
    padding: 10px;
}
th {
    background: #f2f2f2;
}
td a {
    color: red;
    text-decoration: none;
}
td a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>

<div class="sidebar">
  <h2>ADMIN PANEL</h2>
  <a href="admin_dashboard.php">🏠 Dashboard</a>
  <a href="manage_requests.php">📋 Manage Requests</a>
  <a href="admin_logout.php">🚪 Admin Logout</a>
</div>

<div class="content">
  <h2>Welcome Admin <?= $_SESSION['username'] ?></h2>

  <div class="stats">
    <div class="box">📌 Total Users: <?= $total_users ?></div>
    <div class="box">📌 Requests Pending: <?= $pending ?></div>
    <div class="box">📌 Approved: <?= $approved ?></div>
  </div>

  <!-- Add Resident Form -->
  <div class="form-box">
    <h3>➕ Add New Resident</h3>
    <form method="POST">
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="text" name="address" placeholder="Address" required>
      <input type="text" name="contact" placeholder="Contact Number">
      <input type="number" name="age" placeholder="Age">
      <select name="gender">
        <option value="">Gender</option>
        <option>Male</option>
        <option>Female</option>
      </select>
      <button type="submit" name="add_resident">Add Resident</button>
    </form>
  </div>

  <!-- Resident Profile / Edit -->
  <?php if($selected_resident): ?>
  <div class="profile-box">
    <h3>📝 Edit Resident: <?= htmlspecialchars($selected_resident['name']); ?></h3>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $selected_resident['id']; ?>">
        <input type="text" name="name" placeholder="Full Name" value="<?= htmlspecialchars($selected_resident['name']); ?>" required>
        <input type="text" name="address" placeholder="Address" value="<?= htmlspecialchars($selected_resident['address']); ?>" required>
        <input type="text" name="contact" placeholder="Contact Number" value="<?= htmlspecialchars($selected_resident['contact']); ?>">
        <input type="number" name="age" placeholder="Age" value="<?= $selected_resident['age']; ?>">
        <select name="gender">
            <option value="">Gender</option>
            <option value="Male" <?= $selected_resident['gender']=='Male'?'selected':''; ?>>Male</option>
            <option value="Female" <?= $selected_resident['gender']=='Female'?'selected':''; ?>>Female</option>
        </select>
        <button type="submit" name="update_resident">Update Resident</button>
    </form>
  </div>
  <?php endif; ?>

  <!-- Resident List -->
  <div class="table-box">
    <h3>🏠 Resident List</h3>
    <table>
      <tr>
        <th>ID</th><th>Name</th><th>Address</th><th>Contact</th><th>Age</th><th>Gender</th><th>Action</th>
      </tr>
      <?php while($res = $residents->fetch_assoc()): ?>
      <tr>
        <td><?= $res['id']; ?></td>
        <td><a href="admin_dashboard.php?resident_id=<?= $res['id']; ?>"><?= htmlspecialchars($res['name']); ?></a></td>
        <td><?= $res['address']; ?></td>
        <td><?= $res['contact']; ?></td>
        <td><?= $res['age']; ?></td>
        <td><?= $res['gender']; ?></td>
        <td><a href="delete_resident.php?id=<?= $res['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>

  <!-- User Accounts -->
  <div class="table-box">
    <h3>👤 Manage User Accounts</h3>
    <table>
      <tr><th>ID</th><th>Username</th><th>Role</th><th>Action</th></tr>

      <?php while($row = $users->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id']; ?></td>
          <td><?= $row['username']; ?></td>
          <td><?= $row['role']; ?></td>
          <td>
            <?php if($row['role'] == 'admin'){ ?>
              -
            <?php } else { ?>
              <a href="delete_user.php?id=<?= $row['id']; ?>">Delete</a>
            <?php } ?>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>

</div>
</body>
</html>
