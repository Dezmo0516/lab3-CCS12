<?php
require_once __DIR__ . '/../config/db.php';

$search = trim($_GET['search'] ?? '');
$categoryFilter = $_GET['category'] ?? '';

$sql = "SELECT b.*, c.name AS category_name
        FROM books b
        LEFT JOIN categories c ON b.category_id = c.id
        WHERE 1=1";
$params = [];

if ($search !== '') {
    $sql .= " AND (b.title LIKE ? OR b.author LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($categoryFilter !== '') {
    $sql .= " AND b.category_id = ?";
    $params[] = (int)$categoryFilter;
}
$sql .= " ORDER BY b.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Books List</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav>
    <a href="../index.php">Home</a>
    <a href="list.php">Books</a>
    <a href="add.php">Add Book</a>
    <a href="../categories/list.php">Categories</a>
</nav>
<main>
    <h1>Books</h1>
    <?php if (isset($_GET['added'])): ?><p class="success">Book added successfully.</p><?php endif; ?>
    <?php if (isset($_GET['updated'])): ?><p class="success">Book updated successfully.</p><?php endif; ?>
    <?php if (isset($_GET['deleted'])): ?><p class="success">Book deleted.</p><?php endif; ?>

    <form method="get" class="filter-form">
        <input type="text" name="search" placeholder="Search by title or author" value="<?= htmlspecialchars($search) ?>">
        <select name="category">
            <option value="">All categories</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $categoryFilter == $c['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn">Search</button>
        <a class="btn" href="list.php">Reset</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th><th>Title</th><th>Author</th><th>ISBN</th>
                <th>Category</th><th>Year</th><th>Qty</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($books)): ?>
            <tr><td colspan="8">No books found.</td></tr>
        <?php else: foreach ($books as $b): ?>
            <tr>
                <td><?= $b['id'] ?></td>
                <td><?= htmlspecialchars($b['title']) ?></td>
                <td><?= htmlspecialchars($b['author']) ?></td>
                <td><?= htmlspecialchars($b['isbn']) ?></td>
                <td><?= htmlspecialchars($b['category_name'] ?? '—') ?></td>
                <td><?= htmlspecialchars($b['year_published'] ?? '') ?></td>
                <td><?= (int)$b['quantity'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $b['id'] ?>">Edit</a>
                    <a href="delete.php?id=<?= $b['id'] ?>"
                       onclick="return confirm('Delete this book?');">Delete</a>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</main>
</body>
</html>