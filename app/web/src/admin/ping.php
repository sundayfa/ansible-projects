<?php
require_once __DIR__ . '/../includes/auth.php';
$u = require_role('admin');
$page_title = 'Ping tool';
require_once __DIR__ . '/../includes/header.php';

$host   = $_REQUEST['host'] ?? '';
$output = null;
$err    = null;

if ($host !== '') {
    app_log('admin.ping', ['host' => $host]);

    // Basic sanitizer against the most common shell separators.
    $blocked = [';', '&&', '||', '|'];

    // ---- VULN: Command Injection ---------------------------------------
    // A naive blacklist blocks the obvious ';' , '|' and '&&' separators but
    // newline (%0a) and $(...) / backticks still pass through.
    $blocked = [';', '&&', '|'];

    $bad = false;
    foreach ($blocked as $b) {
        if (strpos($host, $b) !== false) { $bad = true; break; }
    }
    if ($bad) {
        $err = 'Suspicious characters detected. Request blocked.';
    } else {
        $cmd = "ping -c 2 -W 1 " . $host . " 2>&1";
        $output = shell_exec($cmd);
    }
}
?>
<h2>Network diagnostics &mdash; ping</h2>
<p class="text-muted">Enter an IP or hostname. A simple safety filter removes the most common abuse patterns.</p>
<form method="get" class="d-flex gap-2 mb-3">
  <input class="form-control font-monospace" name="host" value="<?= htmlspecialchars($host) ?>" placeholder="8.8.8.8">
  <button class="btn btn-warning">Ping</button>
</form>
<?php if ($err): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
<?php endif; ?>
<?php if ($output !== null): ?>
  <pre class="ping-output"><?= htmlspecialchars($output) ?></pre>
<?php endif; ?>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
