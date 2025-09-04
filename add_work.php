<?php
include "../config.php";
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $link = $_POST['link'];

    $image = $_FILES['image']['name'];
    $target = "../uploads/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    $sql = "INSERT INTO works (title, category, price, image, link) 
            VALUES ('$title', '$category', '$price', '$image', '$link')";
    $conn->query($sql);

    header("Location: dashboard.php");
}
?>
<form method="POST" enctype="multipart/form-data">
  <input type="text" name="title" placeholder="Title" required><br>
  <input type="text" name="category" placeholder="Category" required><br>
  <input type="text" name="price" placeholder="Price"><br>
  <input type="text" name="link" placeholder="Link"><br>
  <input type="file" name="image" required><br>
  <button type="submit">Add Work</button>
</form>
