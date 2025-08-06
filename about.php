<!DOCTYPE html>
 <html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event planner-- facilities</title>
    <?php require("inc/link.php");?>
    <link rel="stylesheet"href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <style>
      .box{
        border-top-color : rgb(16, 242, 155) !important;
      }
    </style>
  </head>
  <body class="bg-light">

   <?php require("inc/header.php"); ?> 


   
  <style>
    .about-hero {
      background: url("https://blog.milehighstation.com/hubfs/corporate-event-theme-1.jpg") no-repeat center center;
      background-size: cover;
      height: 50vh;
      color: white;
      padding: 100px 0;
      text-align: center;
    }
    .team-img {
      border-radius: 50%;
      width: 120px;
      height: 120px;
      object-fit: cover;
    }
  </style>


  <!-- Hero Section -->
  <section class="about-hero">
    <div class="container">
      <h1 class="display-4 fw-bold">About Spark Events</h1>
      <p class="lead">Turning your dreams into unforgettable events.</p>
    </div>
  </section>

  <!-- About Content -->
  <section class="py-5 bg-light">
    <div class="container">
      <h2 class="text-center mb-4">Who We Are</h2>
      <p class="text-center mx-auto" style="max-width: 800px;">
        Spark Events is a full-service event planning company with a passion for crafting unforgettable experiences.
        Whether it's weddings, corporate functions, or private parties, our team of creative professionals ensures every detail is perfect.
      </p>
    </div>
  </section>

  <!-- Team Section -->
    <section class="bg-secondary py-5">
    <div class="container">
      <h2 class="text-center mb-5">Meet the Team</h2>
      <div class="row g-4 justify-content-center">
        <div class="col-md-4 text-center">
          <img src="https://tse4.mm.bing.net/th?id=OIP.YhFnJ7nNQpjpUQmJgj7pgAHaFH&pid=Api&P=0&h=180" class="team-img mb-3" alt="Founder">
          <h5 class="mb-0">Emily Carter</h5>
          <p class="text-muted">Founder & Creative Director</p>
        </div>
        <div class="col-md-4 text-center">
          <img src="https://tse2.mm.bing.net/th?id=OIP.yn4D2MkRadzh4aKsTlznCgHaHa&pid=Api&P=0&h=180" class="team-img mb-3" alt="Event Manager">
          <h5 class="mb-0">Liam Reynolds</h5>
          <p class="text-muted">Senior Event Manager</p>
        </div>
        <div class="col-md-4 text-center">
          <img src="https://tse1.mm.bing.net/th?id=OIP.1O7ywqwqlfarDtE52fSHggHaE8&pid=Api&P=0&h=180" class="team-img mb-3" alt="Coordinator">
          <h5 class="mb-0">Sophia Martinez</h5>
          <p class="text-muted">Client Coordinator</p>
        </div>
        <div class="col-md-4 text-center">
          <img src="https://tse1.mm.bing.net/th?id=OIP.1O7ywqwqlfarDtE52fSHggHaE8&pid=Api&P=0&h=180" class="team-img mb-3" alt="Coordinator">
          <h5 class="mb-0">Sophia Martinez</h5>
          <p class="text-muted">Client Coordinator</p>
        </div>
        <div class="col-md-4 text-center">
          <img src="https://tse1.mm.bing.net/th?id=OIP.1O7ywqwqlfarDtE52fSHggHaE8&pid=Api&P=0&h=180" class="team-img mb-3" alt="Coordinator">
          <h5 class="mb-0">Sophia Martinez</h5>
          <p class="text-muted">Client Coordinator</p>
        </div>
        <div class="col-md-4 text-center">
          <img src="https://tse1.mm.bing.net/th?id=OIP.1O7ywqwqlfarDtE52fSHggHaE8&pid=Api&P=0&h=180" class="team-img mb-3" alt="Coordinator">
          <h5 class="mb-0">Sophia Martinez</h5>
          <p class="text-muted">Client Coordinator</p>
        </div>
      </div>
    </div>
    </section>







   
   <div class="my-5 px-4">
    <h2 class="fw-bold h-font text-center">
      ABOUT US
    </h2>
    <div class="h-line bg-dark"></div>
    <p class="text-center mt-3">
      Lorem ipsum dolor sit amet, consectetur adipisicing elit. Impedit iure magni culpa <br>
      laboriosam, cupiditate ipsum. Quas reiciendis ad hic quasi!
    </p>
   </div>


    <!-- _____________ -->

    <style>
    .no-gutter > .col {
      padding: 0;
    }
    .half-div {
      height: 500px; /* adjust as needed */
    }
    .half-div img {
      height: 100%;
      
      width: 100%;
    }
    .half-div .text {
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100%;
      padding: 0 10px;
    }

    @keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-50px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animated-slide-down {
  animation: slideDown 5s ease-out forwards;
  opacity: 0; /* hide before animation */
}


  </style>
</head>
<body>

