<?php
$host = "localhost";
$user = "root"; 
$pass = ""; 
$db = "smart_library";

// Connect to MySQL
$conn = mysqli_connect($host, $user, $pass, $db);

// Check connection
if (!$conn) {
    die("Database Connection Failed!");
}
?>