<?php
include('inc/db_config.php');
include('inc/essential.php');
adminLogin();

// Fetch users from the database
$query = "SELECT * FROM registration";
$result = $con->query($query);

// Optional: Error handling for DB query
if (!$result) {
    die("Database query failed: " . $con->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Registration</title>
  <?php require('inc/link.php'); ?>
</head>
<body>
  <?php require('inc/header.php'); ?>

  <div class="col-lg-10 ms-auto p-4 overflow-hidden">
    <h2 class="mb-4">Registered Users</h2>
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle text-center">
        <thead class="table-dark">
          <tr>
            <th>sr_no</th>
            <th>Picture</th>
            <th>Name</th>
            <th>DOB</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Pincode</th>
            <th>Email</th>
             <th>password</th>
             <th>date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
          <tr>
            <td><?= htmlspecialchars($row['sr_no']) ?></td>
            <td>
              <img src="../picture/<?= htmlspecialchars($row['picture']) ?>" width="50" height="50" alt="User Picture">
            </td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['dob']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars($row['address']) ?></td>
            <td><?= htmlspecialchars($row['pincode']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['password']) ?></td>
            <td><?= htmlspecialchars($row['date']) ?></td>
            <td class="d-flex align-items-center justify-content-between ">
                <a href="user_register_edit.php" class="btn btn-dark shadow-none">
                  <i class="bi bi-pencil-square"></i> Edit
                </a>
                <a href="#" class="btn btn-dark shadow-none">
                  <i class="bi bi-pencil-square"></i> delete
                </a>
            </td>
          </tr>
        <?php } ?>
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>




