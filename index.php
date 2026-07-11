<?php
session_start();
include 'includes/navbar.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>DreamTravel Website</title>
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/footer.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>


    <section class="background firstSection">

        <div class="box-main">

            <div class="firstHalf">

                <p class="text-big">
                    We Explore Our Tourist's Experience Here
                </p>

                <p class="text-small">
                    In this travelling enthusiast world, we explore tourism,
                    attractive places and provide our best services to the customer visiting us.
                </p>

                <div class="buttons">

                    <button class="btn">
                        <a href="packages.php">Book A Tour</a>
                    </button>

                    <button class="btn">
                        <a href="gallery.php">Gallery</a>
                    </button>

                </div>
                <div class="hero-stats">

                    <div class="stat-box">
                        <h2>5000+</h2>
                        <p>Happy Travelers</p>
                    </div>

                    <div class="stat-box">
                        <h2>120+</h2>
                        <p>Destinations</p>
                    </div>

                    <div class="stat-box">
                        <h2>4.9★</h2>
                        <p>Customer Rating</p>
                    </div>

                </div>
            </div>

            <div class="secondHalf">

                <a href="login.php">
                    <img src="img/login2.jpg">
                </a>

            </div>

        </div>

    </section>
    <?php include 'includes/footer.php'; ?>
    <script src="js/navbar.js"></script>
    <script src="js/main.js"></script>
</body>

</html>