<?php

session_start();
include 'includes/navbar.php';
include 'db.php';

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users
    WHERE email='$email'
    AND password='$password'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0){

        $_SESSION['user'] = $email;

        header("Location: dashboard.php");

    }
    else{

        echo "<script>alert('Invalid Email or Password')</script>";

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/navbar.css">
    <title>Login</title>

    <link rel="stylesheet" href="css/login.css">

</head>

<body>

    <div class="container">

        <div class="form-box">

            <h1>Login</h1>
            <p class="auth-text">
                Welcome back! Login to continue your travel journey.
            </p>
            <form method="POST">

                <div class="input-group">

                    <div class="input-field">

                        <input
                        type="email"
                        placeholder="Email"
                        name="email"
                        required>

                    </div>

                    <div class="input-field">

                        <input
                        type="password"
                        placeholder="Password"
                        name="password"
                        required>

                    </div>

                </div>

                <div class="btn-field">

                    <button
                    type="submit"
                    name="login">

                    Login

                    </button>

                </div>

                <br>

                <p>
                    Don't have account?

                    <a href="register.php">

                    Register Here

                    </a>
                </p>

            </form>

        </div>

    </div>
    <script src="js/navbar.js"></script>
    <script src="js/main.js"></script>
</body>

</html>