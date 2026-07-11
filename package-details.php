<?php

session_start();

include 'db.php';

include 'includes/navbar.php';

$id = $_GET['id'];

$sql = "SELECT * FROM packages
        WHERE id='$id'";

$result = mysqli_query($conn,$sql);

$package = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
<?php echo $package['title']; ?>
</title>

<link rel="stylesheet"
href="css/package-details.css">

<link rel="stylesheet"
href="css/navbar.css">

<link rel="stylesheet"
href="css/footer.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<section class="details">

    <div class="image">

        <img
        src="uploads/packages/<?php echo $package['image']; ?>">

    </div>

    <div class="content">

        <h1>
            <?php echo $package['title']; ?>
        </h1>

        <p class="location">

            <i class="fa-solid fa-location-dot"></i>

            <?php echo $package['location']; ?>

        </p>

        <div class="price">

            ₹<?php echo $package['price']; ?>

        </div>

        <div class="days">

            <?php echo $package['days']; ?> Days Tour
        </div>

        <p class="description">

            <?php echo $package['description']; ?>

        </p>

        <a
        href="booking.php?package_id=<?php echo $package['id']; ?>"
        class="book-btn">

        Book This Package

        </a>

    </div>

</section>

<?php include 'includes/footer.php'; ?>

</body>
</html>