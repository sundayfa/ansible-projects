<?php
// Idempotent seeding. Runs bcrypt via PHP so hashes always match password_verify().
require_once __DIR__ . '/db.php';

function ensure_seeded(): void {
    $pdo = db();
    $count = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    if ($count > 0) return;

    $users = [
        ['alice',       'welcome1',  'user'],
        ['bob',         'welcome1',  'user'],
        // Moderator password intentionally in rockyou top-100 for brute-force.
        ['moderator',   'qwerty123', 'moderator'],
    ];
    $stmt = $pdo->prepare(
        'INSERT INTO users (username, password_hash, role, bio) VALUES (?, ?, ?, ?)'
    );
    foreach ($users as [$u, $p, $r]) {
        $stmt->execute([$u, password_hash($p, PASSWORD_BCRYPT), $r, ucfirst($r) . ' account']);
    }

    // super_admin: legacy hashing — unsalted MD5. Password is a short
    // lowercase+digit token (5 letters + 1 digit), set by the admin years ago.
    $stmt->execute([
        'super_admin',
        md5('sergo1'),
        'admin',
        'Root of the system. Do not touch.',
    ]);

    // Posts.
    $pdo->exec("INSERT INTO posts (title, body, author) VALUES
        ('Welcome to VulnBlog', 'Community platform is live! Register and join.', 'alice'),
        ('Security Policy', 'Please report issues to security@vuln.lab', 'bob'),
        ('Upcoming Features', 'Profile avatars, XML import of user settings, and more.', 'alice')");

    // Hints — 2 levels per stage.
    $hints = [
        ['1_recon', 1, 'look-harder',   'Inspect the page source after login. Developers sometimes leave debug notes.'],
        ['1_recon', 2, 'html-comment',  'View-source the dashboard. There is an HTML comment mentioning a privileged test account.'],
        ['2_brute', 1, 'top-100',       'The moderator password is common. No rate limit has been configured on login.'],
        ['2_brute', 2, 'hydra-rockyou', 'Use hydra or ffuf with a rockyou top-100 wordlist against POST /login.php.'],
        ['3_leak',  1, 'two-paths',     'The app has file-handling and XML-import features. Either one can leak system info.'],
        ['3_leak',  2, 'etc-passwd',    'Read /etc/passwd via path traversal: profile.php?view=../../../../../etc/passwd  OR via XXE in import.php.'],
        ['4_sqli',  1, 'mysql-errors',  'The moderator search returns raw database errors. That is a hint.'],
        ['4_sqli',  2, 'extractvalue',  'Error-based SQLi with MySQL extractvalue() can dump the super_admin hash.'],
        ['5_cmdi',  1, 'shell-meta',    'The admin ping tool strips SOME characters but not all shell metacharacters.'],
        ['5_cmdi',  2, 'newline-bypass','Separators like ; && || | are filtered, but newlines (%0a) and $(...) are not.'],
        ['6_upload',1, 'not-dot-php',   'Upload filter blocks .php — but PHP is happy with several other extensions.'],
        ['6_upload',2, 'phtml-handler', 'Apache has handlers for .phtml, .phar, .php5. Upload one of those.'],
    ];
    $hstmt = $pdo->prepare('INSERT INTO hints (stage, level, password_hash, content) VALUES (?, ?, ?, ?)');
    foreach ($hints as [$s, $lvl, $pw, $txt]) {
        $hstmt->execute([$s, $lvl, password_hash($pw, PASSWORD_BCRYPT), $txt]);
    }
}
