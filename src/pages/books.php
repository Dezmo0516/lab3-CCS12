<?php
include __DIR__ . '/../includes/header.php';

$search = trim($_GET['search'] ?? '');
if ($search !== '') {
    $like = "%$search%";
    $stmt = $conn->prepare("SELECT * FROM books WHERE title LIKE ? OR author LIKE ? ORDER BY id DESC");
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM books ORDER BY id DESC");
}
?>
<h1>Books</h1>
<form method="get" class="search">
  <input type="text" name="search" placeholder="Search title or author" value="<?= htmlspecialchars($search) ?>">
  <button class="btn" type="submit">Search</button>
  <a class="btn" href="/pages/add_book.php">+ Add Book</a>
</form>

<table>
  <tr><th>ID</th><th>Title</th><th>Author</th><th>Year</th><th>Genre</th><th>Actions</th></tr>
  <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= htmlspecialchars($row['title']) ?></td>
      <td><?= htmlspecialchars($row['author']) ?></td>
      <td><?= htmlspecialchars($row['year_published']) ?></td>
      <td><?= htmlspecialchars($row['genre']) ?></td>
      <td>
        <a href="/pages/edit_book.php?id=<?= $row['id'] ?>">Edit</a> |
        <a href="/pages/delete_book.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this book?')">Delete</a>
      </td>
    </tr>
  <?php endwhile; ?>
</table>
<?php include __DIR__ . '/../includes/footer.php'; ?>
