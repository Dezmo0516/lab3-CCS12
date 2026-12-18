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
$filtered = ($search !== '' || ctype_digit($categoryFilter));

$pageTitle = 'All books';
include __DIR__ . '/../includes/header.php';
?>
<div class="page-head">
  <div>
    <h1>All books</h1>
    <p class="lede"><?= count($books) ?> <?= count($books) === 1 ? 'book' : 'books' ?><?= $filtered ? ' match your search' : ' in the catalog' ?>.</p>
  </div>
  <a class="btn btn-brass" href="/books/add.php">Add a book</a>
</div>

<?php if (isset($_GET['added'])): ?><p class="notice success">Book added.</p><?php endif; ?>
<?php if (isset($_GET['updated'])): ?><p class="notice success">Book updated.</p><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><p class="notice success">Book deleted.</p><?php endif; ?>

<form method="get" class="toolbar">
  <input type="text" name="search" placeholder="Search by title or author" value="<?= e($search) ?>" aria-label="Search by title or author">
  <select name="category" aria-label="Filter by category">
    <option value="">All categories</option>
    <?php foreach ($categories as $c): ?>
      <option value="<?= (int)$c['id'] ?>" <?= $categoryFilter === (string)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn" type="submit">Search</button>
  <?php if ($filtered): ?><a class="btn btn-ghost" href="/books/list.php">Clear</a><?php endif; ?>
</form>

<div class="table-wrap">
  <table>
    <thead>
      <tr><th>Title</th><th>Author</th><th>ISBN</th><th>Category</th><th class="num">Year</th><th class="num">Qty</th><th></th></tr>
    </thead>
    <tbody>
    <?php if (!$books): ?>
      <tr><td colspan="7" class="empty">
        <?= $filtered ? 'No books match your search. Try a different title, author or category.' : 'No books yet. <a href="/books/add.php">Add your first book.</a>' ?>
      </td></tr>
    <?php else: foreach ($books as $b): ?>
      <tr>
        <td class="book-title"><?= e($b['title']) ?></td>
        <td><?= e($b['author']) ?></td>
        <td class="muted"><?= e($b['isbn']) ?></td>
        <td><span class="tag"><?= e($b['category_name'] ?? 'None') ?></span></td>
        <td class="num"><?= e($b['year_published']) ?></td>
        <td class="num <?= (int)$b['quantity'] <= 1 ? 'stock-low' : '' ?>"><?= (int)$b['quantity'] ?></td>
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
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
