<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/book_form.php';

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$book = ['title' => '', 'author' => '', 'isbn' => '', 'category_id' => '', 'year_published' => '', 'quantity' => '1'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$book, $errors] = validate_book($_POST, $pdo);
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO books (title, author, isbn, category_id, year_published, quantity)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $book['title'], $book['author'], $book['isbn'],
                (int)$book['category_id'], (int)$book['year_published'], (int)$book['quantity'],
            ]);
            header('Location: /books/list.php?added=1');
            exit;
        } catch (PDOException $ex) {
            $errors[] = ((int)$ex->getCode() === 23000) ? 'A book with that ISBN already exists.' : 'Could not save the book.';
        }
    }
}

$pageTitle = 'Add Book';
include __DIR__ . '/../includes/header.php';
?>
<h1>Add a Book</h1>
<p class="lede">Fill in the details below to add a book to the catalog.</p>
<?php foreach ($errors as $err): ?><p class="notice error"><?= e($err) ?></p><?php endforeach; ?>
<?php render_book_form($book, $categories, 'Save Book'); ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
