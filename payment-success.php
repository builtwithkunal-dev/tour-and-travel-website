<?php

session_start();

include 'db.php';

$booking_id = $_POST['booking_id'];

$payment_method =
$_POST['payment_method'];

/* BOOKING */

$bookingQuery =
"SELECT * FROM bookings
WHERE id='$booking_id'";

$bookingResult =
mysqli_query($conn,$bookingQuery);

$booking =
mysqli_fetch_assoc($bookingResult);

/* INSERT PAYMENT */

$insertPayment = "INSERT INTO payments
(
booking_id,
payment_method,
amount,
payment_status
)

VALUES
(
'$booking_id',
'$payment_method',
'".$booking['total_price']."',
'paid'
)";

mysqli_query($conn,$insertPayment);

/* UPDATE BOOKING */

$updateBooking = "UPDATE bookings

SET

payment_status='paid',
booking_status='confirmed'

WHERE id='$booking_id'";

mysqli_query($conn,$updateBooking);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Payment Success</title>

<link rel="stylesheet"
href="css/payment-success.css">

</head>

<body>

<div class="success-box">

    <h1>Payment Successful</h1>

    <p>
        Your booking has been confirmed.
    </p>

    <a href="packages.php">
        Back To Packages
    </a>

</div>

</body>
</html>