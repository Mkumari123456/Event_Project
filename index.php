<?php
  include('../admin/inc/db_config.php');
  include('../admin/inc/essential.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dream Wedding Planner</title>
  <?php require('inc/link.php'); ?>
  

  <!-- Styles -->
  <link rel="stylesheet" href="column.css" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
    }

    header {
      background-color: #f8f9fa;
      text-align: center;
      padding: 40px 0;
    }

    header h2 {
      font-size: 2.5rem;
      color: #333;
    }

    /* Video Section */
    #video .video-container {
      position: relative;
      width: 100%;
      max-height: 600px;
      overflow: hidden;
    }

    #video video {
      width: 100%;
      height: auto;
      display: block;
    }

    /* About Section */
    #about {
      padding: 60px 20px;
      background-color: #fff;
      text-align: center;
    }

    #about h2 {
      font-size: 2.5rem;
      margin-bottom: 20px;
      color: #444;
    }

    #about p {
      font-size: 1.1rem;
      max-width: 800px;
      margin: 0 auto;
      line-height: 1.6;
      color: #555;
    }

    /* Gallery Grid */
    #gallery {
      padding: 60px 20px;
     background-image: linear-gradient(lightgreen, #00ffff, blue);
    }

    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr); /* 3 columns per row */
      gap: 50px;
      width: 100%;
      margin: 0 auto;
    }

    .gallery-item {
      background-color: #fff;
      padding: 10px;
      border-radius: 8px;
      overflow: hidden;
      text-align: center;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      transition: transform 0.3s;
    }

    .gallery-item:hover {
      transform: scale(1.03);
    }

    .gallery-item img {
      width: 100%;
      height: 300px;
      object-fit: cover;
      border-radius: 6px;
    }

    

    footer {
      background-color: #222;
      color: #fff;
      padding: 20px;
      text-align: center;
    }
  </style>
</head>
<body>
  <?php require('inc/header.php'); ?>
  
  <!-- Header -->
  <header>
    <h2>WEDDING PLANNER DECORATIONS</h2>
  </header>

  <!-- Video Section -->
  <section id="video">
    <div class="video-container">
      <video autoplay muted loop controls>
        <source src="event image/13507846_640_360_24fps.mp4" type="video/mp4">
        Your browser does not support the video tag.
      </video>
    </div>
  </section>

  <!-- About Section -->
  <section id="about">
    <h2>About Dream Wedding Planner</h2>
    <p>
      At Dream Wedding Planner, we believe every love story is unique—and your wedding should be too. 
      From grand luxury celebrations to intimate moments, we curate unforgettable experiences designed around your vision. 
      With a passion for perfection, our team of experts ensures your special day is stress-free, stylish, and spectacular.
    </p>
  </section>

  <!-- Gallery Section -->
  <section id="gallery">
    <div class="gallery-grid">
      <figure class="gallery-item">
        <a href="Event planner.php">
          <img src="event image/Conference Stage Design.png" alt="Event Planner" />
          <div>
            <h1>Event Planner</h1>
          </div>
        </a>
      </figure>
      <figure class="gallery-item">
        <a href="wedding mandap.php">
          <img src="event image/colorful-stage-decoration-bride_42422-72.png" alt="Wedding Mandap" />
          <div>
            <h1>Wedding Mandap</h1>
          </div>
        </a>
      </figure>
      <figure class="gallery-item">
        <a href="Elegant.php">
          <img src="event image/istockphoto-486993238-612x612.jpg" alt="Banquet Decoration" />
          <div>
            <h1>Banquet Decoration</h1>
          </div>
        </a>
      </figure>
      <figure class="gallery-item">
        <a href="Wedding Aisle.php">
          <img src="event image/pexels-photo-7856735.jpeg" alt="Wedding Aisle" />
           <div>
            <h1>Wedding Aisle</h1>
           </div>
        </a>
      </figure>
      <figure class="gallery-item">
        <a href="Reception.php">
          <img src="event image/photorealistic-wedding-venue-with-intricate-decor-ornaments_23-2151481511.png" alt="Reception" />
          <div>
            <h1>Reception Wedding</h1>
          </div>
        </a>
      </figure>
      <figure class="gallery-item">
        <a href="Event Catering.php">
          <img src="240_F_1072890833_Py8dzh5wuL04ZotqVsBFyygTcABgDSLu.jpg" alt="Event Catering" />
          <div>
            <h1>Event Catering</h1>
          </div>
        </a>
      </figure>
      <figure class="gallery-item">
        <a href="Mehndi.php">
          <img src="event image/il_340x270.6087665952_3yyg.avif" alt="Mehndi" />
          <div>
            <h1>Wedding Mehndi</h1>
          </div>
        </a>
      </figure>
      <figure class="gallery-item">
        <a href="Haldi.php">
          <img src="event image/il_340x270.6087607890_780p.webp" alt="Haldi" />
          <div>
            <h1>Wedding Haldi</h1>
          </div>
        </a>
      </figure>
      <figure class="gallery-item">
        <a href="DJ-Deejay.php">
          <img src="event image/istockphoto-879119630-612x612.jpg" alt="DJ" />
          <div>
            <h1>DJ-Deejay</h1>
          </div>
        </a>
      </figure>
    </div>
  </section>

  <!-- Footer -->
    <?php require('inc/footer.php'); ?>

  <script src="script.js"></script>
</body>
</html>
