<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Library</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>📘 Smart Library System</h1>
</header>

<!-- Optional Welcome Message -->
<div class="welcomeUser">
    <p>Welcome, <b><?php echo $_SESSION['username']; ?></b> 👋</p>
    <a href="logout.php"><button>Logout</button></a>
</div>

<nav>
    <button onclick="showSection('dashboard')">Dashboard</button>
    <button onclick="showSection('addBook')">Add Book</button>
    <button onclick="showSection('searchBook')">Search Book</button>
    <button onclick="showSection('borrowBook')">Borrow Book</button>
    <button onclick="showSection('returnBook')">Return Book</button>
    <button onclick="showSection('registerUser')">Register User</button>
</nav>

<!-- Dashboard Section -->
<section id="dashboard" class="active">
    <h2>Dashboard</h2>
    <div class="cards">
        <div class="card">
            <h3>Total Books</h3>
            <p id="totalBooks">0</p>
        </div>
        <div class="card">
            <h3>Borrowed Books</h3>
            <p id="borrowedBooks">0</p>
        </div>
    </div>
</section>

<!-- Add Book Section -->
<section id="addBook">
    <h2>Add a New Book</h2>
    <input id="bookTitle" type="text" placeholder="Book Title">
    <input id="bookAuthor" type="text" placeholder="Author Name">
    <button onclick="addBook()">Add Book</button>
    <p id="addBookMsg"></p>
</section>

<!-- Search Book Section -->
<section id="searchBook">
    <h2>Search Book</h2>
    <input id="searchInput" type="text" placeholder="Search by title">
    <button onclick="searchBook()">Search</button>
    <ul id="searchResults"></ul>
</section>

<!-- Borrow Book Section -->
<section id="borrowBook">
    <h2>Borrow a Book</h2>
    <input id="borrowTitle" type="text" placeholder="Book Title">
    <input id="studentName" type="text" placeholder="Student Name">
    <button onclick="borrowBook()">Borrow</button>
    <p id="borrowMsg"></p>
</section>

<!-- Return Book Section -->
<section id="returnBook">
    <h2>Return a Book</h2>
    <input id="returnTitle" type="text" placeholder="Book Title">
    <button onclick="returnBook()">Return</button>
    <p id="returnMsg"></p>
</section>

<!-- REGISTER USER SECTION -->
<section id="registerUser">
    <h2>Register New User</h2>

    <form action="register.php" method="POST" class="form-box">
        <input type="text" name="username" placeholder="Enter Username" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit">Register</button>
    </form>
</section>

<script src="script.js"></script>
</body>
</html>