<?php
require_once __DIR__ . '/includes/auth.php';

$err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    if (!preg_match('/^[A-Za-z0-9_]{3,32}$/', $u)) {
        $err = 'Username must be 3-32 chars (letters, digits, underscore).';
    } elseif (strlen($p) < 4) {
        $err = 'Password must be at least 4 chars.';
    } else {
        try {
            $stmt = db()->prepare('INSERT INTO users (username, password_hash, role) VALUES (?, ?, "user")');
            $stmt->execute([$u, password_hash($p, PASSWORD_BCRYPT)]);
            app_log('register.success', ['username' => $u]);
            header('Location: /login.php?registered=1'); exit;
        } catch (PDOException $e) {
            $err = 'Username already taken.';
            app_log('register.fail', ['username' => $u, 'reason' => $e->getMessage()]);
        }
    }
}

$page_title = 'Register';
require_once __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-5">
  <div class="card"><div class="card-body">
    <h3>Create an account</h3>
    <?php if ($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
    <form method="post">
      <div class="mb-3"><label>Username</label><input name="username" class="form-control" required></div>
      <div class="mb-3"><label>Password</label><input name="password" type="password" class="form-control" required></div>
      <button class="btn btn-primary">Register</button>
      <a href="/login.php" class="btn btn-link">Already have an account?</a>
    </form>
  </div></div>
</div></div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
