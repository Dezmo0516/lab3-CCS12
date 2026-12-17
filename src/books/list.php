<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';

$search = trim((string)($_GET['search'] ?? ''));
$categoryFilter = trim((string)($_GET['category'] ?? ''));

$sql = 'SELECT b.*, c.name AS category_name
        FROM books b
        LEFT JOIN categories c ON b.category_id = c.id
        WHERE 1=1';
$params = [];

if ($search !== '') {
    $sql .= ' AND (b.title LIKE ? OR b.author LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if (ctype_digit($categoryFilter)) {
    $sql .= ' AND b.category_id = ?';
    $params[] = (int)$categoryFilter;
}
$sql .= ' ORDER BY b.id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

$pageTitle = 'Books';
include __DIR__ . '/../includes/header.php';
?>
<h1>Books</h1>
<?php if (isset($_GET['added'])): ?><p class="success">Book added successfully.</p><?php endif; ?>
<?php if (isset($_GET['updated'])): ?><p class="success">Book updated successfully.</p><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><p class="success">Book deleted.</p><?php endif; ?>

<form method="get" class="search">
  <input type="text" name="search" placeholder="Search by title or author" value="<?= e($search) ?>">
  <select name="category">
    <option value="">All categories</option>
    <?php foreach ($categories as $c): ?>
      <option value="<?= (int)$c['id'] ?>" <?= $categoryFilter === (string)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn" type="submit">Search</button>
  <a class="btn" href="/books/list.php">Reset</a>
  <a class="btn" href="/books/add.php">+ Add Book</a>
</form>

<table>
  <thead>
    <tr><th>ID</th><th>Title</th><th>Author</th><th>ISBN</th><th>Category</th><th>Year</th><th>Qty</th><th>Actions</th></tr>
  </thead>
  <tbody>
  <?php if (!$books): ?>
    <tr><td colspan="8">No books found.</td></tr>
  <?php else: foreach ($books as $b): ?>
    <tr>
      <td><?= (int)$b['id'] ?></td>
      <td><?= e($b['title']) ?></td>
      <td><?= e($b['author']) ?></td>
      <td><?= e($b['isbn']) ?></td>
      <td><?= e($b['category_name'] ?? '-') ?></td>
      <td><?= e($b['year_published']) ?></td>
      <td><?= (int)$b['quantity'] ?></td>
      <td class="actions">
        <a href="/books/edit.php?id=<?= (int)$b['id'] ?>">Edit</a>
        <form method="post" action="/books/delete.php" onsubmit="return confirm('Delete this book?');">
          <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
          <button type="submit" class="link-btn">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; endif; ?>
  </tbody>
</table>
<?php include __DIR__ . '/../includes/footer.php'; ?>
