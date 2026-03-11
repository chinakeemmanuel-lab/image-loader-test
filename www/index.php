<!DOCTYPE html>
<html>
<head>
<title>Image Loader</title>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>

body{
font-family:Arial;
margin:40px;
}

img{
width:200px;
height:200px;
margin:10px;
object-fit:cover;
border:1px solid #ccc;
}

</style>

</head>

<body>

<h2>Load Images From Web Page</h2>

<form id="imageForm">

<input type="text" name="url" placeholder="Page URL" required>

<input type="number" name="min_width" placeholder="Minimum Width" required>

<input type="number" name="min_height" placeholder="Minimum Height" required>

<input type="text" name="text" placeholder="Custom text">

<button type="submit">Load Images</button>

</form>

<hr>

<div id="gallery">

<?php

$files = glob("images/*");

foreach($files as $file){
echo "<img src='$file'>";
}

?>

</div>

<script>

$("#imageForm").submit(function(e){

e.preventDefault();

$.ajax({

url:"process.php",
type:"POST",
data:$(this).serialize(),

success:function(data){

$("#gallery").prepend(data);

}

});

});

</script>

</body>
</html>