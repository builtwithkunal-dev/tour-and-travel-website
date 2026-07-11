<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include '../db.php';

/* TOTAL BOOKINGS */

$bookingQuery =
"SELECT COUNT(*) AS total FROM bookings";

$bookingResult =
mysqli_query($conn,$bookingQuery);

$bookingData =
mysqli_fetch_assoc($bookingResult);

$totalBookings = $bookingData['total'];

/* TOTAL USERS */

$userQuery =
"SELECT COUNT(*) AS total FROM users";

$userResult =
mysqli_query($conn,$userQuery);

$userData =
mysqli_fetch_assoc($userResult);

$totalUsers = $userData['total'];

/* TOTAL MESSAGES */

$totalMessagesQuery = "SELECT COUNT(*) AS total FROM contacts";
$totalMessagesResult = mysqli_query($conn,$totalMessagesQuery);
$totalMessagesData = mysqli_fetch_assoc($totalMessagesResult);

$totalMessages = $totalMessagesData['total'];


$contactQuery = "SELECT * FROM contacts ORDER BY id DESC";
$contactResult = mysqli_query($conn,$contactQuery);


?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<link rel="stylesheet"
href="../css/admin-dashboard.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->

    <div class="sidebar">

        <h2>DreamTravel</h2>

        <ul>
            <li>
                <a href="dashboard.php">
                    <i class="fa-solid fa-house"></i>
                    Dashboard
                </a>
            </li>

            <li>
                <a href="packages.php">
                    <i class="fa-solid fa-box"></i>
                    Packages
                </a>
            </li>

            <li>
                <a href="bookings.php">
                    <i class="fa-solid fa-plane"></i>
                    Bookings
                </a>
            </li>

            <li>
                <a href="payments.php">
                    <i class="fa-solid fa-credit-card"></i>
                    Payments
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

        <h1>Admin Dashboard</h1>

        <div class="cards">

            <div class="card" >

                <i class="fa-solid fa-plane"></i>

                <h2>
                    <?php echo $totalBookings; ?>
                </h2>

                <p>Total Bookings</p>

            </div>

            <div class="card">

                <i class="fa-solid fa-users"></i>

                <h2>
                    <?php echo $totalUsers; ?>
                </h2>

                <p>Total Users</p>

            </div>
            <div class="card">

                <div class="icon orange">
                    <i class="fa-solid fa-envelope"></i>
                </div>

                <h2><?php echo $totalMessages; ?></h2>

                <p>Messages</p>

            </div>

        </div>

        <div class="table-section" id="messages">

            <h2>Contact Messages</h2>

            <div class="table-responsive">

                <table>

                    <tr>

                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>

                    </tr>

                    <?php
                    while($contact = mysqli_fetch_assoc($contactResult)){
                    ?>

                    <tr>

                        <td><?php echo $contact['id']; ?></td>

                        <td><?php echo $contact['fullname']; ?></td>

                        <td><?php echo $contact['email']; ?></td>

                        <td><?php echo $contact['message']; ?></td>

                    </tr>

                    <?php
                    }
                    ?>

                </table>

            </div>

        </div>
    </div>

    

</div>

</body>
</html>