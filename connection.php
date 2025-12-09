<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "Smart_Library"; // ✅ Match your database name exactly

$conn = mysqli_connect($host, $user, $pass, $db);

if(!$conn){
    die("❌ Database connection failed: " . mysqli_connect_error());
}
?>