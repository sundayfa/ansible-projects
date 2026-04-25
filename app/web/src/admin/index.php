<?php
require_once __DIR__ . '/../includes/auth.php';
$u = require_role('admin');
$page_title = 'Admin';
require_once __DIR__ . '/../includes/header.php';
?>
<h2>Admin panel</h2>
<p>Welcome, <strong><?= htmlspecialchars($u['username']) ?></strong>. Super-user tools below.</p>
<div class="row">
  <div class="col-md-6">
    <div class="card mb-3"><div class="card-body">
      <h5>Network diagnostics</h5>
      <p>Ping an internal host to check connectivity.</p>
      <a class="btn btn-warning" href="/admin/ping.php">Open ping tool</a>
    </div></div>
  </div>
  <div class="col-md-6">
    <div class="card mb-3"><div class="card-body">
      <h5>File manager</h5>
      <p>Upload branding assets (logos, banners).</p>
      <a class="btn btn-warning" href="/admin/upload.php">Open uploader</a>
    </div></div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
