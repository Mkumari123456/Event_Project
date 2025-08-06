<?php
   include('inc/db_config.php');
   include('inc/essential.php');
   adminLogin();
   
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Panel - settings</title>
   <?php require('inc/link.php'); ?>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f6f9;
    }

  </style>
 </head>
 <body class="bg-light">

  <?php require('inc/header.php'); ?>


    <!-- Top Navbar -->
    


    <div class="container-fluid" id="main-content">
      <div class="row">
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
          <h3 class='mb-4'>SETTINGS</h3>


          <!-- General settings-->
            <div class="card">
              <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                  <h5 class="card-title m-0">General Settings</h5>
                  <button type="button" class="btn btn-dark shadow-none" data-bs-toggle="modal" data-bs-target="#general-s">
                     <i class="bi bi-pencil-square"></i>Edit
                  </button>
                </div>
                <h6 class="card-subtitle mb-1 fw-bold">Site Title</h6>
                <p class="card-text" id="site_title">content.</p>
                <h6 class="card-subtitle mb-1 fw-bold">About Us</h6>
                <p class="card-text" id="site_about">content.</p>
              </div>
            </div>

             <!-- General settings modals-->
          <div class="modal fade" id="general-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
            <form id="general_s_form">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">General Setting</h5>
                </div>
                <div class="modal-body">
                  <div class="mb-3">
                    <label class="form-label">Site Title</label>
                    <input type="text" name="site_title" id="site_title_inp" class="form-control shadow-none">
                  </div>
                  <div class="mb-3">
                    <label class="form-label">About us</label>
                    <textarea name="site_about" id="site_about_inp" class="form-control shadow-none" address="address" rows="6"></textarea>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" onclick="site_title.value = general_data.site_title" class="btn btn-secondary shadow-none " data-bs-dismiss="modal">CANCEL</button>
                  <button type="button" onclick="upd_general(site_title.value,site_about.value)"  class="btn custom-bg text-white shadow-none">SUBMIT</button>
                </div>
              
           </form>
        </div>
      </div>
    </div>

            <!-- contact settings-->
        <?php
        
        
            // Fetch all contact_details 
            $query = "SELECT * FROM contact_details ";
            $result = $con->query($query);

        ?> 

        <div class="container my-5">
        <?php
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                
        ?>
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="card-title m-0 fw-bold ">Contacts Settings</h5>
                <a href="edit.php" class="btn btn-dark shadow-none">
                <i class="bi bi-pencil-square"></i> Edit
                </a>
            </div>
            <div class="row">
                <div class="col-lg-6">
                <div class="mb-4">
                    <h6 class="card-subtitle mb-1 fw-bold">Address</h6>
                    <p class="card-text"><?= $row['address']; ?></p>
                </div>
                <div class="mb-4">
                    <h6 class="card-subtitle mb-1 fw-bold">Google Map</h6>
                    <p class="card-text"><a href="<?= $row['gmap']; ?>" target="_blank"><?= $row['gmap']; ?></a></p>
                </div>
                <div class="mb-4">
                    <h6 class="card-subtitle mb-1 fw-bold">Phone Number</h6>
                    <p class="card-text mb-1">
                    <i class="bi bi-telephone-fill"></i> <?= $row['pn1']; ?>
                    </p>
                    <p class="card-text">
                    <i class="bi bi-telephone-fill"></i> <?= $row['pn2']; ?>
                    </p>
                </div>
                <div class="mb-4">
                    <h6 class="card-subtitle mb-1 fw-bold">Email</h6>
                    <p class="card-text"><?= $row['email']; ?></p>
                </div>
                </div>
                <div class="col-lg-6">
                <div class="mb-4">
                    <h6 class="card-subtitle mb-1 fw-bold">Social Links</h6>
                    <p class="card-text mb-1">
                    <i class="bi bi-twitter me-1"></i>
                    <a href="<?= $row['tw']; ?>" target="_blank"><?= $row['tw']; ?></a>
                    </p>
                    <p class="card-text">
                    <i class="bi bi-facebook me-1"></i>
                    <a href="<?= $row['fb']; ?>" target="_blank"><?= $row['fb']; ?></a>
                    </p>
                    <p class="card-text">
                    <i class="bi bi-instagram me-1"></i>
                    <a href="<?= $row['insta']; ?>" target="_blank"><?= $row['insta']; ?></a>
                    </p>
                </div>
                <div class="mb-4">
                    <h6 class="card-subtitle mb-1 fw-bold">iFrame</h6>
                    <iframe src="<?= $row['iframe']; ?>" class="border p-2 w-100" loading="lazy" height="200"></iframe>
                </div>
            </div>
        </div>
      </div>
    </div>
        <?php
        } else {
            echo "<div class='alert alert-warning text-center'>No contact settings found.</div>";
        }

        $con->close();
        ?>
  </div>



  <?php require('inc/scripts.php'); ?>
  <script>
    let general_data;
        // edit code
        
    function get_general() {
        let site_title = document.getElementById('site_title');
        let site_about = document.getElementById('site_about');

        let site_title_inp = document.getElementById('site_title_inp');
        let site_about_inp = document.getElementById('site_about_inp');

        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/settings_crud.php", true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

        xhr.onload = function () {
            general_data = JSON.parse(this.responseText);

            site_title.innerText = general_data.site_title;
            site_about.innerText = general_data.site_about;

            site_title_inp.value = general_data.site_title;
            site_about_inp.value = general_data.site_about;
        }

        xhr.send('get_general=1'); // correction here
    }


       // update code

    function upd_general(site_title_val, site_about_val) {
          let xhr = new XMLHttpRequest();
          xhr.open("POST", "ajax/settings_crud.php", true);
          xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

          xhr.onload = function () {
              var myModal = document.getElementById('general-s');
              var modal = bootstrap.Modal.getInstance(myModal); // corrected Modal instead of ScrollSpy
              modal.hide();

              console.log(this.responseText);
              // optionally call get_general() again to refresh values
          }

          // corrected the send format
          xhr.send('site_title=' + encodeURIComponent(site_title_val) +
                    '&site_about=' + encodeURIComponent(site_about_val) +
                    '&upd_general=1');
    }


  
       

  

      window.onload = function () {
          get_general(); // fixed typo here: "funnction" → "function"
          get_contact();
      }



      
  </script>

  </body>
</html>


  
  


    
      
      