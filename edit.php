<?php
include('inc/db_config.php');
// Fetch all menu items
$query = "SELECT * FROM contact_details";
$result = $con->query($query);


// Fetch the product details to edit
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM contact_details WHERE id = $id";
    $result = $con->query($query);
    $contact_details = $result->fetch_assoc();
}

// Update the product details
if (isset($_POST['update'])) {
    $address = $_POST['address'];
    $gmap = $_POST['gmap'];
    $pn1 = $_POST['pn1'];
    $pn2 = $_POST['pn2'];
    $email = $_POST['email'];
    $tw = $_POST['tw'];
    $fb = $_POST['fb'];
    $insta = $_POST['insta'];
    $iframe = $_POST['iframe'];

    

    // Update query
    $update_query = "UPDATE contact_details SET sr_no='$sr_no', address='$address', gmap='$gmap',
     pn1='$pn1',pn2='$pn2',email='$email',tw='$tw',fb='$fb',insta='$insta',iframe='$iframe' WHERE id=$id";

    if ($con->query($update_query) === TRUE) {
        header("Location: dashboard.php?message=updated");
        exit();
    } else {
        echo "Error updating record: " . $con->error;
    }
}

$con->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit contact_details</title>
    <?php require('inc/link.php'); ?>
</head>

<body>
    <?php require('inc/header.php'); ?>
    <div class="col-lg-10 ms-auto p-4 overflow-hidden">
    <h2>Edit Contact Details</h2>
    <form action="edit.php?id=<?= $contact_details['id']; ?>" method="post" enctype="multipart/form-data">
        <div class="form-group mb-3">
            <label for="address">Address</label>
            <input type="text" class="form-control" id="address" name="address" value="<?= $contact_details['address']; ?>" required>
        </div>

        <div class="form-group mb-3">
            <label for="gmap">Google Map Link</label>
            <textarea class="form-control" id="gmap" name="gmap" required><?= $contact_details['gmap']; ?></textarea>
        </div>

        <div class="form-group mb-3">
            <label for="phone">Phone 1</label>
            <input type="number" class="form-control" id="pn1" name="pn1" value="<?= $contact_details['pn1']; ?>" required>
        </div>

        <div class="form-group mb-3">
            <label for="pn2">Phone 2</label>
            <input type="number" class="form-control" id="pn2" name="pn2" value="<?= $contact_details['pn2']; ?>" required>
        </div>

        <div class="form-group mb-3">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= $contact_details['email']; ?>" required>
        </div>

        <div class="form-group mb-3">
            <label for="tw">Twitter</label>
            <input type="text" class="form-control" id="tw" name="tw" value="<?= $contact_details['tw']; ?>" required>
        </div>

        <div class="form-group mb-3">
            <label for="fb">Facebook</label>
            <input type="text" class="form-control" id="fb" name="fb" value="<?= $contact_details['fb']; ?>" required>
        </div>

        <div class="form-group mb-3">
            <label for="insta">Instagram</label>
            <input type="text" class="form-control" id="insta" name="insta" value="<?= $contact_details['insta']; ?>" required>
        </div>

        <div class="form-group mb-4">
            <label for="iframe">Google Map iFrame</label>
            <input type="text" class="form-control" id="iframe" name="iframe" value="<?= $contact_details['iframe']; ?>" required>
        </div>

        <button type="submit" name="update" class="btn btn-primary">Update Contact Details</button>
    </form>
</div>

    <!-- Bootstrap JS -->

   <!--  update contact detaile edit end -->




</body>

</html>
