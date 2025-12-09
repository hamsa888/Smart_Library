<?php
include "connection.php";
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit;
}

$user = $_SESSION['username'];

// FIX: your borrow table column should be title + student name saved in borrows
$sql = "SELECT * FROM borrows WHERE student = '$user'";
$result = mysqli_query($conn, $sql);

$borrowList = [];
while($row = mysqli_fetch_assoc($result)){
    $borrowList[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Borrow History</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>📘 Smart Library System</h1>
</header>

<nav>
    <a href="index.html"><button>Home</button></a>
    <a href="borrow_history.php"><button class="activeBtn">Borrow History</button></a>
    <a href="profile.php"><button>Profile</button></a>
    <a href="logout.php"><button>Logout</button></a>
</nav>

<div class="historyBox">
    <h2>📚 My Borrow History</h2>

    <?php if(count($borrowList) == 0) { ?>
        <p>⚠ You haven’t borrowed any books yet!</p>
    <?php } else { ?>

    <table border="1">
        <tr>
            <th>Book Title</th>
            <th>Borrowed On</th>
        </tr>

        <?php foreach($borrowList as $b) { ?>
        <tr>
            <td><?php echo $b['title']; ?></td>
            <td><?php echo $b['borrowDate']; ?></td>
        </tr>
        <?php } ?>

    </table>

    <?php } ?>
</div>

</body>
</html>