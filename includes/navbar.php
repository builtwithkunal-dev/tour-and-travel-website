<nav class="navbar">

    <div class="nav-container">

        <div class="logo">
            <img src="img/logo.png">
            <h2>DreamTravel</h2>
        </div>

        <ul class="nav-menu">

            <li><a href="index.php">Home</a></li>
            <li><a href="info.php">Info</a></li>
            <li><a href="packages.php">Packages</a></li>
            <li><a href="services.php">Services</a></li>
            <li><a href="gallery.php">Gallery</a></li>
            <li><a href="contact.php">Contact</a></li>
            
            <?php
            if(isset($_SESSION['user'])){
                echo "<li><a href='dashboard.php'>Dashboard</a></li>";
                echo "<li><a href='logout.php'>Logout</a></li>";
            }
            else{
                echo "<li><a href='login.php'>Login</a></li>";
            }
            ?>

        </ul>

        <div class="hamburger">
            ☰
        </div>

    </div>

</nav>