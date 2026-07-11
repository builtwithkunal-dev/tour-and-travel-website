<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include '../db.php';

$message = "";

if(isset($_POST['add_package'])){

    $title = $_POST['title'];
    $location = $_POST['location'];
    
    $description = $_POST['description'];

    $category = $_POST['category'];

    $featured = $_POST['featured'];

    $price = $_POST['price'];
    $days = $_POST['days'];

    /* IMAGE */

    $imageName = $_FILES['image']['name'];
    $tmpName = $_FILES['image']['tmp_name'];

    move_uploaded_file(
        $tmpName,
        "../uploads/packages/".$imageName
    );

    /* INSERT */
    $sql = "INSERT INTO packages
    (
    title,
    location,
    category,
    featured,
    description,
    image,
    price,
    days
    )

    VALUES
    (
    '$title',
    '$location',
    '$category',
    '$featured',
    '$description',
    '$imageName',
    '$price',
    '$days'
    )";

    $result = mysqli_query($conn,$sql);

    if($result){
        $message = "Package Added Successfully";
    }else{
        $message = "Failed To Add Package";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Add Package</title>

<link rel="stylesheet"
href="../css/add-package.css">

</head>

<body>

<div class="container">

    <form
    method="POST"
    enctype="multipart/form-data"
    class="package-form">

        <h2>Add Package</h2>

        <?php
        if($message != ""){
            echo "<p class='message'>$message</p>";
        }
        ?>

        <input
        type="text"
        name="title"
        placeholder="Package Title"
        required>

        <input
        type="text"
        name="location"
        placeholder="Location"
        required>
        <select
        name="category"
        required>

            <option value="">
                Select Category
            </option>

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
        <textarea
        name="description"
        placeholder="Description"
        required>
        </textarea>

        <input
        type="number"
        name="price"
        placeholder="Price"
        required>

        <input
        type="number"
        name="days"
        placeholder="Total Days"
        required>

        <input
        type="file"
        name="image"
        required>
        <label>Featured Package</label>

        <select name="featured">

            <option value="no">
                No
            </option>

            <option value="yes">
                Yes
            </option>

        </select>
        <button
        type="submit"
        name="add_package">

        Add Package

        </button>

    </form>

</div>

</body>
</html>