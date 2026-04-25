<?php
function app_log(string $event, array $data = []): void {
    $entry = [
        'ts'     => date('c'),
        'event'  => $event,
        'ip'     => $_SERVER['REMOTE_ADDR'] ?? '-',
        'ua'     => $_SERVER['HTTP_USER_AGENT'] ?? '-',
        'uri'    => $_SERVER['REQUEST_URI'] ?? '-',
        'method' => $_SERVER['REQUEST_METHOD'] ?? '-',
        'user'   => $_SESSION['username'] ?? null,
        'data'   => $data,
    ];
    @file_put_contents(
        '/var/log/vulnlab/app.log',
        json_encode($entry, JSON_UNESCAPED_SLASHES) . "\n",
        FILE_APPEND | LOCK_EX
    );
}
