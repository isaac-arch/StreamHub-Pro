<?php
include "config/db.php";
if(!isset($_SESSION['user'])) header("Location: login.php");
$uid = $_SESSION['user']['id'];
$videos = mysqli_query($conn,"SELECT * FROM videos WHERE user_id=$uid");
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header><h2>Your Dashboard</h2></header>

<div class="container">
<a href="upload.php"><button>Upload Video</button></a>
<a href="live.php"><button>Go Live</button></a>

<?php while($v=mysqli_fetch_assoc($videos)){ ?>
<div class="card">
<h3><?= $v['title'] ?></h3>
<p><?= $v['views'] ?> views</p>
<a href="watch.php?id=<?= $v['id'] ?>">Watch</a>
</div>
<?php } ?>

<a href="logout.php">Logout</a>
</div>
</body>
</html>