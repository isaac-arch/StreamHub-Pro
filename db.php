<?php
$conn = mysqli_connect("localhost","root","","streamhub");
if(!$conn){
    die("Database connection failed");
}
session_start();
?>