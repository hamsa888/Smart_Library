<?php
include "connection.php";
session_start();

// Get values safely
$username = isset($_POST['username']) ? $_POST['username'] : "";
$password = isset($_POST['password']) ? $_POST['password'] : "";

// Stop if empty
if ($username == "" || $password == "") {
    echo "<script>alert('⚠ Please enter Username and Password'); window.location='login.html';</script>";
    exit;
}

// Check user in DB
$sql = "SELECT * FROM users WHERE name = '$username'";
$result = mysqli_query($conn, $sql);

// If query fails
if (!$result) {
    echo "<script>alert('❌ Database error!'); window.location='login.html';</script>";
    exit;
}

// If user found, check password
if (mysqli_num_rows($result) == 1) {
    $user = mysqli_fetch_assoc($result);

    if ($user['password'] === $password)  {

        // Save session
        $_SESSION['username'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        // ✅ Correct redirect (Removed JS Token "=" error)
        if ($user['role'] == "admin") {
            header("Location: index.php");
        } else {
            header("Location: index.php");
        }
        exit;

    } else {
        echo "<script>alert('❌ Incorrect Password'); window.location='login.html';</script>";
        exit;
    }
} else {
    echo "<script>alert('❌ User Not Found'); window.location='login.html';</script>";
    exit;
}
?>