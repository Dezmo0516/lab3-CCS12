<?php
require_once __DIR__ . '/../config/db.php';
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Categories</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav>
    <a href="../index.php">Home</a>
    <a href="../books/list.php">Books</a>
    <a href="../books/add.php">Add Book</a>
    <a href="list.php">Categories</a>
</nav>
<main>
    <h1>Categories</h1>
    <?php if (isset($_GET['added'])): ?><p class="success">Category added.</p><?php endif; ?>
    <p><a class="btn" href="add.php">Add Category</a></p>
    <table>
        <thead><tr><th>ID</th><th>Name</th></tr></thead>
        <tbody>
        <?php if (empty($categories)): ?>
            <tr><td colspan="2">No categories yet.</td></tr>
        <?php else: foreach ($categories as $c): ?>
            <tr><td><?= $c['id'] ?></td><td><?= htmlspecialchars($c['name']) ?></td></tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</main>
</body>
</html>