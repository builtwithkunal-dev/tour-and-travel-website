<?php

include 'db.php';
include 'includes/navbar.php';
if(isset($_POST['register'])){

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $check = "SELECT * FROM users WHERE email='$email'";

    $result = mysqli_query($conn,$check);

    if(mysqli_num_rows($result) > 0){

        echo "<script>alert('Email Already Exists')</script>";

    }
    else{

        $sql = "INSERT INTO users
        (fullname,email,password)

        VALUES
        ('$fullname','$email','$password')";

        $insert = mysqli_query($conn,$sql);

        if($insert){

            
            echo "<script>
            alert('Registration Successful');
            window.location='login.php';
            </script>";
        

        }
        else{

            echo "<script>alert('Registration Failed')</script>";
        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/navbar.css">
    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Register</title>

    <link rel="stylesheet" href="css/login.css">

</head>

<body>

    <div class="container">

        <div class="form-box">

            <h1>Register</h1>
            <p class="auth-text">
                Create your DreamTravel account and start exploring.
            </p>
            <form method="POST">

                <div class="input-group">

                    <div class="input-field">

                        <input
                        type="text"
                        placeholder="Full Name"
                        name="fullname"
                        required>

                    </div>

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
                    name="register">

                    Register

                    </button>

                </div>

                <br>

                <p>
                    Already have account?

                    <a href="login.php">

                    Login Here

                    </a>
                </p>

            </form>

        </div>

    </div>
    <script src="js/navbar.js"></script>
    <script src="js/main.js"></script>
</body>

</html>