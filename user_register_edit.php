<?php
include('inc/db_config.php');
include('inc/essential.php');
adminLogin();

// Fetch user data
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $result = $con->query("SELECT * FROM registration WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
    } else {
        die("User not found.");
    }
}

// Handle update form submission
if (isset($_POST['update'])) {
    $id = (int) $_POST['id'];
    $name = $con->real_escape_string($_POST['name']);
    $dob = $con->real_escape_string($_POST['dob']);
    $phone = $con->real_escape_string($_POST['phone']);
    $address = $con->real_escape_string($_POST['address']);
    $pincode = $con->real_escape_string($_POST['pincode']);
    $email = $con->real_escape_string($_POST['email']);
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;

    // Image Handling
    if (!empty($_FILES['picture']['name'])) {
        $picture = basename($_FILES['../picture']['name']);
        move_uploaded_file($_FILES['../picture']['tmp_name'], "picture/" . $picture);
    } else {
        $picture = $user['picture'];
    }

    // Build update query
    if ($password) {
        $query = "UPDATE registration SET 
                    name='$name', dob='$dob', phone='$phone', picture='$picture',
                    address='$address', pincode='$pincode', email='$email', password='$password'
                  WHERE id=$id";
    } else {
        $query = "UPDATE registration SET 
                    name='$name', dob='$dob', phone='$phone', picture='$picture',
                    address='$address', pincode='$pincode', email='$email'
                  WHERE id=$id";
    }

    if ($con->query($query) === TRUE) {
        header("Location: dashboard.php");
        exit;
    } else {
        echo "Update failed: " . $con->error;
    }
}
?>


<!DOCTYPE html>
<html>
<head>
  <title>Edit User</title>
   <?php require('inc/link.php'); ?>
</head>
<body>
    <?php require('inc/header.php'); ?>
<div class="col-lg-10 ms-auto p-4 overflow-hidden">
  <h2>Edit User</h2>
  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $user['id'] ?>">
    
    <div class="mb-3">
      <label>Name</label>
      <input type="text" name="name" class="form-control" value="<?= $user['name'] ?>" required>
    </div>
    
    <div class="mb-3">
      <label>Date of Birth</label>
      <input type="date" name="dob" class="form-control" value="<?= $user['dob'] ?>" required>
    </div>

    <div class="mb-3">
      <label>Phone</label>
      <input type="text" name="phone" class="form-control" value="<?= $user['phone'] ?>" required>
    </div>

    <div class="mb-3">
      <label>Current Picture</label><br>
      <img src="uploads/<?= $user['picture'] ?>" width="100"><br>
      <label>Change Picture</label>
      <input type="file" name="picture" class="form-control">
    </div>

    <div class="mb-3">
      <label>Address</label>
      <textarea name="address" class="form-control" required><?= $user['address'] ?></textarea>
    </div>

    <div class="mb-3">
      <label>Pincode</label>
      <input type="text" name="pincode" class="form-control" value="<?= $user['pincode'] ?>" required>
    </div>

    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" class="form-control" value="<?= $user['email'] ?>" required>
    </div>

    <div class="mb-3">
      <label>New Password (leave blank to keep current)</label>
      <input type="password" name="password" class="form-control">
    </div>

    <button type="submit" name="update" class="btn btn-primary">Update</button>
    <a href="dashboard.php" class="btn btn-secondary">Back</a>
  </form>
</div>
</body>
</html>
