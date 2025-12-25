<?php
include "config/db.php";
if($_POST){
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    mysqli_query($conn,"INSERT INTO users(fullname,email,password) VALUES(
        '$_POST[fullname]',
        '$_POST[email]',
        '$pass'
    )");
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
<div class="card">
<h2>Create Account</h2>
<form method="POST">
<input name="fullname" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button>Create Account</button>
</form>
</div>
</div>
</body>
</html>