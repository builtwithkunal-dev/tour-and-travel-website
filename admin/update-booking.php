<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include '../db.php';

$id = $_GET['id'];

$query = "SELECT * FROM bookings
          WHERE id='$id'";

$result = mysqli_query($conn,$query);

$booking = mysqli_fetch_assoc($result);

/* UPDATE */

if(isset($_POST['update'])){

    $booking_status =
    $_POST['booking_status'];

    $payment_status =
    $_POST['payment_status'];

    $sql = "UPDATE bookings

    SET

    booking_status='$booking_status',
    payment_status='$payment_status'

    WHERE id='$id'";

    mysqli_query($conn,$sql);

    header("Location: bookings.php");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Update Booking</title>

<link rel="stylesheet"
href="../css/update-booking.css">

</head>

<body>

<div class="update-container">

    <form method="POST"
    class="update-form">

        <h1>Update Booking</h1>

        <label>Booking Status</label>

        <select name="booking_status">

            <option value="pending">

                Pending

            </option>

            <option value="confirmed">

                Confirmed

            </option>

            <option value="cancelled">

                Cancelled

            </option>

        </select>

        <label>Payment Status</label>

        <select name="payment_status">

            <option value="pending">

                Pending

            </option>

            <option value="paid">

                Paid

            </option>

            <option value="failed">

                Failed

            </option>

        </select>

        <button
        type="submit"
        name="update">

        Update Booking

        </button>

    </form>

</div>

</body>
</html>