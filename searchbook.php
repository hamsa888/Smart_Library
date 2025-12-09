<?php
include "connection.php";

$search = $_GET['search'];

$sql = "SELECT * FROM books WHERE title LIKE '%$search%'";
$result = mysqli_query($conn, $sql);

$books = [];
while($row = mysqli_fetch_assoc($result)){
    $books[] = $row;
}

echo json_encode($books);
?>