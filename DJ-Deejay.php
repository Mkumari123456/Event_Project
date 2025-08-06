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
                   
                   background-image: linear-gradient(hsl(187, 85%, 48%), blue);
                   border: 2px solid #4b20e7;
               }
       
               .hero {
                   text-align: center;
                   padding: 50px 20px;
                   background-image: linear-gradient(lightgreen, blue);
               }
       
               .hero button {
                   padding: 20px 30px;
                   
                   background-image: linear-gradient(lightgreen, blue);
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
               <h1> DJ-DEEJAY </h1>
           </header>
           <!-- Video Section -->
  <section id="video">
    <div class="video-container">
      <video autoplay muted loop controls>
        <source src="event image/89136_inshot-20230628-201827527-168826122866704.mp4" type="video/mp4" />
        
      </video>
    </div>
  </section>
       
           <div class="container">
               <div class="image-div">
                   <img src="istockphoto-933904160-612x612.jpg">
                   <div class="product-info">
                       <h3>Girls Floral Dress</h3>
                       <p>This beautiful pink floral dress is made with soft cotton fabric, designed to keep your little one comfortable and stylish. Perfect for family gatherings, birthdays, or any special occasion.</p>
                       <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                       <a href="#" class="buy-now">ADD TO CARD</a>
                   </div>
               </div>
       
               <div class="image-div">
                   <img src="images9.png">
                   <div class="product-info">
                       <h3>Girls Casual frock</h3>
                       <p>This versatile, comfy T-shirt is a wardrobe essential. Made with breathable cotton, it’s perfect for everyday wear, whether for school, playdates, or a casual day out.</p>
                       <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                       <a href="#" class="buy-now">ADD TO CARD</a>
                   </div>
               </div>
       
               <div class="image-div">
                   <img src="images 6.png">
                   <div class="product-info">
                       <h3>Girls A-Line Skirt</h3>
                       <p>This trendy A-line skirt is designed for comfort and style. Made with a soft blend of fabrics, it’s perfect for a day out with friends or a fun family outing. Pair it with a top for the perfect casual look.</p>
                       <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                       <a href="#" class="buy-now">ADD TO CARD</a>
                   </div>
               </div>
       
               <div class="image-div">
                   <img src="event image/download6.png">
                   <div class="product-info">
                       <h3>Girls lenga</h3>
                       <p>These sporty shoes are designed for both style and comfort. Ideal for running, jumping, and playing, your little one will love the vibrant colors and lightweight design.</p>
                       <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                       <a href="#" class="buy-now">ADD TO CARD</a>
                   </div>
               </div>
       
               <div class="image-div">
                   <img src="event image/images5.png">
                   <div class="product-info">
                       <h3>Girls birthday frock</h3>
                       <p>This cozy jacket is a must-have for cooler weather. The soft, fleece material keeps your child warm while the stylish design ensures they look good even on chilly days.</p>
                       <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                       <a href="#" class="buy-now">ADD TO CARD</a>
                   </div>
               </div>
       
               <div class="image-div">
                   <img src="event image/istockphoto-1369531129-612x612.jpg">
                   <div class="product-info">
                       <h3>Girls styles dress</h3>
                       <p>These stretchable pants are designed for comfort and freedom of movement. Whether for play, sports, or school, they’re the perfect addition to any casual outfit.</p>
                       <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                       <a href="#" class="buy-now">ADD TO CARD</a>
                   </div>
               </div>
               <div class="image-div">
                <img src="couple-dancing-ther-wedding_1157-93.png">
                <div class="product-info">
                    <h3>Girls styles dress</h3>
                    <p>These stretchable pants are designed for comfort and freedom of movement. Whether for play, sports, or school, they’re the perfect addition to any casual outfit.</p>
                    <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                    <a href="#" class="buy-now">ADD TO CARD</a>
                </div>
            </div>
       
               
       
               <!-- Add more items as needed -->
           </div>
       
      <?php require('inc/footer.php'); ?>
       

</body>
</html>