<!DOCTYPE html>
<html lang="en">
<head>
           <meta charset="UTF-8">
           <meta name="viewport" content="width=device-width, initial-scale=1.0">
           <title>Girls Fashion</title>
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
                   
                   background-image: linear-gradient(lightgreen, blue,#eb0891);
                   border: 2px solid #4b20e7;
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
                  background-color: aqua;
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
                   margin-top: 20px;
                   border: 2px solid #4b20e7;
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
      border: 2px solid #4b20e7;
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
               <h1> EVENT CATERING</h1>
           </header>
           <!-- Video Section -->
  <section id="video">
    <div class="video-container">
      <video autoplay muted loop controls>
        <source src="event image/13663396_640_360_60fps.mp4" type="video/mp4" />
        
      </video>
    </div>
  </section>
       
           <div class="container">
               <div class="image-div">
                   <img src="event image/240_F_1294623401_kBlOUqPM49HTcE3HbvkKvNM1dl4El3E9.jpg">
                   <div class="product-info">
                       <h3>Colorful Curry Station</h3>
                       <p>Several trays of vibrant curries and rice in a self-serve food line-perfect for an event buffet, but mismatched with the label.</p>
                       <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                       <a href="#" class="buy-now">ADD TO CARD</a>
                   </div>
               </div>
       
               <div class="image-div">
                   <img src="event image/open-food-containers_1203-2061.png">
                   <div class="product-info">
                       <h3>Lavish Buffect Spread</h3>
                       <p>A close-up of multiple metal serving dishes filled with hot entrees-typical of a high-end catering buffet.</p>
                       <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                       <a href="#" class="buy-now">ADD TO CARD</a>
                   </div>
               </div>
       
               <div class="image-div">
                   <img src="240_F_828944675_yFvYpp4AuspHKDTQl5cc65S9gtLepgyY.jpg">
                   <div class="product-info">
                       <h3>Foral Catering Setup</h3>
                       <p>Rows of chafing dishes,plates,and cutlery arranged on a long wooden table,ready for a Banquet</p>
                       <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                       <a href="#" class="buy-now">ADD TO CARD</a>
                   </div>
               </div>
       
               <div class="image-div">
                   <img src="240_F_1087065813_VY61eaeDw5WPBH6oK6cZpqCQuN9Lhvp2.jpg">
                   <div class="product-info">
                       <h3>Traditional Indian Buffet Spread</h3>
                       <p>Image showing a beautifully arranged table full of Indiandishes like rotis,curries .</p>
                       <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                       <a href="#" class="buy-now">ADD TO CARD</a>
                   </div>
               </div>
       
               <div class="image-div">
                   <img src="event image/closed-metal-pots_1203-2059.avif">
                   <div class="product-info">
                       <h3>Hot Food Catering Counter</h3>
                       <p>A line of covered chafing disheson a buffet table, prepared for serving hot meals.</p>
                       <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                       <a href="#" class="buy-now">ADD TO CARD</a>
                   </div>
               </div>
       
               <div class="image-div">
                   <img src="event image/240_F_1244331121_xQDeebXCWsSCDBYd3Axwa7JIps47pACk.jpg">
                   <div class="product-info">
                       <h3>Indian Sweets Platter Display</h3>
                       <p> plates filled with colorful indian sweets such as ladoos and rasgullas .</p>
                       <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                       <a href="#" class="buy-now">ADD TO CARD</a>
                   </div>
               </div>

               <div class="image-div">
                <img src="event image/240_F_991369148_LM6TfKzzsxbq9ArLgXMAji7ZT3wynm8c.jpg">
                <div class="product-info">
                    <h3>Deluxe Dessert Tower</h3>
                    <p>A beautifully arranged selection of premium desserts-cupcakes,pastries,and mousse-set on elegant trays and stands.</p>
                    <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                    <a href="#" class="buy-now">ADD TO CARD</a>
                </div>
            </div>
       
               
       
               <!-- Add more items as needed -->
           </div>
       
      <?php require('inc/footer.php'); ?>
       

</body>
</html>