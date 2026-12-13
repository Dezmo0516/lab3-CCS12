<?php
require_once __DIR__ . '/../config/db.php';

$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $year = (int)$_POST['year_published'];
    $genre = trim($_POST['genre']);

    $stmt = $conn->prepare("UPDATE books SET title=?, author=?, year_published=?, genre=? WHERE id=?");
    $stmt->bind_param("ssisi", $title, $author, $year, $genre, $id);
    $stmt->execute();
    header("Location: /pages/books.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM books WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
if (!$book) { die("Book not found."); }

include __DIR__ . '/../includes/header.php';
?>
<h1>Edit Book</h1>
<form method="post">
  <label>Title <input type="text" name="title" value="<?= htmlspecialchars($book['title']) ?>" required></label>
  <label>Author <input type="text" name="author" value="<?= htmlspecialchars($book['author']) ?>" required></label>
  <label>Year Published <input type="number" name="year_published" value="<?= htmlspecialchars($book['year_published']) ?>"></label>
  <label>Genre <input type="text" name="genre" value="<?= htmlspecialchars($book['genre']) ?>"></label>
  <button class="btn" type="submit">Update</button>
  <a href="/pages/books.php">Cancel</a>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
