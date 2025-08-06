<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Anniversary party</title>
   <?php require("inc/link.php");?>
<body>
  <?php require("inc/header.php"); ?> 

  <!-- Hero Section -->
  <header class="bg-primary text-white text-center py-5" style="margin-top: 10px;">
    <div class="container">
      <h1 class="display-4">Make Your Event Memorable</h1>
      <p class="lead">Professional event planning services tailored for you.</p>
    </div>
  </header>

  
  <!-- Gallery Section -->
  <section id="gallery" class="bg-light py-5">
    <div class="container text-center">
      <h2>Gallery</h2>
      <div class="row mt-4">
        <div class="col-md-4"><img src="https://i.pinimg.com/736x/12/df/68/12df685ba0e235ccd9a86856777ea4d7.jpg" class="img-fluid" alt="Event 1"></div>
        <div class="col-md-4"><img src="https://tse1.mm.bing.net/th?id=OIP.v5nkXHeFHbFR8aGGthXbcwHaE8&pid=Api&P=0&h" class="img-fluid" alt="Event 2"></div>
        <div class="col-md-4"><img src="https://mirageparties.co.uk/wp-content/uploads/2019/05/Essex-Luxury-Marquee-Party.jpg" class="img-fluid" alt="Event 3"></div>
        <div class="col-md-4 py-2"><img src="https://media.timeout.com/images/105347841/image.jpg" class="img-fluid" alt="Event 4"></div>
        <div class="col-md-4 py-2"><img src="https://i.pinimg.com/736x/12/df/68/12df685ba0e235ccd9a86856777ea4d7.jpg" class="img-fluid" alt="Event 5"></div>
        <div class="col-md-4 py-2"><img src="https://i.pinimg.com/originals/61/7b/cb/617bcb7663736878a6f3ce76ba8cf268.jpg" class="img-fluid" alt="Event 6"></div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact" class="py-5">
    <div class="container text-center">
      <h2>Contact Us</h2>
      <form class="mt-4">
        <div class="row">
          <div class="col-md-6 mb-3"><input type="text" class="form-control" placeholder="Name"></div>
          <div class="col-md-6 mb-3"><input type="email" class="form-control" placeholder="Email"></div>
        </div>
        <textarea class="form-control mb-3" rows="4" placeholder="Your message"></textarea>
        <button class="btn btn-primary">Send Message</button>
      </form>
    </div>
  </section>

    



  <!-- Footer -->
  <?php require("inc/footer.php"); ?>
</body>
</html>
