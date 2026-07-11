<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include '../db.php';

$id = $_GET['id'];

/* FETCH */

$query = "SELECT * FROM packages
          WHERE id='$id'";

$result = mysqli_query($conn,$query);

$package = mysqli_fetch_assoc($result);

$message = "";

/* UPDATE */

if(isset($_POST['update_package'])){

    $title = $_POST['title'];

    $location = $_POST['location'];

    $category = $_POST['category'];

    $featured = $_POST['featured'];

    $status = $_POST['status'];

    $description = $_POST['description'];

    $price = $_POST['price'];

    $days = $_POST['days'];

    /* IMAGE */

    $imageName = $_FILES['image']['name'];

    if($imageName != ""){

        $tmpName =
        $_FILES['image']['tmp_name'];

        move_uploaded_file(
            $tmpName,
            "../uploads/packages/".$imageName
        );

    }else{

        $imageName = $package['image'];
    }

    /* UPDATE QUERY */

    $sql = "UPDATE packages

    SET

    title='$title',
    location='$location',
    category='$category',
    featured='$featured',
    status='$status',
    description='$description',
    image='$imageName',
    price='$price',
    days='$days'

    WHERE id='$id'";

    $update =
    mysqli_query($conn,$sql);

    if($update){

        $message =
        "Package Updated Successfully";

        header("Refresh:1");

    }else{

        $message =
        "Failed To Update Package";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Edit Package</title>

<link rel="stylesheet"
href="../css/add-package.css">

</head>

<body>

<div class="container">

    <form
    method="POST"
    enctype="multipart/form-data"
    class="package-form">

        <h2>Edit Package</h2>

        <?php
        if($message != ""){
            echo "<p class='message'>$message</p>";
        }
        ?>

        <input
        type="text"
        name="title"
        value="<?php echo $package['title']; ?>"
        required>

        <input
        type="text"
        name="location"
        value="<?php echo $package['location']; ?>"
        required>

        <select name="category">

            <option value="Adventure">
                Adventure
            </option>

            <option value="Beach">
                Beach
            </option>

            <option value="Temple">
                Temple
            </option>

            <option value="Mountain">
                Mountain
            </option>

            <option value="Historical">
                Historical
            </option>

        </select>

        <select name="featured">

            <option value="yes">
                Yes
            </option>

            <option value="no">
                No
            </option>

        </select>

        <select name="status">

            <option value="active">
                Active
            </option>

            <option value="inactive">
                Inactive
            </option>

        </select>

        <textarea
        name="description"
        required><?php echo $package['description']; ?></textarea>

        <input
        type="number"
        name="price"
        value="<?php echo $package['price']; ?>"
        required>

        <input
        type="number"
        name="days"
        value="<?php echo $package['days']; ?>"
        required>

        <p>Current Image</p>

        <img
        src="../uploads/packages/<?php echo $package['image']; ?>"
        width="100%"
        style="
        height:220px;
        object-fit:cover;
        border-radius:12px;
        margin-bottom:20px;
        ">

        <input
        type="file"
        name="image">

        <button
        type="submit"
        name="update_package">

        Update Package

        </button>

    </form>

</div>

</body>
</html>