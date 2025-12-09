<?php
header("Content-Type: application/json");

// Read JSON
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo "No data received";
    exit;
}

$name   = $data['name'];
$email  = $data['email'];
$title  = $data['title'];
$author = $data['author'];

$conn = new mysqli("localhost", "root", "", "smart_library");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "INSERT INTO orders (name, email, title, author) 
        VALUES ('$name', '$email', '$title', '$author')";

if ($conn->query($sql)) {
    echo "Order saved";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
