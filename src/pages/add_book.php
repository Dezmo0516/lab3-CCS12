<?php
include __DIR__ . '/../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $year = (int)$_POST['year_published'];
    $genre = trim($_POST['genre']);

    $stmt = $conn->prepare("INSERT INTO books (title, author, year_published, genre) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $title, $author, $year, $genre);
    $stmt->execute();
    header("Location: /pages/books.php");
    exit;
}
?>
<h1>Add Book</h1>
<form method="post">
  <label>Title <input type="text" name="title" required></label>
  <label>Author <input type="text" name="author" required></label>
  <label>Year Published <input type="number" name="year_published" min="0" max="2100"></label>
  <label>Genre <input type="text" name="genre"></label>
  <button class="btn" type="submit">Save</button>
  <a href="/pages/books.php">Cancel</a>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
