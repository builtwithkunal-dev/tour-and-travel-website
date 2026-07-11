<?php

session_start();

include 'db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include 'includes/navbar.php';

/* USER EMAIL */

$email = $_SESSION['user'];

/* PACKAGE */

$package_id = $_GET['package_id'];

$packageQuery =
"SELECT * FROM packages
WHERE id='$package_id'";

$packageResult =
mysqli_query($conn,$packageQuery);

$package =
mysqli_fetch_assoc($packageResult);

$message = "";

/* BOOKING */

if(isset($_POST['book_now'])){

    $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $members = $_POST['members'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $special_request = $_POST['special_request'];

    /* VALIDATION */

    if($start_date > $end_date){

        $message = "End date must be after start date";

    }else{

        /* TOTAL PRICE */

        $total_price =
        $package['price'] * $members;

        /* INSERT */

        $sql = "INSERT INTO bookings
        (
        package_id,
        user_email,
        full_name,
        phone,
        members,
        start_date,
        end_date,
        special_request,
        total_price
        )

        VALUES
        (
        '$package_id',
        '$email',
        '$full_name',
        '$phone',
        '$members',
        '$start_date',
        '$end_date',
        '$special_request',
        '$total_price'
        )";

        $result = mysqli_query($conn,$sql);

        if($result){

            $booking_id = mysqli_insert_id($conn);

            header(
            "Location: payment.php?booking_id=$booking_id"
            );

            exit();

        }else{

            $message = "Booking Failed";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Booking</title>

<link rel="stylesheet"
href="css/booking.css">

<link rel="stylesheet"
href="css/navbar.css">

<link rel="stylesheet"
href="css/footer.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<section class="booking-section">

    <!-- LEFT -->

    <div class="package-info">

        <img
        src="uploads/packages/<?php echo $package['image']; ?>">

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

        </div>

    </div>

    <!-- RIGHT -->

    <div class="booking-form">

        <h2>Book This Package</h2>

        <?php
        if($message != ""){
            echo "<p class='message'>$message</p>";
        }
        ?>

        <form method="POST">

            <input
            type="text"
            name="full_name"
            placeholder="Full Name"
            required>

            <input
            type="email"
            value="<?php echo $email; ?>"
            readonly>

            <input
            type="tel"
            name="phone"
            placeholder="Phone Number"
            required>

            <input
            type="number"
            name="members"
            placeholder="Total Members"
            min="1"
            required>

            <label>Start Date</label>

            <input
            type="date"
            name="start_date"
            required>

            <label>End Date</label>

            <input
            type="date"
            name="end_date"
            required>

            <textarea
            name="special_request"
            placeholder="Special Request">
            </textarea>

            <button
            type="submit"
            name="book_now">

            Continue To Payment

            </button>

        </form>

    </div>

</section>

<?php include 'includes/footer.php'; ?>

</body>
</html>