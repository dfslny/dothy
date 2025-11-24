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

// Handle form submission
if(isset($_POST['update'])){
    $name = $conn->real_escape_string($_POST['name']);
    $age = intval($_POST['age']);
    $gender = $conn->real_escape_string($_POST['gender']);
    $address = $conn->real_escape_string($_POST['address']);
    $contact = $conn->real_escape_string($_POST['contact']);

    $conn->query("UPDATE residents SET name='$name', age='$age', gender='$gender', address='$address', contact='$contact' WHERE id='$id'");
    echo "<script>alert('Resident updated successfully!'); window.location='resident_profile.php?id=$id';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Resident</title>
<link rel="stylesheet" href="style.css">
<style>
body { font-family: Arial,sans-serif; background:#f9f9f9; margin:0; }
.content { margin: 0 auto; padding:20px; max-width:500px; }
input, select, button { padding:8px; margin:5px 0; width:100%; border-radius:5px; border:1px solid #ccc; }
button { background:#4CAF50; color:white; border:none; cursor:pointer;}
button:hover { background:#45a049; }
</style>
</head>
<body>

<div class="content">
  <h2>Edit Resident</h2>
  <form method="POST">
    <input type="text" name="name" placeholder="Full Name" value="<?= htmlspecialchars($resident['name']); ?>" required>
    <input type="number" name="age" placeholder="Age" value="<?= $resident['age']; ?>" required>
    <select name="gender" required>
      <option value="">Select Gender</option>
      <option value="Male" <?= $resident['gender']=='Male'?'selected':''; ?>>Male</option>
      <option value="Female" <?= $resident['gender']=='Female'?'selected':''; ?>>Female</option>
    </select>
    <input type="text" name="address" placeholder="Address" value="<?= htmlspecialchars($resident['address']); ?>" required>
    <input type="text" name="contact" placeholder="Contact Number" value="<?= htmlspecialchars($resident['contact']); ?>">
    <button type="submit" name="update">Update Resident</button>
  </form>
</div>

</body>
</html>
