<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include '../db.php';

$id = $_GET['id'];

$sql = "DELETE FROM bookings
        WHERE id='$id'";

mysqli_query($conn,$sql);

header("Location: bookings.php");

?>