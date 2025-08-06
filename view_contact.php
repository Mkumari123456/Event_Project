<?php
require_once('inc/db_config.php');
require_once('inc/essential.php');
adminLogin();

// Fetch users from the database
$query = "SELECT * FROM user_contact";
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
  <title>Contact View</title>
  <?php require('inc/link.php'); ?>
</head>
<body>
  <?php require('inc/header.php'); ?>

  <div class="col-lg-10 ms-auto p-4 overflow-hidden">
    <h2 class="mb-4">Contact Messages</h2>
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle text-center">
        <thead class="table-dark">
          <tr>
            <th>Sr No</th>
            <th>Name</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
          <tr>
            <td><?= htmlspecialchars($row['sr_no']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['subject']) ?></td>
            <td><?= htmlspecialchars($row['message']) ?></td>
            <td><?= htmlspecialchars($row['date']) ?></td>
            <td class="d-flex align-items-center justify-content-around">
              <a href="user_register_edit.php?sr_no=<?= urlencode($row['sr_no']) ?>" class="btn btn-dark btn-sm shadow-none">
                <i class="bi bi-pencil-square"></i> Edit
              </a>
              <a href="delete_contact.php?sr_no=<?= urlencode($row['sr_no']) ?>" 
                 onclick="return confirm('Are you sure you want to delete this entry?');"
                 class="btn btn-danger btn-sm shadow-none">
                <i class="bi bi-trash"></i> Delete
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
