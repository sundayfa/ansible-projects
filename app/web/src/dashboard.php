<?php
require_once __DIR__ . '/includes/auth.php';
$u = require_login();
$page_title = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
$posts = db()->query('SELECT * FROM posts ORDER BY id DESC LIMIT 10')->fetchAll(PDO::FETCH_ASSOC);
?>
<!-- TODO(devops): remove the 'moderator' test account before prod deploy. -->
<!-- Temporary credentials for QA: username=moderator, password=<one of rockyou top-100> -->
<div class="row">
  <div class="col-md-8">
    <h2>Dashboard</h2>
    <p class="lead">Welcome back, <strong><?= htmlspecialchars($u['username']) ?></strong>.</p>

    <div class="card mb-3"><div class="card-body">
      <h5>Your tools</h5>
      <ul>
        <li><a href="/profile.php">View profile</a> &mdash; change avatar, see your bio.</li>
        <li><a href="/import.php">Import settings (XML)</a> &mdash; restore your preferences.</li>
        <?php if (in_array($u['role'], ['moderator','admin'], true)): ?>
          <li><a href="/moderator/">Moderator panel</a></li>
        <?php endif; ?>
        <?php if ($u['role'] === 'admin'): ?>
          <li><a href="/admin/">Admin panel</a></li>
        <?php endif; ?>
      </ul>
    </div></div>

    <h4>Latest posts</h4>
    <?php foreach ($posts as $p): ?>
      <div class="card mb-2"><div class="card-body">
        <h5><?= htmlspecialchars($p['title']) ?></h5>
        <p><?= htmlspecialchars($p['body']) ?></p>
      </div></div>
    <?php endforeach; ?>
  </div>
  <div class="col-md-4">
    <div class="card"><div class="card-body">
      <h5>Stuck?</h5>
      <p>Try the <a href="/hints.php">hints page</a>. Each stage has two hint levels behind a password.</p>
    </div></div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
