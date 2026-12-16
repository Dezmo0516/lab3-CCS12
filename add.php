<?php
require_once __DIR__ . '/../config/db.php';

$errors = [];
$title = $author = $isbn = $category_id = $year = $quantity = '';

$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $category_id = $_POST['category_id'] ?? '';
    $year = $_POST['year_published'] ?? '';
    $quantity = $_POST['quantity'] ?? '';

    if ($title === '') $errors[] = 'Title is required.';
    if ($author === '') $errors[] = 'Author is required.';
    if ($isbn === '') $errors[] = 'ISBN is required.';
    if (!ctype_digit((string)$quantity)) $errors[] = 'Quantity must be a number.';

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "INSERT INTO books (title, author, isbn, category_id, year_published, quantity)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $title, $author, $isbn,
            $category_id !== '' ? (int)$category_id : null,
            $year !== '' ? (int)$year : null,
            (int)$quantity
        ]);
        header('Location: list.php?added=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Book</title>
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
    <h1>Add a Book</h1>
    <?php foreach ($errors as $e): ?>
        <p class="error"><?= htmlspecialchars($e) ?></p>
    <?php endforeach; ?>
    <form method="post">
        <label>Title <input type="text" name="title" value="<?= htmlspecialchars($title) ?>" required></label>
        <label>Author <input type="text" name="author" value="<?= htmlspecialchars($author) ?>" required></label>
        <label>ISBN <input type="text" name="isbn" value="<?= htmlspecialchars($isbn) ?>" required></label>
        <label>Category
            <select name="category_id">
                <option value="">-- Select --</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $category_id == $c['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Year Published <input type="number" name="year_published" value="<?= htmlspecialchars($year) ?>"></label>
        <label>Quantity <input type="number" name="quantity" value="<?= htmlspecialchars($quantity) ?>" required></label>
        <button type="submit" class="btn">Save Book</button>
    </form>
</main>
</body>
</html>