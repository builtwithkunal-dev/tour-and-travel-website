<?php

session_start();

include 'db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$booking_id = $_GET['booking_id'];

$query = "SELECT * FROM bookings
          WHERE id='$booking_id'";

$result = mysqli_query($conn,$query);

$booking = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Dummy Payment</title>

<link rel="stylesheet"
href="css/payment.css">

</head>

<body>

<div class="payment-container">

    <div class="payment-box">

        <h1>Dummy Payment</h1>

        <h2>
            Total Amount:
            ₹<?php echo $booking['total_price']; ?>
        </h2>

        <form
        action="payment-success.php"
        method="POST">

            <input
            type="hidden"
            name="booking_id"
            value="<?php echo $booking_id; ?>">

            <select
            name="payment_method"
            required>

                <option value="">
                    Select Payment Method
                </option>

                <option value="UPI">
                    UPI
                </option>

                <option value="Card">
                    Card
                </option>

                <option value="Net Banking">
                    Net Banking
                </option>

                <option value="Cash">
                    Cash
                </option>

            </select>

            <button type="submit">

                Pay Now

            </button>

        </form>

    </div>

</div>

</body>
</html>