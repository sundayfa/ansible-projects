<?php
$page_title = 'About — VulnBlog';
require_once __DIR__ . '/includes/header.php';
?>
<h2>About VulnBlog</h2>

<div class="row">
  <div class="col-md-8">
    <p>VulnBlog is a small community platform. It started as a side project in 2024 and has slowly grown into something we all use a little too much. The codebase is intentionally minimal — a short PHP app with a MySQL backend, served by Apache.</p>
    <p>We publish the changelog publicly (see <a href="/changelog.php">/changelog.php</a>). New features usually ship every month or two.</p>

    <h5 class="mt-4">Team</h5>
    <ul>
      <li><strong>Sergey</strong> — founder, backend.</li>
      <li><strong>Marina</strong> — frontend, UX.</li>
      <li><strong>Oleg</strong> — devops, SRE.</li>
      <li><strong>Nadia</strong> — community &amp; support.</li>
    </ul>

    <h5 class="mt-4">Contact</h5>
    <ul class="list-unstyled">
      <li>General: <code>hello@vuln.lab</code></li>
      <li>Security: <code>security@vuln.lab</code></li>
      <li>Legal: <code>legal@vuln.lab</code></li>
    </ul>
  </div>
  <div class="col-md-4">
    <div class="card"><div class="card-body">
      <h5>Build</h5>
      <p class="small text-muted mb-1">Version 1.4.0</p>
      <p class="small text-muted mb-1">PHP 8.1 · Apache 2.4 · MySQL 8.0</p>
      <p class="small text-muted mb-0">Released 2026-03-28.</p>
    </div></div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
