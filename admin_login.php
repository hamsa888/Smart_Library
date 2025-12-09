<?php
include "config.php";

$email = $_POST['email'];
$password = md5($_POST['password']);

$sql = "SELECT * FROM users WHERE email='$email' AND password='$password' AND role='admin'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
    echo "admin";
}else{
    echo "invalid";
}
?>
