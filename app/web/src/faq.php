<?php
$page_title = 'FAQ — VulnBlog';
require_once __DIR__ . '/includes/header.php';
?>
<h2>Frequently asked questions</h2>

<div class="accordion" id="faqAccordion">
  <div class="accordion-item">
    <h2 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#q1">How do I register?</button></h2>
    <div id="q1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion"><div class="accordion-body">
      Open <a href="/register.php">Register</a>, pick a username (3–32 chars, alphanumeric and underscore) and a password of at least 4 characters.
    </div></div>
  </div>

  <div class="accordion-item">
    <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q2">I forgot my password.</button></h2>
    <div id="q2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">
      Self-service password reset is disabled in this build. Contact the site administrator at <code>admin@vuln.lab</code>.
    </div></div>
  </div>

  <div class="accordion-item">
    <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q3">Can I export my data?</button></h2>
    <div id="q3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">
      You can import a settings.xml via the <a href="/import.php">Import</a> page. Full export is planned for v1.5.
    </div></div>
  </div>

  <div class="accordion-item">
    <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q4">Is there an API?</button></h2>
    <div id="q4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">
      A small read-only JSON endpoint is available at <code>/api/user_info.php</code>. The broader public API is still in beta and not documented yet.
    </div></div>
  </div>

  <div class="accordion-item">
    <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q5">How do I report a security issue?</button></h2>
    <div id="q5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">
      Please email <code>security@vuln.lab</code>. We acknowledge reports within three business days.
    </div></div>
  </div>

  <div class="accordion-item">
    <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q6">Where can I read the changelog?</button></h2>
    <div id="q6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">
      See <a href="/changelog.php">Changelog</a>.
    </div></div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
