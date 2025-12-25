<?php
include "config/db.php";
if($_POST){
    $q = mysqli_query($conn,"SELECT * FROM users WHERE email='$_POST[email]'");
    $u = mysqli_fetch_assoc($q);
    if($u && password_verify($_POST['password'],$u['password'])){
        $_SESSION['user'] = $u;
        header("Location: dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
<div class="card">
<h2>Login</h2>
<form method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button>Login</button>
</form>
</div>
</div>
</body>
</html>