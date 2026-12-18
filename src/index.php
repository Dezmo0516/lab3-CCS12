<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';

$totalTitles = (int)$pdo->query('SELECT COUNT(*) FROM books')->fetchColumn();
$totalCopies = (int)$pdo->query('SELECT COALESCE(SUM(quantity), 0) FROM books')->fetchColumn();
$totalCategories = (int)$pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();

$recent = $pdo->query(
    'SELECT b.id, b.title, b.author, c.name AS category_name
     FROM books b LEFT JOIN categories c ON c.id = b.category_id
     ORDER BY b.id DESC LIMIT 5'
)->fetchAll();

$byCategory = $pdo->query(
    'SELECT c.name, COUNT(b.id) AS total
     FROM categories c LEFT JOIN books b ON b.category_id = c.id
     GROUP BY c.id, c.name ORDER BY c.name'
)->fetchAll();

$pageTitle = 'Dashboard';
include __DIR__ . '/includes/header.php';
?>
<div class="page-head">
  <div>
    <h1>Dashboard</h1>
    <p class="lede">A quick look at your collection.</p>
  </div>
  <a class="btn btn-brass" href="/books/add.php">Add a book</a>
</div>

<div class="stats">
  <div class="stat"><b><?= $totalTitles ?></b><span>Book titles</span></div>
  <div class="stat"><b><?= $totalCopies ?></b><span>Copies in stock</span></div>
  <div class="stat"><b><?= $totalCategories ?></b><span>Categories</span></div>
</div>

<div class="two-col">
  <section>
    <h2>Recently added</h2>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Title</th><th>Author</th><th>Category</th></tr></thead>
        <tbody>
        <?php if (!$recent): ?>
          <tr><td colspan="3" class="empty">No books yet. <a href="/books/add.php">Add your first book.</a></td></tr>
        <?php else: foreach ($recent as $b): ?>
          <tr>
            <td class="book-title"><?= e($b['title']) ?></td>
            <td><?= e($b['author']) ?></td>
            <td><span class="tag"><?= e($b['category_name'] ?? 'None') ?></span></td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
    <p><a href="/books/list.php">View all books</a></p>
  </section>

  <section>
    <h2>Books per category</h2>
    <div class="panel">
      <ul class="cat-list">
        <?php foreach ($byCategory as $c): ?>
          <li><span><?= e($c['name']) ?></span><b><?= (int)$c['total'] ?></b></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
