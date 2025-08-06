<!DOCTYPE html>
<html lang="en">
<head>
           <meta charset="UTF-8">
           <meta name="viewport" content="width=device-width, initial-scale=1.0">
           <title>Wedding mandap.php</title>
           <?php require('inc/link.php'); ?>
           <style>
               body {
                   font-family: Arial, sans-serif;
                   margin: 0;
                   padding: 0;
                   background-color: #f4f4f4;
               }
       
               header {
                   display: flex;
                   justify-content:center;
                   align-items: center;
                   padding: 0px;
                   border: 2px solid #4b20e7;
                   background-image: linear-gradient(lightgreen, blue, #f407a5);
               }
       
               .hero {
                   text-align: center;
                   padding: 50px 20px;
                   background-image: linear-gradient(lightgreen, blue);
               }
       
               .hero button {
                   padding: 20px 30px;
                   background-color: #4b20e7;
                   border: none;
                   cursor: pointer;
                   color: white;
                   font-size: 9px;
               }
       
               .container {
                   display: flex;
                   flex-wrap: wrap;
                   justify-content: space-around;
                   padding: 10px;
                  background-image: linear-gradient(lightgreen,#00ffff,blue);
                  border: 2px solid #4b20e7;
               }
       
               .image-div {
                   width: 50%; /* Set width for larger screens */
                   margin-bottom: 20px;
                   text-align: center;
                   border-radius: 5px;
                   background-color: white;
                   box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
                   padding: 10px;
                   box-sizing: border-box;
                   border: 2px solid #4b20e7;
                   margin-top: 20px;
               }
       
               .image-div img {
                   width: 90%;
                   height: 180px;
                   object-fit: cover;
                   border-radius: 5px;
                   border: 2px solid #4b20e7;
               }
       
               .product-info {
                   margin-top: 10px;
               }
       
               .product-info h3 {
                   font-size: 7px;
                   margin: 10px 0;
               }
       
               .product-info p {
                   font-size: 9px;
                   color: #777;
               }
       
               .price {
                   font-size: 3px;
                   color: #4CAF50;
                   font-weight: bold;
                   margin: 10px 0;
               }
               .video-container {
      position: relative;
      width: 100vw;
      height: 100vh;
      overflow: hidden;
    }

    video {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
   
       
               .buy-now {
                   background-color: #4b20e7;
                   color: white;
                   padding: 10px 20px;
                   text-decoration: none;
                   border-radius: 5px;
                   font-size: 6px;
                   display: inline-block;
                   margin-top: 10px;
                   transition: background-color 0.3s ease;
               }
       
               .buy-now:hover {
                   background-color: #3700b3;
               }
       
               /* Media Queries for Responsiveness */
               @media (max-width: 1024px) {
                   .image-div {
                       width: 30%; /* 3 items per row on medium screens */
                   }
               }
       
               @media (max-width: 768px) {
                   .image-div {
                       width: 45%; /* 2 items per row on smaller screens */
                   }
               }
       
               @media (max-width: 480px) {
                   .image-div {
                       width: 100%; /* 1 item per row on very small screens */
                   }
               }
           </style>
       </head>
       <body>
        <?php require('inc/header.php'); ?>
           <header>
               <h1> MANDAP FOR WEDDING</h1>
           </header>
          
       
           <div class="container">
               <div class="image-div">
                   <img src="event image/download4.png">
                   <div class="product-info">
                       <h3>Pink Royal Floral Mandap</h3>
                       <p>Elegant indoor mandap with pink-white deapes and floral decor. perfect for traditional wedding</p>
                       <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                       <a href="#" class="buy-now">ADD TO CARD</a>
                   </div>
               </div>
       
               <div class="image-div">
                   <img src="event image/download5.png">
                   <div class="product-info">
                       <h3>Regal Red Draped Mandap</h3>
                       <p>Grand red and gold mandap with lights and fabric ceiling ,ideal for evening ceremonies.</p>
                       <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                       <a href="#" class="buy-now">ADD TO CARD</a>
                   </div>
               </div>
       
               <div class="image-div">
                   <img src="event image/event image.png">
                   <div class="product-info">
                       <h3>Rustic Outdoor Floral Mandap</h3>
                       <p> Open-air mandap with wooden pillars,white drapes,and floral canopy-perfect for outdoor weddings.</p>
                       <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                       <a href="#" class="buy-now">ADD TO CARD</a>
                   </div>
               </div>
       
               <div class="image-div">
                   <img src="event image/images (1).png">
                   <div class="product-info">
                       <h3>Grand Mirror Aisle Mandap</h3>
                       <p>A luxurious mandap with a glossy Mirrorred aisle, blush drapes,and floral decor-perfect for glamorous indoor wedding.</p>
                       <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                       <a href="#" class="buy-now">ADD TO CARD</a>
                   </div>
               </div>
       
               <div class="image-div">
                   <img src="event image/images (2).png">
                   <div class="product-info">
                       <h3>Orange Floral Canopy Mandap</h3>
                       <p> Bright and festive mandap with orange and pink drapes,floral garlands,and an open stages-ideal for outdoor or daytime ceremonies.</p>
                       <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                       <a href="#" class="buy-now">ADD TO CARD</a>
                   </div>
               </div>
       
               <div class="image-div">
                   <img src="event image/colorful-stage-decoration-bride_42422-72.png">
                   <div class="product-info">
                       <h3>Royal Purple & Yellow Mandap</h3>
                       <p>A bold and colorful mandap with rich pureple and yellow drapes, floral overhead setup, and majestic decor-best for grand wedding themes.</p>
                       <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                       <a href="#" class="buy-now">ADD TO CARD</a>
                   </div>
               </div>
       
               
       
               <!-- Add more items as needed -->
           </div>
       
       <?php require('inc/footer.php'); ?>

</body>
</html>



