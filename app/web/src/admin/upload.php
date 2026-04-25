<?php
require_once __DIR__ . '/../includes/auth.php';
$u = require_role('admin');
$page_title = 'File upload';
require_once __DIR__ . '/../includes/header.php';

$msg = null;
$err = null;

$upload_dir = __DIR__ . '/../uploads/files/';
$upload_url = '/uploads/files/';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_FILES['f']['name'])) {
    $name = basename($_FILES['f']['name']);
    $tmp  = $_FILES['f']['tmp_name'];
    $type = $_FILES['f']['type'] ?? '';
    $size = (int)($_FILES['f']['size'] ?? 0);
    app_log('admin.upload', ['name' => $name, 'type' => $type, 'size' => $size]);

    // Basic extension check to reject the obvious script extensions.
    $blacklist = ['php', 'php3', 'php4', 'phps', 'htaccess'];
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

    if ($size <= 0 || $size > 5 * 1024 * 1024) {
        $err = 'File too large or empty (max 5 MB).';
    } elseif (in_array($ext, $blacklist, true)) {
        $err = "Extension .$ext is not allowed.";
    } elseif (!preg_match('/^[A-Za-z0-9._-]+$/', $name)) {
        $err = 'Invalid file name.';
    } else {
        if (!is_dir($upload_dir)) @mkdir($upload_dir, 0777, true);
        $dest = $upload_dir . $name;
        if (move_uploaded_file($tmp, $dest)) {
            $msg = "Saved as <a href=\"" . htmlspecialchars($upload_url . $name) . "\">"
                 . htmlspecialchars($upload_url . $name) . "</a>";
        } else {
            $err = 'Move failed.';
        }
    }
}

$files = is_dir($upload_dir) ? array_values(array_diff(scandir($upload_dir), ['.', '..'])) : [];
?>
<h2>File upload</h2>
<p class="text-muted">Upload branding assets (PNG, JPG, SVG). Files are served from <code><?= htmlspecialchars($upload_url) ?></code>.</p>
<form method="post" enctype="multipart/form-data" class="d-flex gap-2 mb-3">
  <input type="file" name="f" class="form-control" required>
  <button class="btn btn-warning">Upload</button>
</form>
<?php if ($msg): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>

<div class="card"><div class="card-body">
  <h5>Uploaded files</h5>
  <?php if (!$files): ?><p class="text-muted">None yet.</p><?php else: ?>
    <ul>
      <?php foreach ($files as $f): ?>
        <li><a href="<?= htmlspecialchars($upload_url . $f) ?>"><?= htmlspecialchars($f) ?></a></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
