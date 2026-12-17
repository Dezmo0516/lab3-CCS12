<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';

$totalBooks = (int)$pdo->query('SELECT COUNT(*) FROM books')->fetchColumn();
$totalCategories = (int)$pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();

$pageTitle = 'Home';
include __DIR__ . '/includes/header.php';
?>
<h1>Book Management System</h1>
<p>Welcome, librarian! Manage your book collection below.</p>
<div class="cards">
  <div class="card"><h2><?= $totalBooks ?></h2><p>Books</p></div>
  <div class="card"><h2><?= $totalCategories ?></h2><p>Categories</p></div>
</div>
<p>
  <a class="btn" href="/books/list.php">View Books</a>
  <a class="btn" href="/books/add.php">Add a Book</a>
  <a class="btn" href="/categories/list.php">Categories</a>
</p>
<?php include __DIR__ . '/includes/footer.php'; ?>
