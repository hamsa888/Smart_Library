<?php
include "connection.php";
session_start();

$username = $_POST['username'] ?? "";
$password = $_POST['password'] ?? "";

if ($username == "" || $password == "") {
    echo "<script>alert('⚠ Fill all fields!'); window.location='user_login.html';</script>";
    exit;
}

// Step 1: Check if admin logging in USERS table
$sql = "SELECT * FROM users WHERE name = '$username' OR email = '$username'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {
    $user = mysqli_fetch_assoc($result);

    if ($user['password'] === $password && $user['role'] === 'admin') {
        $_SESSION['user'] = $user['name'];
        $_SESSION['role'] = 'admin';
        $_SESSION['email'] = $user['email'];

        header("Location: index.php");
        exit;
    }
}

// Step 2: Check if student/user logging in STUDENTS table ✅
$sqlStudent = "SELECT * FROM students WHERE username = '$username' AND password = '$password'";
$resStudent = mysqli_query($conn, $sqlStudent);

if (mysqli_num_rows($resStudent) == 1) {
    $stu = mysqli_fetch_assoc($resStudent);

    // save session for student/user ✅
    $_SESSION['user']  = $stu['username'];
    $_SESSION['email'] = $stu['email'];
    $_SESSION['role']  = 'student';

    header("Location: user.html"); // student homepage ✅
    exit;
}

// If neither matched ❌
echo "<script>alert('❌ Invalid username or password!'); window.location='user_login.html';</script>";
?>