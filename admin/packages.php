<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include '../db.php';

$sql = "SELECT * FROM packages ORDER BY id DESC";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Manage Packages</title>

<link rel="stylesheet"
href="../css/manage-packages.css">

</head>

<body>

<div class="container">

    <div class="top">

        <h1>Manage Packages</h1>

        <a href="add-package.php">
            Add Package
        </a>

    </div>

    <table>

        <tr>

            <th>ID</th>
            <th>Image</th>
            <th>Title</th>
            <th>Location</th>
            <th>Category</th>
            <th>Featured</th>
            <th>Status</th>
            <th>Price</th>
            <th>Days</th>
            <th>Action</th>

        </tr>

        <?php
        while($row = mysqli_fetch_assoc($result)){
        ?>

        <tr>

            <td><?php echo $row['id']; ?></td>

            <td>

                <img
                src="../uploads/packages/<?php echo $row['image']; ?>">

            </td>

            <td><?php echo $row['title']; ?></td>

            <td><?php echo $row['location']; ?></td>
            <td>
                <?php echo $row['category']; ?>
            </td>

            <td>
                <?php echo $row['featured']; ?>
            </td>

            <td>
                <?php echo $row['status']; ?>
            </td>
            <td>₹<?php echo $row['price']; ?></td>

            <td><?php echo $row['days']; ?> Days</td>

            <td>

                <div class="actions">

                    <a
                    class="edit-btn"
                    href="edit-package.php?id=<?php echo $row['id']; ?>">

                    Edit

                    </a>

                    <a
                    class="delete-btn"
                    href="delete-package.php?id=<?php echo $row['id']; ?>">

                    Delete

                    </a>

                </div>
            </td>

        </tr>

        <?php
        }
        ?>

    </table>

</div>

</body>
</html>