<?php
require_once __DIR__ . '/../includes/auth.php';
$u = require_role('moderator');
$page_title = 'Moderator';
require_once __DIR__ . '/../includes/header.php';
?>
<h2>Moderator panel</h2>
<p>Signed in as <strong><?= htmlspecialchars($u['username']) ?></strong>.</p>

<div class="card mb-3"><div class="card-body">
  <h5>User search</h5>
  <p>Find users to moderate. Powered by the legacy search API.</p>
  <a class="btn btn-primary" href="/moderator/search.php">Open search</a>
</div></div>

<div class="card mb-3"><div class="card-body">
  <h5>Recent login attempts</h5>
  <?php
    $rows = db()->query('SELECT username, ip, success, created_at FROM login_attempts ORDER BY id DESC LIMIT 20')->fetchAll(PDO::FETCH_ASSOC);
  ?>
  <table class="table table-sm">
    <thead><tr><th>when</th><th>user</th><th>ip</th><th>ok?</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r['created_at']) ?></td>
          <td><?= htmlspecialchars($r['username']) ?></td>
          <td><?= htmlspecialchars($r['ip']) ?></td>
          <td><?= $r['success'] ? '<span class="text-success">yes</span>' : '<span class="text-danger">no</span>' ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
