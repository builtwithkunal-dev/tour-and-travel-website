<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include '../db.php';

$sql = "SELECT payments.*,
        bookings.user_email

        FROM payments

        INNER JOIN bookings

        ON payments.booking_id = bookings.id

        ORDER BY payments.id DESC";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Payments</title>

<link rel="stylesheet"
href="../css/payments.css">

</head>

<body>

<div class="container">

    <h1>Payment History</h1>

    <table>

        <tr>

            <th>ID</th>
            <th>User</th>
            <th>Method</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Date</th>

        </tr>

        <?php
        while($row = mysqli_fetch_assoc($result)){
        ?>

        <tr>

            <td>
                <?php echo $row['id']; ?>
            </td>

            <td>
                <?php echo $row['user_email']; ?>
            </td>

            <td>
                <?php echo $row['payment_method']; ?>
            </td>

            <td>
                ₹<?php echo $row['amount']; ?>
            </td>

            <td>
                <?php echo $row['payment_status']; ?>
            </td>

            <td>
                <?php echo $row['created_at']; ?>
            </td>

        </tr>

        <?php
        }
        ?>

    </table>

</div>

</body>
</html>