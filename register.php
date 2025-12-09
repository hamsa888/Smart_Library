<?php
include "connection.php";

// Get values safely
$name     = isset($_POST['name']) ? $_POST['name'] : "";
$email    = isset($_POST['email']) ? $_POST['email'] : "";
$password = isset($_POST['password']) ? $_POST['password'] : "";
$role     = isset($_POST['role']) ? $_POST['role'] : "student";

// If any field is empty
if($name == "" || $email == "" || $password == ""){
    echo "<script>alert('⚠ Please fill all fields!'); window.location='register.html';</script>";
    exit;
}

// FIX: Use $conn for query, not $conn
$sqlCheck = "SELECT * FROM users WHERE email = '$email'";
$resCheck = mysqli_query($conn, $sqlCheck);

if(mysqli_num_rows($resCheck) > 0){
    echo "<script>alert('⚠ This email is already registered! Try a new one.'); window.location='register.html';</script>";
    exit;
}

// Insert new user
$sql = "INSERT INTO users (name, email, password, role)
        VALUES ('$name', '$email', '$password', '$role')";

if(mysqli_query($conn, $sql)){
    echo "<script>alert('✅ Registration successful! Now login.'); window.location='login.html';</script>";
} else {
    echo "<script>alert('❌ Failed to register! Try again.'); window.location='register.html';</script>";
}
?>