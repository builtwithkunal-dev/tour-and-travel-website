<?php
session_start();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Gallery</title>

    <link rel="stylesheet" href="css/footer.css">

    <link rel="stylesheet" href="css/navbar.css">

    <link rel="stylesheet" href="css/gallery.css">

</head>

<body>
<?php include 'includes/navbar.php'; ?>
<div class="gallery-container">

    <div class="gallery-heading">

        <h1>Travel Gallery</h1>

        <p>
            Explore beautiful destinations,
            luxury resorts and unforgettable adventures.
        </p>

    </div>

    <div class="gallery">

        <!-- CARD -->

        <div class="gallery-card">

            <img src="img/water.hd.jpeg" alt="Waterfall">

            <div class="overlay">

                <h3>Beautiful Waterfalls</h3>

            </div>

        </div>

        <!-- CARD -->

        <div class="gallery-card">

            <img src="img/sea.hd.jpeg" alt="Sea">

            <div class="overlay">

                <h3>Sea Adventure</h3>

            </div>

        </div>

        <!-- CARD -->

        <div class="gallery-card">

            <img src="img/mountain.jpeg" alt="Mountain">

            <div class="overlay">

                <h3>Mountain Tours</h3>

            </div>

        </div>

        <!-- CARD -->

        <div class="gallery-card">

            <img src="img/fall.hd.jpeg" alt="Nature">

            <div class="overlay">

                <h3>Nature Beauty</h3>

            </div>

        </div>

        <!-- CARD -->

        <div class="gallery-card">

            <img src="img/pool.hd.jpeg" alt="Pool">

            <div class="overlay">

                <h3>Luxury Resorts</h3>

            </div>

        </div>

        <!-- CARD -->

        <div class="gallery-card">

            <img src="img/lotus.jpg" alt="Lotus">

            <div class="overlay">

                <h3>Lotus Temple</h3>

            </div>

        </div>

        <!-- CARD -->

        <div class="gallery-card">

            <img src="img/indiaGate.jpg" alt="India Gate">

            <div class="overlay">

                <h3>India Gate</h3>

            </div>

        </div>

        <!-- CARD -->

        <div class="gallery-card">

            <img src="img/jaipur1.jpg" alt="Jaipur">

            <div class="overlay">

                <h3>Jaipur City</h3>

            </div>

        </div>

        <!-- CARD -->

        <div class="gallery-card">

            <img src="img/kedarnath.jpeg" alt="Kedarnath">

            <div class="overlay">

                <h3>Kedarnath Temple</h3>

            </div>

        </div>

    </div>

</div>
<?php include 'includes/footer.php'; ?>
<script src="js/navbar.js"></script>

<script src="js/main.js"></script>

</body>

</html>