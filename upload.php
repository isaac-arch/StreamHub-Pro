<?php
include "config/db.php";
if(!isset($_SESSION['user'])) header("Location: login.php");

if($_POST){
    $name = $_FILES['video']['name'];
    move_uploaded_file($_FILES['video']['tmp_name'], "uploads/".$name);
    mysqli_query($conn,"INSERT INTO videos(user_id,title,description,filename)
    VALUES(".$_SESSION['user']['id'].",'$_POST[title]','$_POST[desc]','$name')");
    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Upload</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
<div class="card">
<h2>Upload Video</h2>
<form method="POST" enctype="multipart/form-data">
<input name="title" placeholder="Title" required>
<textarea name="desc" placeholder="Description"></textarea>
<input type="file" name="video" required>
<button>Upload</button>
</form>
</div>
</div>
</body>
</html>