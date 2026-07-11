<?php

session_start();

include 'db.php';

include 'includes/navbar.php';

/* FETCH PACKAGES */

$sql = "SELECT * FROM packages

WHERE status='active'

ORDER BY id DESC";
$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Packages</title>

<link rel="stylesheet"
href="css/packages.css">

<link rel="stylesheet"
href="css/navbar.css">

<link rel="stylesheet"
href="css/footer.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<section class="packages">

    <div class="main-txt">

        <h3>Travel Packages</h3>

        <p>
            Discover beautiful destinations
            and book your next adventure.
        </p>

    </div>

    <div class="card-content">

        <?php
        while($row = mysqli_fetch_assoc($result)){
        ?>

        <div class="row">

            <div class="badge">
                <?php echo $row['days']; ?> Days
            </div>

            <img
            src="uploads/packages/<?php echo $row['image']; ?>"
            alt="package">

            <div class="card-body">

                <h3>
                    <?php echo $row['title']; ?>
                </h3>

                <p class="location">

                    <i class="fa-solid fa-location-dot"></i>

                    <?php echo $row['location']; ?>

                </p>

                <p>

                    <?php
                    echo substr(
                        $row['description'],
                        0,
                        100
                    );
                    ?>...

                </p>

                <div class="price">

                    ₹<?php echo $row['price']; ?>

                </div>

                <div class="buttons">

                    <a
                    href="package-details.php?id=<?php echo $row['id']; ?>"
                    class="details-btn">

                    View Details

                    </a>

                    <a
                    href="booking.php?package_id=<?php echo $row['id']; ?>"
                    class="book-btn">

                    Book Now

                    </a>

                </div>

            </div>

        </div>

        <?php
        }
        ?>

    </div>

</section>

<?php include 'includes/footer.php'; ?>

</body>
</html>