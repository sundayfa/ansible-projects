<?php
$page_title = 'Hints';
require_once __DIR__ . '/includes/header.php';

$stages = [
    '1_recon'  => '1 — Reconnaissance (find the moderator)',
    '2_brute'  => '2 — Brute-force the moderator password',
    '3_leak'   => '3 — Discover super_admin (path traversal / XXE)',
    '4_sqli'   => '4 — Dump the super_admin hash (SQLi)',
    '5_cmdi'   => '5 — RCE via command injection',
    '6_upload' => '6 — RCE via file upload',
];

$posted_stage = $_POST['stage'] ?? '';
$posted_level = (int)($_POST['level'] ?? 0);
$posted_pw    = $_POST['password'] ?? '';
$revealed     = null;
$err          = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    app_log('hints.request', ['stage' => $posted_stage, 'level' => $posted_level]);
    $stmt = db()->prepare('SELECT password_hash, content FROM hints WHERE stage = ? AND level = ?');
    $stmt->execute([$posted_stage, $posted_level]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        $err = 'Unknown stage/level.';
    } elseif (!password_verify($posted_pw, $row['password_hash'])) {
        $err = 'Wrong password for this hint.';
    } else {
        $revealed = ['stage' => $posted_stage, 'level' => $posted_level, 'content' => $row['content']];
    }
}
?>
<h2>Hints</h2>
<p class="text-muted">Each stage has two hints: <em>level&nbsp;1</em> is a nudge, <em>level&nbsp;2</em> is a direct pointer. Passwords are handed out by the instructor.</p>

<?php if ($revealed): ?>
  <div class="alert alert-info">
    <strong>Stage <?= htmlspecialchars($revealed['stage']) ?>, level <?= $revealed['level'] ?>:</strong>
    <?= htmlspecialchars($revealed['content']) ?>
  </div>
<?php endif; ?>
<?php if ($err): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
<?php endif; ?>

<form method="post" class="card"><div class="card-body row g-2">
  <div class="col-md-5">
    <label class="form-label">Stage</label>
    <select name="stage" class="form-select" required>
      <option value="">-- choose --</option>
      <?php foreach ($stages as $k => $v): ?>
        <option value="<?= htmlspecialchars($k) ?>" <?= $posted_stage === $k ? 'selected' : '' ?>><?= htmlspecialchars($v) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-2">
    <label class="form-label">Level</label>
    <select name="level" class="form-select">
      <option value="1" <?= $posted_level === 1 ? 'selected' : '' ?>>1 (nudge)</option>
      <option value="2" <?= $posted_level === 2 ? 'selected' : '' ?>>2 (direct)</option>
    </select>
  </div>
  <div class="col-md-3">
    <label class="form-label">Password</label>
    <input type="password" name="password" class="form-control" required>
  </div>
  <div class="col-md-2 d-flex align-items-end">
    <button class="btn btn-primary w-100">Reveal</button>
  </div>
</div></form>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
