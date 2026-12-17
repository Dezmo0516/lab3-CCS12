<?php
require_once __DIR__ . '/helpers.php';
$pageTitle = $pageTitle ?? 'Book Management System';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> - Book Management System</title>
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<nav class="navbar">
  <a href="/index.php" class="brand">Book Management</a>
  <div>
    <a href="/books/list.php">Books</a>
    <a href="/books/add.php">Add Book</a>
    <a href="/categories/list.php">Categories</a>
  </div>
</nav>
<main class="container">
