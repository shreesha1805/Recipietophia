<!DOCTYPE html>
<html>
<head>
<title>Recipe Sharing Website</title>

<script src="https://code.jquery.com/jquery-3.6.0.min.js">
$(document).ready(function(){

$("#imageInput").change(function(event){

var reader = new FileReader();

reader.onload = function(){
$("#preview").attr("src", reader.result);
$("#preview").show();
};

reader.readAsDataURL(event.target.files[0]);

});

});
</script>

<style>

body{
font-family: Arial;
background:#f2f2f2;
text-align:center;
}

.container{
width:500px;
margin:auto;
background:white;
padding:20px;
box-shadow:0 0 10px gray;
}

input, textarea{
width:90%;
padding:10px;
margin:10px;
}

button{
padding:10px 20px;
background:green;
color:white;
border:none;
}

</style>

</head>

<body>

<div class="container">

<h2>Add Recipe</h2>

<form action="upload.php" method="POST" enctype="multipart/form-data">

<input type="text" name="title" placeholder="Recipe Title" required>

<textarea name="description" placeholder="Recipe Description"></textarea>

<input type="file" name="image" required>


<br><br>

<img id="preview" width="200" style="display:none;">
<br>

<button type="submit">Upload Recipe</button>

</form>

<br>

<a href="view.php">View Recipes</a>

</div>

</body>
</html>