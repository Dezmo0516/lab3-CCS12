<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawName = trim((string)($_POST['name'] ?? ''));
    $name = preg_replace('/\s+/', ' ', $rawName) ?? $rawName;

    if ($name === '') {
        $error = 'Category name is required.';
    } elseif (mb_strlen($name) > 100) {
        $error = 'Category name must be 100 characters or fewer.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO categories (name) VALUES (:name)');
            $stmt->execute([':name' => $name]);
            $message = 'Category added successfully.';
        } catch (PDOException $e) {
            if ((int)$e->getCode() === 23000) {
                $error = 'That category already exists.';
            } else {
                $error = 'Could not save category.';
            }
        }
    }
}

$stmt = $pdo->query('SELECT id, name FROM categories ORDER BY name ASC');
$categories = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - Book Management System</title>
</head>
<body>
    <h1>Categories</h1>
    <p><a href="../index.php">Back to Home</a></p>

    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="name">New Category:</label>
        <input type="text" id="name" name="name" maxlength="100" required>
        <button type="submit">Add Category</button>
    </form>

    <h2>Existing Categories</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td><?= htmlspecialchars((string)$category['id'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string)$category['name'], ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
