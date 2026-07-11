<?php

session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include 'db.php';

include 'includes/navbar.php';

/* USER EMAIL */

$email = $_SESSION['user'];

/* BOOKINGS */

$query = "SELECT bookings.*,
          packages.title,
          packages.image,
          packages.location

          FROM bookings

          INNER JOIN packages

          ON bookings.package_id = packages.id

          WHERE bookings.user_email='$email'

          ORDER BY bookings.id DESC";

$result = mysqli_query($conn,$query);

/* TOTAL BOOKINGS */

$totalQuery =
"SELECT COUNT(*) AS total
FROM bookings
WHERE user_email='$email'";

$totalResult =
mysqli_query($conn,$totalQuery);

$totalData =
mysqli_fetch_assoc($totalResult);

$totalBookings =
$totalData['total'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>User Dashboard</title>

<link rel="stylesheet"
href="css/dashboard.css">

<link rel="stylesheet"
href="css/navbar.css">

<link rel="stylesheet"
href="css/footer.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<section class="dashboard">

    <!-- SIDEBAR -->

    <div class="sidebar">

        <div class="profile">

            <div class="circle">

                <i class="fa-solid fa-user"></i>

            </div>

            <h3>User Panel</h3>

            <p><?php echo $email; ?></p>

        </div>

        <ul>

            <li>

                <a href="dashboard.php">

                    <i class="fa-solid fa-table"></i>

                    Dashboard

                </a>

            </li>

            <li>

                <a href="packages.php">

                    <i class="fa-solid fa-plane"></i>

                    Packages

                </a>

            </li>

            <li>

                <a href="logout.php">

                    <i class="fa-solid fa-right-from-bracket"></i>

                    Logout

                </a>

            </li>

        </ul>

    </div>

    <!-- MAIN -->

    <div class="main-content">

        <div class="top-section">

            <h1>My Bookings</h1>

            <div class="stats">

                <div class="stat-card">

                    <i class="fa-solid fa-plane"></i>

                    <h2>
                        <?php echo $totalBookings; ?>
                    </h2>

                    <p>Total Bookings</p>

                </div>

            </div>

        </div>

        <!-- BOOKINGS -->

        <div class="bookings-grid">

            <?php
            while($row = mysqli_fetch_assoc($result)){
            ?>

            <div class="booking-card">

                <img
                src="uploads/packages/<?php echo $row['image']; ?>">

                <div class="card-content">

                    <h2>
                        <?php echo $row['title']; ?>
                    </h2>

                    <p class="location">

                        <i class="fa-solid fa-location-dot"></i>

                        <?php echo $row['location']; ?>

                    </p>

                    <div class="details">

                        <p>

                            <strong>Members:</strong>

                            <?php echo $row['members']; ?>

                        </p>

                        <p>

                            <strong>Start:</strong>

                            <?php echo $row['start_date']; ?>

                        </p>

                        <p>

                            <strong>End:</strong>

                            <?php echo $row['end_date']; ?>

                        </p>

                        <p>

                            <strong>Total:</strong>

                            ₹<?php echo $row['total_price']; ?>

                        </p>

                    </div>

                    <!-- STATUS -->

                    <div class="status-section">

                        <span class="booking-status">

                            <?php
                            echo $row['booking_status'];
                            ?>

                        </span>

                        <span class="payment-status">

                            <?php
                            echo $row['payment_status'];
                            ?>

                        </span>

                    </div>

                    <!-- BUTTON -->

                    <?php
                    if($row['booking_status']
                    != 'cancelled'){
                    ?>

                    <a
                    href="cancel-booking.php?id=<?php echo $row['id']; ?>"
                    class="cancel-btn">

                    Cancel Booking

                    </a>

                    <?php
                    }
                    ?>

                </div>

            </div>

            <?php
            }
            ?>

        </div>

    </div>

</section>

<?php include 'includes/footer.php'; ?>

</body>
</html>