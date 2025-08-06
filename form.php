<?php
require_once('inc/db_config.php');
require_once('inc/essential.php');
adminLogin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form</title>
    <?php require('inc/link.php'); ?>
</head>
<body class="bg-secondary">
    <?php require('inc/header.php'); ?>

    <div class="table table-bordered table-hover align-middle text-center">
        <h1 class="mb-4">form</h1>
    </div>
    <div class="a2">
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <label>First Name</label>
            <input type="text" class="input">
        </div>
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <label>Last Name</label>
            <input type="text" class="input">
        </div>
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <label>Password</label>
            <input type="password" class="input">
        </div>
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <label>Conform Password</label>
            <input type="password" class="input">
        </div>
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <label>Gender</label>
            <select>
                <option>Select</option>
                <option>Male</option>
                <option>Female</option>
            </select>
        </div>
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <label>Email</label>
            <input type="email" class="input">
        </div>
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <label>Phone no.</label>
            <input type="text" class="input">
        </div>
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <label>Address</label>
            <textarea></textarea>
        </div>
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <label class="check">
                <input type="checkbox">
                <span class="checkmarks"></span>
            </label>
            <p>Agree the term and condition</p> 
        </div>
         <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <input type="sumbit" value="register" class="btn">
        </div>


    </div>

    
</body>
</html>