<div class="container-fluid p-0">

  <!-- First Div -->
  <div class="row no-gutter half-div bg-dark animated-slide-down ">
    <div class="col-6 p-0">
      <img src="picture/img8.jpg" alt="Image 1">
    </div>
    <div class="col-6 text text-white">
      <p class="text-white">
            Our event venue offers an elegant setting with state-of-the-art amenities,
             customizable decor options, and professional support to make your event<br> unforgettable. 
             Whether you're hosting a wedding, corporate event, or private party, we tailor every detail to your vision.
             Lorem, ipsum dolor sit amet consectetur adipisicing elit. Deserunt saepe quia eum corporis, explicabo eligendi dolorum repellat quis maiores voluptas, voluptatibus esse eos perspiciatis, vitae mollitia sapiente veniam. Culpa, quibusdam?
          </p>
    </div>
  </div>

  <!-- Second Div -->
  <div class="row no-gutter half-div bg-dark animated-slide-down">
    <div class="col-6 text text-white p-5">
      <p>
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Enim possimus consequatur atque vitae iste reprehenderit odit? Ex dolore nobis blanditiis laudantium corrupti delectus debitis optio, officia laboriosam ut reprehenderit dignissimos est facere rerum recusandae quia aspernatur facilis cum exercitationem sequi incidunt nesciunt deleniti voluptas sunt. Molestias ad eligendi in enim porro dolorem quidem aspernatur nobis nam rem. Itaque, reiciendis fuga.
      </p>
    </div>
    <div class="col-6 p-0">
      <img src="picture/img7.jpg" alt="Image 2">
    </div>
  </div>

   <!-- third Div -->
  <div class="row no-gutter half-div bg-dark animated-slide-down">
    <div class="col-6 text bg-dark text-white p-0">
      <img src="picture/img7.jpg" alt="Image 2">
    </div>
    <div class="col-6 text text-white">
      
       <p>
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Enim possimus consequatur atque vitae iste reprehenderit odit? Ex dolore nobis blanditiis laudantium corrupti delectus debitis optio, officia laboriosam ut reprehenderit dignissimos est facere rerum recusandae quia aspernatur facilis cum exercitationem sequi incidunt nesciunt deleniti voluptas sunt. Molestias ad eligendi in enim porro dolorem quidem aspernatur nobis nam rem. Itaque, reiciendis fuga.
      </p>
    </div>
  </div>



</div>





    <!-- _____________ -->



   <div class="container py-5">
    <div class="row justify-content-between align-items-center">
      <div class="col-lg-6 col-md-5 mb-4 order-lg-1 order-md-1 order-2">
        <h3 class="mb-3">Lorem ipsum dolor sit.</h3>
        <p>
          Lorem ipsum dolor, sit amet consectetur adipisicing elit.
           Voluptatem facere quos error vel. Excepturi, cum qui?
           Lorem ipsum dolor, sit amet consectetur adipisicing elit.
           Voluptatem facere quos error vel. Excepturi, cum qui?
        </p>
      </div>
      <div class="col-lg-5 col-md-5 mb-4 order-lg-2 order-md-2 order-1 py-5">
        <img src="picture/img3.jpg" class="w-100">
      </div>
    </div>
   </div>

   <!-- _____________ -->


   <div class="container mt-5">
    <div class="row">
      <div class="col-lg-3 col-md-6 mb-4 px-4">
        <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
          <img src="picture/img5.jpg" width="70px">
          <h4 class="mt-3">100+ ROOMS</h4>
        </div> 
      </div>
      <div class="col-lg-3 col-md-6 mb-4 px-4">
        <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
          <img src="picture/img5.jpg" width="70px">
          <h4 class="mt-3">100+ ROOMS</h4>
        </div> 
      </div>
      <div class="col-lg-3 col-md-6 mb-4 px-4">
        <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
          <img src="picture/img5.jpg" width="70px">
          <h4 class="mt-3">100+ ROOMS</h4>
        </div> 
      </div>
      <div class="col-lg-3 col-md-6 mb-4 px-4">
        <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
          <img src="picture/img5.jpg" width="70px">
          <h4 class="mt-3">100+ ROOMS</h4>
        </div> 
      </div>
    </div>
   </div>

   <!-- management team-->

   <h3 class="my-5 fw-bold h-font text-center">MANAGEMENT TEAM</h3>
   <div class="container px-4">
     <div class="swiper mySwiper">
       <div class="swiper-wrapper mb-5">
         <div class="swiper-slide bg-white text-center overflow-hidden rounded">
          <img src="picture/img2.jpg" class="w-100">
          <h5 class="mt-2">Random Name</h5>
         </div>
         <div class="swiper-slide bg-white text-center overflow-hidden rounded">
          <img src="picture/img2.jpg" class="w-100">
          <h5 class="mt-2">Random Name</h5>
         </div>
         <div class="swiper-slide bg-white text-center overflow-hidden rounded">
          <img src="picture/img2.jpg" class="w-100">
          <h5 class="mt-2">Random Name</h5>
         </div>
         <div class="swiper-slide bg-white text-center overflow-hidden rounded">
          <img src="picture/img2.jpg" class="w-100">
          <h5 class="mt-2">Random Name</h5>
         </div>
         <div class="swiper-slide bg-white text-center overflow-hidden rounded">
          <img src="picture/img2.jpg" class="w-100">
          <h5 class="mt-2">Random Name</h5>
         </div>
         <div class="swiper-slide bg-white text-center overflow-hidden rounded">
          <img src="picture/img2.jpg" class="w-100">
          <h5 class="mt-2">Random Name</h5>
         </div>
         <div class="swiper-slide bg-white text-center overflow-hidden rounded">
          <img src="picture/img2.jpg" class="w-100">
          <h5 class="mt-2">Random Name</h5>
         </div>
       </div>
     <div class="swiper-pagination"></div>
     </div>
   </div>



  

   <!-- footer--->
    
    <?php require("inc/footer.php"); ?>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Initialize Swiper -->
 <script>
   var swiper = new Swiper(".mySwiper", {
    slidesPerView :4,
    spaceBetween: 40,
     pagination: {
       el: ".swiper-pagination",
       dynamicBullets: true,
     },
   });
 </script>


   
  </body>
</html>