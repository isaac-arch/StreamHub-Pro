<?php
include "config/db.php";
$id = $_GET['id'];
mysqli_query($conn,"UPDATE videos SET views=views+1 WHERE id=$id");
$v = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM videos WHERE id=$id"));
?>
<!DOCTYPE html>
<html>
<head>
<title><?= $v['title'] ?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
<div class="card">
<h2><?= $v['title'] ?></h2>
<video width="100%" controls>
<source src="uploads/<?= $v['filename'] ?>">
</video>
<p><?= $v['description'] ?></p>
</div>
</div>
</body>
</html>