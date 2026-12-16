<?php
require_once __DIR__ . '/config/db.php';

$totalBooks = $pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
$totalCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav>
    <a href="index.php">Home</a>
    <a href="books/list.php">Books</a>
    <a href="books/add.php">Add Book</a>
    <a href="categories/list.php">Categories</a>
</nav>
<main>
    <h1>Book Management System</h1>
    <p>Welcome, librarian! Manage your book collection below.</p>
    <div class="cards">
        <div class="card"><h2><?= $totalBooks ?></h2><p>Books</p></div>
        <div class="card"><h2><?= $totalCategories ?></h2><p>Categories</p></div>
    </div>
    <p>
        <a class="btn" href="books/list.php">View Books</a>
        <a class="btn" href="books/add.php">Add a Book</a>
    </p>
</main>
</body>
</html>