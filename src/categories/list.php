<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';

$categories = $pdo->query(
    'SELECT c.id, c.name, COUNT(b.id) AS total
     FROM categories c LEFT JOIN books b ON b.category_id = c.id
     GROUP BY c.id, c.name ORDER BY c.name'
)->fetchAll();

$pageTitle = 'Categories';
include __DIR__ . '/../includes/header.php';
?>
<div class="page-head">
  <div>
    <h1>Categories</h1>
    <p class="lede">Group your books so they are easy to find.</p>
  </div>
  <a class="btn btn-brass" href="/categories/add.php">Add a category</a>
</div>

<?php if (isset($_GET['added'])): ?><p class="notice success">Category added.</p><?php endif; ?>

<div class="table-wrap">
  <table>
    <thead><tr><th>Name</th><th class="num">Books</th></tr></thead>
    <tbody>
    <?php if (!$categories): ?>
      <tr><td colspan="2" class="empty">No categories yet. <a href="/categories/add.php">Add your first category.</a></td></tr>
    <?php else: foreach ($categories as $c): ?>
      <tr><td class="book-title"><?= e($c['name']) ?></td><td class="num"><?= (int)$c['total'] ?></td></tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
