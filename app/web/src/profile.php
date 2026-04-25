<?php
require_once __DIR__ . '/includes/auth.php';
$u = require_login();
$page_title = 'Profile';
require_once __DIR__ . '/includes/header.php';

// Render the user-selected preview file from the avatar directory.
$raw_view = $_GET['view'] ?? '';
$file_content = null;
$file_error = null;
if ($raw_view !== '') {
    app_log('profile.view', ['requested' => $raw_view]);
    $path = __DIR__ . '/uploads/avatars/' . $raw_view;
    if (strpos($raw_view, "\0") !== false) {
        $file_error = 'Invalid file name.';
    } else {
        $data = @file_get_contents($path);
        if ($data === false) {
            $file_error = "Could not read '$path'.";
        } else {
            $file_content = $data;
        }
    }
}
?>
<h2>Profile: <?= htmlspecialchars($u['username']) ?></h2>
<p><strong>Role:</strong> <?= htmlspecialchars($u['role']) ?></p>
<p><strong>Bio:</strong> <?= htmlspecialchars($u['bio'] ?? '—') ?></p>

<div class="card mb-3"><div class="card-body">
  <h5>Avatar preview</h5>
  <p class="small text-muted">Loads an image from your avatar directory.
     Example: <code>?view=default.png</code></p>
  <form method="get" class="d-flex gap-2 mb-3">
    <input class="form-control" name="view" value="<?= htmlspecialchars($raw_view) ?>" placeholder="filename">
    <button class="btn btn-primary">Load</button>
  </form>
  <?php if ($file_error): ?>
    <div class="alert alert-warning"><?= htmlspecialchars($file_error) ?></div>
  <?php elseif ($file_content !== null): ?>
    <pre style="max-height:400px;overflow:auto;background:#222;color:#eee;padding:1rem;"><?= htmlspecialchars(substr($file_content, 0, 20000)) ?></pre>
  <?php endif; ?>
</div></div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
