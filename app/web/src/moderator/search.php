<?php
require_once __DIR__ . '/../includes/auth.php';
$u = require_role('moderator');
$page_title = 'User search';
require_once __DIR__ . '/../includes/header.php';

$q = $_GET['q'] ?? '';
$rows = [];
$err = null;

if ($q !== '') {
    app_log('moderator.search', ['q' => $q]);
    // Legacy raw query — TODO migrate to PDO prepared statements.
    mysqli_report(MYSQLI_REPORT_OFF);
    $m = mysqli_conn();
    $sql = "SELECT id, username, role, created_at FROM users WHERE username LIKE '%$q%' ORDER BY id ASC";
    try {
        $res = $m->query($sql);
    } catch (mysqli_sql_exception $e) {
        $res = false;
        $mysql_error = $e->getMessage();
    }
    if (!$res) {
        $err = 'Database error: ' . ($mysql_error ?? $m->error);
    } else {
        while ($r = $res->fetch_assoc()) $rows[] = $r;
    }
}
?>
<h2>User search</h2>
<p class="text-muted">Partial match on username. (Legacy API — please report bugs to the team.)</p>
<form method="get" class="d-flex gap-2 mb-3">
  <input class="form-control" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="e.g. alice">
  <button class="btn btn-primary">Search</button>
</form>

<?php if ($err): ?>
  <div class="alert alert-danger"><strong>SQL error:</strong> <?= htmlspecialchars($err) ?></div>
<?php elseif ($q !== ''): ?>
  <div class="card"><div class="card-body">
    <h5><?= count($rows) ?> result(s) for "<?= htmlspecialchars($q) ?>"</h5>
    <table class="table">
      <thead><tr><th>ID</th><th>Username</th><th>Role</th><th>Created</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['id']) ?></td>
            <td><?= htmlspecialchars($r['username']) ?></td>
            <td><?= htmlspecialchars($r['role']) ?></td>
            <td><?= htmlspecialchars($r['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div></div>
<?php endif; ?>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
