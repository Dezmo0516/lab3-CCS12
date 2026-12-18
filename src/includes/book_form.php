<?php
declare(strict_types=1);

/** Validate book input. Returns [cleanValues, errors]. */
function validate_book(array $in, PDO $pdo): array
{
    $b = [
        'title'          => trim((string)($in['title'] ?? '')),
        'author'         => trim((string)($in['author'] ?? '')),
        'isbn'           => trim((string)($in['isbn'] ?? '')),
        'category_id'    => trim((string)($in['category_id'] ?? '')),
        'year_published' => trim((string)($in['year_published'] ?? '')),
        'quantity'       => trim((string)($in['quantity'] ?? '')),
    ];
    $errors = [];

    if ($b['title'] === '' || mb_strlen($b['title']) > 255)  $errors[] = 'Title is required (max 255 characters).';
    if ($b['author'] === '' || mb_strlen($b['author']) > 255) $errors[] = 'Author is required (max 255 characters).';
    if ($b['isbn'] === '' || mb_strlen($b['isbn']) > 32)     $errors[] = 'ISBN is required (max 32 characters).';

    if (!ctype_digit($b['category_id'])) {
        $errors[] = 'Please select a category.';
    } else {
        $chk = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE id = ?');
        $chk->execute([(int)$b['category_id']]);
        if (!$chk->fetchColumn()) $errors[] = 'Selected category does not exist.';
    }

    if (!ctype_digit($b['year_published']) || (int)$b['year_published'] < 1000 || (int)$b['year_published'] > (int)date('Y') + 1) {
        $errors[] = 'Year published must be a valid year.';
    }
    if (!ctype_digit($b['quantity'])) {
        $errors[] = 'Quantity must be a whole number (0 or more).';
    }
    return [$b, $errors];
}

/** Render the add/edit form. */
function render_book_form(array $b, array $categories, string $submitLabel): void
{ ?>
  <form method="post" class="panel form-grid">
    <label class="field full">Title
      <input type="text" name="title" value="<?= e($b['title']) ?>" maxlength="255" required>
    </label>
    <label class="field">Author
      <input type="text" name="author" value="<?= e($b['author']) ?>" maxlength="255" required>
    </label>
    <label class="field">ISBN
      <input type="text" name="isbn" value="<?= e($b['isbn']) ?>" maxlength="32" required>
    </label>
    <label class="field">Category
      <select name="category_id" required>
        <option value="">Select a category</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= (int)$c['id'] ?>" <?= (string)$b['category_id'] === (string)$c['id'] ? 'selected' : '' ?>>
            <?= e($c['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>
    <label class="field">Year published
      <input type="number" name="year_published" value="<?= e($b['year_published']) ?>" min="1000" max="2100" required>
    </label>
    <label class="field">Quantity
      <input type="number" name="quantity" value="<?= e($b['quantity']) ?>" min="0" required>
    </label>
    <div class="form-actions">
      <button type="submit" class="btn"><?= e($submitLabel) ?></button>
      <a class="btn btn-ghost" href="/books/list.php">Cancel</a>
    </div>
  </form>
<?php }
