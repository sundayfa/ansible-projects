<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/seed.php';
require_once __DIR__ . '/logger.php';

ensure_seeded();

function current_user(): ?array {
    if (empty($_SESSION['user_id'])) return null;
    $stmt = db()->prepare('SELECT id, username, role, avatar, bio FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);
    return $u ?: null;
}

function require_login(): array {
    $u = current_user();
    if (!$u) {
        header('Location: /login.php');
        exit;
    }
    return $u;
}

function require_role(string $role): array {
    $u = require_login();
    $ok = ($u['role'] === $role) || ($role === 'moderator' && $u['role'] === 'admin');
    if (!$ok) {
        http_response_code(403);
        echo '<h1>403 Forbidden</h1>';
        exit;
    }
    return $u;
}
