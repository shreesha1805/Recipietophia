<?php
include "db.php";

$title = $_POST['title'];
$description = $_POST['description'];

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

$folder = "uploads/".$image;

move_uploaded_file($tmp,$folder);

$sql = "INSERT INTO recipes(title,description,image)
VALUES('$title','$description','$image')";

mysqli_query($conn,$sql);

header("Location:view.php");
?>