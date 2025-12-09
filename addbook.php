<?php
include "config.php";

$title = $_POST['title'];
$author = $_POST['author'];
$category = $_POST['category'];
$isbn = $_POST['isbn'];
$quantity = $_POST['quantity'];

$sql = "INSERT INTO books(title, author, category, isbn, quantity)
        VALUES('$title', '$author', '$category', '$isbn', '$quantity')";

if(mysqli_query($conn, $sql)){
    echo "success";
}else{
    echo "error";
}
?>
