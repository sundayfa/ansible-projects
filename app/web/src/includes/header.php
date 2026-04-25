<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/auth.php';
$u = current_user();
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($page_title ?? 'VulnBlog') ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
<link rel="stylesheet" href="/assets/css/site.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark vb-navbar mb-4">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="/index.php">
      <i class="bi bi-journal-text"></i>
      <span>VulnBlog</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#vbnav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="vbnav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="/index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/search.php">Search</a></li>
        <?php if ($u): ?>
          <li class="nav-item"><a class="nav-link" href="/dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="/profile.php">Profile</a></li>
          <li class="nav-item"><a class="nav-link" href="/import.php">Import</a></li>
          <?php if (in_array($u['role'], ['moderator','admin'], true)): ?>
            <li class="nav-item"><a class="nav-link text-warning" href="/moderator/">Moderator</a></li>
          <?php endif; ?>
          <?php if ($u['role'] === 'admin'): ?>
            <li class="nav-item"><a class="nav-link text-danger" href="/admin/">Admin</a></li>
          <?php endif; ?>
        <?php endif; ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">More</a>
          <ul class="dropdown-menu dropdown-menu-dark">
            <li><a class="dropdown-item" href="/about.php">About</a></li>
            <li><a class="dropdown-item" href="/changelog.php">Changelog</a></li>
            <li><a class="dropdown-item" href="/faq.php">FAQ</a></li>
            <li><a class="dropdown-item" href="/tos.php">Terms</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="/hints.php">Hints</a></li>
          </ul>
        </li>
      </ul>
      <ul class="navbar-nav">
        <?php if ($u): ?>
          <li class="nav-item">
            <span class="navbar-text me-2">
              <i class="bi bi-person-circle"></i>
              <?= htmlspecialchars($u['username']) ?>
              <?php if ($u['role'] === 'admin'): ?>
                <span class="badge badge-admin ms-1">admin</span>
              <?php elseif ($u['role'] === 'moderator'): ?>
                <span class="badge badge-mod ms-1">mod</span>
              <?php endif; ?>
            </span>
          </li>
          <li class="nav-item"><a class="nav-link" href="/logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="/login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="/register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<main class="container">
