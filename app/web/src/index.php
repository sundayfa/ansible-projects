<?php
$page_title = 'VulnBlog — Home';
require_once __DIR__ . '/includes/header.php';
$posts = db()->query('SELECT * FROM posts ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<section class="vb-hero">
  <h1>VulnBlog</h1>
  <p class="lead">Community platform &middot; v1.4 &middot; small, fast, opinionated.</p>
  <?php if (!current_user()): ?>
    <a class="btn btn-primary" href="/register.php"><i class="bi bi-person-plus"></i> Register</a>
    <a class="btn btn-outline-secondary" href="/login.php">Login</a>
  <?php else: ?>
    <a class="btn btn-primary" href="/dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a class="btn btn-outline-secondary" href="/search.php">Search posts</a>
  <?php endif; ?>
</section>

<div class="row">
  <div class="col-md-8">
    <h3 class="mb-3">Latest posts</h3>
    <?php foreach ($posts as $p): ?>
      <article class="card mb-3">
        <div class="card-body">
          <h4><?= htmlspecialchars($p['title']) ?></h4>
          <p class="text-muted small"><i class="bi bi-person"></i> <?= htmlspecialchars($p['author']) ?>
             &middot; <i class="bi bi-clock"></i> <?= htmlspecialchars($p['created_at']) ?></p>
          <p class="mb-0"><?= htmlspecialchars($p['body']) ?></p>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <h5><i class="bi bi-info-circle"></i> About</h5>
        <p>VulnBlog is a community platform. Register to comment and customise your profile.</p>
        <ul class="list-unstyled small mb-0">
          <li><a href="/about.php">About the team</a></li>
          <li><a href="/changelog.php">Changelog</a></li>
          <li><a href="/faq.php">FAQ</a></li>
        </ul>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
