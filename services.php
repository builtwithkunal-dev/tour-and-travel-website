<?php
session_start();
include 'includes/navbar.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/navbar.css">
    <title>Services</title>

    <link rel="stylesheet" href="css/services.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

    <div class="container">

        <h1 class="heading">Services</h1>

        <div class="box-container">

            <!-- BOX 1 -->

            <div class="box">

                <img src="img/worldwide.png" alt="logo">

                <h3>WorldWide Tours</h3>

                <p>
                    World Tour commonly known as the Love Yourself World Tour.
                    Travel the world with us.
                </p>

                <a href="#" class="btn">Read More</a>

            </div>

            <!-- BOX 2 -->

            <div class="box">

                <img src="img/hotel3.png" alt="logo">

                <h3>Hotel Reservation</h3>

                <p>
                    Book hotel reservations on the official site to get
                    best price guarantee and instant confirmation.
                </p>

                <a href="#" class="btn">Read More</a>

            </div>

            <!-- BOX 3 -->

            <div class="box">

                <img src="img/management.png" alt="logo">

                <h3>Management</h3>

                <p>
                    Manage all aspects of tours, hotels, guides,
                    routes and travel planning.
                </p>

                <a href="#" class="btn">Read More</a>

            </div>

            <!-- BOX 4 -->

            <div class="box">

                <img src="img/flight.png" alt="logo">

                <h3>Flights</h3>

                <p>
                    Compare cheap flight bookings from major airlines
                    and online travel agents.
                </p>

                <a href="#" class="btn">Read More</a>

            </div>

            <!-- BOX 5 -->

            <div class="box">

                <img src="img/cust.png" alt="logo">

                <h3>Customer Care</h3>

                <p>
                    We try to provide the best customer care experience
                    so problems are solved quickly.
                </p>

                <a href="#" class="btn">Read More</a>

            </div>

            <!-- BOX 6 -->

            <div class="box">

                <img src="img/customercare2.png" alt="logo">

                <h3>Tour Advisor</h3>

                <p>
                    Get advice from our advisors on where to stay,
                    tours and travel savings.
                </p>

                
                <a href="contact.php" class="btn">
                    Explore More
                </a>
            </div>

        </div>

    </div>


    <?php include 'includes/footer.php'; ?>
    <script src="js/navbar.js"></script>
    <script src="js/main.js"></script>
</body>

</html>