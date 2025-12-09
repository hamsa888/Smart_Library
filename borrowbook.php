<?php
include "connection.php";

$title = $_POST['title'];
$student = $_POST['student'];

$bookCheck = mysqli_query($conn, "SELECT * FROM books WHERE title='$title' AND status='Available'");
if(mysqli_num_rows($bookCheck) == 0){
    echo "Book not available";
    exit;
}

mysqli_query($conn, "UPDATE books SET status='Borrowed' WHERE title='$title'");
mysqli_query($conn, "INSERT INTO borrows (title, student) VALUES ('$title', '$student')");

echo "Book borrowed successfully";
?>