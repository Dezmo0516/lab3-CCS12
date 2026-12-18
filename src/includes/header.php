<?php
require_once __DIR__ . '/helpers.php';
$pageTitle = $pageTitle ?? 'Book Management System';
$path = $_SERVER['SCRIPT_NAME'] ?? '';
$isActive = function (string $prefix) use ($path): string {
    return str_starts_with($path, $prefix) ? ' class="active" aria-current="page"' : '';
};
$homeActive = ($path === '/index.php' || $path === '/') ? ' class="active" aria-current="page"' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> - Book Management System</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Libre+Franklin:wght@400;600;700&family=Source+Serif+4:wght@600&display=swap">
  <link rel="stylesheet" href="/assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
</head>
<body>
<div class="shell">
  <aside class="sidebar">
    <a class="brand" href="/index.php">
      <strong>Book Management</strong>
      <span>Library catalog</span>
    </a>
    <nav class="nav" aria-label="Main">
      <a href="/index.php"<?= $homeActive ?>>Dashboard</a>
      <a href="/books/list.php"<?= $isActive('/books/list.php') ?>>All books</a>
      <a href="/books/add.php"<?= $isActive('/books/add.php') ?>>Add a book</a>
      <a href="/categories/list.php"<?= $isActive('/categories/') ?>>Categories</a>
    </nav>
    <div class="sidebar-foot">PHP &middot; MySQL &middot; Docker</div>
  </aside>
  <div class="content">
  <main class="container">


