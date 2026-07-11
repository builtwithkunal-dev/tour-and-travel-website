<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include '../db.php';

/* SEARCH */

$search = "";

if(isset($_GET['search'])){
    $search = $_GET['search'];
}

/* QUERY */

$sql = "SELECT bookings.*,
        packages.title

        FROM bookings

        INNER JOIN packages

        ON bookings.package_id = packages.id

        WHERE

        packages.title LIKE '%$search%'

        OR

        bookings.user_email LIKE '%$search%'

        ORDER BY bookings.id DESC";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Manage Bookings</title>

<link rel="stylesheet"
href="../css/admin-bookings.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="container">

    <!-- TOP -->

    <div class="top-section">

        <h1>Manage Bookings</h1>

        <form method="GET">

            <input
            type="text"
            name="search"
            placeholder="Search booking..."
            value="<?php echo $search; ?>">

            <button type="submit">

                Search

            </button>

        </form>

    </div>

    <!-- TABLE -->

    <div class="table-container">

        <table>

            <tr>

                <th>ID</th>
                <th>Package</th>
                <th>User</th>
                <th>Phone</th>
                <th>Members</th>
                <th>Total</th>
                <th>Booking</th>
                <th>Payment</th>
                <th>Action</th>

            </tr>

            <?php
            while($row = mysqli_fetch_assoc($result)){
            ?>

            <tr>

                <td>
                    <?php echo $row['id']; ?>
                </td>

                <td>
                    <?php echo $row['title']; ?>
                </td>

                <td>
                    <?php echo $row['user_email']; ?>
                </td>

                <td>
                    <?php echo $row['phone']; ?>
                </td>

                <td>
                    <?php echo $row['members']; ?>
                </td>

                <td>
                    ₹<?php echo $row['total_price']; ?>
                </td>

                <td>

                    <span class="booking-status">

                        <?php
                        echo $row['booking_status'];
                        ?>

                    </span>

                </td>

                <td>

                    <span class="payment-status">

                        <?php
                        echo $row['payment_status'];
                        ?>

                    </span>

                </td>

                <td>

                    <div class="actions">

                        <a
                        class="update-btn"

                        href="update-booking.php?id=<?php echo $row['id']; ?>">

                        Update

                        </a>

                        <a
                        class="delete-btn"

                        href="delete-booking.php?id=<?php echo $row['id']; ?>">

                        Delete

                        </a>

                    </div>

                </td>

            </tr>

            <?php
            }
            ?>

        </table>

    </div>

</div>

</body>
</html>