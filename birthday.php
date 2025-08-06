<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Bright Birthday Planners</title>
  <?php require("inc/link.php");?>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
    }
    .hero {
      background: url('picture/img14.jpg') no-repeat center center/cover;
      color: white;
      text-shadow: 1px 1px 4px #000;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }
    .package-card {
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      transition: transform 0.2s;
    }
    .package-card:hover {
      transform: scale(1.02);
    }
  </style>
</head>
<body>
    <?php require("inc/header.php"); ?> 

  <!-- Hero Section -->
  <section class="hero">
    <div class="container">
      <h1 class="display-4 fw-bold">Make Every Party Unforgettable!</h1>
      <p class="lead">Custom themes. All-inclusive packages. Stress-free planning.</p>
      <a href="#contact" class="btn btn-warning btn-lg mt-3">Book Your Free Consultation</a>
      <a href="#contact" class="btn btn-light btn-lg" data-aos="zoom-in" data-aos-delay="400">Get Started</a>
    </div>
  </section>

  <!-- Services Section -->
  <section class="py-5 text-center">
    <div class="container">
      <h2 class="mb-4">What We Offer</h2>
      <div class="row">
        <div class="col-md-4">
          <i class="bi bi-star-fill fs-1 text-warning"></i>
          <h4>Custom Themes</h4>
          <p>From fairy tales to futuristic, we create magical experiences tailored just for you.</p>
        </div>
        <div class="col-md-4">
          <i class="bi bi-box-seam fs-1 text-warning"></i>
          <h4>All-Inclusive Packages</h4>
          <p>One-stop party planning including décor, food, games, and entertainment.</p>
        </div>
        <div class="col-md-4">
          <i class="bi bi-camera-reels fs-1 text-warning"></i>
          <h4>Memories Captured</h4>
          <p>Professional photography and videography so you never forget a smile.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Packages Section -->
  <section class="bg-light py-5">
    <div class="container text-center">
      <h2 class="mb-4">Our Party Packages</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card package-card p-3">
            <h5 class="card-title">Mini Magic</h5>
            <p class="card-text">Perfect for ages 1–5. Includes decorations, games, snacks, and gift bags.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card package-card p-3">
            <h5 class="card-title">Party Pro</h5>
            <p class="card-text">Great for all ages. Includes venue, catering, custom décor, and host entertainment.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card package-card p-3">
            <h5 class="card-title">Elite Luxe</h5>
            <p class="card-text">Luxury experience with live music, gourmet meals, premium décor, and more.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

   <!-- carousel Section -->
  <div id="cardCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">

    <!-- Slide 1 -->
  <div class="carousel-item active">
    <div class="row">
      <div class="col-md-4">
        <a href="birthday.php" class="text-decoration-none">
          <div class="card bg-dark text-white">
            <img src="picture/img2.jpg" class="card-img" alt="Birthday Parties">
            <div class="card-img-overlay">
              <h5 class="card-title text-center text-dark bg-secondary p-4">BIRTHDAY PARTIES</h5>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-4">
        <a href="bachelore.php" class="text-decoration-none">
          <div class="card bg-dark text-white">
            <img src="picture/img2.jpg" class="card-img" alt="Bachelor Party">
            <div class="card-img-overlay">
              <h5 class="card-title text-center text-dark bg-secondary p-4">Bachelor Party</h5>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-4">
        <a href="babyshower.php" class="text-decoration-none">
          <div class="card bg-dark text-white">
            <img src="picture/img2.jpg" class="card-img" alt="Baby Shower">
            <div class="card-img-overlay">
              <h5 class="card-title text-center text-dark bg-secondary p-4">Baby Shower</h5>
            </div>
          </div>
        </a>
      </div>
    </div>
  </div>

<!-- Slide 2 -->
  <div class="carousel-item">
    <div class="row">
      <div class="col-md-4">
        <a href="anniversary.php" class="text-decoration-none">
          <div class="card bg-dark text-white">
            <img src="picture/img2.jpg" class="card-img" alt="Anniversary Party">
            <div class="card-img-overlay">
              <h5 class="card-title text-center text-dark bg-secondary p-4">Anniversary Party</h5>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-4">
        <a href="farewell.php" class="text-decoration-none">
          <div class="card bg-dark text-white">
            <img src="picture/img2.jpg" class="card-img" alt="Farewell Party">
            <div class="card-img-overlay">
              <h5 class="card-title text-center text-dark bg-secondary p-4">Farewell Party</h5>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-4">
        <a href="newyear.php" class="text-decoration-none">
          <div class="card bg-dark text-white">
            <img src="picture/img2.jpg" class="card-img" alt="New Year's Eve Party">
            <div class="card-img-overlay">
              <h5 class="card-title text-center text-dark bg-secondary p-4">New Year’s Eve Party</h5>
            </div>
          </div>
        </a>
      </div>

      <!-- Optional empty placeholders for layout -->
      <div class="col-md-4"></div>
      <div class="col-md-4"></div>
    </div>
  </div>


    <!-- Carousel Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#cardCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#cardCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>


 
  

  <!-- Testimonials -->
  <section class="py-5 text-center">
    <div class="container">
      <h2 class="mb-4">Happy Clients</h2>
      <blockquote class="blockquote">
        <p>"Bright Birthday made my daughter’s party magical—everything was perfect!"</p>
        <footer class="blockquote-footer">Amanda T., Brooklyn</footer>
      </blockquote>
      <blockquote class="blockquote mt-4">
        <p>"I didn’t have to lift a finger. Best birthday ever!"</p>
        <footer class="blockquote-footer">Michael R., Los Angeles</footer>
      </blockquote>
    </div>
  </section>



  <!-- footer Section -->
  <?php require("inc/footer.php"); ?>

 
</body>
</html>
