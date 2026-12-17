<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

$pageTitle = 'Categories';
include __DIR__ . '/../includes/header.php';
?>
<h1>Categories</h1>
<?php if (isset($_GET['added'])): ?><p class="success">Category added.</p><?php endif; ?>
<p><a class="btn" href="/categories/add.php">Add Category</a></p>
<table>
  <thead><tr><th>ID</th><th>Name</th></tr></thead>
  <tbody>
  <?php if (!$categories): ?>
    <tr><td colspan="2">No categories yet.</td></tr>
  <?php else: foreach ($categories as $c): ?>
    <tr><td><?= (int)$c['id'] ?></td><td><?= e($c['name']) ?></td></tr>
  <?php endforeach; endif; ?>
  </tbody>
</table>
<?php include __DIR__ . '/../includes/footer.php'; ?>
