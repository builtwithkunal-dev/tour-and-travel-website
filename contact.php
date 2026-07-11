<?php

session_start();
include 'includes/navbar.php';
include 'db.php';

if(isset($_POST['submit'])){

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contacts
    (fullname,email,message)

    VALUES
    ('$fullname','$email','$message')";

    $result = mysqli_query($conn,$sql);

    if($result){
        echo "<script>alert('Message Sent Successfully')</script>";
    }
    else{
        echo "<script>alert('Message Failed')</script>";
    }

}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact Us</title>

    <link rel="stylesheet" href="css/contact.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/navbar.css">
<link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

    <section class="contact">

        <div class="content">

            <h2>Contact Us</h2>

            <p>
                Feel free to contact us for travel booking,
                tour guidance and customer support.
            </p>

        </div>

        <div class="container">

            <!-- LEFT SIDE -->

            <div class="contactInfo">

                <div class="box">

                    <div class="icon">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>

                    <div class="text">

                        <h3>Address</h3>

                        <p>
                            JV Jain College Saharanpur
                        </p>

                    </div>

                </div>

                <div class="box">

                    <div class="icon">
                        <i class="fa-solid fa-phone"></i>
                    </div>

                    <div class="text">

                        <h3>Phone</h3>

                        <p>9368836901</p>

                    </div>

                </div>

                <div class="box">

                    <div class="icon">
                        <i class="fa-solid fa-envelope"></i>
                    </div>

                    <div class="text">

                        <h3>Email</h3>

                        <p>dreamtravel@gmail.com</p>

                    </div>

                </div>

            </div>

            <!-- RIGHT SIDE -->

            <div class="contactForm">

                <form method="POST">

                    <h2>Send Message</h2>

                    <div class="inputBox">

                        
                        <input
                        type="text"
                        name="fullname"
                        required>
                        <span>Full Name</span>

                    </div>

                    <div class="inputBox">

                        
                        <input
                        type="email"
                        name="email"
                        required>
                        <span>Email</span>

                    </div>

                    <div class="inputBox">

                        
                        <textarea
                        name="message"
                        required>
                        </textarea>
                        <span>Type your Message...</span>

                    </div>

                    <div class="inputBox">

                                            
                        <input
                        type="submit"
                        value="Send"
                        name="submit">
                    </div>

                </form>

            </div>

        </div>

    </section>
    <?php include 'includes/footer.php'; ?>
    

    <script src="js/navbar.js"></script>
    <script src="js/main.js"></script>
</body>

</html>