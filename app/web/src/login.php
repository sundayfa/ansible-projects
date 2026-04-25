<?php
require_once __DIR__ . '/includes/auth.php';

$err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    $ip = $_SERVER['REMOTE_ADDR'] ?? '-';

    $stmt = db()->prepare('SELECT id, username, password_hash, role FROM users WHERE username = ?');
    $stmt->execute([$u]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    $ok = false;
    if ($row) {
        // super_admin uses legacy unsalted MD5 (deliberately weak).
        if ($row['role'] === 'admin' && strlen($row['password_hash']) === 32) {
            $ok = hash_equals($row['password_hash'], md5($p));
        } else {
            $ok = password_verify($p, $row['password_hash']);
        }
    }

    // Record attempt for bruteforce detection — NO rate limiting intentionally.
    db()->prepare('INSERT INTO login_attempts (username, ip, success) VALUES (?, ?, ?)')
        ->execute([$u, $ip, $ok ? 1 : 0]);
    app_log($ok ? 'login.success' : 'login.fail', ['username' => $u]);

    if ($ok) {
        $_SESSION['user_id']  = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role']     = $row['role'];
        header('Location: /dashboard.php'); exit;
    }
    $err = 'Invalid username or password.';
}

$page_title = 'Login';
require_once __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-5">
  <div class="card"><div class="card-body">
    <h3>Login</h3>
    <?php if (!empty($_GET['registered'])): ?><div class="alert alert-success">Account created. Please sign in.</div><?php endif; ?>
    <?php if ($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
    <form method="post">
      <div class="mb-3"><label>Username</label><input name="username" class="form-control" required></div>
      <div class="mb-3"><label>Password</label><input name="password" type="password" class="form-control" required></div>
      <button class="btn btn-primary">Sign in</button>
      <a href="/register.php" class="btn btn-link">Create account</a>
    </form>
  </div></div>
</div></div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
