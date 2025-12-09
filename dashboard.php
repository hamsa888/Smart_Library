<?php
include "connection.php";

$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM books"))['count'];
$borrowed = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM borrows"))['count'];

echo json_encode([
    "totalBooks" => $total,
    "borrowedBooks" => $borrowed
]);
?>