<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/logger.php';
$page_title = 'Search — VulnBlog';
require_once __DIR__ . '/includes/header.php';

$q = $_GET['q'] ?? '';
$hits = [];

if ($q !== '') {
    app_log('search.query', ['q' => $q]);
    $stmt = db()->prepare(
        "SELECT id, title, author, body, created_at FROM posts
         WHERE title LIKE ? OR body LIKE ? ORDER BY id DESC LIMIT 20"
    );
    $like = '%' . $q . '%';
    $stmt->execute([$like, $like]);
    $hits = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<h2>Search</h2>
<form method="get" class="d-flex gap-2 mb-3">
  <input class="form-control" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search posts…">
  <button class="btn btn-primary">Search</button>
</form>

<?php if ($q !== ''): ?>
  <h3>Results for: <?= $q ?></h3>
  <?php if (!$hits): ?>
    <p class="text-muted">No posts matched.</p>
  <?php else: ?>
    <?php foreach ($hits as $h): ?>
      <article class="card mb-3"><div class="card-body">
        <h5><?= htmlspecialchars($h['title']) ?></h5>
        <p class="small text-muted">by <?= htmlspecialchars($h['author']) ?> · <?= htmlspecialchars($h['created_at']) ?></p>
        <p class="mb-0"><?= htmlspecialchars(mb_substr($h['body'], 0, 240)) ?><?= mb_strlen($h['body']) > 240 ? '…' : '' ?></p>
      </div></article>
    <?php endforeach; ?>
  <?php endif; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
