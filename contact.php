<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Event planner — Contact</title>
  <?php 
    require("inc/link.php"); // CSS/Bootstrap links
   // require("inc/db_config.php"); // Ensure this connects to your DB
  ?>
</head>
<body class="bg-light">

  <?php require("inc/header.php"); ?>

  <div class="my-5 px-4">
    <h2 class="fw-bold text-center">CONTACT US</h2>
    <div class="h-line bg-dark"></div>
    <p class="text-center mt-3">
      Lorem ipsum dolor sit amet, consectetur adipisicing elit. Impedit iure magni culpa <br>
      laboriosam, cupiditate ipsum. Quas reiciendis ad hic quasi!
    </p>
  </div>

  <div class="container">
    <div class="row">
      <!-- Contact Info -->
      <div class="col-lg-6 col-md-6 mb-5 px-4">
        <div class="bg-white rounded shadow p-4">
          <iframe class="w-100 rounded mb-4" height="320px" 
            src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d1842234.0072594516!2d85.14297637301281!3d25.601151256660977!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1smango!5e0!3m2!1sen!2sin!4v1745481945491!5m2!1sen!2sin"
            loading="lazy">
          </iframe>
          <h5>Address</h5>
          <a href="https://maps.app.goo.gl/srTiZW6VeiCpmpb4A" target="_blank" class="d-inline-block text-decoration-none text-dark mb-2">
            <i class="bi bi-geo-alt-fill"></i> TATANAGAR, Ranchi Jharkhand
          </a>
          <h5 class="mt-4">Call Us</h5>
          <a href="tel:+917896543221" class="d-inline-block mb-2 text-decoration-none text-dark">
            <i class="bi bi-telephone-fill"></i> +91 7896543221
          </a>
          <a href="tel:+917896543221" class="d-inline-block text-decoration-none text-dark">
            <i class="bi bi-telephone-fill"></i> +91 7896543221
          </a>
          <h5 class="mt-4">Email</h5>
          <a href="mailto:manishakumari123@gmail.com" class="d-inline-block text-decoration-none text-dark">
            <i class="bi bi-envelope-fill"></i> manishakumari123@gmail.com
          </a>
          <h5 class="mt-4">Follow Us</h5>
          <a href="#" class="d-inline-block text-dark fs-5 me-2">
            <i class="bi bi-twitter me-1"></i>
          </a>
          <a href="#" class="d-inline-block text-dark fs-5 me-2">
            <i class="bi bi-facebook me-1"></i>
          </a>
          <a href="#" class="d-inline-block text-dark fs-5">
            <i class="bi bi-instagram me-1"></i>
          </a>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="col-lg-6 col-md-6 px-4">
        <div class="bg-white rounded shadow p-4">
          <form method="POST">
            <h5>Send a Message</h5>
            <div class="mt-3">
              <label class="form-label" style="font-weight: 500;">Name</label>
              <input name="name" required type="text" class="form-control shadow-none">
            </div>
            <div class="mt-3">
              <label class="form-label" style="font-weight: 500;">Email</label>
              <input name="email" required type="email" class="form-control shadow-none">
            </div>
            <div class="mt-3">
              <label class="form-label" style="font-weight: 500;">Subject</label>
              <input name="subject" required type="text" class="form-control shadow-none">
            </div>
            <div class="mt-3">
              <label class="form-label" style="font-weight: 500;">Message</label>
              <textarea name="message" required class="form-control shadow-none" rows="5" style="resize: none"></textarea>
            </div>
            <button type="submit" name="send" class="btn text-white custom-bg mt-3">SEND</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <?php
  if (isset($_POST['send'])) {
      // Escape user inputs to prevent SQL injection
      $name = mysqli_real_escape_string($con, $_POST['name']);
      $email = mysqli_real_escape_string($con, $_POST['email']);
      $subject = mysqli_real_escape_string($con, $_POST['subject']);
      $message = mysqli_real_escape_string($con, $_POST['message']);

      // Build and run insert query
      $query = "INSERT INTO user_contact (name, email, subject, message)
                VALUES ('$name', '$email', '$subject', '$message')";

      if ($con->query($query) === TRUE) {
          echo "<script>alert('Message sent successfully!');</script>";
      } else {
          echo "Error: " . $query . "<br>" . $con->error;
      }
  }
  ?>

  <?php require("inc/footer.php"); ?>
</body>
</html>
