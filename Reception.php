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
                   background-color: #0014ff;
                   background-image: linear-gradient(lightgreen, blue,#f10b8a);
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
                   border: 2px solid #4b20e7;
                   border-radius: 5px;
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
               <h1> RECEPTION WEDDING</h1>
           </header>
           <!-- Video Section -->
  <section id="video">
    <div class="video-container">
      <video autoplay muted loop controls>
        <source src="event image/157657-815175893_tiny.mp4" type="video/mp4" />
        
      </video>
    </div>
  </section>
       
           <div class="container">
               <div class="image-div">
                   <img src="240_F_420230944_5zUmrpR5akRiCEZhhRtapMkpvd67Hw7C.jpg">
                   <div class="product-info">
                       <h3>Crimson Glow Lounge</h3>
                       <p>A deep-red backdrop sprinkled with warm twinkle lights and a plush sofa,radiating intimate luxury the moment guests enter.</p>
                       <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                       <a href="#" class="buy-now">ADD TO CARD</a>
                   </div>
               </div>
       
               <div class="image-div">
                   <img src="event image/240_F_808419588_lLRDScBc3Q4cEdWPOiqgfACLa4wVmHrM.jpg">
                   <div class="product-info">
                       <h3>Sapphire Bloom Stage</h3>
                       <p>Rich blue drapery framed by creamy floral garlands and a central white setting, giving the couple a regal,romantic spotlight.</p>
                       <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                       <a href="#" class="buy-now">ADD TO CARD</a>
                   </div>
               </div>
       
               <div class="image-div">
                   <img src="1000_F_489565355_Gt1l1IjgvmkbrNoeFzl3Vq13oUCMcP5B.jpg">
                   <div class="product-info">
                       <h3>Blossom Canopy pavilon</h3>
                       <p>A mandap-style canopy draped in pink and trimmed with fresh blooms, creating a vibrant focal point for traditional rituals.</p>
                       <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                       <a href="#" class="buy-now">ADD TO CARD</a>
                   </div>
               </div>
       
               <div class="image-div">
                   <img src="240_F_420230944_5zUmrpR5akRiCEZhhRtapMkpvd67Hw7C.jpg">
                   <div class="product-info">
                       <h3>Royal Wedding Stage </h3>
                       <p>A luxurious wedding stage featuring an ornate sofa, floral borders,and ambient lighting.</p>
                       <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                       <a href="#" class="buy-now">ADD TO CARD</a>
                   </div>
               </div>
       
               <div class="image-div">
                   <img src="240_F_378021804_AC84UAShTP2nmcvVXyUyK0MfpDRnfdXg.jpg">
                   <div class="product-info">
                       <h3>Elegant Reception Celebration Decor</h3>
                       <p>A beautifully decorations stage with pink and purple floral arrangements, suitables for a grand reception or party event.</p>
                       <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                       <a href="#" class="buy-now">ADD TO CARD</a>
                   </div>
               </div>
       
               <div class="image-div">
                   <img src="event image/1000_F_526470314_rfN2RFk9GNFFcrk1cmMV7f6grhL7SgkL.jpg">
                   <div class="product-info">
                       <h3>grand Reception Hall Ambience</h3>
                       <p>A richly decorated Banquet hall with chandeliers and floral hangings ,ideal for wedding or upscale events.</p>
                       <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                       <a href="#" class="buy-now">ADD TO CARD</a>
                   </div>
               </div>
       
               
       
               <!-- Add more items as needed -->
           </div>
       
       <?php require('inc/footer.php'); ?>
</body>
</html>