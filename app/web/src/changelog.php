<?php
$page_title = 'Changelog — VulnBlog';
require_once __DIR__ . '/includes/header.php';
?>
<h2>Changelog</h2>
<p class="text-muted">Public release notes for VulnBlog.</p>

<div class="card mb-3"><div class="card-body">
  <h5>v1.4.0 <span class="badge bg-secondary">current</span></h5>
  <p class="small text-muted">2026-03-28</p>
  <ul class="mb-0">
    <li>New import page — migrate settings between instances via XML.</li>
    <li>Moderator panel: refreshed layout, added login-attempt log.</li>
    <li>Stability fixes in the avatar preview renderer.</li>
  </ul>
</div></div>

<div class="card mb-3"><div class="card-body">
  <h5>v1.3.2</h5>
  <p class="small text-muted">2026-02-11</p>
  <ul class="mb-0">
    <li>Admin &gt; Ping: rewrote argument parser, added a basic sanitizer.</li>
    <li>Password reset flow tightened (internal only).</li>
  </ul>
</div></div>

<div class="card mb-3"><div class="card-body">
  <h5>v1.3.0</h5>
  <p class="small text-muted">2025-12-03</p>
  <ul class="mb-0">
    <li>Added admin branding-asset upload.</li>
    <li>Bootstrap 5.3 upgrade.</li>
    <li>Removed legacy <code>/admin-old/</code> panel (redirects to <code>/admin/</code>).</li>
  </ul>
</div></div>

<div class="card mb-3"><div class="card-body">
  <h5>v1.2.0</h5>
  <p class="small text-muted">2025-09-19</p>
  <ul class="mb-0">
    <li>First public release.</li>
  </ul>
</div></div>

<p class="text-muted small">Older entries archived in <code>/changelog/archive.txt</code> (not available in this build).</p>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
