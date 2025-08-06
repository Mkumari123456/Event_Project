<?php
include('inc/db_config.php');
// Fetch all menu items
$query = "SELECT * FROM contact_details ";
$result = $con->query($query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Contact form</title>
    <!-- Optional: You can add Bootstrap for table styling -->
   <?php require('inc/link.php');?>
</head>
<body class="bg-light">
    <?php require('inc/header.php');?> 
    <main class="container my-5">
        <h2 class="">Contact Form</h2>
        <!-- Table to Display Menu Items -->
        <div class="co-lg-10 ms-auto table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="co-lg-10 ms-auto table-dark">
        <tr>
            <th>Sno.</th>
            <th>Address</th>
            <th>Google Map</th>
            <th>Phone 1</th>
            <th>Phone 2</th>
            <th>Email</th>
            <th>Twitter</th>
            <th>Facebook</th>
            <th>Instagram</th>
            <th>iFrame</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php
if ($result->num_rows > 0) {
    $count = 1;
    while ($row = $result->fetch_assoc()) {
        ?>
        <tr>
            <td><?= $count++; ?></td>
            <td><?= $row['address']; ?></td>
            <td><a href="<?= $row['gmap']; ?>" target="_blank">View Map</a></td>
            <td><?= $row['pn1']; ?></td>
            <td><?= $row['pn2']; ?></td>
            <td><?= $row['email']; ?></td>
            <td><a href="<?= $row['tw']; ?>" target="_blank"><?= $row['tw']; ?></a></td>
            <td><a href="<?= $row['fb']; ?>" target="_blank"><?= $row['fb']; ?></a></td>
            <td><a href="<?= $row['insta']; ?>" target="_blank"><?= $row['insta']; ?></a></td>
            <td>
                <iframe src="<?= $row['iframe']; ?>" width="200" height="100" loading="lazy"></iframe>
            </td>
            <td>
                <a href="admin_contact_settings.php" class="btn btn-primary btn-sm">Edit</a>
            </td>
        </tr>
        <?php
    }
} else {
    echo "<tr><td colspan='11' class='text-center'>No data found</td></tr>";
}
?>

    </tbody>
</table>

    </main>

    
    
</body>
</html>






