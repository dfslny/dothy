<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

$conn = new mysqli("localhost","root","","brgy_system");

if(!isset($_GET['id'])){
    echo "No resident selected!";
    exit;
}

$id = intval($_GET['id']);
$resident = $conn->query("SELECT * FROM residents WHERE id='$id'")->fetch_assoc();
if(!$resident){
    echo "Resident not found!";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Resident Profile</title>
<link rel="stylesheet" href="style.css">
<style>
body { font-family: Arial, sans-serif; background: #f9f9f9; margin:0; }
.sidebar { width: 20%; float:left; background:#333; color:white; height:100vh; padding:20px; box-sizing:border-box;}
.sidebar a { display:block; color:white; padding:10px; text-decoration:none; margin-top:5px; }
.sidebar a:hover { background:#575757; }
.content { margin-left:22%; padding:20px; background:#fff; min-height:100vh; color:black; border-left:1px solid #ccc;}
.profile-box { background:#fff; padding:20px; border-radius:10px; margin-bottom:20px; box-shadow:0 2px 5px rgba(0,0,0,0.1);}
button { padding:8px 15px; border:none; border-radius:5px; cursor:pointer;}
.btn-edit { background:#4CAF50; color:white; }
.btn-delete { background:#f44336; color:white; }
</style>
</head>
<body>

<div class="sidebar">
  <h2>Residents</h2>
  <?php
  $residents = $conn->query("SELECT id, name FROM residents ORDER BY name ASC");
  while($r = $residents->fetch_assoc()):
      $active = ($r['id'] == $id) ? "style='background:#575757;'" : "";
  ?>
    <a href="resident_profile.php?id=<?= $r['id']; ?>" <?= $active; ?>><?= htmlspecialchars($r['name']); ?></a>
  <?php endwhile; ?>
</div>

<div class="content">
  <div class="profile-box">
    <h2><?= htmlspecialchars($resident['name']); ?>'s Profile</h2>
    <p><strong>Age:</strong> <?= $resident['age']; ?></p>
    <p><strong>Gender:</strong> <?= $resident['gender']; ?></p>
    <p><strong>Address:</strong> <?= htmlspecialchars($resident['address']); ?></p>
    <p><strong>Contact:</strong> <?= htmlspecialchars($resident['contact']); ?></p>

    <a href="edit_resident.php?id=<?= $resident['id']; ?>"><button class="btn-edit">Edit</button></a>
    <a href="delete_resident.php?id=<?= $resident['id']; ?>" onclick="return confirm('Are you sure?')"><button class="btn-delete">Delete</button></a>
  </div>
</div>

</body>
</html>
