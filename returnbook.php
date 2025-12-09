<?php
include "connection.php";

$title = $_POST['title'];

mysqli_query($conn, "UPDATE books SET status='Available' WHERE title='$title'");
mysqli_query($conn, "DELETE FROM borrows WHERE title='$title'");

echo "Book returned successfully";
?>