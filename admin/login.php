<?php

session_start();

include '../db.php';

if(isset($_SESSION['admin'])){
    header("Location: dashboard.php");
    exit();
}

$error = "";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins
            WHERE email='$email'
            AND password='$password'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0){

        $_SESSION['admin'] = $email;

        header("Location: dashboard.php");
        exit();

    }else{

        $error = "Invalid Email or Password";

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Admin Login</title>

<link rel="stylesheet"
href="../css/admin-login.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="login-container">

    <form method="POST"
    class="login-form">

        <h2>Admin Login</h2>

        <?php
        if($error != ""){
            echo "<p class='error'>$error</p>";
        }
        ?>

        <div class="input-box">

            <i class="fa-solid fa-envelope"></i>

            <input
            type="email"
            name="email"
            placeholder="Enter Email"
            required>

        </div>

        <div class="input-box">

            <i class="fa-solid fa-lock"></i>

            <input
            type="password"
            name="password"
            placeholder="Enter Password"
            required>

        </div>

        <button
        type="submit"
        name="login">

        Login

        </button>

    </form>

</div>

</body>
</html>