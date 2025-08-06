<?php
    include('admin/inc/db_config.php');
    include('admin/inc/essential.php');
 ?>
 
 
 
 <!--- nav bar start ---> 

  <nav class="navbar navbar-expand-lg navbar-light bg-white px-lg-3 py-lg-2 shadow-sm sticky-top">
     <div class="container-fluid">
      <a class="navbar-brand me-5 fw-bold fs-3 h-font" href="index.php">MS planner</a>
      <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"  aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
       <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
         <li class="nav-item">
           <a class="nav-link active me-2" aria-current="page" href="index.php">Home</a>
         </li>
         <li class="nav-item">
           <a class="nav-link me-2" href="about.php">About</a>
         </li>
         <li class="nav-item">
           <a class="nav-link me-2" href="facilities.php">Facilities</a>
         </li>
         <li class="nav-item">
           <a class="nav-link me-2" href="contact.php">Contact</a>
         </li>
         <li class="nav-item">
           <a class="nav-link" href="themes.php">Themes</a>
         </li>
         <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="servicesDropdown" role="button" data-bs-toggle="dropdown"
            aria-expanded="false">
            Services
          </a>
          <ul class="dropdown-menu" aria-labelledby="servicesDropdown">
            <li><a class="dropdown-item" href="wedding">Weddings</a></li>
            <li><a class="dropdown-item" href="corporate.php">Corporate Events</a></li>
            <li><a class="dropdown-item" href="birthday.php">Parties</a></li>
          </ul>
        </li>
        </ul>
        <form class="d-flex">
          <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
          <a href="admin/inc/index.php" 
              class="btn btn-outline-dark shadow-none me-lg-2 me-3" 
              data-bs-toggle="modal" 
              data-bs-target="#LoginModel">
              Login
          </a>
          <button type="button" class="btn btn-outline-dark shadow-none" data-bs-toggle="modal" data-bs-target="#RegisterModel">
             Register 
          </button>
        </form>
     </div>
     </div>
  </nav>
  

  <div class="modal fade" id="LoginModel" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"  aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
       <form action="">
        <div class="modal-header">
          <h5 class="modal-title d-flex align-items-center">
          <i class="bi bi-person-circle fs-3 me-2"></i>User Login</h5>
          <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
          <div class="modal-body">
          <div class="mb-3">
           <label class="form-label">Email address</label>
           <input type="email" class="form-control shadow-none">
         </div>
        <div class="mb-4">
         <label class="form-label">password</label>
         <input type="password" class="form-control shadow-none">
        </div>
          <div class="d-flex align-items-center justify-content-between me-2">
            <button type="submit" class="btn btn-dark shadow-none">LOGIN</button>
            <a href="javascript: void(0)" class="text-secondary text-decoration-none">forgot password</a>
          </div>
        </div>
        </form>
      </div>
   </div>
 </div>
 <!--- login form end --->


     <!-- registration form start -->


  <div class="modal fade" id="RegisterModel" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
        <form method="POST" enctype="multipart/form-data">
          <div class="modal-header">
            <h5 class="modal-title d-flex align-items-center">
              <i class="bi bi-person-vcard-fill fs-3 me-2"></i>User Registration
            </h5>
            <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base">Note : Your Details Must Match With Your ID</span>
            <div class="container-fluid">
              <div class="row">
                <div class="col-md-6 ps-0 mb-3">
                  <label class="form-label">Name</label>
                  <input type="text" name="name" class="form-control shadow-none" required>
                </div>
                <div class="col-md-6 ps-0 mb-3">
                  <label class="form-label">Date of Birth</label>
                  <input type="date" name="dob" class="form-control shadow-none" required>
                </div>
                <div class="col-md-6 ps-0 mb-3">
                  <label class="form-label">Phone Number</label>
                  <input type="number" name="phone" class="form-control shadow-none" required>
                </div>
                <div class="col-md-6 ps-0 mb-3">
                  <label class="form-label">Picture</label>
                  <input type="file" name="picture" class="form-control shadow-none" required>
                </div>
                <div class="col-md-12 ps-0 mb-3">
                  <label class="form-label">Address</label>
                  <textarea class="form-control shadow-none" name="address" rows="1" required></textarea>
                </div>
                <div class="col-md-6 ps-0 mb-3">
                  <label class="form-label">Pincode</label>
                  <input type="number" name="pincode" class="form-control shadow-none" required>
                </div>
                <div class="col-md-6 ps-0 mb-3">
                  <label class="form-label">Email</label>
                  <input type="email" name="email" class="form-control shadow-none" required>
                </div>
                <div class="col-md-6 ps-0 mb-3">
                  <label class="form-label">Password</label>
                  <input type="password" name="password" class="form-control shadow-none" required>
                </div>
              </div>
            </div>
              <div class="text-center my-1">
                <button type="submit" name="submit" class="btn btn-dark shadow-none">Register</button>
            </div>
          </div>
        </form>
      </div>
    </div>
 </div>

  <?php
    if (isset($_POST['submit'])) {

      $name = $_POST['name'];
      $dob = $_POST['dob'];
      $phone = $_POST['phone'];
      $address = $_POST['address'];
      $pincode = $_POST['pincode'];
      $email = $_POST['email'];
      $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hashing password

      // Handle picture upload
      $picture = $_FILES['picture']['name'];
      $tmp_name = $_FILES['picture']['tmp_name'];
      $upload_dir = "picture/";
      $target_file = $upload_dir . basename($picture);

      if (move_uploaded_file($tmp_name, $target_file)) {
          // Prepare SQL query
          $stmt = $con->prepare("INSERT INTO registration (name, dob, phone, picture, address, pincode, email, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
          $stmt->bind_param("ssssssss", $name, $dob, $phone, $picture, $address, $pincode, $email, $password);

          if ($stmt->execute()) {
              echo "New user registered successfully.";
          } else {
              echo "Error: " . $stmt->error;
          }
          $stmt->close();
      } else {
          echo "Error uploading file.";
      }

      $con->close();
    }
  ?>



   <!--- registration form end --->
   
  