<?php

session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include 'db.php';

$id = $_GET['id'];

/* UPDATE */

$sql = "UPDATE bookings

SET

booking_status='cancelled'

WHERE id='$id'";

mysqli_query($conn,$sql);

header("Location: dashboard.php");

?>