<?php
include "db.php";
?>

<!DOCTYPE html>
<html>
<head>

<title>Recipe Gallery</title>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>

body{
font-family:Arial;
background:#f2f2f2;
}

.gallery{
display:flex;
flex-wrap:wrap;
}

.card{
width:250px;
background:white;
margin:20px;
padding:10px;
box-shadow:0 0 10px gray;
text-align:center;
<a href="delete.php?id=<?php echo $row['id']; ?>">
<button>Delete</button>
</a>
}

.card img{
width:200px;
height:150px;
transition: transform 0.4s;
}

.card img:hover{
transform: scale(1.3);
}
</style>

<script>

$(document).ready(function(){

$("img").hover(function(){
$(this).css("transform","scale(1.5)");
},
function(){
$(this).css("transform","scale(1)");
});

});

</script>

</head>

<body>

<h2 align="center">Recipe Gallery</h2>

<div class="gallery">

<?php

$sql="SELECT * FROM recipes";
$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result)){

?>

<div class="card">

<h3><?php echo $row['title']; ?></h3>

<img src="uploads/<?php echo $row['image']; ?>">

<p><?php echo $row['description']; ?></p>
<a href="delete.php?id=<?php echo $row['id']; ?>">
<button style="background:red;color:white;border:none;padding:5px 10px;">
Delete
</button>
</a>

</div>

<?php
}
?>

</div>

</body>
</html>