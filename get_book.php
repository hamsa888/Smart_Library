<?php
include "config.php";

$sql = "SELECT * FROM books";
$result = mysqli_query($conn, $sql);

$books = array();

while($row = mysqli_fetch_assoc($result)){
    $books[] = $row;
}

echo json_encode($books);
?>
