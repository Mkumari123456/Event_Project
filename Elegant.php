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
            border: 2px solid #4b20e7;
            background-image: linear-gradient(lightgreen, blue,#f50993);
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
        <h1> BANQUET DECORATIONS</h1>
    </header>

    <div class="container">
        <div class="image-div">
            <img src="event image/download (1).png" alt="">
            <div class="product-info">
                <h3>Golden Canopy Setup</h3>
                <p>A beautiful outdoor wedding setup with a transparent tent,golden drapes,and floral aisle decorations-perfect for the main ceremony or vows.</p>
                <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                <a href="#" class="buy-now">ADD TO CARD</a>
            </div>
        </div>

        <div class="image-div">
            <img src="event image/download (2).png">
            <div class="product-info">
                <h3>Floral Garden Dining Setup</h3>
                <p>An elegant pink and white floral arrangement, ideal for wedding receptions or mehndi functions,offering a soft, romantic garden vibe.</p>
                <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                <a href="#" class="buy-now">ADD TO CARD</a>
            </div>
        </div>

        <div class="image-div">
            <img src="event image/download (3).png">
            <div class="product-info">
                <h3>Royal Pink Hall Setup</h3>
                <p>A luxuriours indoor setup with chandeliers and rich pink lighting, prefect for sangeet,engagement,or grand receptions.</p>
                <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                <a href="#" class="buy-now">ADD TO CARD</a>
            </div>
        </div>

        <div class="image-div">
            <img src="event image/event 4.png">
            <div class="product-info">
                <h3>Ethereal Garden Vows</h3>
                <p>perfect for the outdoor scence with the white gazebo and lush greenery-an airy,tranquil setting.</p>
                <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                <a href="#" class="buy-now">ADD TO CARD</a>
            </div>
        </div>

        <div class="image-div">
            <img src="event image/images.png">
            <div class="product-info">
                <h3>Golden Glitz Garden Hall</h3>
                <p>Suits the indoor ballroom filed with golden drapes and twinkling lights-luxurious and festive.</p>
                <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                <a href="#" class="buy-now">ADD TO CARD</a>
            </div>
        </div>

        <div class="image-div">
            <img src="event image/images3.png">
            <div class="product-info">
                <h3>Golden Glitz Garden Hall</h3>
                <p>Suits the indoor ballroom filed with golden drapes and twinkling lights-luxurious and festive.</p>
                <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                <a href="#" class="buy-now">ADD TO CARD</a>
            </div>
        </div>

        <div class="image-div">
            <img src="event image/istockphoto-1224619953-640x640.jpg">
            <div class="product-info">
                <h3>Velvent Drapes Garden Hall</h3>
                <p>An indoor venue where the ceiling is lined with rich, velvent-look drapes and round tables are accented with lush green centerpieces.</p>
                <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                <a href="#" class="buy-now">ADD TO CARD</a>
            </div>
        </div>

        <div class="image-div">
            <img src="event image/photo-1560332218-4d266ab9793a.png">
            <div class="product-info">
                <h3>Sage Ribbon Banqute</h3>
                <p>A reception space featuring white chairstied with soft sage-green bows and tables set for an elegant dinner.</p>
                <p class="price">₹1,199 <span>₹2,499</span> (52% off)</p>
                <a href="#" class="buy-now">ADD TO CARD</a>
            </div>
        </div>

        <!-- Add more items as needed -->
    </div>
    <?php require('inc/footer.php'); ?>

</body>
</html>
