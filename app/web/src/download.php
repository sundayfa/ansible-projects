<?php
require_once __DIR__ . '/includes/logger.php';

$file = $_GET['file'] ?? '';
if ($file === '') {
    http_response_code(400);
    header('Content-Type: text/plain');
    echo "Missing 'file' parameter.";
    exit;
}

app_log('download.request', ['file' => $file]);

// Fixed allowlist of downloadable assets. Anything else is rejected.
$allowed = [
    'tos'       => ['path' => __DIR__ . '/assets/docs/tos.txt',       'label' => 'terms.txt'],
    'faq'       => ['path' => __DIR__ . '/assets/docs/faq.txt',       'label' => 'faq.txt'],
    'changelog' => ['path' => __DIR__ . '/assets/docs/changelog.txt', 'label' => 'changelog.txt'],
];

if (!isset($allowed[$file])) {
    http_response_code(400);
    header('Content-Type: text/plain');
    echo "Unknown file. Allowed: " . implode(', ', array_keys($allowed));
    exit;
}

$entry = $allowed[$file];
if (!is_file($entry['path'])) {
    http_response_code(404);
    header('Content-Type: text/plain');
    echo "File missing on server.";
    exit;
}

header('Content-Type: text/plain; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $entry['label'] . '"');
readfile($entry['path']);
