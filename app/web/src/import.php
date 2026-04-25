<?php
require_once __DIR__ . '/includes/auth.php';
$u = require_login();
$page_title = 'Import settings';
require_once __DIR__ . '/includes/header.php';

$result_html = null;
$err = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $xml = $_POST['xml'] ?? '';
    app_log('import.xml', ['len' => strlen($xml)]);
    if ($xml === '') {
        $err = 'Empty input.';
    } else {
        // Parse the uploaded settings.xml and render each top-level field.
        libxml_use_internal_errors(true);
        $prev = null;
        if (function_exists('libxml_disable_entity_loader')) {
            $prev = @libxml_disable_entity_loader(false);
        }
        $doc = simplexml_load_string(
            $xml,
            'SimpleXMLElement',
            LIBXML_NOENT | LIBXML_DTDLOAD | LIBXML_NOCDATA
        );
        if ($prev !== null) @libxml_disable_entity_loader($prev);

        if ($doc === false) {
            $errs = array_map(fn($e) => trim($e->message), libxml_get_errors());
            libxml_clear_errors();
            $err = 'XML parse error: ' . htmlspecialchars(implode(' | ', $errs));
        } else {
            $rows = '';
            foreach ($doc as $k => $v) {
                $rows .= '<tr><td>' . htmlspecialchars($k)
                       . '</td><td><pre style="white-space:pre-wrap;margin:0;">'
                       . htmlspecialchars((string)$v) . '</pre></td></tr>';
            }
            $result_html = '<table class="table table-sm table-bordered">'
                         . '<thead><tr><th>field</th><th>value</th></tr></thead>'
                         . '<tbody>' . $rows . '</tbody></table>';
        }
    }
}

$sample = '<?xml version="1.0"?>' . "\n"
        . '<settings>' . "\n"
        . '  <theme>dark</theme>' . "\n"
        . '  <timezone>UTC</timezone>' . "\n"
        . '  <nickname>' . htmlspecialchars($u['username']) . '</nickname>' . "\n"
        . '</settings>';
?>
<h2>Import settings (XML)</h2>
<p class="text-muted">Paste a previously exported settings.xml. Parsed fields will be echoed back so you can confirm the restore.</p>
<form method="post">
  <textarea name="xml" class="form-control font-monospace" rows="12"><?= htmlspecialchars($_POST['xml'] ?? $sample) ?></textarea>
  <button class="btn btn-primary mt-2">Parse</button>
</form>
<?php if ($err): ?><div class="alert alert-warning mt-3"><?= $err ?></div><?php endif; ?>
<?php if ($result_html): ?>
  <div class="card mt-3"><div class="card-body">
    <h5>Parsed settings</h5>
    <?= $result_html ?>
  </div></div>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
