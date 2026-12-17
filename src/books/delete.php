<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';

// Deleting changes data, so only accept POST (the list page confirms first).
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /books/list.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$stmt = $pdo->prepare('DELETE FROM books WHERE id = ?');
$stmt->execute([$id]);

header('Location: /books/list.php?deleted=1');
exit;
