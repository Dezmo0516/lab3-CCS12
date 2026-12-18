<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/book_form.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM books WHERE id = ?');
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    http_response_code(404);
    exit('Book not found.');
}

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$book, $errors] = validate_book($_POST, $pdo);
    if (!$errors) {
        try {
            $upd = $pdo->prepare(
                'UPDATE books SET title=?, author=?, isbn=?, category_id=?, year_published=?, quantity=? WHERE id=?'
            );
            $upd->execute([
                $book['title'], $book['author'], $book['isbn'],
                (int)$book['category_id'], (int)$book['year_published'], (int)$book['quantity'], $id,
            ]);
            header('Location: /books/list.php?updated=1');
            exit;
        } catch (PDOException $ex) {
            $errors[] = ((int)$ex->getCode() === 23000) ? 'A book with that ISBN already exists.' : 'Could not update the book.';
        }
    }
}

$pageTitle = 'Edit Book';
include __DIR__ . '/../includes/header.php';
?>
<h1>Edit Book</h1>
<p class="lede">Update the details of this book.</p>
<?php foreach ($errors as $err): ?><p class="notice error"><?= e($err) ?></p><?php endforeach; ?>
<?php render_book_form($book, $categories, 'Update Book'); ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
