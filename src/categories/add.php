<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';

$error = '';
$name = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = preg_replace('/\s+/', ' ', trim((string)($_POST['name'] ?? ''))) ?? '';
    if ($name === '') {
        $error = 'Category name is required.';
    } elseif (mb_strlen($name) > 100) {
        $error = 'Category name must be 100 characters or fewer.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO categories (name) VALUES (?)');
            $stmt->execute([$name]);
            header('Location: /categories/list.php?added=1');
            exit;
        } catch (PDOException $ex) {
            $error = ((int)$ex->getCode() === 23000) ? 'That category already exists.' : 'Could not save category.';
        }
    }
}

$pageTitle = 'Add Category';
include __DIR__ . '/../includes/header.php';
?>
<h1>Add Category</h1>
<?php if ($error !== ''): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post">
  <label>Name <input type="text" name="name" value="<?= e($name) ?>" maxlength="100" required></label>
  <button type="submit" class="btn">Save</button>
  <a href="/categories/list.php">Cancel</a>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
