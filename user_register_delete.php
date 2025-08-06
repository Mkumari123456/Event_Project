<?php
include('inc/db_config.php');
include('inc/essential.php');
adminLogin();



if (isset($_GET['id'])) {
    $id = (int) $_GET['id']; // cast to integer for safety

    $query = "DELETE FROM registration WHERE id = $id";

    if ($conn->query($query) === TRUE) {
        echo "<script>alert('User deleted successfully.'); window.location.href='dashboard.php';</script>";
    } else {
        echo "Delete failed: " . $con->error;
    }

    $con->close();
} else {
    echo "Invalid request.";
}
?>

