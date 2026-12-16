<?php
require_once __DIR__ . '/../config/db.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    http_response_code(404);
    die('Book not found.');
}

$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $category_id = $_POST['category_id'] ?? '';
    $year = $_POST['year_published'] ?? '';
    $quantity = $_POST['quantity'] ?? '';

    $stmt = $pdo->prepare(
        "UPDATE books SET title=?, author=?, isbn=?, category_id=?, year_published=?, quantity=?
         WHERE id=?"
    );
    $stmt->execute([
        $title, $author, $isbn,
        $category_id !== '' ? (int)$category_id : null,
        $year !== '' ? (int)$year : null,
        (int)$quantity,
        $id
    ]);
    header('Location: list.php?updated=1');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Book</title>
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
    <h1>Edit Book</h1>
    <form method="post">
        <label>Title <input type="text" name="title" value="<?= htmlspecialchars($book['title']) ?>" required></label>
        <label>Author <input type="text" name="author" value="<?= htmlspecialchars($book['author']) ?>" required></label>
        <label>ISBN <input type="text" name="isbn" value="<?= htmlspecialchars($book['isbn']) ?>" required></label>
        <label>Category
            <select name="category_id">
                <option value="">-- Select --</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $book['category_id'] == $c['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Year Published <input type="number" name="year_published" value="<?= htmlspecialchars($book['year_published']) ?>"></label>
        <label>Quantity <input type="number" name="quantity" value="<?= (int)$book['quantity'] ?>" required></label>
        <button type="submit" class="btn">Update Book</button>
    </form>
</main>
</body>
</html>