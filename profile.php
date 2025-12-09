<?php
include "connection.php";
session_start();

// FIX: check login using correct session key
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit;
}

$user = $_SESSION['username'];

// FIX: use correct column name (name)
$sql = "SELECT * FROM users WHERE name = '$user'";
$result = mysqli_query($conn, $sql);

if (!$result) {
    echo "❌ Database error!";
    exit;
}

$userData = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>📘 Smart Library System</h1>
</header>

<nav>
    <a href="index.html"><button>Home</button></a>
    <a href="borrow_history.php"><button>Borrow History</button></a>
    <a href="profile.php"><button class="activeBtn">Profile</button></a>
    <a href="logout.php"><button>Logout</button></a>
</nav>

<div class="profileBox">
    <h2>👤 User Profile</h2>
    <p><b>Name:</b> <?php echo $userData['name']; ?></p>
    <p><b>Email:</b> <?php echo $userData['email']; ?></p>
    <p><b>Role:</b> <?php echo $userData['role']; ?></p>
</div>

</body>
</html>